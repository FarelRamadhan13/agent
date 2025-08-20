<x-app-layout>
    @slot('title', 'Edit Bus')

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Bus') }}
        </h2>
    </x-slot>

    <x-container>

        <x-card class="max-w-2xl">
            <x-card.header>
                <x-card.title>Edit Bus {{ $bus->name }}</x-card.title>
                <x-card.description>You can edit existing bus.</x-card.description>
            </x-card.header>
            <x-card.content>
                <form action="{{ route('bus.update', $bus) }}" method="post" class="space-y-6">
                    @csrf
                    @method('put')

                    <div>
                        <x-input-label for="name" :value="__('Name')" />
                        <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name', $bus->name)" required />
                        <x-input-error :messages="$errors->get('name')" class="" />
                    </div>

                    <div>
                        <x-input-label for="seat_capacity" :value="__('Seat Capacity')" />
                        <x-text-input id="seat_capacity" class="block mt-1 w-full" type="number" name="seat_capacity" :value="old('seat_capacity', $bus->seat_capacity)" required />
                        <x-input-error :messages="$errors->get('seat_capacity')" class="" />
                    </div>  

                    <x-primary-button class="mt-2">Save</x-primary-button>

                </form>
            </x-card.content>
        </x-card>

    </x-container>

</x-app-layout>