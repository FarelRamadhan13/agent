<x-app-layout>

    @slot('title', 'Mobile Data Topup')

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Mobile Data Topup') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <x-card>
                <x-card.header>
                    <x-card.title>Mobile Data Topup</x-card.title>
                </x-card.header>
                <x-card.content>
                    <form action="{{ route('data-topups.confirm') }}" method="post" x-data="{
                        phoneNumber: '',
                        phoneNumberProvider: [0, 'Unknown'],
                        providers: @js($providers),
                        provider(list, number) {
                            let found = list.find(p =>
                                JSON.parse(p.prefixes).some(pre => number.startsWith(pre))
                            );
                            return found ? [found.id, found.name] : [0,'Unknown'];
                        },
                        
                        dataPackages: @js($dataPackages),
                        dataPackageProvider: [],
                        selectedDataPackage: null,
                        dataPackage(dataPackages, providerId) {
                            let dataPackage = [];
                            for (let i = 0; i < dataPackages.length; i++) {
                                dataPackages[i].provider_id == providerId[0] ? dataPackage.push(dataPackages[i]) : ''
                            }
                            return dataPackage
                        }
                    }">
                        @csrf
                        <input type="hidden" name="provider_id" x-bind:value="phoneNumberProvider[0]">
                        <input type="hidden" name="data_package_id" x-bind:value="selectedDataPackage">
                        
                        <div>
                            <x-input-label for="phone_number" :value="__('Phone Number')" />
                            <x-text-input id="phone_number" @keyup="phoneNumberProvider = provider(providers,phoneNumber); dataPackageProvider = dataPackage(dataPackages, phoneNumberProvider)" x-model="phoneNumber" class="block mt-1 w-full" type="text" name="phone_number" :value="old('phone_number')" maxlength="15" required />
                            <div class="text-bold text-sm mt-2">Provider : <span x-text="phoneNumberProvider[1]"></span></div>
                            <x-input-error :messages="$errors->get('phone_number')" class="" />
                        </div>

                        <div class="grid grid-cols-4 gap-4 mt-4">
                            <template x-for="item in dataPackageProvider">

                                <button type="button" class="border border-gray-600 rounded-md p-2 text-center focus:bg-gray-200" @click="selectedDataPackage = item.id">
                                    <div x-text="item.name" class="text-sm mb-1"></div>
                                    <div class="text-xs" x-text="'Quota: '+item.quota"></div>
                                    <div x-text="'Rp.' + item.price"></div>
                                    <div class="text-xs text-gray-400 mt-1" x-text="'validity period: '+item.validity_period"></div>
                                </button>

                            </template>
                        </div>

                        <template x-if="selectedDataPackage != null">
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
