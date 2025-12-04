<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\MpesaTransaction;
use App\Models\Invoice;
use Illuminate\Support\Facades\Cache;

class MpesaController extends Controller
{
    public function baseUrl(): string
    {
        return env('MPESA_ENV', 'sandbox') === 'production'
            ? 'https://api.safaricom.co.ke'
            : 'https://sandbox.safaricom.co.ke';
    }

    public function getAccessToken()
    {
        return Cache::remember('mpesa_access_token', 55, function () {
            $url = $this->baseUrl() . '/oauth/v1/generate?grant_type=client_credentials';
            $key = env('MPESA_CONSUMER_KEY');
            $secret = env('MPESA_CONSUMER_SECRET');

            // Validate that credentials are present
            if (!$key || !$secret) {
                Log::error('M-Pesa credentials are missing', [
                    'key_exists' => !is_null($key),
                    'secret_exists' => !is_null($secret)
                ]);
                throw new \Exception('M-Pesa credentials are not configured. Please check your .env file.');
            }

            $response = Http::withBasicAuth($key, $secret)
                ->accept('application/json')
                ->withoutVerifying() // Disable SSL verification for sandbox
                ->get($url);

            if (! $response->ok()) {
                Log::error('Mpesa token error', ['resp' => $response->body()]);
                throw new \Exception('Failed to generate M-Pesa access token. ' . ($response->json('error_description') ?? 'Unknown error'));
            }

            return $response->json('access_token');
        });
    }

    public function stkPush(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'phone' => 'required|string', // expect 2547......... format or normalize before calling
            'account_reference' => 'nullable|string|max:50',
            'transaction_desc' => 'nullable|string|max:100',
        ]);

        $amount = $request->input('amount');
        $phone = $this->normalizePhone($request->input('phone'));
        $timestamp = now()->format('YmdHis');
        $shortcode = env('MPESA_SHORTCODE');
        $passkey = env('MPESA_PASSKEY');
        $password = base64_encode($shortcode . $passkey . $timestamp);

        $payload = [
            "BusinessShortCode" => $shortcode,
            "Password" => $password,
            "Timestamp" => $timestamp,
            "TransactionType" => "CustomerPayBillOnline",
            "Amount" => (int) $amount,
            "PartyA" => $phone,
            "PartyB" => $shortcode,
            "PhoneNumber" => $phone,
            "CallBackURL" => env('MPESA_CALLBACK_URL'),
            "AccountReference" => $request->input('account_reference', 'BeautyAppointment'),
            "TransactionDesc" => $request->input('transaction_desc', 'Payment for appointment'),
        ];

        $token = $this->getAccessToken();
        $url = $this->baseUrl() . '/mpesa/stkpush/v1/processrequest';
        $resp = Http::withToken($token)
            ->withoutVerifying() // Disable SSL verification for sandbox
            ->post($url, $payload);

        // record initial response
        $body = $resp->json();
        $tx = MpesaTransaction::create([
            'merchant_request_id' => data_get($body, 'MerchantRequestID'),
            'checkout_request_id' => data_get($body, 'CheckoutRequestID'),
            'response_code' => data_get($body, 'ResponseCode'),
            'response_description' => data_get($body, 'ResponseDescription'),
            'customer_message' => data_get($body, 'CustomerMessage'),
            'status' => data_get($body, 'ResponseCode') == '0' ? 'pending' : 'failed',
        ]);

        return response()->json([
            'status' => $resp->status(),
            'body' => $body,
            'transaction_id' => $tx->id,
        ], $resp->status());
    }

    public function stkCallback(Request $request)
    {
        // Safaricom sends nested JSON under Body.stkCallback
        $payload = $request->json()->all();
        Log::info('MPESA callback received', $payload);

        $callback = data_get($payload, 'Body.stkCallback', $payload);

        $checkoutId = data_get($callback, 'CheckoutRequestID');
        $merchantRequestId = data_get($callback, 'MerchantRequestID');
        $resultCode = data_get($callback, 'ResultCode');
        $resultDesc = data_get($callback, 'ResultDesc');

        $tx = MpesaTransaction::where('checkout_request_id', $checkoutId)
            ->orWhere('merchant_request_id', $merchantRequestId)
            ->latest()
            ->first();

        $meta = data_get($callback, 'CallbackMetadata.Item', []);

        // parse callback metadata items into associative array
        $result = [];
        foreach ($meta as $item) {
            if (isset($item['Name'])) {
                $result[$item['Name']] = $item['Value'] ?? null;
            }
        }

        if (! $tx) {
            // create if not exists
            $tx = MpesaTransaction::create([
                'merchant_request_id' => $merchantRequestId,
                'checkout_request_id' => $checkoutId,
                'result' => $result,
                'status' => $resultCode === 0 ? 'success' : 'failed',
                'customer_message' => $resultDesc,
                'amount' => isset($result['Amount']) ? $result['Amount'] : null,
                'phone_number' => isset($result['PhoneNumber']) ? $result['PhoneNumber'] : null,
            ]);
        } else {
            $tx->update([
                'result' => $result,
                'status' => $resultCode === 0 ? 'success' : 'failed',
                'customer_message' => $resultDesc,
                'amount' => $tx->amount ?: (isset($result['Amount']) ? $result['Amount'] : null),
                'phone_number' => $tx->phone_number ?: (isset($result['PhoneNumber']) ? $result['PhoneNumber'] : null),
            ]);
        }

        // Update invoice if payment was successful
        if ($resultCode === 0) {
            $this->updateInvoiceFromTransaction($tx, $result);
        }

        return response()->json(['status' => 'ok']);
    }

    protected function updateInvoiceFromTransaction($transaction, $result)
    {
        // Find invoice by checkout request ID
        $invoice = Invoice::where('mpesa_checkout_id', $transaction->checkout_request_id)->first();
        
        if ($invoice && isset($result['MpesaReceiptNumber'])) {
            $invoice->update([
                'status' => 'paid',
                'mpesa_receipt' => $result['MpesaReceiptNumber'],
                'paid_amount' => data_get($result, 'Amount', $invoice->total_amount),
            ]);

            Log::info('Invoice updated from M-Pesa callback', [
                'invoice_id' => $invoice->id,
                'mpesa_receipt' => $result['MpesaReceiptNumber']
            ]);
        }
    }

    public function normalizePhone(string $phone): string
    {
        // expecting local 07... or 2547... or +2547...
        $p = preg_replace('/\D+/', '', $phone);
        if (strlen($p) === 10 && substr($p,0,1) === '0') {
            return '254' . substr($p,1);
        }
        if (strlen($p) === 12 && substr($p,0,3) === '254') {
            return $p;
        }
        if (strlen($p) === 13 && substr($p,0,1) === '0') {
            return substr($p,1);
        }
        return $p; // best effort
    }
}