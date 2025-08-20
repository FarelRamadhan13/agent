<x-app-layout>

    @slot('title', 'Mobile Topup History')

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Mobile Topup History') }}
        </h2>
    </x-slot>

    <x-container>
        <div class="p-4 bg-white rounded-lg">

            <h3 class="text-xl font-semibold mb-4">Mobile Topup History</h3>
            
            <div class="grid grid-cols-3 gap-3">
                @foreach($mobileTopups as $mt)
                    <div class="border border-gray-600 rounded-md p-2">
                        <div class="flex flex-row justify-between">
                            <div>
                                <div class="text-lg font-semibold">{{ $mt->phone_number }}</div>
                                <div class="text-sm max-w-40">Provider: {{ $mt->provider->name }}</div>
                                <div class="font-semibold mt-2">
                                    <span class="capitalize">Pulsa: {{ $mt->nominal->amount }}</span>
                                </div>
                            </div>
                            <div>
                                <div class="text-lg font-semibold"><sup>Rp.</sup> {{ number_format($mt->nominal->price, 0, ',', '.') }}</div>
                                
                                <div class="capitalize">Status: {{ $mt->status }}</div>
                            </div>
                        </div>
                        <hr class="my-1">
                        <div class="flex justify-between">
                            <div class="flex gap-2">
                                @if($mt->status == 'pending')
                                    <form action="{{ route('orders.cancel', $mt->order) }}" method="post">
                                        @csrf
                                        @method('put')
                                        <x-danger-button>Cancel</x-danger-button>
                                    </form>

                                    <form action="{{ route('orders.store') }}" method="post">
                                        @csrf
                                        <input type="hidden" name="order_id" value="{{ $mt->order->id }}">
                                        <input type="hidden" name="order_type" value="mobile-credit">
                                        <input type="hidden" name="orderable_id" value="{{ $mt->order->orderable_id }}">
                                        <input type="hidden" name="voucher_code" value="0">

                                        <x-primary-button>Pay</x-primary-button>
                                    </form>
                                @endif
                            </div>
                            <div>
                                @if($mt->status == 'success')
                                    <a href="{{ route('mobile-topups.receipt', $mt) }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">Receipt</a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    </x-container>
</x-app-layout>
