<x-app-layout>
    @slot('title', 'Create New Train')

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Train') }}
        </h2>
    </x-slot>

    <x-container>

        <x-card class="max-w-2xl">
            <x-card.header>
                <x-card.title>Edit train</x-card.title>
                <x-card.description>
                    You can edit train.
                </x-card.description>
            </x-card.header>
            <x-card.content>
                <form action="{{ route('train.update', $train) }}" method="post" class="space-y-6">
                    @csrf
                    @method('put')

                    <div>
                        <x-input-label for="name" :value="__('Name')" />
                        <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name', $train->name)" required />
                        <x-input-error :messages="$errors->get('name')" class="" />
                    </div>

                    <div>
                        <x-input-label for="class" :value="__('Class')" />
                        <select
                            class="w-full mt-1 bg-white border border-gray-300 focus:outline-none rounded-md shadow-sm"
                            name="class"
                            id="class">
                            <option value="economy" {{ $train->class == 'economy' ? 'selected' : '' }}>Economy</option>
                            <option value="business" {{ $train->class == 'business' ? 'selected' : '' }}>Business</option>
                            <option value="executive" {{ $train->class == 'executive' ? 'selected' : '' }}>Executive</option>
                        </select>
                        @error('class')
                        <div class="text-red-500 text-sm">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <x-input-label for="max_passengers" :value="__('Max Passengers')" />
                        <x-text-input id="max_passengers" class="block mt-1 w-full" type="number" name="max_passengers" :value="old('max_passengers', $train->max_passengers)" required />
                        <x-input-error :messages="$errors->get('max_passengers')" class="" />
                    </div>

                    <x-primary-button class="mt-2">Save</x-primary-button>

                </form>
            </x-card.content>
        </x-card>

    </x-container>

</x-app-layout>