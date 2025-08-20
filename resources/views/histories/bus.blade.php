<x-app-layout>

    @slot('title', 'Bus History')

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Bus History') }}
        </h2>
    </x-slot>

    <x-container>
        <div class="p-4 bg-white rounded-lg">

            <h3 class="text-xl font-semibold mb-4">Bus History</h3>
            
            <div class="grid grid-cols-3 gap-3">
                @foreach($busBookings as $bb)
                    <div class="border border-gray-600 rounded-md p-2">
                        <div class="flex flex-row justify-between">
                            <div>
                                <div class="text-lg font-semibold">{{ $bb->schedule->departure_time }}</div>
                                <div class="font-semibold mt-2 max-w-40">{{ $bb->schedule->route->from_city }} -> {{ $bb->schedule->route->to_city }}</div>
                                <div class="">{{ $bb->total_person }} person</div>
                            </div>
                            <div>
                                <div class="text-lg font-semibold"><sup>Rp.</sup> {{ number_format($bb->total_price, 0, ',', '.') }}</div>
                                <div class="font-semibold mt-2">
                                    <span class="capitalize">{{ $bb->payment_method == 'e-money' ? 'transfer' : 'cash' }}</span>
                                     ({{ $bb->payment_status }})
                                </div>
                                <div class="capitalize">{{ $bb->status }}</div>
                            </div>
                        </div>
                        <hr class="my-1">
                        <div class="flex justify-between">
                            <div class="flex gap-2">
                                @if($bb->status != 'cancelled')
                                    @if($bb->payment_status != 'paid')
                                        <form action="{{ route('bus-bookings.cancel', $bb) }}" method="post">
                                            @csrf
                                            <x-danger-button>Cancel</x-danger-button>
                                        </form>
                                        @if($bb->payment_method != 'cash')
                                            <!-- <form action="{{ route('orders.store') }}" method="post">
                                                @csrf
                                                <input type="hidden" name="order_id" value="{{ @$bb->order->id ?? 0 }}">
                                                <input type="hidden" name="order_type" value="bus">
                                                <input type="hidden" name="orderable_id" value="{{ $bb->id }}">

                                                <x-primary-button>Pay</x-primary-button>
                                            </form> -->

                                            <a href="{{ route('orders.confirm', $bb) }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">Pay</a>
                                        @endif
                                    @endif

                                @endif
                            </div>
                            <div>
                                @if($bb->payment_status == 'paid')
                                    <a href="{{ route('bus-bookings.receipt', $bb) }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">Receipt</a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    </x-container>
</x-app-layout>
