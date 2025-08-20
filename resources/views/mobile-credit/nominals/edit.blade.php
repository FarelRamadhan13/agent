<x-app-layout>
    @slot('title', 'Edit Nominal')

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Nominal') }}
        </h2>
    </x-slot>

    <x-container>

        <x-card class="max-w-2xl">
            <x-card.header>
                <x-card.title>Edit nominal</x-card.title>
                <x-card.description>
                    You can edit nominal.
                </x-card.description>
            </x-card.header>
            <x-card.content>
                <form action="{{ route('nominals.update', $nominal) }}" method="post" class="space-y-6">
                    @csrf
                    @method('put')

                    <div>
                        <x-input-label for="provider_id" :value="__('Route')" />
                        <select
                            class="w-full mt-1 bg-white border border-gray-300 focus:outline-none rounded-md shadow-sm"
                            name="provider_id"
                            id="provider_id">
                            @foreach($providers as $provider)
                            <option
                                {{ old('provider_id', $nominal->provider->id) == $provider->id ? 'selected' : '' }}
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
                        <x-text-input id="amount" class="block mt-1 w-full" type="number" name="amount" :value="old('amount', $nominal->amount)" required />
                        <x-input-error :messages="$errors->get('amount')" class="" />
                    </div>
                    
                    <div>
                        <x-input-label for="price" :value="__('Price')" />
                        <x-text-input id="price" class="block mt-1 w-full" type="number" name="price" :value="old('price', $nominal->price)" required />
                        <x-input-error :messages="$errors->get('price')" class="" />
                    </div>

                    <x-primary-button class="mt-2">Save</x-primary-button>

                </form>
            </x-card.content>
        </x-card>

    </x-container>

</x-app-layout>