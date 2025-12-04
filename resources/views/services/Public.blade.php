@extends('layouts.app')

@section('title', 'Our Services')

@section('content')
<div class="bg-gray-50">
    <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h2 class="text-base font-semibold text-indigo-600 tracking-wide uppercase">Our Offerings</h2>
            <p class="mt-2 text-3xl font-extrabold text-gray-900 tracking-tight sm:text-4xl">
                Services We Provide
            </p>
            <p class="mt-4 max-w-2xl mx-auto text-xl text-gray-500">
                Explore our wide range of professional beauty and wellness services, tailored to make you look and feel your best.
            </p>
        </div>

        <div class="mt-10 space-y-12">
            @forelse($categories as $category)
                <section id="category-{{ $category->slug }}">
                    <div class="flex items-center mb-6">
                        @if($category->icon)
                            <span class="mr-4 text-indigo-500">{!! $category->icon !!}</span>
                        @endif
                        <h2 class="text-2xl font-bold text-gray-900">{{ $category->name }}</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                        @forelse($category->services as $service)
                            <div class="bg-white rounded-lg shadow-lg overflow-hidden transform hover:scale-105 transition-transform duration-300">
                                <div class="p-6">
                                    <h3 class="text-lg font-semibold text-gray-800">{{ $service->name }}</h3>
                                    @if($service->description)
                                    <p class="mt-2 text-sm text-gray-600 h-16">{{ Str::limit($service->description, 100) }}</p>
                                    @endif
                                    <div class="mt-4 flex justify-between items-center">
                                        <p class="text-lg font-bold text-indigo-600">KSh{{ number_format($service->price, 2) }}</p>
                                        <p class="text-sm text-gray-500">{{ $service->duration_minutes }} min</p>
                                    </div>
                                </div>
                                <div class="px-6 pb-4">
                                     <a href="{{ route('appointments.create', ['service_id' => $service->id]) }}" class="block w-full text-center bg-indigo-500 text-white py-2 rounded-md hover:bg-indigo-600 transition-colors">
                                        Book Now
                                    </a>
                                </div>
                            </div>
                        @empty
                            <p class="text-gray-500 md:col-span-2 lg:col-span-3">No services available in this category at the moment.</p>
                        @endforelse
                    </div>
                </section>
            @empty
                <div class="text-center py-16">
                    <h3 class="text-xl font-semibold text-gray-700">No Services Available</h3>
                    <p class="text-gray-500 mt-2">Please check back later for our list of services.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
