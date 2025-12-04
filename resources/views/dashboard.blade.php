<!-- Force recompile -->
{{-- resources/views/dashboard.blade.php --}}
@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="p-6 bg-gradient-to-br from-purple-50 via-pink-50 to-blue-50 min-h-screen">
    <div class="max-w-7xl mx-auto">

        <!-- Greeting + Date -->
        <div class="mb-10">
            <h1 class="text-4xl font-bold text-gray-800 mb-2">
                Welcome back, {{ auth()->user()->name }}!
            </h1>
            <p class="text-lg text-gray-600">
                {{ now()->format('l, j F Y') }} • Managing your beauty empire like a pro
            </p>
        </div>

        <!-- Stats Cards - 4 in a row on large screens -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
            <!-- Today's Revenue -->
            <div class="group relative bg-white/80 backdrop-blur-sm border border-white/20 rounded-2xl shadow-lg p-6 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Today's Revenue</p>
                        <p class="text-3xl font-bold text-green-600 mt-2">KSh{{ number_format($revenueToday, 0) }}</p>
                        <p class="text-xs text-green-500 mt-1">+12% from yesterday</p>
                    </div>
                    <div class="p-4 bg-green-100 rounded-full group-hover:scale-110 transition">
                        <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- This Month Revenue -->
            <div class="group relative bg-white/80 backdrop-blur-sm border border-white/20 rounded-2xl shadow-lg p-6 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">This Month</p>
                        <p class="text-3xl font-bold text-blue-600 mt-2">KSh{{ number_format($revenueThisMonth, 0) }}</p>
                        <p class="text-xs text-blue-500 mt-1">Target: KSh450,000</p>
                    </div>
                    <div class="p-4 bg-blue-100 rounded-full group-hover:scale-110 transition">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Today's Appointments -->
            <div class="group relative bg-white/80 backdrop-blur-sm border border-white/20 rounded-2xl shadow-lg p-6 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Appointments Today</p>
                        <p class="text-3xl font-bold text-purple-600 mt-2">{{ $totalAppointmentsToday }}</p>
                        <p class="text-xs text-purple-500 mt-1">{{ $totalAppointmentsToday > 10 ? 'Busy day!' : 'Room for more' }}</p>
                    </div>
                    <div class="p-4 bg-purple-100 rounded-full group-hover:scale-110 transition">
                        <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Total Customers -->
            <div class="group relative bg-white/80 backdrop-blur-sm border border-white/20 rounded-2xl shadow-lg p-6 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Total Customers</p>
                        <p class="text-3xl font-bold text-indigo-600 mt-2">{{ $totalCustomers }}</p>
                        <p class="text-xs text-indigo-500 mt-1">Loyal & Growing</p>
                    </div>
                    <div class="p-4 bg-indigo-100 rounded-full group-hover:scale-110 transition">
                        <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Second Row: Top Services + Quick Actions -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-10">
            <!-- Top Services -->
            <div class="lg:col-span-2 bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-5 flex items-center gap-2">
                    <span class="text-yellow-500">Star</span> Top Services This Month
                </h3>
                @if($topServices->count() > 0)
                    <div class="space-y-4">
                        @foreach($topServices->take(5) as $service)
                            <div class="flex items-center justify-between group">
                                <div class="flex-1">
                                    <div class="flex items-center justify-between">
                                        <p class="font-medium text-gray-700">{{ $service->name }}</p>
                                        <span class="text-sm text-gray-500">{{ $service->total }} bookings</span>
                                    </div>
                                    <div class="mt-2 w-full bg-gray-200 rounded-full h-2">
                                        <div class="bg-gradient-to-r from-purple-500 to-pink-500 h-2 rounded-full transition-all duration-500"
                                             style="width: {{ $service->total / $topServices->max('total') * 100 }}%"></div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-center py-8">No bookings yet this month</p>
                @endif
            </div>

            <!-- Quick Actions -->
            <div class="bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl shadow-xl p-6 text-white">
                <h3 class="text-xl font-bold mb-6">Quick Actions</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <a href="{{ route('appointments.create') }}"
                       class="block bg-white/20 hover:bg-white/30 backdrop-blur-sm rounded-xl px-5 py-4 text-center font-medium transition">
                        Book Appointment
                    </a>
                    <a href="{{ route('customers.create') }}"
                       class="block bg-white/20 hover:bg-white/30 backdrop-blur-sm rounded-xl px-5 py-4 text-center font-medium transition">
                        Add Customer
                    </a>
                    <a href="{{ route('services.index') }}"
                       class="block bg-white/20 hover:bg-white/30 backdrop-blur-sm rounded-xl px-5 py-4 text-center font-medium transition">
                        Manage Services
                    </a>
                    <a href="{{ route('staff.index') }}"
                       class="block bg-white/20 hover:bg-white/30 backdrop-blur-sm rounded-xl px-5 py-4 text-center font-medium transition">
                        Manage Staff
                    </a>
                    <a href="{{ route('categories.index') }}"
                       class="block bg-white/20 hover:bg-white/30 backdrop-blur-sm rounded-xl px-5 py-4 text-center font-medium transition">
                        Manage Categories
                    </a>
                </div>
            </div>
        </div>

        <!-- Footer Note -->
        <div class="text-center text-gray-500 text-sm">
            <p>BeautyPro • {{ now()->format('Y') }} • Keep shining!</p>
        </div>
    </div>
</div>
@endsection