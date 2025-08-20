<x-app-layout>
    @slot('title', 'Edit Station')

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Station') }}
        </h2>
    </x-slot>

    <x-container>

        <x-card class="max-w-2xl">
            <x-card.header>
                <x-card.title>Edit station</x-card.title>
                <x-card.description>
                    You can edit station.
                </x-card.description>
            </x-card.header>
            <x-card.content>
                <form action="{{ route('stations.update', $station) }}" method="post" class="space-y-6">
                    @csrf
                    @method('put')

                    <div>
                        <x-input-label for="name" :value="__('Name')" />
                        <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name', $station->name)" required />
                        <x-input-error :messages="$errors->get('name')" class="" />
                    </div>

                    <div>
                        <x-input-label for="city" :value="__('city')" />
                        <x-text-input id="city" class="block mt-1 w-full" type="text" name="city" :value="old('city', $station->city)" required />
                        <x-input-error :messages="$errors->get('city')" class="" />
                    </div>

                    <x-primary-button class="mt-2">Save</x-primary-button>

                </form>
            </x-card.content>
        </x-card>

    </x-container>

</x-app-layout>