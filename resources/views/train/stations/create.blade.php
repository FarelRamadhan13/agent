<x-app-layout>
    @slot('title', 'Create New Station')

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Create New Station') }}
        </h2>
    </x-slot>

    <x-container>

        <x-card class="max-w-2xl">
            <x-card.header>
                <x-card.title>Create new station</x-card.title>
                <x-card.description>
                    You can create new station.
                </x-card.description>
            </x-card.header>
            <x-card.content>
                <form action="{{ route('stations.store') }}" method="post" class="space-y-6">
                    @csrf

                    <div>
                        <x-input-label for="name" :value="__('Name')" />
                        <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required />
                        <x-input-error :messages="$errors->get('name')" class="" />
                    </div>

                    <div>
                        <x-input-label for="city" :value="__('city')" />
                        <x-text-input id="city" class="block mt-1 w-full" type="text" name="city" :value="old('city')" required />
                        <x-input-error :messages="$errors->get('city')" class="" />
                    </div>

                    <x-primary-button class="mt-2">Create</x-primary-button>

                </form>
            </x-card.content>
        </x-card>

    </x-container>

</x-app-layout>