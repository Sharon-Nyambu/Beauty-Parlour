@extends('layouts.app')

@section('title', ($staff->name ?? 'N/A') . ' - Staff Profile')

@section('content')
<div class="p-6 max-w-5xl mx-auto">
    <div class="bg-white rounded-3xl shadow-xl overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-indigo-600 to-purple-700 text-white p-10 relative">
            <div class="flex items-center gap-8">
                <div class="w-32 h-32 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center text-5xl font-bold border-4 border-white/40">
                    {{ $staff->name ? strtoupper(substr($staff->name, 0, 2)) : 'N/A' }}
                </div>
                <div>
                    <h1 class="text-4xl font-bold">{{ $staff->name ?? 'N/A' }}</h1>
                    <p class="text-2xl opacity-90 mt-2">{{ $staff->position }}</p>
                    <p class="text-sm mt-3 opacity-80">Member since {{ $staff->created_at->format('F Y') }}</p>
                </div>
            </div>
        </div>

        <!-- Body -->
        <div class="p-10">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <h3 class="text-lg font-semibold text-gray-700 mb-4">Contact Information</h3>
                    <div class="space-y-4">
                        <div class="flex items-center gap-4">
                            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            <span>{{ $staff->email ?? 'N/A' }}</span>
                        </div>
                        <div class="flex items-center gap-4">
                            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            <span>{{ $staff->phone ?? 'Not provided' }}</span>
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-lg font-semibold text-gray-700 mb-4">Performance</h3>
                    <div class="space-y-4">
                        <div>
                            <p class="text-sm text-gray-600">Total Appointments</p>
                            <p class="text-3xl font-bold text-indigo-600">{{ $staff->appointments->count() }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">This Month</p>
                            <p class="text-2xl font-bold text-green-600">{{ $staff->appointments()->whereMonth('appointment_date', now()->month)->count() }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-10 flex gap-4">
                <a href="{{ route('staff.edit', $staff) }}" class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition">
                    Edit Profile
                </a>
                <a href="{{ route('staff.index') }}" class="bg-gray-200 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-300 transition">
                    Back to Staff
                </a>
            </div>
        </div>
    </div>
</div>
@endsection