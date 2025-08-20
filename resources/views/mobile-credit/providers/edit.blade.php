<x-app-layout>
    @slot('title', 'Edit Provider')

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Provider') }}
        </h2>
    </x-slot>

    <x-container>

        <x-card class="max-w-2xl">
            <x-card.header>
                <x-card.title>Edit provider</x-card.title>
                <x-card.description>
                    You can edit provider.
                </x-card.description>
            </x-card.header>
            <x-card.content>
                <form action="{{ route('providers.update', $provider) }}" method="post" class="space-y-6">
                    @csrf
                    @method('put')

                    <div>
                        <x-input-label for="name" :value="__('Name')" />
                        <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name', $provider->name)" required />
                        <x-input-error :messages="$errors->get('name')" class="" />
                    </div>

                    @php
                        $prefixes = join(",", json_decode($provider->prefixes));
                    @endphp
                    <div>
                        <x-input-label for="prefixes" :value="__('Prefixes (max 4 numbers and use commas to separate them.)')" />
                        <x-text-input id="prefixes" class="block mt-1 w-full" type="text" name="prefixes" :value="old('prefixes', $prefixes)" required />
                        <x-input-error :messages="$errors->get('prefixes')" class="" />
                    </div>

                    <x-primary-button class="mt-2">Save</x-primary-button>

                </form>
            </x-card.content>
        </x-card>

    </x-container>

</x-app-layout>