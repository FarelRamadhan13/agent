<x-app-layout>

    @slot('title', 'Mobile Topup')

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Mobile Topup') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <x-card>
                <x-card.header>
                    <x-card.title>Mobile Topup</x-card.title>
                </x-card.header>
                <x-card.content>
                    <form action="{{ route('mobile-topups.confirm') }}" method="post" x-data="{
                        phoneNumber: '',
                        phoneNumberProvider: [0, 'Unknown'],
                        providers: @js($providers),
                        provider(list, number) {
                            let found = list.find(p =>
                                JSON.parse(p.prefixes).some(pre => number.startsWith(pre))
                            );
                            return found ? [found.id, found.name] : [0,'Unknown'];
                        },

                        nominals: @js($nominals),
                        nominalProvider: [],
                        selectedNominal: null,
                        nominal(nominals, providerId) {
                            let nominal = [];
                            for (let i = 0; i < nominals.length; i++) {
                                nominals[i].provider_id == providerId[0] ? nominal.push(nominals[i]) : ''
                            }
                            return nominal
                        }
                    }">
                        @csrf
                        <input type="hidden" name="provider_id" x-bind:value="phoneNumberProvider[0]">
                        <input type="hidden" name="nominal_id" x-bind:value="selectedNominal">
                        
                        <div>
                            <x-input-label for="phone_number" :value="__('Phone Number')" />
                            <x-text-input id="phone_number" @keyup="phoneNumberProvider = provider(providers,phoneNumber); nominalProvider = nominal(nominals, phoneNumberProvider)" x-model="phoneNumber" class="block mt-1 w-full" type="text" name="phone_number" :value="old('phone_number')" maxlength="15" required />
                            <div class="text-bold text-sm mt-2">Provider : <span x-text="phoneNumberProvider[1]"></span></div>
                            <x-input-error :messages="$errors->get('phone_number')" class="" />
                        </div>

                        <div class="grid grid-cols-6 gap-4 mt-4">
                            <template x-for="item in nominalProvider">

                                <button type="button" class="border border-gray-600 rounded-md p-2 text-center focus:bg-gray-200" @click="selectedNominal = item.id">
                                    <div class="text-xs" x-text="'Pulsa: '+item.amount"></div>
                                    <div x-text="'Rp.' + item.price"></div>
                                </button>

                            </template>
                        </div>

                        <template x-if="selectedNominal != null">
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
