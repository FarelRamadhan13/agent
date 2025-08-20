<x-app-layout>

    @slot('title', 'Train History')

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Train History') }}
        </h2>
    </x-slot>

    <x-container>
        <div class="p-4 bg-white rounded-lg">

            <h3 class="text-xl font-semibold mb-4">Train History</h3>
            
            <div class="grid grid-cols-3 gap-3">
                @foreach($trainBookings as $tb)
                    <div class="border border-gray-600 rounded-md p-2">
                        <div class="flex flex-row justify-between">
                            <div>
                                <div class="text-lg font-semibold">{{ $tb->schedule->departure_time }}</div>
                                <div class="font-semibold mt-2 max-w-40">{{ $tb->schedule->departureStation->name }} -> {{ $tb->schedule->arrivalStation->name }}</div>
                                <div class="">{{ $tb->total_passengers }} person</div>
                            </div>
                            <div>
                                <div class="text-lg font-semibold"><sup>Rp.</sup> {{ number_format($tb->total_price, 0, ',', '.') }}</div>
                                <div class="font-semibold mt-2">
                                    <span class="capitalize">{{ $tb->payment_method == 'e-money' ? 'transfer' : 'cash' }}</span>
                                     ({{ $tb->payment_status }})
                                </div>
                                <div class="capitalize">{{ $tb->status }}</div>
                            </div>
                        </div>
                        <hr class="my-1">
                        <div class="flex justify-between">
                            <div class="flex gap-2">
                                @if($tb->status != 'cancelled')
                                    @if($tb->payment_status != 'paid')
                                        <form action="{{ route('train-bookings.cancel', $tb) }}" method="post">
                                            @csrf
                                            <x-danger-button>Cancel</x-danger-button>
                                        </form>
                                        @if($tb->payment_method != 'cash')
                                            <!-- <form action="{{ route('orders.store') }}" method="post">
                                                @csrf
                                                <input type="hidden" name="order_id" value="{{ @$tb->order->id ?? 0 }}">
                                                <input type="hidden" name="order_type" value="bus">
                                                <input type="hidden" name="orderable_id" value="{{ $tb->id }}">

                                                <x-primary-button>Pay</x-primary-button>
                                            </form> -->

                                            <a href="{{ route('orders.confirm-train', $tb) }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">Pay</a>
                                        @endif
                                    @endif

                                @endif
                            </div>
                            <div>
                                @if($tb->payment_status == 'paid')
                                    <a href="{{ route('train-bookings.receipt', $tb) }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">Receipt</a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    </x-container>
</x-app-layout>
