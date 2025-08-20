<x-app-layout>
    @slot('title', 'Create New Nominal')

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Create New Nominal') }}
        </h2>
    </x-slot>

    <x-container>

        <x-card class="max-w-2xl">
            <x-card.header>
                <x-card.title>Create new nominal</x-card.title>
                <x-card.description>
                    You can create new nominal.
                </x-card.description>
            </x-card.header>
            <x-card.content>
                <form action="{{ route('nominals.store') }}" method="post" class="space-y-6">
                    @csrf

                    <div>
                        <x-input-label for="provider_id" :value="__('Route')" />
                        <select
                            class="w-full mt-1 bg-white border border-gray-300 focus:outline-none rounded-md shadow-sm"
                            name="provider_id"
                            id="provider_id">
                            @foreach($providers as $provider)
                            <option
                                {{ old('provider_id') == $provider->id ? 'selected' : '' }}
                                value="{{ $provider->id }}">
                                {{ $provider->name }}
                            </option>
                            @endforeach
                        </select>

                        @error('provider_id')
                            <div class="text-red-500 text-sm">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <x-input-label for="amount" :value="__('Amount')" />
                        <x-text-input id="amount" class="block mt-1 w-full" type="number" name="amount" :value="old('amount')" required />
                        <x-input-error :messages="$errors->get('amount')" class="" />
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