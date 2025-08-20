<x-app-layout>
    @slot('title', 'Confirm Train Booking')

    @session('voucher')
        @php
            $voucher = session('voucher');
            $discountType = $voucher['discount_type'];
            $discount = $voucher['value'];
        @endphp
    @endsession

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Confirm Train Booking') }}
        </h2>
    </x-slot>

    <x-container>

        <x-card class="max-w-2xl">
            <x-card.header>
                <x-card.title>Confirm train booking</x-card.title>
                <x-card.description>
                    You must confirm your train booking.
                </x-card.description>
            </x-card.header>
            <x-card.content>
                <!-- <form action="{{ route('vouchers.check') }}" method="post">
                    @csrf

                    <div class="grid grid-cols-6">
                        <div class="col-span-5">
                            <x-input-label for="voucher_code" :value="__('Enter the voucher code to get discount.')" />
                            <x-text-input id="voucher_code" class="block mt-1 w-full" type="text" name="voucher_code" :value="old('voucher_code')" required />
                            <x-input-error :messages="$errors->get('voucher_code')" />

                            @session('voucher')
                                <p class="text-sm text-green-600 space-y-1">Voucher berhasil digunakan.</p>
                            @endsession
                        </div>
                        <div class="flex justify-center items-end">
                            <x-primary-button>Send</x-primary-button>
                        </div>
                    </div>
                </form> -->
                <form action="{{ route('train-bookings.store') }}" method="post" class="space-y-6" x-data="{ totalPerson: 1, discountType: @js(@$discountType), discount: @js(@$discount) }">
                    @csrf

                    <input type="hidden" name="schedule_id" value="{{ $trainSchedule->id }}">
                    <div class="border border-gray-600 rounded-md p-3">
                        <div class="flex flex-row justify-between items-center">
                            <div class="">
                                <div class="text-xl font-semibold">{{ Carbon\Carbon::parse($trainSchedule->departure_time)->format('H:i') }}</div>
                                <div class="text-sm">{{ $trainSchedule->departureStation->name }} -> {{ $trainSchedule->arrivalStation->name }}</div>
                                <div class="mt-2 font-semibold">{{ $trainSchedule->train->name }}</div>
                            </div>
                            <div class="text-right">
                                <div class="text-xl font-semibold"><sup>Rp.</sup> {{ number_format($trainSchedule->price, 0, ',','.' ) }} </div>
                                <div class="text-xs text-gray-500 mt-2">{{ $trainSchedule->seatAvailable() }} seats available</div>
                            </div>
                        </div>
                    </div>

                    <div>
                        <x-input-label for="total_passengers" :value="__('Total Person')" />
                        <x-text-input id="total_passengers" x-model.number="totalPerson" class="block mt-1 w-full" type="number" min="1" max="5" name="total_passengers" :value="old('total_passengers')" required />
                        <x-input-error :messages="$errors->get('total_passengers')" class="" />
                    </div>


                    <div class="border border-gray-600 rounded-md p-3">
                        <div class="flex flex-row justify-between items-center">
                            <div>Total Price</div>
                            <!-- <div x-text="(((totalPerson > 5 ? 5 : totalPerson) * {{ $trainSchedule->price }}) - (discountType == 'amount' ? discount : discount * ((totalPerson > 5 ? 5 : totalPerson) * {{ $trainSchedule->price }}) / 100)) < 0 ? 0 : (((totalPerson > 5 ? 5 : totalPerson) * {{ $trainSchedule->price }}) - (discountType == 'amount' ? discount : discount * ((totalPerson > 5 ? 5 : totalPerson) * {{ $trainSchedule->price }}) / 100))"></div> -->
                             <div x-text="(() => {
                                    let capped = Math.min(totalPerson, 5);
                                    let base = capped * {{ $trainSchedule->price }};
                                    let disc = discountType === 'amount'
                                    ? (discount || 0)
                                    : (base * (discount || 0) / 100);
                                    return Math.max(base - disc, 0).toLocaleString('id-ID', { style: 'currency', currency: 'IDR' });
                                })()">
                            </div>
                        </div>
                    </div>

                    <div>
                        <x-input-label for="payment_method" :value="__('Payment Method')" />
                        <select
                            class="w-full mt-1 bg-white border border-gray-300 focus:outline-none rounded-md shadow-sm"
                            name="payment_method"
                            id="payment_method">
     
                            <option value="cash">Cash</option>
                            <option value="e-money">Transfer</option>
                           
                        </select>
                        @error('payment_method')
                            <div class="text-red-500 text-sm">{{ $message }}</div>
                        @enderror
                    </div>

                    <x-primary-button class="mt-2">Booking Now!</x-primary-button>

                </form>
            </x-card.content>
        </x-card>

    </x-container>

</x-app-layout>