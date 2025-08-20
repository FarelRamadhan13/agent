<x-app-layout>
    @slot('title', 'Edit Bus Schedule')

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Bus Schedule') }}
        </h2>
    </x-slot>

    <x-container>

        <x-card class="max-w-2xl">
            <x-card.header>
                <x-card.title>Edit bus schedule</x-card.title>
                <x-card.description>
                    You can edit existing bus schedule.
                </x-card.description>
            </x-card.header>
            <x-card.content>
                <form action="{{ route('bus-schedules.update', $busSchedule) }}" method="post" class="space-y-6">
                    @csrf
                    @method('put')

                    <div>
                        <x-input-label for="bus_id" :value="__('Bus')" />
                        <select
                            class="w-full mt-1 bg-white border border-gray-300 focus:outline-none rounded-md shadow-sm"
                            name="bus_id"
                            id="bus_id"
                            disabled
                            >
                            
                            @foreach($buses as $bus)
                            <option
                                {{ old('bus_id', $bus->id) == $bus->id ? 'selected' : '' }}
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
                            id="route_id"
                            disabled
                            >
                            @foreach($routes as $route)
                            <option
                                {{ old('route_id', $route->id) == $route->id ? 'selected' : '' }}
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
                        <x-text-input id="departure_time" class="block mt-1 w-full" type="datetime-local" name="departure_time" :value="old('departure_time', $busSchedule->departure_time)" required />
                        <x-input-error :messages="$errors->get('departure_time')" class="" />
                    </div>

                    <div>
                        <x-input-label for="price" :value="__('Price')" />
                        <x-text-input id="price" class="block mt-1 w-full" type="number" name="price" :value="old('price', explode('.', $busSchedule->price)[0])" required />
                        <x-input-error :messages="$errors->get('price')" class="" />
                    </div>

                    <x-primary-button class="mt-2">Save</x-primary-button>

                </form>
            </x-card.content>
        </x-card>

    </x-container>

</x-app-layout>