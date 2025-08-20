<x-app-layout>
    @slot('title', 'Edit Train Schedule')

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Train Schedule') }}
        </h2>
    </x-slot>

    <x-container>

        <x-card class="max-w-2xl">
            <x-card.header>
                <x-card.title>Edit train schedule</x-card.title>
                <x-card.description>
                    You can edit train schedule.
                </x-card.description>
            </x-card.header>
            <x-card.content>
                <form action="{{ route('train-schedules.update', $trainSchedule) }}" method="post" class="space-y-6">
                    @csrf
                    @method('put')

                    <div>
                        <x-input-label for="train_id" :value="__('Bus')" />
                        <select
                            class="w-full mt-1 bg-white border border-gray-300 focus:outline-none rounded-md shadow-sm"
                            name="train_id"
                            id="train_id">
                            @foreach($trains as $train)
                            <option
                                {{ old('train_id', $trainSchedule->id) == $train->id ? 'selected' : '' }}
                                value="{{ $train->id }}">
                                {{ $train->name }} ({{ $train->code }} - {{ $train->class }})
                            </option>
                            @endforeach
                        </select>

                        @error('train_id')
                            <div class="text-red-500 text-sm">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <x-input-label for="departure_station_id" :value="__('Departure Station')" />
                        <select
                            class="w-full mt-1 bg-white border border-gray-300 focus:outline-none rounded-md shadow-sm"
                            name="departure_station_id"
                            id="departure_station_id">
                            @foreach($stations as $station)
                            <option
                                {{ old('departure_station_id', $trainSchedule->departure_station_id) == $station->id ? 'selected' : '' }}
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
                        <x-input-label for="arrival_station_id" :value="__('Arrival Station')" />
                        <select
                            class="w-full mt-1 bg-white border border-gray-300 focus:outline-none rounded-md shadow-sm"
                            name="arrival_station_id"
                            id="arrival_station_id">
                            @foreach($stations as $station)
                            <option
                                {{ old('arrival_station_id', $trainSchedule->arrival_station_id) == $station->id ? 'selected' : '' }}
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
                        <x-input-label for="departure_time" :value="__('Departure Time')" />
                        <x-text-input id="departure_time" class="block mt-1 w-full" type="datetime-local" name="departure_time" :value="old('departure_time', $trainSchedule->departure_time)" required />
                        <x-input-error :messages="$errors->get('departure_time')" class="" />
                    </div>

                    <div>
                        <x-input-label for="arrival_time" :value="__('Arrival Time')" />
                        <x-text-input id="arrival_time" class="block mt-1 w-full" type="datetime-local" name="arrival_time" :value="old('arrival_time', $trainSchedule->arrival_time)" required />
                        <x-input-error :messages="$errors->get('arrival_time')" class="" />
                    </div>

                    <div>
                        <x-input-label for="price" :value="__('Price')" />
                        <x-text-input id="price" class="block mt-1 w-full" type="number" name="price" :value="old('price', $trainSchedule->price)" required />
                        <x-input-error :messages="$errors->get('price')" class="" />
                    </div>

                    <x-primary-button class="mt-2">Save</x-primary-button>

                </form>
            </x-card.content>
        </x-card>

    </x-container>

</x-app-layout>