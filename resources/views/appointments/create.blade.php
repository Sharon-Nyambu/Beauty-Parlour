@extends('layouts.app')

@section('title', 'Book Appointment')

@section('content')
<div class="p-6 max-w-3xl mx-auto">
    <h1 class="text-2xl font-bold mb-6">Book New Appointment</h1>

    <!-- Info Alert -->
    <div class="mb-6 bg-blue-50 border-l-4 border-blue-600 p-4 rounded-r">
        <p class="text-blue-700 font-medium">ℹ️ An invoice will be automatically created when you book this appointment.</p>
    </div>

    <form action="{{ route('appointments.store') }}" method="POST" class="bg-white p-6 rounded-lg shadow">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Customer -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Customer</label>
                <select name="customer_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                    <option value="">Select Customer</option>
                    @foreach($customers as $cust)
                        <option value="{{ $cust->id }}">{{ optional($cust->user)->name }} ({{ $cust->phone }})</option>
                    @endforeach
                </select>
                @error('customer_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <!-- Staff -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Staff</label>
                <select name="staff_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                    <option value="">Select Staff</option>
                    @foreach($staff as $s)
                        <option value="{{ $s->id }}">{{ $s->user->name ?? 'N/A' }} ({{ $s->position ?? 'N/A' }})</option>
                    @endforeach
                </select>
                @error('staff_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <!-- Service -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Service</label>
                <select name="service_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                    <option value="">Select Service</option>
                    @foreach($services as $svc)
                        <option value="{{ $svc->id }}">{{ $svc->name }} (₹{{ $svc->price }} | {{ $svc->duration_minutes }} min)</option>
                    @endforeach
                </select>
                @error('service_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <!-- Date -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Date</label>
                <input type="date" name="appointment_date" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" min="{{ now()->format('Y-m-d') }}" required>
                @error('appointment_date') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <!-- Time -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Start Time</label>
                <input type="time" name="start_time" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                @error('start_time') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <!-- Notes -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700">Notes (Optional)</label>
                <textarea name="notes" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"></textarea>
            </div>
        </div>

        <div class="mt-6 flex gap-3">
            <button type="submit" class="bg-indigo-600 text-white px-5 py-2 rounded-lg hover:bg-indigo-700">Book Appointment</button>
            <a href="{{ route('appointments.index') }}" class="text-gray-600 hover:text-gray-800">Cancel</a>
        </div>
    </form>
</div>
@endsection