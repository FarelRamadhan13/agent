<x-app-layout>
    @slot('title', 'Edit PLN Nominal')

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit PLN Nominal') }}
        </h2>
    </x-slot>

    <x-container>

        <x-card class="max-w-2xl">
            <x-card.header>
                <x-card.title>Edit PLN nominal</x-card.title>
                <x-card.description>
                    You can edit PLN nominal.
                </x-card.description>
            </x-card.header>
            <x-card.content>
                <form action="{{ route('pln-nominals.update', $pn) }}" method="post" class="space-y-6">
                    @csrf
                    @method('put')

                    <div>
                        <x-input-label for="name" :value="__('name')" />
                        <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name', $pn->name)" required />
                        <x-input-error :messages="$errors->get('name')" class="" />
                    </div>
                    
                    <div>
                        <x-input-label for="nominal" :value="__('nominal')" />
                        <x-text-input id="nominal" class="block mt-1 w-full" type="number" name="nominal" :value="old('nominal', $pn->nominal)" required />
                        <x-input-error :messages="$errors->get('nominal')" class="" />
                    </div>

                    <div>
                        <x-input-label for="price" :value="__('Price')" />
                        <x-text-input id="price" class="block mt-1 w-full" type="number" name="price" :value="old('price', $pn->price)" required />
                        <x-input-error :messages="$errors->get('price')" class="" />
                    </div>

                    <x-primary-button class="mt-2">Save</x-primary-button>

                </form>
            </x-card.content>
        </x-card>

    </x-container>

</x-app-layout>