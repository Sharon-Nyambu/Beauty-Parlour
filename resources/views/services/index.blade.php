@extends('layouts.app')

@section('title', 'Services')

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            @if(request()->has('category_id'))
                Services in {{ optional(App\Models\ServiceCategory::find(request('category_id')))->name ?? 'Unknown Category' }}
            @else
                All Services
            @endif
        </h1>
        <a href="{{ route('services.create') }}"
           class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
            Add New Service
        </a>
    </div>
    
    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif
    
    <div class="flex">
        <!-- Categories Sidebar -->
        <div class="w-1/4 pr-6">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">Categories</h2>
            <ul class="space-y-2">
                <li>
                    <a href="{{ route('services.index') }}" class="block px-4 py-2 rounded-lg {{ !request()->has('category_id') ? 'bg-indigo-100 text-indigo-700' : 'text-gray-700 hover:bg-gray-100' }}">
                        All Categories
                    </a>
                </li>
                @foreach($categories as $category)
                    <li>
                        <a href="{{ route('services.index', ['category_id' => $category->id]) }}"
                           class="block px-4 py-2 rounded-lg {{ request('category_id') == $category->id ? 'bg-indigo-100 text-indigo-700' : 'text-gray-700 hover:bg-gray-100' }}">
                            {{ $category->name }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    
        <!-- Services List (Table Layout) -->
        <div class="w-3/4 bg-white shadow overflow-hidden rounded-lg">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Service</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Category</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Price</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Duration</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($services as $service)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <a href="{{ route('services.show', $service) }}"
                               class="text-indigo-600 hover:text-indigo-900 font-medium">
                                {{ $service->name }}
                            </a>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ optional($service->category)->name ?? 'N/A' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-green-600">
                            KSh{{ number_format($service->price, 2) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $service->duration_minutes }} min
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                            <a href="{{ route('services.edit', $service) }}"
                               class="text-blue-600 hover:text-blue-900">Edit</a>
                                <a href="{{route('services.show' , $service)}}"
                                 Class="text-green-600 hover:text-green-900">View</a>
    
                            <form action="{{ route('services.destroy', $service) }}" method="POST" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit"
                                        class="text-red-600 hover:text-red-900"
                                        onclick="return confirm('Delete this service?')">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                            No services found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
    
            <div class="p-4">
                {{ $services->links() }}
            </div>
        </div>
    </div>
</div>
@endsection