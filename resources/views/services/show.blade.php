@extends('layouts.app')

@section('title', $service->name)

@section('content')
<div class="p-6 max-w-4xl mx-auto">
    <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">
        <div class="h-64 bg-gradient-to-br from-purple-500 via-pink-500 to-red-500"></div>
        
        <div class="relative -mt-32 px-10 pb-10">
            <div class="bg-white rounded-3xl shadow-xl p-10">
                <div class="flex justify-between items-start mb-8">
                    <div>
                        <h1 class="text-4xl font-bold text-gray-800">{{ $service->name }}</h1>
                        <p class="text-xl text-indigo-600 mt-2">{{ optional($service->category)->name }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-5xl font-bold text-green-600">KSh{{ number_format($service->price) }}</p>
                        <p class="text-gray-600">{{ $service->duration_minutes }} minutes</p>
                    </div>
                </div>

                @if($service->description)
                    <div class="bg-gray-50 rounded-2xl p-6">
                        <h3 class="font-bold text-lg mb-3">Description</h3>
                        <p class="text-gray-700 leading-relaxed">{{ $service->description }}</p>
                    </div>
                @endif

                <div class="mt-10 flex gap-4">
                    <a href="{{ route('services.edit', $service) }}" class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700">
                        Edit Service
                    </a>
                    <a href="{{ route('services.index') }}" class="bg-gray-200 px-6 py-3 rounded-lg hover:bg-gray-300">
                        Back to Services
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection