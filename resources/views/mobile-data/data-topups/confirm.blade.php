<x-app-layout>
    @slot('title', 'Confirm Payment')

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Confirm Payment') }}
        </h2>
    </x-slot>

    <x-container>

        <x-card class="max-w-2xl">
            <x-card.header>
                <x-card.title>Confirm Payment</x-card.title>
                <x-card.description>
                    You must confirm your payment.
                </x-card.description>
            </x-card.header>
            <x-card.content>

                <form action="{{ route('orders.store') }}" method="post" class="space-y-6">
                    @csrf

                    <input type="hidden" name="order_id" value="0">
                    <input type="hidden" name="order_type" value="mobile-data">
                    <input type="hidden" name="orderable_id" value="0">
                    <input type="hidden" name="voucher_code" value="0">

                    <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">
                    <input type="hidden" name="phone_number" value="{{ $phoneNumber }}">
                    <input type="hidden" name="provider_id" value="{{ $provider->id }}">
                    <input type="hidden" name="data_package_id" value="{{ $dataPackage->id }}">

                    <div class="border border-gray-600 rounded-md p-3">
                        <div class="flex flex-row justify-between items-center">
                            <div class="">
                                <div class="text-xl font-semibold">{{ $phoneNumber }}</div>
                                <div class="text-sm">Provider : {{ $provider->name }}</div>
                                <div class="mt-2 font-semibold">{{ $dataPackage->name }}</div>
                                <div class="mt-2 font-semibold">Quota: {{ $dataPackage->quota }}</div>
                                <div class="mt-2 font-semibold">Validity Period: {{ $dataPackage->validity_period }}</div>
                            </div>
                            <div class="text-right">
                                <div class="text-xl font-semibold"><sup>Rp.</sup> {{ number_format($dataPackage->price, 0, ',','.' ) }} </div>
                                <div class="text-xs text-gray-500 mt-2">------------------</div>
                            </div>
                        </div>
                    </div>  

                    <x-primary-button class="mt-2">Pay Now!</x-primary-button>

                </form>
            </x-card.content>
        </x-card>

    </x-container>

</x-app-layout>