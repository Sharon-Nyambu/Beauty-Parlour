@auth
    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="py-2">
        {{ __('Dashboard') }}
    </x-nav-link>

    <h3 class="px-4 mt-4 mb-2 text-xs text-gray-500 uppercase tracking-wider">
        Management
    </h3>

    <div class="flex flex-col space-y-2">
        <x-nav-link :href="route('customers.index')" :active="request()->routeIs('customers.*')">
            Customers
        </x-nav-link>
        <x-nav-link :href="route('staff.index')" :active="request()->routeIs('staff.*')">
            Staff
        </x-nav-link>
        <x-nav-link :href="route('services.index')" :active="request()->routeIs('services.index') || request()->routeIs('services.show')">
            Services
        </x-nav-link>
        <x-nav-link :href="route('categories.index')" :active="request()->routeIs('categories.*')">
            Categories
        </x-nav-link>
         <x-nav-link :href="route('invoices.index')" :active="request()->routeIs('invoices.*')">
            Invoices
        </x-nav-link>
        @php
            $appointments_index_url = '#';
            try {
                $appointments_index_url = route('appointments.index');
            } catch (\Exception $e) {
                // The route is not defined, so we'll just use the fallback href.
            }
        @endphp
        <x-nav-link :href="$appointments_index_url" :active="request()->routeIs('appointments.*')">
            Appointments
        </x-nav-link>
    </div>
@endauth