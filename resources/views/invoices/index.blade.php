@extends('layouts.app')

@section('title', 'Invoices')

@section('content')
<div class="p-6">
    <h1 class="text-3xl font-bold mb-8">All Invoices</h1>

    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        <table class="w-full">
            <thead class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white">
                <tr>
                    <th class="px-6 py-4 text-left">Invoice #</th>
                    <th class="px-6 py-4 text-left">Customer</th>
                    <th class="px-6 py-4 text-left">Service</th>
                    <th class="px-6 py-4 text-left">Amount</th>
                    <th class="px-6 py-4 text-left">Status</th>
                    <th class="px-6 py-4 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($invoices as $invoice)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">#{{ $invoice->id }}</td>
                    <td class="px-6 py-4">{{ $invoice->appointment->customer->user->name }}</td>
                    <td class="px-6 py-4">{{ $invoice->appointment->service->name }}</td>
                    <td class="px-6 py-4 font-bold text-green-600">KSh{{ number_format($invoice->total_amount) }}</td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 rounded-full text-sm font-medium
                            {{ $invoice->status == 'paid' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                            {{ ucfirst($invoice->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center space-x-2">
                        <a href="{{ route('invoices.show', $invoice) }}" class="text-indigo-600 hover:underline">View</a>
                        <a href="{{ route('invoices.print', $invoice) }}" target="_blank" class="text-green-600 hover:underline">Print</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="p-4">{{ $invoices->links() }}</div>
    </div>
</div>
@endsection