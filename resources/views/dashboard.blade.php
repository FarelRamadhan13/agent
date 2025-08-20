<x-app-layout>

    @slot('title', 'Dashboard')

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="pt-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                </div>
            </div>
        </div>
    </div>

    @if(!auth()->user()->isAdmin())
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 pt-12">
            <div class="bg-gray-50 p-4 rounded-md">
                <div class="text-xl font-semibold mb-4">Voucher Code</div>
                <ul>
                    @forelse($vouchers as $voucher)
                        <li>
                            {{ $voucher->code }} ->
                            Discount : {{ $voucher->discount_type == 'amount' ? 'Rp.'.$voucher->value : ($voucher->value.'%') }}
                        </li>
                        @empty
                        <div>Voucher not available  </div>

                    @endforelse
                </ul>
            </div>
        </div>
    @endif

    @if(auth()->user()->isAdmin())
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-xl font-bold text-gray-900">
                        Admin Dashboard
                    </div>
                    <p class="mt-4">Welcome, Admin! Here you can manage the application.</p>
                </div>
            </div>
        </div>

        <div class="pb-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
    
                    <div class="text-xl font-bold text-gray-900">
                        Popular Transaction
                    </div>
    
                    <div class="grid grid-cols-4 gap-3 mt-6">
    
                    @foreach($totalOrders as $order)
                        <div class="bg-gray-200 rounded-md p-4">
                            <div class="text-lg font-bold flex justify-between items-center">
                                <div>{{ explode('\\', $order->orderable_type)[2] }} :</div>
                                <div>{{ $order->total }}</div>
                            </div>
                        </div>
                    @endforeach
                    
                    </div>
    
                </div>
            </div>
        </div>
    @endif


</x-app-layout>
