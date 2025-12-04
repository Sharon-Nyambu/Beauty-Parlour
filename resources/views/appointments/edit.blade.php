@extends('layouts.app')

@section('title', 'Edit Appointment')

@section('content')
<div class="p-6 max-w-3xl mx-auto">
    <h1 class="text-2xl font-bold mb-6">Edit Appointment</h1>

    <form action="{{ route('appointments.update', $appointment) }}" method="POST" class="bg-white p-6 rounded-lg shadow">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700">Customer</label>
                <select name="customer_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                    @foreach($customers as $cust)
                        <option value="{{ $cust->id }}" {{ $appointment->customer_id == $cust->id ? 'selected' : '' }}>
                            {{ optional($cust->user)->name }} ({{ $cust->phone }})
                        </option>
                    @endforeach
                </select>
                @error('customer_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Staff</label>
                <select name="staff_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                    @foreach($staff as $s)
                        <option value="{{ $s->id }}" {{ $appointment->staff_id == $s->id ? 'selected' : '' }}>
                            {{ optional($s->user)->name }} ({{ $s->position ?? 'N/A' }})
                        </option>
                    @endforeach
                </select>
                @error('staff_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Service</label>
                <select name="service_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                    @foreach($services as $svc)
                        <option value="{{ $svc->id }}" {{ $appointment->service_id == $svc->id ? 'selected' : '' }}>
                            {{ $svc->name }} (KSh{{ $svc->price }} | {{ $svc->duration_minutes }} min)
                        </option>
                    @endforeach
                </select>
                @error('service_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Date</label>
                <input type="date" name="appointment_date" value="{{ $appointment->appointment_date }}"
                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                @error('appointment_date') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Start Time</label>
                <input type="time" name="start_time" value="{{ substr($appointment->start_time, 0, 5) }}"
                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                @error('start_time') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Status</label>
                <select name="status" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                    @foreach(['pending', 'confirmed', 'completed', 'cancelled'] as $status)
                        <option value="{{ $status }}" {{ $appointment->status == $status ? 'selected' : '' }}>
                            {{ ucfirst($status) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700">Notes (Optional)</label>
                <textarea name="notes" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">{{ $appointment->notes }}</textarea>
            </div>
        </div>

        <div class="mt-6 flex gap-3">
            <button type="submit" class="bg-indigo-600 text-white px-5 py-2 rounded-lg hover:bg-indigo-700">
                Update Appointment
            </button>
            <a href="{{ route('appointments.show', $appointment) }}" class="text-gray-600 hover:text-gray-800">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection