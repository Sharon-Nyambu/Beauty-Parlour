<div class="w-64 bg-gray-800 shadow-lg flex flex-col">
    <div class="p-6 text-white text-2xl font-semibold border-b border-gray-700">
        Beauty Parlour
    </div>
    <nav class="flex-1 px-4 py-6 space-y-2">
        @include('layouts.sidebar-links')
    </nav>
    <!-- Logout -->
    <div class="p-4 border-t border-indigo-700">
        <form method="POST" action="{{ route('logout') }}" class="w-full">
            @csrf
            <button type="submit"
                    class="flex items-center gap-3 w-full px-4 py-3 text-left text-white hover:bg-indigo-700 rounded-lg transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                </svg>
                <span class="font-medium">Logout</span>
            </button>
        </form>
    </div>
</div>