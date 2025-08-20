<x-app-layout>
    @slot('title', 'Create New Voucher')

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Create New Voucher') }}
        </h2>
    </x-slot>

    <x-container>

        <x-card class="max-w-2xl">
            <x-card.header>
                <x-card.title>Create new voucher</x-card.title>
                <x-card.description>
                    You can create new voucher.
                </x-card.description>
            </x-card.header>
            <x-card.content>
                <form action="{{ route('vouchers.store') }}" method="post" class="space-y-6">
                    @csrf

                    <div>
                        <x-input-label for="code" :value="__('Code')" />
                        <x-text-input id="code" class="block mt-1 w-full" type="text" name="code" :value="old('code')" required />
                        <x-input-error :messages="$errors->get('code')" class="" />
                    </div>

                    <div>
                        <x-input-label for="discount_type" :value="__('Discount Type')" />
                        <select
                            class="w-full mt-1 bg-white border border-gray-300 focus:outline-none rounded-md shadow-sm"
                            name="discount_type"
                            id="discount_type">
                            <option
                                {{ old('discount_type') == 'amount' ? 'selected' : '' }}
                                value="amount">
                                Amount
                            </option>
                            <option
                                {{ old('discount_type') == 'percentage' ? 'selected' : '' }}
                                value="percentage">
                                Percentage
                            </option>
                        </select>

                        @error('discount_type')
                            <div class="text-red-500 text-sm">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div>
                        <x-input-label for="value" :value="__('Value')" />
                        <x-text-input id="value" class="block mt-1 w-full" type="text" name="value" :value="old('value')" required />
                        <x-input-error :messages="$errors->get('value')" class="" />
                    </div>
                    
                    <div>
                        <x-input-label for="expires_at" :value="__('Expires At')" />
                        <x-text-input id="expires_at" class="block mt-1 w-full" type="datetime-local" name="expires_at" :value="old('expires_at')" required />
                        <x-input-error :messages="$errors->get('expires_at')" class="" />
                    </div>

                    <x-primary-button class="mt-2">Create</x-primary-button>

                </form>
            </x-card.content>
        </x-card>

    </x-container>

</x-app-layout>