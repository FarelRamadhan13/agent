<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-12 w-auto text-gray-800" />
                    </a>
                </div>
                <!-- Navigation Links -->
                <div class="hidden space-x-4 sm:-my-px sm:ms-10 sm:flex text-center">
                    
                    <x-nav-link :href="route('home')" :active="request()->routeIs('home')">
                        {{ __('Home') }}
                    </x-nav-link>

                    <div class="flex items-center">
                                <x-dropdown width="32">
                                    <x-slot name="trigger">
                                        <button class="inline-flex items-center px-3 py-2 text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                                            <div>Ticket</div>
                                            <div class="ms-1">
                                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                                </svg>
                                            </div>
                                        </button>
                                    </x-slot>
                                    <x-slot name="content">

                                        <x-dropdown-link :href="route('bus-bookings.booking')">
                                            {{ __('Bus') }}
                                        </x-dropdown-link>
                                        
                                        <x-dropdown-link :href="route('train-bookings.booking')">
                                            {{ __('Train') }}
                                        </x-dropdown-link>

                                    </x-slot>
                                </x-dropdown>
                            </div> 

                    <div class="flex items-center">
                        <x-dropdown width="32">
                            <x-slot name="trigger">
                                <button class="inline-flex items-center px-3 py-2 text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                                    <div>Topup</div>
                                    <div class="ms-1">
                                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                </button>
                            </x-slot>
                            <x-slot name="content">

                                <x-dropdown-link :href="route('mobile-topups.order')">
                                    {{ __('Mobile Credit') }}
                                </x-dropdown-link>
                                
                                <x-dropdown-link :href="route('data-topups.order')">
                                    {{ __('Mobile Data') }}
                                </x-dropdown-link>

                                <x-dropdown-link :href="route('electricity-topups.order')">
                                    {{ __('Electricity Topup') }}
                                </x-dropdown-link>

                            </x-slot>
                        </x-dropdown>
                    </div>

                    @auth

                        <div class="flex items-center">
                            <x-dropdown width="32">
                                <x-slot name="trigger">
                                    <button class="inline-flex items-center px-3 py-2 text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                                        <div>Histories</div>
                                        <div class="ms-1">
                                            <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                            </svg>
                                        </div>
                                    </button>
                                </x-slot>
                                <x-slot name="content">

                                    <x-dropdown-link :href="route('histories.bus')">
                                        {{ __('Bus') }}
                                    </x-dropdown-link>

                                    <x-dropdown-link :href="route('histories.mobile-credit')">
                                        {{ __('Mobile Topup') }}
                                    </x-dropdown-link>

                                    <x-dropdown-link :href="route('histories.mobile-data')">
                                        {{ __('Data Topup') }}
                                    </x-dropdown-link>

                                    <x-dropdown-link :href="route('histories.electricity-token')">
                                        {{ __('Electricity Token') }}
                                    </x-dropdown-link>

                                    <x-dropdown-link :href="route('histories.train')">
                                        {{ __('Train') }}
                                    </x-dropdown-link>

                                </x-slot>
                            </x-dropdown>
                        </div>
                    
                        @if(@auth()->user()->isAdmin())
                            <div class="flex items-center">
                                <x-dropdown width="32">
                                    <x-slot name="trigger">
                                        <button class="inline-flex items-center px-3 py-2 text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                                            <div>Bus</div>
                                            <div class="ms-1">
                                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                                </svg>
                                            </div>
                                        </button>
                                    </x-slot>
                                    <x-slot name="content">

                                        <x-dropdown-link :href="route('bus.index')">
                                            {{ __('List') }}
                                        </x-dropdown-link>

                                        <x-dropdown-link :href="route('bus-routes.index')">
                                            {{ __('Routes') }}
                                        </x-dropdown-link>

                                        <x-dropdown-link :href="route('bus-schedules.index')">
                                            {{ __('Schedules') }}
                                        </x-dropdown-link>

                                        <x-dropdown-link :href="route('bus-bookings.index')">
                                            {{ __('Booking') }}
                                        </x-dropdown-link>

                                    </x-slot>
                                </x-dropdown>
                            </div>  

                            <div class="flex items-center">
                                <x-dropdown width="32">
                                    <x-slot name="trigger">
                                        <button class="inline-flex items-center px-3 py-2 text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                                            <div>Mobile Topup</div>
                                            <div class="ms-1">
                                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                                </svg>
                                            </div>
                                        </button>
                                    </x-slot>
                                    <x-slot name="content">

                                        <x-dropdown-link :href="route('providers.index')">
                                            {{ __('Providers') }}
                                        </x-dropdown-link>

                                        <x-dropdown-link :href="route('nominals.index')">
                                            {{ __('Nominals') }}
                                        </x-dropdown-link>

                                        <x-dropdown-link :href="route('mobile-topups.index')">
                                            {{ __('Topup') }}
                                        </x-dropdown-link>

                                    </x-slot>
                                </x-dropdown>
                            </div> 

                            <div class="flex items-center">
                                <x-dropdown width="32">
                                    <x-slot name="trigger">
                                        <button class="inline-flex items-center px-3 py-2 text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                                            <div>Data Topup</div>
                                            <div class="ms-1">
                                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                                </svg>
                                            </div>
                                        </button>
                                    </x-slot>
                                    <x-slot name="content">

                                        <x-dropdown-link :href="route('data-packages.index')">
                                            {{ __('Data Packages') }}
                                        </x-dropdown-link>

                                        <x-dropdown-link :href="route('data-topups.index')">
                                            {{ __('Topup') }}
                                        </x-dropdown-link>

                                    </x-slot>
                                </x-dropdown>
                            </div>

                            <div class="flex items-center">
                                <x-dropdown width="32">
                                    <x-slot name="trigger">
                                        <button class="inline-flex items-center px-3 py-2 text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                                            <div>Electricity Token</div>
                                            <div class="ms-1">
                                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                                </svg>
                                            </div>
                                        </button>
                                    </x-slot>
                                    <x-slot name="content">

                                        <x-dropdown-link :href="route('pln-nominals.index')">
                                            {{ __('PLN Nominal') }}
                                        </x-dropdown-link>

                                        <x-dropdown-link :href="route('electricity-topups.index')">
                                            {{ __('Electricity Topups') }}
                                        </x-dropdown-link>

                                    </x-slot>
                                </x-dropdown>
                            </div>

                            <div class="flex items-center">
                                <x-dropdown width="32">
                                    <x-slot name="trigger">
                                        <button class="inline-flex items-center px-3 py-2 text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                                            <div>Train</div>
                                            <div class="ms-1">
                                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                                </svg>
                                            </div>
                                        </button>
                                    </x-slot>
                                    <x-slot name="content">

                                        <x-dropdown-link :href="route('train.index')">
                                            {{ __('Lists') }}
                                        </x-dropdown-link>

                                        <x-dropdown-link :href="route('stations.index')">
                                            {{ __('Stations') }}
                                        </x-dropdown-link>

                                        <x-dropdown-link :href="route('train-schedules.index')">
                                            {{ __('Schedules') }}
                                        </x-dropdown-link>

                                    </x-slot>
                                </x-dropdown>
                            </div>

                            <x-nav-link :href="route('vouchers.index')" :active="request()->routeIs('vouchers.*')">
                                {{ __('Vouchers') }}
                            </x-nav-link>

                            <div class="flex items-center">
                                <x-dropdown width="32">
                                    <x-slot name="trigger">
                                        <button class="inline-flex items-center px-3 py-2 text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                                            <div>Reports</div>
                                            <div class="ms-1">
                                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                                </svg>
                                            </div>
                                        </button>
                                    </x-slot>
                                    <x-slot name="content">

                                        <x-dropdown-link :href="route('reports.bus')">
                                            {{ __('Bus') }}
                                        </x-dropdown-link>

                                        <x-dropdown-link :href="route('reports.mobile-credit')">
                                            {{ __('Mobile Topup') }}
                                        </x-dropdown-link>

                                        <x-dropdown-link :href="route('reports.mobile-data')">
                                            {{ __('Data Topup') }}
                                        </x-dropdown-link>

                                        <x-dropdown-link :href="route('reports.electricity-token')">
                                            {{ __('Electricity Token') }}
                                        </x-dropdown-link>

                                        <x-dropdown-link :href="route('reports.train')">
                                            {{ __('Train') }}
                                        </x-dropdown-link>

                                    </x-slot>
                                </x-dropdown>
                            </div>
                            
                        @endif
                    @endauth
                    
                </div>
            </div>

            <!-- Settings Dropdown -->
             @auth
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150 border border-gray-300">
                            <div>{{ Auth::user()->name }}</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('dashboard')">
                            {{ __('Dashboard') }}
                        </x-dropdown-link>

                        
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
            </div>
            @else

            <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                <x-nav-link :href="route('login')">
                    {{ __('Login') }}
                </x-nav-link>

                <x-nav-link :href="route('register')">
                    {{ __('Register') }}
                </x-nav-link>
            </div>

            @endauth

        </div>
    </div>
</nav>