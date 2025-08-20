<x-app-layout>
    @slot('title', 'Edit Data Package')

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Data Package') }}
        </h2>
    </x-slot>

    <x-container>

        <x-card class="max-w-2xl">
            <x-card.header>
                <x-card.title>Edit data package</x-card.title>
                <x-card.description>
                    You can edit data package.
                </x-card.description>
            </x-card.header>
            <x-card.content>
                <form action="{{ route('data-packages.update', $dataPackage) }}" method="post" class="space-y-6">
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
                                {{ old('provider_id', $dataPackage->provider->id) == $provider->id ? 'selected' : '' }}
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
                        <x-input-label for="name" :value="__('Name')" />
                        <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name', $dataPackage->name)" required />
                        <x-input-error :messages="$errors->get('name')" class="" />
                    </div>
                    
                    <div>
                        <x-input-label for="quota" :value="__('Quota')" />
                        <x-text-input id="quota" class="block mt-1 w-full" type="text" name="quota" :value="old('quota', $dataPackage->quota)" required />
                        <x-input-error :messages="$errors->get('quota')" class="" />
                    </div>

                    <div>
                        <x-input-label for="validity_period" :value="__('Validity Period')" />
                        <x-text-input id="validity_period" class="block mt-1 w-full" type="text" name="validity_period" :value="old('validity_period', $dataPackage->validity_period)" required />
                        <x-input-error :messages="$errors->get('validity_period')" class="" />
                    </div>

                    <div>
                        <x-input-label for="description" :value="__('Description')" />
                        <x-text-input id="description" class="block mt-1 w-full" type="text" name="description" :value="old('description', $dataPackage->description)" required />
                        <x-input-error :messages="$errors->get('description')" class="" />
                    </div>

                    <div>
                        <x-input-label for="price" :value="__('Price')" />
                        <x-text-input id="price" class="block mt-1 w-full" type="number" name="price" :value="old('price', $dataPackage->price)" required />
                        <x-input-error :messages="$errors->get('price')" class="" />
                    </div>

                    <x-primary-button class="mt-2">Save</x-primary-button>

                </form>
            </x-card.content>
        </x-card>

    </x-container>

</x-app-layout>