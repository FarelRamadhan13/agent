<x-app-layout>
    @slot('title', 'Create New PLN Nominal')

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Create New PLN Nominal') }}
        </h2>
    </x-slot>

    <x-container>

        <x-card class="max-w-2xl">
            <x-card.header>
                <x-card.title>Create new pln nominal</x-card.title>
                <x-card.description>
                    You can create new pln nominal.
                </x-card.description>
            </x-card.header>
            <x-card.content>
                <form action="{{ route('pln-nominals.store') }}" method="post" class="space-y-6">
                    @csrf

                    <div>
                        <x-input-label for="name" :value="__('Name')" />
                        <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required />
                        <x-input-error :messages="$errors->get('name')" class="" />
                    </div>
                    
                    <div>
                        <x-input-label for="nominal" :value="__('Nominal')" />
                        <x-text-input id="nominal" class="block mt-1 w-full" type="number" name="nominal" :value="old('nominal')" required />
                        <x-input-error :messages="$errors->get('nominal')" class="" />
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