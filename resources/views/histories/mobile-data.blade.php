<x-app-layout>

    @slot('title', 'Mobile Data Topup History')

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Mobile Data Topup History') }}
        </h2>
    </x-slot>

    <x-container>
        <div class="p-4 bg-white rounded-lg">

            <h3 class="text-xl font-semibold mb-4">Mobile Data Topup History</h3>
            
            <div class="grid grid-cols-3 gap-3">
                @foreach($dataTopups as $dt)
                    <div class="border border-gray-600 rounded-md p-2">
                        <div class="flex flex-row justify-between">
                            <div>
                                <div class="text-lg font-semibold">{{ $dt->phone_number }}</div>
                                <div class="text-sm max-w-40">Provider: {{ $dt->provider->name }}</div>
                                <div class="font-semibold mt-2">
                                    <span class="capitalize block">{{ $dt->dataPackage->name }}</span>
                                    <span class="capitalize block">Quota: {{ $dt->dataPackage->quota }}</span>
                                    <span class="capitalize block text-xs">Valdity Period: {{ $dt->dataPackage->validity_period }}</span>
                                </div>
                            </div>
                            <div>
                                <div class="text-lg font-semibold"><sup>Rp.</sup> {{ number_format($dt->dataPackage->price, 0, ',', '.') }}</div>
                                
                                <div class="capitalize">Status: {{ $dt->status }}</div>
                            </div>
                        </div>
                        <hr class="my-1">
                        <div class="flex justify-between">
                            <div class="flex gap-2">
                                @if($dt->status == 'pending')
                                    <form action="{{ route('orders.cancel', $dt->order) }}" method="post">
                                        @csrf
                                        @method('put')
                                        <x-danger-button>Cancel</x-danger-button>
                                    </form>

                                    <form action="{{ route('orders.store') }}" method="post">
                                        @csrf
                                        <input type="hidden" name="order_id" value="{{ $dt->order->id }}">
                                        <input type="hidden" name="order_type" value="mobile-data">
                                        <input type="hidden" name="orderable_id" value="{{ $dt->order->orderable_id }}">
                                        <input type="hidden" name="voucher_code" value="0">

                                        <x-primary-button>Pay</x-primary-button>
                                    </form>
                                @endif
                            </div>
                            <div>
                                @if($dt->status == 'success')
                                    <a href="{{ route('data-topups.receipt', $dt) }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">Receipt</a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    </x-container>
</x-app-layout>
