<x-app-layout>
    @slot('title', 'Booking Bus')

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Booking Train') }}
        </h2>
    </x-slot>

    <x-container>

        <div class="grid grid-cols-2 gap-8">
            <x-card class="max-w-2xl">
                <x-card.header>
                    <x-card.title>Booking Train</x-card.title>
                    <x-card.description>
                        You can booking train for your destination.
                    </x-card.description>
                </x-card.header>
                <x-card.content>
                    <form action="{{ route('train-bookings.booking') }}" method="get" class="space-y-6">
                        <div>
                            <x-input-label for="departure_station_id" :value="__('From City')" />
                            <select
                                class="w-full mt-1 bg-white border border-gray-300 focus:outline-none rounded-md shadow-sm"
                                name="departure_station_id"
                                id="departure_station_id">
                                @foreach($stations as $station)
                                <option
                                    {{ request()->departure_station_id == $station->id ? 'selected' : '' }}
                                    value="{{ $station->id }}">
                                    {{ $station->name }}
                                </option>
                                @endforeach
                            </select>
                            @error('departure_station_id')
                                <div class="text-red-500 text-sm">{{ $message }}</div>
                            @enderror
                        </div>
                        <div>
                            <x-input-label for="arrival_station_id" :value="__('To City')" />
                            <select
                                class="w-full mt-1 bg-white border border-gray-300 focus:outline-none rounded-md shadow-sm"
                                name="arrival_station_id"
                                id="arrival_station_id">
                                @foreach($stations as $station)
                                <option
                                    {{ request()->arrival_station_id == $station->id ? 'selected' : '' }}
                                    value="{{ $station->id }}">
                                    {{ $station->name }}
                                </option>
                                @endforeach
                            </select>
                            @error('arrival_station_id')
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
            @if(!$schedules->isEmpty())
            
                <x-card class="max-w-2xl">
                    <x-card.header>
                        <x-card.title>
                            Train Schedule
                        </x-card.title>
                    </x-card.header>
                    <x-card.content>

                        <div class="flex flex-col gap-3">
                            @forelse($schedules as $ts)
                                <div class="border border-gray-600 rounded-md p-3">
                                    <div class="flex flex-row justify-between items-center">
                                        <div class="">
                                            <div class="text-xl font-semibold">{{ Carbon\Carbon::parse($ts->departure_time)->format('H:i') }}</div>
                                            <div class="text-sm">{{ $ts->departureStation->name }} -> {{ $ts->arrivalStation->name }}</div>
                                            <div class="mt-2 font-semibold">{{ $ts->train->name }}</div>
                                        </div>
                                        <div class="text-right">
                                            <div class="text-xl font-semibold"><sup>Rp.</sup> {{ number_format($ts->price, 0, ',','.' ) }} </div>
                                            <div class="text-xs text-gray-500 mt-2">{{ $ts->seatAvailable() }} seats available</div>
                                            <a href="{{ route('train-bookings.confirm', $ts) }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">Order</a>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="border border-gray-600 rounded-md p-3">
                                    There is no train schedule available.
                                </div>
                            @endforelse
                        </div>

                    </x-card.content>
                </x-card>
            @endif
        </div>

    </x-container>

</x-app-layout>