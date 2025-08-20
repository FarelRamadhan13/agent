<x-app-layout>

    @slot('title', 'Electricity Token')

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Electricity Token') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <x-card>
                <x-card.header>
                    <x-card.title>Electricity Token</x-card.title>
                </x-card.header>
                <x-card.content>
                    <form action="{{ route('electricity-topups.confirm') }}" method="post" x-data="{
                        plnNominal: null,
                        plnNominalPackages: @js($plnNominals)
                    }">
                        @csrf
                        <input type="hidden" name="pln_nominal_id" x-bind:value="plnNominal">
                        
                        <div>
                            <x-input-label for="meter_number" :value="__('Meter Number')" />
                            <x-text-input id="meter_number" class="block mt-1 w-full" type="text" inputmode="numeric" name="meter_number" :value="old('meter_number')" required />
                            <x-input-error :messages="$errors->get('meter_number')" class="" />
                        </div>

                        <div class="grid grid-cols-6 gap-4 mt-4">
                            <template x-for="item in plnNominalPackages">

                                <button type="button" class="border border-gray-600 rounded-md p-2 text-center focus:bg-gray-200" @click="plnNominal = item.id">
                                    <div class="text-xs" x-text="item.name"></div>
                                    <div class="text-xs mb-2" x-text="'Nominal: '+item.nominal"></div>
                                    <div x-text="'Rp.' + item.price"></div>
                                </button>

                            </template>
                        </div>

                        <template x-if="plnNominal != null">
                            <div class="mt-4">
                                <x-primary-button>Buy!</x-primary-button>
                            </div>
                        </template>

                    </form>
                </x-card.content>
            </x-card>
                

            </div>
        </div>
    </div>
</x-app-layout>
