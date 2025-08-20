<x-app-layout>
    @slot('title', 'Booking Bus')

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Booking Bus') }}
        </h2>
    </x-slot>

    <x-container>

        <div class="grid grid-cols-2 gap-8">
            <x-card class="max-w-2xl">
                <x-card.header>
                    <x-card.title>Booking Bus</x-card.title>
                    <x-card.description>
                        You can booking bus for your destination.
                    </x-card.description>
                </x-card.header>
                <x-card.content>
                    <form action="{{ route('bus-bookings.booking') }}" method="get" class="space-y-6">
                        <div>
                            <x-input-label for="from_city" :value="__('From City')" />
                            <select
                                class="w-full mt-1 bg-white border border-gray-300 focus:outline-none rounded-md shadow-sm"
                                name="from_city"
                                id="from_city">
                                @foreach($routes as $route)
                                <option
                                    {{ request()->from_city == $route->from_city ? 'selected' : '' }}
                                    value="{{ $route->from_city }}">
                                    {{ $route->from_city }}
                                </option>
                                @endforeach
                            </select>
                            @error('from_city')
                                <div class="text-red-500 text-sm">{{ $message }}</div>
                            @enderror
                        </div>
                        <div>
                            <x-input-label for="to_city" :value="__('To City')" />
                            <select
                                class="w-full mt-1 bg-white border border-gray-300 focus:outline-none rounded-md shadow-sm"
                                name="to_city"
                                id="to_city">
                                @foreach($routes as $route)
                                <option
                                    {{ request()->to_city == $route->to_city ? 'selected' : '' }}
                                    value="{{ $route->to_city }}">
                                    {{ $route->to_city }}
                                </option>
                                @endforeach
                            </select>
                            @error('to_city')
                                <div class="text-red-500 text-sm">{{ $message }}</div>
                            @enderror
                        </div>
                        <div>
                            <x-input-label for="date" :value="__('Date')" />
                            <x-text-input id="date" class="block mt-1 w-full" type="date" min="{{ Carbon\Carbon::now()->toDateString() }}" name="date" :value=" request()->date " required />
                            <x-input-error :messages="$errors->get('date')" class="" />
                        </div>
                        <x-primary-button class="mt-2">Search Schedule</x-primary-button>
                    </form>
                </x-card.content>
            </x-card>
            @if(!empty($schedules))
            
                <x-card class="max-w-2xl">
                    <x-card.header>
                        <x-card.title>
                            Bus Schedule
                        </x-card.title>
                    </x-card.header>
                    <x-card.content>

                        <div class="flex flex-col gap-3">
                            @forelse($schedules as $bs)
                                <div class="border border-gray-600 rounded-md p-3">
                                    <div class="flex flex-row justify-between items-center">
                                        <div class="">
                                            <div class="text-xl font-semibold">{{ Carbon\Carbon::parse($bs->departure_time)->format('H:i') }}</div>
                                            <div class="text-sm">{{ $bs->route->from_city }} -> {{ $bs->route->to_city }}</div>
                                            <div class="mt-2 font-semibold">{{ $bs->bus->name }}</div>
                                        </div>
                                        <div class="text-right">
                                            <div class="text-xl font-semibold"><sup>Rp.</sup> {{ number_format($bs->price, 0, ',','.' ) }} </div>
                                            <div class="text-xs text-gray-500 mt-2">{{ $bs->seatAvailable() }} seats available</div>
                                            <a href="{{ route('bus-bookings.confirm', $bs) }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">Order</a>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="border border-gray-600 rounded-md p-3">
                                    There is no bus schedule available.
                                </div>
                            @endforelse
                        </div>

                    </x-card.content>
                </x-card>
            @endif
        </div>

    </x-container>

</x-app-layout>