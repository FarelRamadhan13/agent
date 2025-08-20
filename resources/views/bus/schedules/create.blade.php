<x-app-layout>
    @slot('title', 'Create New Bus Schedule')

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Create New Bus Schedule') }}
        </h2>
    </x-slot>

    <x-container>

        <x-card class="max-w-2xl">
            <x-card.header>
                <x-card.title>Create new bus schedule</x-card.title>
                <x-card.description>
                    You can create new bus schedule.
                </x-card.description>
            </x-card.header>
            <x-card.content>
                <form action="{{ route('bus-schedules.store') }}" method="post" class="space-y-6">
                    @csrf

                    <div>
                        <x-input-label for="bus_id" :value="__('Bus')" />
                        <select
                            class="w-full mt-1 bg-white border border-gray-300 focus:outline-none rounded-md shadow-sm"
                            name="bus_id"
                            id="bus_id">
                            @foreach($buses as $bus)
                            <option
                                {{ old('bus_id') == $bus->id ? 'selected' : '' }}
                                value="{{ $bus->id }}">
                                {{ $bus->name }} ({{ $bus->seat_capacity }})
                            </option>
                            @endforeach
                        </select>

                        @error('bus_id')
                            <div class="text-red-500 text-sm">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <x-input-label for="route_id" :value="__('Route')" />
                        <select
                            class="w-full mt-1 bg-white border border-gray-300 focus:outline-none rounded-md shadow-sm"
                            name="route_id"
                            id="route_id">
                            @foreach($routes as $route)
                            <option
                                {{ old('route_id') == $route->id ? 'selected' : '' }}
                                value="{{ $route->id }}">
                                {{ $route->from_city }} <span class="font-bold">->></span> {{ $route->to_city }}
                            </option>
                            @endforeach
                        </select>

                        @error('route_id')
                            <div class="text-red-500 text-sm">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <x-input-label for="departure_time" :value="__('Departure Time')" />
                        <x-text-input id="departure_time" class="block mt-1 w-full" type="datetime-local" name="departure_time" :value="old('departure_time')" required />
                        <x-input-error :messages="$errors->get('departure_time')" class="" />
                    </div>

                    <div>
                        <x-input-label for="price" :value="__('Price')" />
                        <x-text-input id="price" class="block mt-1 w-full" type="number" name="price" :value="old('price')" required />
                        <x-input-error :messages="$errors->get('price')" class="" />
                    </div>

                    <x-primary-button class="mt-2">Create</x-primary-button>

                </form>
            </x-card.content>
        </x-card>

    </x-container>

</x-app-layout>