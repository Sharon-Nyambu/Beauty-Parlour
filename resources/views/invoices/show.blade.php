@extends('layouts.app')

@section('title', 'Invoice #' . $invoice->id)

@section('content')
<div class="p-6 max-w-4xl mx-auto">
    <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">
        <div class="bg-gradient-to-r from-indigo-600 to-purple-700 text-white p-8">
            <h1 class="text-4xl font-bold">Invoice #{{ $invoice->id }}</h1>
            <p class="text-xl mt-2">Date: {{ $invoice->created_at->format('d M Y') }}</p>
        </div>

        <div class="p-8">
            <div class="grid grid-cols-2 gap-8 mb-8">
                <div>
                    <p class="text-sm text-gray-600">Customer</p>
                    <p class="text-2xl font-bold">{{ $invoice->appointment->customer->user->name }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Service</p>
                    <p class="text-2xl font-bold">{{ $invoice->appointment->service->name }}</p>
                </div>
            </div>

            <div class="text-right mb-8">
                <p class="text-5xl font-bold text-green-600">KSh{{ number_format($invoice->total_amount) }}</p>
                <p class="text-xl mt-2">
                    <span class="{{ $invoice->status == 'paid' ? 'text-green-600' : 'text-yellow-600' }}">
                        {{ ucfirst($invoice->status) }}
                    </span>
                </p>
            </div>

            @if($invoice->status == 'paid')
                <div class="bg-green-50 rounded-2xl p-6 text-center">
                    <p class="text-2xl font-bold text-green-700">Payment Complete</p>
                    <p class="text-green-600">M-Pesa Receipt: {{ $invoice->mpesa_receipt }}</p>
                </div>
            @else
                <!-- M-Pesa Payment Form -->
                <div class="bg-gradient-to-r from-indigo-50 to-purple-50 rounded-2xl p-8">
                    <h3 class="text-2xl font-bold mb-6">Pay with M-Pesa</h3>
                    <form id="mpesaForm">
                        @csrf
                        <input type="hidden" name="invoice_id" value="{{ $invoice->id }}">
                        <div class="mb-6">
                            <input type="tel" name="phone" placeholder="254712345678" required
                                   class="w-full px-5 py-4 border border-gray-300 rounded-xl focus:ring-4 focus:ring-indigo-300">
                        </div>
                        <button type="submit" class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-5 rounded-xl text-xl font-bold hover:shadow-2xl transition">
                            Pay KSh{{ number_format($invoice->total_amount) }} Now
                        </button>
                    </form>
                    <div id="payMsg" class="mt-4 hidden p-4 rounded-xl text-center font-medium"></div>
                </div>
            @endif

            <div class="mt-8 flex gap-4 justify-end">
                <a href="{{ route('invoices.print', $invoice) }}" target="_blank"
                   class="bg-green-600 text-white px-8 py-4 rounded-xl hover:bg-green-700 transition font-medium">
                    Print / Download PDF
                </a>
                <a href="{{ route('invoices.index') }}" class="bg-gray-200 px-8 py-4 rounded-xl hover:bg-gray-300 transition">
                    Back to Invoices
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    // M-Pesa Payment Form Handler
    document.getElementById('mpesaForm')?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const form = e.target;
        const msg = document.getElementById('payMsg');
        const btn = form.querySelector('button');
        const phone = form.querySelector('input[name="phone"]').value;
        
        // Validate phone
        if (!phone || phone.length < 10) {
            msg.classList.remove('hidden');
            msg.className = 'bg-red-100 text-red-700';
            msg.innerHTML = 'Please enter a valid phone number';
            return;
        }

        btn.disabled = true;
        btn.innerHTML = 'Processing...';
        msg.classList.add('hidden');

        try {
            const res = await fetch(`/invoices/{{ $invoice->id }}/pay`, {
                method: 'POST',
                body: new FormData(form),
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                signal: AbortSignal.timeout(30000) // 30 second timeout
            });
            
            const data = await res.json();

            msg.classList.remove('hidden');
            if (data.success) {
                msg.className = 'bg-green-100 text-green-700';
                msg.innerHTML = '✓ ' + data.message + '<br><small>Reloading in 3 seconds...</small>';
                setTimeout(() => location.reload(), 3000);
            } else {
                msg.className = 'bg-red-100 text-red-700';
                msg.innerHTML = '✗ ' + (data.message || 'Payment failed');
                btn.disabled = false;
                btn.innerHTML = 'Pay KSh{{ number_format($invoice->total_amount) }} Now';
            }
        } catch (error) {
            msg.classList.remove('hidden');
            msg.className = 'bg-red-100 text-red-700';
            msg.innerHTML = '✗ ' + (error.name === 'AbortError' ? 'Request timeout - please try again' : 'Network error: ' + error.message);
            btn.disabled = false;
            btn.innerHTML = 'Pay KSh{{ number_format($invoice->total_amount) }} Now';
            console.error('Payment error:', error);
        }
    });
</script>
@endsection