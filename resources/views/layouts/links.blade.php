@auth
    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
        {{ __('Dashboard') }}
    </x-nav-link>


        <x-nav-link :href="route('customers.index')" :active="request()->routeIs('customers.*')">
            Customers
        </x-nav-link>
        <x-nav-link :href="route('staff.index')" :active="request()->routeIs('staff.*')">
            Staff
        </x-nav-link>
        <x-nav-link :href="route('services.index')" :active="request()->routeIs('services.*')">
            Services
        </x-nav-link>
        <x-nav-link :href="route('categories.index')" :active="request()->routeIs('categories.*')">
            Categories
        </x-nav-link>
        <x-nav-link :href="route('appointments.index')" :active="request()->routeIs('appointments.*')">
        Appointments
    </x-nav-link>
@endauth