<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::with(['appointment.customer.user', 'appointment.service'])
            ->latest()->paginate(15);
        return view('invoices.index', compact('invoices'));
    }

    public function show(Invoice $invoice)
    {
        $invoice->load('appointment.customer.user', 'appointment.staff.user', 'appointment.service');
        return view('invoices.show', compact('invoice'));
    }

    public function create(Appointment $appointment)
    {
        // Check if appointment already has invoice
        if ($appointment->invoice) {
            return redirect()->route('invoices.show', $appointment->invoice);
        }
        // Load necessary relationships
        $appointment->load('customer.user', 'service.category', 'staff.user');
        return view('invoices.create', compact('appointment'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'appointment_id' => 'required|exists:appointments,id',
        ]);

        $appointment = Appointment::findOrFail($request->appointment_id);

        // Check if invoice already exists
        if ($appointment->invoice) {
            return redirect()->route('invoices.show', $appointment->invoice);
        }

        // Create invoice
        $invoice = Invoice::create([
            'appointment_id' => $appointment->id,
            'total_amount' => $appointment->service->price,
            'status' => 'pending'
        ]);

        return redirect()->route('invoices.show', $invoice);
    }

    public function pay(Request $request, Invoice $invoice)
    {
        $request->validate([
            'phone' => 'required|string',
            'invoice_id' => 'required|exists:invoices,id',
        ]);

        try {
            // Use dependency injection to get MpesaController methods
            $mpesa = app(MpesaController::class);
            
            // Validate phone format
            $phone = $request->input('phone');
            if (!$phone || strlen(preg_replace('/\D+/', '', $phone)) < 10) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please enter a valid phone number.',
                ], 422);
            }

            try {
                // Get access token
                $token = $mpesa->getAccessToken();
            } catch (\Exception $e) {
                \Log::error('Failed to get M-Pesa access token: ' . $e->getMessage());
                return response()->json([
                    'success' => false,
                    'message' => 'Unable to connect to payment gateway. Please try again later.',
                ], 503);
            }
            $amount = (int) $invoice->total_amount;
            $timestamp = now()->format('YmdHis');
            $shortcode = env('MPESA_SHORTCODE');
            $passkey = env('MPESA_PASSKEY');
            $password = base64_encode($shortcode . $passkey . $timestamp);

            // Prepare STK Push payload
            $payload = [
                "BusinessShortCode" => $shortcode,
                "Password" => $password,
                "Timestamp" => $timestamp,
                "TransactionType" => "CustomerPayBillOnline",
                "Amount" => $amount,
                "PartyA" => $mpesa->normalizePhone($phone),
                "PartyB" => $shortcode,
                "PhoneNumber" => $mpesa->normalizePhone($phone),
                "CallBackURL" => env('MPESA_CALLBACK_URL'),
                "AccountReference" => 'Invoice-' . $invoice->id,
                "TransactionDesc" => 'Payment for appointment invoice',
            ];

            // Make STK Push request
            $baseUrl = env('MPESA_ENV', 'sandbox') === 'production'
                ? 'https://api.safaricom.co.ke'
                : 'https://sandbox.safaricom.co.ke';
            
            $response = \Illuminate\Support\Facades\Http::withToken($token)
                ->withoutVerifying()
                ->post($baseUrl . '/mpesa/stkpush/v1/processrequest', $payload);

            if (!$response->successful()) {
                \Log::error('M-Pesa STK Push failed', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);
                
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to initiate payment. Please try again.',
                ], 400);
            }

            $data = $response->json();
            
            // Check M-Pesa response code
            if (data_get($data, 'ResponseCode') != '0') {
                return response()->json([
                    'success' => false,
                    'message' => data_get($data, 'CustomerMessage', 'Payment initiation failed. Please try again.'),
                ], 400);
            }

            // Store M-Pesa transaction record
            \App\Models\MpesaTransaction::create([
                'merchant_request_id' => data_get($data, 'MerchantRequestID'),
                'checkout_request_id' => data_get($data, 'CheckoutRequestID'),
                'response_code' => data_get($data, 'ResponseCode'),
                'response_description' => data_get($data, 'ResponseDescription'),
                'customer_message' => data_get($data, 'CustomerMessage'),
                'status' => 'pending',
            ]);
            
            // Store checkout request ID for tracking
            $invoice->update([
                'mpesa_checkout_id' => data_get($data, 'CheckoutRequestID'),
                'payment_phone' => $phone,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'M-Pesa prompt sent to your phone. Please enter your PIN to complete the payment.',
            ]);
        } catch (\Exception $e) {
            \Log::error('Payment error: ' . $e->getMessage(), [
                'exception' => $e
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while processing your payment. Please try again.',
            ], 500);
        }
    }

    public function print(Invoice $invoice)
    {
        $invoice->load('appointment.customer.user', 'appointment.staff.user', 'appointment.service');
        
        $pdf = Pdf::loadView('invoices.pdf', compact('invoice'));
        return $pdf->stream('invoice-' . $invoice->id . '.pdf');
    }
}
