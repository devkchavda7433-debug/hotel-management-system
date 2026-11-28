<header x-data="{ open: false }" class="bg-slate-900 text-white border-b border-slate-800 sticky top-0 z-40">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            <div class="flex items-center space-x-3">
                <!-- Logo -->
                <div class="shrink-0">
                    <a href="{{ route('dashboard') }}" class="flex items-center space-x-2">
                        <div class="w-10 h-10 rounded-xl bg-amber-600 flex items-center justify-center text-white font-bold text-xl shadow-lg">
                            🏨
                        </div>
                        <div>
                            <span class="text-xl font-extrabold text-white tracking-tight font-serif block leading-none">HMS Hotel</span>
                            <span class="text-[10px] tracking-widest text-amber-400 uppercase font-semibold">Hotel Management System</span>
                        </div>
                    </a>
                </div>

                <!-- Navigation Links -->
                <nav class="hidden md:flex items-center space-x-8 text-sm font-medium text-slate-300">
                    @if(Auth::user()->isStaffOrAdmin())
                        <x-nav-link :href="route('hotel.dashboard')" :active="request()->routeIs('hotel.dashboard')" class="text-white">
                            {{ __('Dashboard') }}
                        </x-nav-link>
                        <x-nav-link :href="route('hotel.rooms.index')" :active="request()->routeIs('hotel.rooms.*')" class="text-white">
                            {{ __('Rooms') }}
                        </x-nav-link>
                        <x-nav-link :href="route('hotel.reservations.index')" :active="request()->routeIs('hotel.reservations.*')" class="text-white">
                            {{ __('Reservations') }}
                        </x-nav-link>
                        <x-nav-link :href="route('hotel.guests.index')" :active="request()->routeIs('hotel.guests.*')" class="text-white">
                            {{ __('Guests') }}
                        </x-nav-link>
                        <x-nav-link :href="route('hotel.room-types.index')" :active="request()->routeIs('hotel.room-types.*')" class="text-white">
                            {{ __('Room Types') }}
                        </x-nav-link>
                        <x-nav-link :href="route('hotel.reports.occupancy')" :active="request()->routeIs('hotel.reports.occupancy')" class="text-white">
                            {{ __('Occupancy') }}
                        </x-nav-link>
                        @if(Auth::user()->isAdmin())
                            <x-nav-link :href="route('hotel.reports.revenue')" :active="request()->routeIs('hotel.reports.revenue')" class="text-white">
                                {{ __('Revenue') }}
                            </x-nav-link>
                        @endif
                    @else
                        {{-- Guest / Customer Navigation --}}
                        <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-white">
                            {{ __('My Bookings') }}
                        </x-nav-link>
                        <x-nav-link :href="route('home')" class="text-white">
                            {{ __('Hotel Website') }}
                        </x-nav-link>
                    @endif
                </nav>
            </div>

            <!-- Action Button + Settings Dropdown -->
            <div class="flex items-center space-x-3">
                @auth
                    <a href="{{ route('hotel.dashboard') }}" class="bg-slate-900 text-amber-400 border border-amber-500/30 px-5 py-2.5 rounded-lg text-sm font-semibold hover:bg-amber-600 hover:text-white shadow transition">
                        Dashboard
                    </a>
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-slate-300 bg-white/10 hover:bg-white/20 focus:outline-none transition ease-in-out duration-150">
                                <div class="hidden sm:block">{{ Auth::user()->name }}</div>

                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">
                                {{ __('Profile') }}
                            </x-dropdown-link>

                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault();
                                                    this.closest('form').submit();">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <a href="{{ route('login') }}" class="bg-amber-600 text-white px-5 py-2.5 rounded-lg text-sm font-semibold hover:bg-amber-700 shadow-md transition">
                        Staff & Admin Login
                    </a>
                @endauth
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-white hover:bg-white/10 focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-slate-800 border-t border-slate-700 py-4">
        <div class="px-4 space-y-2">
            @if(Auth::user()->isStaffOrAdmin())
                <x-responsive-nav-link :href="route('hotel.dashboard')" :active="request()->routeIs('hotel.dashboard')" class="bg-amber-600/20 text-amber-300">
                    {{ __('Dashboard') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('hotel.rooms.index')" :active="request()->routeIs('hotel.rooms.*')" class="text-slate-300">
                    {{ __('Rooms') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('hotel.reservations.index')" :active="request()->routeIs('hotel.reservations.*')" class="text-slate-300">
                    {{ __('Reservations') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('hotel.guests.index')" :active="request()->routeIs('hotel.guests.*')" class="text-slate-300">
                    {{ __('Guests') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('hotel.room-types.index')" :active="request()->routeIs('hotel.room-types.*')" class="text-slate-300">
                    {{ __('Room Types') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('hotel.reports.occupancy')" :active="request()->routeIs('hotel.reports.occupancy')" class="text-slate-300">
                    {{ __('Occupancy') }}
                </x-responsive-nav-link>
                @if(Auth::user()->isAdmin())
                    <x-responsive-nav-link :href="route('hotel.reports.revenue')" :active="request()->routeIs('hotel.reports.revenue')" class="text-slate-300">
                        {{ __('Revenue') }}
                    </x-responsive-nav-link>
                @endif
            @else
                <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="bg-amber-600/20 text-amber-300">
                    {{ __('My Bookings') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('home')" class="text-slate-300">
                    {{ __('Hotel Website') }}
                </x-responsive-nav-link>
            @endif
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-slate-700 px-4">
            @auth
                <div class="px-4 mb-3">
                    <div class="font-medium text-base text-white">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-slate-400">{{ Auth::user()->email }}</div>
                </div>

                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link :href="route('profile.edit')" class="text-slate-300">
                        {{ __('Profile') }}
                    </x-responsive-nav-link>

                    <!-- Authentication -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <x-responsive-nav-link :href="route('logout')"
                                onclick="event.preventDefault();
                                            this.closest('form').submit();">
                            {{ __('Log Out') }}
                        </x-responsive-nav-link>
                    </form>
                </div>
            @endauth
        </div>
    </div>
</header>
