@extends('layouts.app')

@section('title', 'Create Invoice')

@section('content')
<div class="p-6 max-w-4xl mx-auto">
    <div class="bg-white rounded-3xl shadow-xl overflow-hidden">
        <div class="bg-gradient-to-r from-indigo-600 to-purple-700 text-white p-8">
            <h1 class="text-4xl font-bold">Create Invoice</h1>
            <p class="text-lg opacity-90 mt-2">Generate an invoice for appointment</p>
        </div>

        <div class="p-8">
            <!-- Appointment Details -->
            <div class="mb-8">
                <h2 class="text-2xl font-bold mb-6">Appointment Details</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="bg-gradient-to-br from-indigo-50 to-purple-50 rounded-2xl p-6">
                        <h3 class="font-semibold text-gray-700 mb-4">Customer Information</h3>
                        <div class="space-y-3">
                            <div>
                                <p class="text-sm text-gray-600">Name</p>
                                <p class="text-lg font-bold text-indigo-600">{{ $appointment->customer->user->name }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Email</p>
                                <p class="text-gray-700">{{ $appointment->customer->user->email }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Phone</p>
                                <p class="text-gray-700">{{ $appointment->customer->user->phone ?? 'Not provided' }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gradient-to-br from-green-50 to-teal-50 rounded-2xl p-6">
                        <h3 class="font-semibold text-gray-700 mb-4">Service Information</h3>
                        <div class="space-y-3">
                            <div>
                                <p class="text-sm text-gray-600">Service Name</p>
                                <p class="text-lg font-bold text-green-600">{{ $appointment->service->name }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Category</p>
                                <p class="text-gray-700">{{ $appointment->service->category->name ?? 'N/A' }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Duration</p>
                                <p class="text-gray-700">{{ $appointment->service->duration }} minutes</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Appointment Timing -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-blue-50 rounded-2xl p-6 border-l-4 border-blue-600">
                    <p class="text-sm text-gray-600">Appointment Date</p>
                    <p class="text-xl font-bold text-blue-600">{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('d M Y') }}</p>
                </div>
                <div class="bg-purple-50 rounded-2xl p-6 border-l-4 border-purple-600">
                    <p class="text-sm text-gray-600">Time</p>
                    <p class="text-xl font-bold text-purple-600">{{ \Carbon\Carbon::parse($appointment->start_time)->format('g:i A') }}</p>
                </div>
                <div class="bg-orange-50 rounded-2xl p-6 border-l-4 border-orange-600">
                    <p class="text-sm text-gray-600">Staff</p>
                    <p class="text-xl font-bold text-orange-600">{{ $appointment->staff->user->name ?? 'N/A' }}</p>
                </div>
            </div>

            <!-- Invoice Summary -->
            <div class="bg-gradient-to-r from-green-100 to-green-50 rounded-2xl p-8 mb-8 border-2 border-green-300">
                <h2 class="text-2xl font-bold mb-6">Invoice Summary</h2>
                <div class="space-y-4">
                    <div class="flex justify-between items-center pb-4 border-b-2 border-green-200">
                        <span class="text-gray-700">Service Price:</span>
                        <span class="text-2xl font-bold text-green-600">KSh{{ number_format($appointment->service->price) }}</span>
                    </div>
                    <div class="flex justify-between items-center pt-4">
                        <span class="text-lg font-semibold text-gray-800">Total Amount:</span>
                        <span class="text-4xl font-bold text-green-700">KSh{{ number_format($appointment->service->price) }}</span>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex gap-4 justify-between">
                <a href="{{ route('appointments.show', $appointment) }}" 
                   class="bg-gray-200 text-gray-700 px-8 py-4 rounded-xl hover:bg-gray-300 transition font-medium">
                    Cancel
                </a>
                <form method="POST" action="{{ route('invoices.store') }}" class="flex gap-4">
                    @csrf
                    <input type="hidden" name="appointment_id" value="{{ $appointment->id }}">
                    <button type="submit" 
                            class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-12 py-4 rounded-xl hover:shadow-2xl transition font-bold text-lg">
                        Create Invoice
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
