<x-app-layout>

    @slot('title', 'Electricity Token History')

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Electricity Token History') }}
        </h2>
    </x-slot>

    <x-container>
        <div class="p-4 bg-white rounded-lg">

            <h3 class="text-xl font-semibold mb-4">Electricity Token History</h3>
            
            <div class="grid grid-cols-3 gap-3">
                @foreach($electricityTopups as $et)
                    <div class="border border-gray-600 rounded-md p-2">
                        <div class="flex flex-row justify-between">
                            <div>
                                <div class="text-lg font-semibold">{{ $et->meter_number }}</div>
                                <div class="text-sm max-w-40">Package: {{ $et->plnNominal->name }}</div>
                                <div class="font-semibold mt-2">
                                    <span class="capitalize">Nominal: {{ $et->plnNominal->nominal }}</span>
                                </div>
                            </div>
                            <div>
                                <div class="text-lg font-semibold"><sup>Rp.</sup> {{ number_format($et->plnNominal->price, 0, ',', '.') }}</div>
                                
                                <div class="capitalize">Status: {{ $et->status }}</div>

                                @if($et->token_code)
                                <div class="font-semibold mt-2">
                                    <span class="capitalize">Token: {{ $et->token_code }}</span>
                                </div>
                                @endif
                            </div>
                        </div>
                        <hr class="my-1">
                        <div class="flex justify-between">
                            <div class="flex gap-2">
                                @if($et->status == 'pending')
                                    <form action="{{ route('orders.cancel', $et->order) }}" method="post">
                                        @csrf
                                        @method('put')
                                        <x-danger-button>Cancel</x-danger-button>
                                    </form>

                                    <form action="{{ route('orders.store') }}" method="post">
                                        @csrf
                                        <input type="hidden" name="order_id" value="{{ $et->order->id }}">
                                        <input type="hidden" name="order_type" value="mobile-credit">
                                        <input type="hidden" name="orderable_id" value="{{ $et->order->orderable_id }}">
                                        <input type="hidden" name="voucher_code" value="0">

                                        <x-primary-button>Pay</x-primary-button>
                                    </form>
                                @endif
                            </div>
                            <div>
                                @if($et->status == 'success')
                                    <a href="{{ route('electricity-topups.receipt', $et) }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">Receipt</a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    </x-container>
</x-app-layout>
