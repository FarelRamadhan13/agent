<x-app-layout>
    @slot('title', 'Edit Bus Route')

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Bus Route') }}
        </h2>
    </x-slot>

    <x-container>

        <x-card class="max-w-2xl">
            <x-card.header>
                <x-card.title>Edit bus route</x-card.title>
                <x-card.description>
                    You can edit existing bus route.
                </x-card.description>
            </x-card.header>
            <x-card.content>
                <form action="{{ route('bus-routes.update', $busRoute) }}" method="post" class="space-y-6">
                    @csrf
                    @method('put')

                    <div>
                        <x-input-label for="from_city" :value="__('From City')" />
                        <x-text-input id="from_city" class="block mt-1 w-full" type="text" name="from_city" :value="old('from_city', $busRoute->from_city)" required />
                        <x-input-error :messages="$errors->get('from_city')" class="" />
                    </div>

                    <div>
                        <x-input-label for="to_city" :value="__('To City')" />
                        <x-text-input id="to_city" class="block mt-1 w-full" type="text" name="to_city" :value="old('to_city', $busRoute->to_city)" required />
                        <x-input-error :messages="$errors->get('to_city')" class="" />
                    </div>

                    <x-primary-button class="mt-2">Save</x-primary-button>

                </form>
            </x-card.content>
        </x-card>

    </x-container>

</x-app-layout>