
@extends('layouts.admin')

@section('title', 'Appointment Details')

@section('content')
<div class="p-6 max-w-4xl mx-auto">
    <div class="bg-white rounded-3xl shadow-xl overflow-hidden">
        <div class="bg-gradient-to-r from-purple-600 to-indigo-700 text-white p-8">
            <h1 class="text-3xl font-bold">Appointment Details</h1>
            <p class="text-lg opacity-90 mt-2">{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('l, j F Y') }}</p>
        </div>

        <div class="p-8 space-y-8">
            <!-- Customer & Staff -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="bg-gray-50 rounded-2xl p-6">
                    <h3 class="font-semibold text-gray-700 mb-3">Customer</h3>
                    <p class="text-xl font-bold text-indigo-600">{{ optional($appointment->customer->user)->name ?? 'N/A' }}</p>
                    <p class="text-gray-600">{{ optional($appointment->customer->user)->email ?? 'N/A' }}</p>
                </div>
                <div class="bg-gray-50 rounded-2xl p-6">
                    <h3 class="font-semibold text-gray-700 mb-3">Staff</h3>
                    <p class="text-xl font-bold text-purple-600">{{ optional($appointment->staff->user)->name ?? 'N/A' }}</p>
                    <p class="text-gray-600">{{ $appointment->staff->position ?? 'N/A' }}</p>
                </div>
            </div>

            <!-- Service & Timing -->
            <div class="bg-gradient-to-r from-indigo-50 to-purple-50 rounded-2xl p-6">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
                    <div>
                        <p class="text-sm text-gray-600">Service</p>
                        <p class="font-bold text-lg">{{ $appointment->service->name ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Price</p>
                        <p class="font-bold text-lg text-green-600">KSh{{ number_format($appointment->service->price ?? 0) }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Time</p>
                        <p class="font-bold text-lg">{{ \Carbon\Carbon::parse($appointment->start_time)->format('g:i A') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Duration</p>
                        <p class="font-bold text-lg">{{ $appointment->service->duration ?? 'N/A' }} min</p>
                    </div>
                </div>
            </div>

            <!-- Status & Notes -->
            <div class="flex justify-between items-center">
                <div>
                    <span class="px-6 py-3 rounded-full text-white font-bold text-lg
                        {{ $appointment->status == 'completed' ? 'bg-green-500' :
                           ($appointment->status == 'cancelled' ? 'bg-red-500' : 'bg-yellow-500') }}">
                        {{ ucfirst($appointment->status) }}
                    </span>
                </div>
                @if($appointment->notes)
                    <div class="bg-gray-100 rounded-xl p-5 max-w-md">
                        <p class="text-sm font-medium text-gray-700">Notes:</p>
                        <p class="text-gray-600 mt-1">{{ $appointment->notes }}</p>
                    </div>
                @endif
            </div>

            <!-- Payment Information -->
            @if($appointment->invoice)
                <div class="bg-gradient-to-r from-green-50 to-blue-50 rounded-2xl p-6 mb-6">
                    <div class="flex justify-between items-start mb-4">
                        <h3 class="text-xl font-bold">Payment Information</h3>
                        <a href="{{ route('invoices.show', $appointment->invoice) }}" 
                           class="text-indigo-600 hover:underline text-sm font-medium">View Invoice</a>
                    </div>
                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <p class="text-sm text-gray-600">Payment Status</p>
                            <span class="px-3 py-1 rounded-full text-sm font-medium
                                {{ $appointment->invoice->status == 'paid' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                {{ ucfirst($appointment->invoice->status) }}
                            </span>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Total Amount</p>
                            <p class="text-2xl font-bold text-green-600">KSh{{ number_format($appointment->invoice->total_amount) }}</p>
                        </div>
                    </div>
                    @if($appointment->invoice->status == 'paid')
                        <div class="mt-4 p-4 bg-green-100 rounded-xl">
                            <p class="text-green-700 font-medium">Payment Complete</p>
                            <p class="text-green-600 text-sm">M-Pesa Receipt: {{ $appointment->invoice->mpesa_receipt }}</p>
                        </div>
                    @else
                        <!-- M-Pesa Payment Form -->
                        <div class="mt-6 bg-white rounded-xl p-6 shadow-sm">
                            <h4 class="text-lg font-bold mb-4">Pay with M-Pesa</h4>
                            <form id="mpesaForm">
                                @csrf
                                <input type="hidden" name="invoice_id" value="{{ $appointment->invoice->id }}">
                                <div class="mb-4">
                                    <input type="tel" name="phone" placeholder="254712345678" required
                                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-4 focus:ring-indigo-300">
                                </div>
                                <button type="submit" class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-3 rounded-xl text-lg font-bold hover:shadow-2xl transition">
                                    Pay KSh{{ number_format($appointment->invoice->total_amount) }} Now
                                </button>
                            </form>
                            <div id="payMsg" class="mt-4 hidden p-4 rounded-xl text-center font-medium"></div>
                        </div>
                    @endif
                </div>
            @else
                <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-2xl p-6 mb-6 border-2 border-blue-200 text-center">
                    <h3 class="text-xl font-bold text-gray-800 mb-4">Invoice Created Automatically</h3>
                    <p class="text-gray-600 mb-4">An invoice was created when you booked this appointment.</p>
                    <p class="text-sm text-gray-500">Check the Payment Information section above to view and pay the invoice.</p>
                </div>
            @endif

            <div class="flex gap-4">
                <a href="{{ route('appointments.edit', $appointment) }}" class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700">
                    Edit Appointment
                </a>
                <a href="{{ route('appointments.index') }}" class="bg-gray-200 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-300">
                    Back to Appointments
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@if($appointment->invoice)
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
            const res = await fetch(`/invoices/{{ $appointment->invoice->id }}/pay`, {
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
                btn.innerHTML = 'Pay KSh{{ number_format($appointment->invoice->total_amount) }} Now';
            }
        } catch (error) {
            msg.classList.remove('hidden');
            msg.className = 'bg-red-100 text-red-700';
            msg.innerHTML = '✗ ' + (error.name === 'AbortError' ? 'Request timeout - please try again' : 'Network error: ' + error.message);
            btn.disabled = false;
            btn.innerHTML = 'Pay KSh{{ number_format($appointment->invoice->total_amount) }} Now';
            console.error('Payment error:', error);
        }
    });
</script>
@endif
