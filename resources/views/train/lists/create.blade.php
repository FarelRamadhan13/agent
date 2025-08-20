<x-app-layout>
    @slot('title', 'Create New Train')

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Create New Train') }}
        </h2>
    </x-slot>

    <x-container>

        <x-card class="max-w-2xl">
            <x-card.header>
                <x-card.title>Create new train</x-card.title>
                <x-card.description>
                    You can create new train.
                </x-card.description>
            </x-card.header>
            <x-card.content>
                <form action="{{ route('train.store') }}" method="post" class="space-y-6">
                    @csrf

                    <div>
                        <x-input-label for="name" :value="__('Name')" />
                        <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required />
                        <x-input-error :messages="$errors->get('name')" class="" />
                    </div>

                    <div>
                        <x-input-label for="class" :value="__('Class')" />
                        <select
                            class="w-full mt-1 bg-white border border-gray-300 focus:outline-none rounded-md shadow-sm"
                            name="class"
                            id="class">
                            <option value="economy">Economy</option>
                            <option value="business">Business</option>
                            <option value="executive">Executive</option>
                        </select>
                        @error('class')
                        <div class="text-red-500 text-sm">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <x-input-label for="max_passengers" :value="__('Max Passengers')" />
                        <x-text-input id="max_passengers" class="block mt-1 w-full" type="number" name="max_passengers" :value="old('max_passengers')" required />
                        <x-input-error :messages="$errors->get('max_passengers')" class="" />
                    </div>

                    <x-primary-button class="mt-2">Create</x-primary-button>

                </form>
            </x-card.content>
        </x-card>

    </x-container>

</x-app-layout>