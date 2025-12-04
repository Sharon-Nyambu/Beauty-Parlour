@extends('layouts.app')

@section('title', 'Appointments')

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Appointments</h1>
        <div class="flex items-center space-x-4">
            <a href="{{ route('appointments.index', ['filter' => 'upcoming']) }}" 
               class="px-4 py-2 text-sm font-medium rounded-md {{ $filter === 'upcoming' ? 'bg-indigo-600 text-white' : 'text-gray-600 bg-gray-100 hover:bg-gray-200' }}">
                Upcoming
            </a>
            <a href="{{ route('appointments.index', ['filter' => 'past']) }}" 
               class="px-4 py-2 text-sm font-medium rounded-md {{ $filter === 'past' ? 'bg-indigo-600 text-white' : 'text-gray-600 bg-gray-100 hover:bg-gray-200' }}">
                Past
            </a>
        </div>
        <a href="{{ route('appointments.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
            Book New
        </a>
        <form action="{{ route('appointments.print') }}" method="GET" target="_blank" class="flex items-center space-x-2">
            <input type="date" name="date" value="{{ today()->toDateString() }}" class="px-4 py-2 border rounded-md text-gray-700">
            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition shadow flex items-center gap-2">
                Print Schedule
            </button>
        </form>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">{{ session('success') }}</div>
    @endif

    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Service</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Staff</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date & Time</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Payment</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Action</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($appointments as $appt)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $appt->customer->user->name ?? 'N/A' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $appt->service->name ?? 'N/A' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $appt->staff->user->name ?? 'N/A' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        {{ \Carbon\Carbon::parse($appt->appointment_date)->format('d M Y') }}<br>
                        <span class="text-sm text-gray-500">{{ $appt->start_time }} - {{ $appt->end_time }}</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                            @if($appt->status === 'completed') bg-green-100 text-green-800
                            @elseif($appt->status === 'cancelled') bg-red-100 text-red-800
                            @elseif($appt->status === 'pending') bg-yellow-100 text-yellow-800
                            @else bg-blue-100 text-blue-800 @endif">
                            {{ ucfirst($appt->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($appt->invoice)
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                {{ $appt->invoice->status == 'paid' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                {{ ucfirst($appt->invoice->status) }}
                            </span>
                        @else
                            <span class="text-gray-400 text-xs">No Invoice</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <a href="{{ route('appointments.show', $appt) }}" class="text-indigo-600 hover:text-indigo-900">View</a>
                        <a href="{{ route('appointments.edit', $appt) }}" class="text-blue-600 hover:text-blue-900 ml-4">Edit</a>
                        <form action="{{ route('appointments.destroy', $appt) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="text-red-600 hover:text-red-900 ml-4"
                                    onclick="return confirm('Are you sure you want to delete this appointment?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="p-4">{{ $appointments->links() }}</div>
    </div>
</div>

@endsection
