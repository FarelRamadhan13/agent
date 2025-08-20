<x-app-layout>
    @slot('title', 'Confirm Payment')

    @session('voucher')
        @php
            $voucher = session('voucher');
            $discountType = $voucher['discount_type'];
            $discount = $voucher['value'];
        @endphp
    @endsession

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
                <form action="{{ route('vouchers.check') }}" method="post">
                    @csrf

                    <div class="grid grid-cols-6">
                        <div class="col-span-5">
                            <x-input-label for="voucher_code" :value="__('Enter the voucher code to get discount.')" />
                            <x-text-input id="voucher_code" class="block mt-1 w-full" type="text" name="voucher_code" :value="old('voucher_code', @$tb->order->voucher_code)" required />
                            <x-input-error :messages="$errors->get('voucher_code')" />

                            @session('voucher')
                                <p class="text-sm text-green-600 space-y-1">Voucher successfully used. You will get a discount of {{ $discountType == 'amount' ? ('Rp.'.$discount) : ($discount.'%') }}</p>
                            @endsession
                            @if(@$tb->order->voucher_code)
                                <p class="text-sm text-green-600 space-y-1">Voucher successfully used. You will get a discount of Rp. {{ $tb->order->discount_amount }}</p>
                            @endif
                        </div>
                        <div class="flex justify-center items-end">
                            <x-primary-button>Send</x-primary-button>
                        </div>
                    </div>
                </form>

                <form action="{{ route('orders.store') }}" method="post" class="space-y-6">
                    @csrf

                    <input type="hidden" name="order_id" value="{{ @$tb->order->id ?? 0 }}">
                    <input type="hidden" name="order_type" value="train">
                    <input type="hidden" name="orderable_id" value="{{ $tb->id }}">
                    <input type="hidden" name="voucher_code" value="{{ $voucher->code ?? 0}}">

                    <div class="border border-gray-600 rounded-md p-3">
                        <div class="flex flex-row justify-between items-center">
                            <div class="">
                                <div class="text-xl font-semibold">{{ Carbon\Carbon::parse($tb->schedule->departure_time)->format('H:i') }}</div>
                                <div class="text-sm">{{ $tb->schedule->departureStation->name }} -> {{ $tb->schedule->arrivalStation->name }}</div>
                                <div class="mt-2 font-semibold">{{ $tb->schedule->train->name }}</div>
                            </div>
                            <div class="text-right">
                                <div class="text-xl font-semibold"><sup>Rp.</sup> {{ number_format($tb->total_price, 0, ',','.' ) }} </div>
                                <div class="text-xs text-gray-500 mt-2">{{ $tb->schedule->seatAvailable() }} seats available</div>
                            </div>
                        </div>
                    </div>

                    <div class="border border-gray-600 rounded-md p-3">
                        <div class="flex flex-row justify-between items-center">
                            <div>Total Person</div>
                            <div>{{ $tb->total_passengers }}</div>
                        </div>
                    </div>

                    <div class="border border-gray-600 rounded-md p-3">
                        <div class="flex flex-row justify-between items-center">
                            <div>Total Price</div>
                             <div>Rp. 
                                {{ number_format($tb->total_price - (@$discountType == 'amount' ? @$discount : $tb->total_price * @$discount / 100), 0, ',', '.') }}
                             </div>
                        </div>
                    </div>

                    <div>
                        <x-input-label for="payment_method" :value="__('Payment Method')" />
                        <x-text-input id="payment_method" class="block mt-1 w-full" type="text" :value=" $tb->payment_method == 'e-money' ? 'Transfer' : 'Cash' " disabled />
                    </div>

                    <x-primary-button class="mt-2">Pay Now!</x-primary-button>

                </form>
            </x-card.content>
        </x-card>

    </x-container>

</x-app-layout>