<x-app-layout>

    @slot('title', 'Train Booking')

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Train Booking') }}
        </h2>
    </x-slot>

    <x-container>
        <x-table>
            <x-table.header>
            </x-table.header>
            <x-table.content>
                <x-table.thead>
                    <tr>
                        <th scope="col" class="px-4 py-3">No</th>
                        <th scope="col" class="px-4 py-3">Name</th>
                        <th scope="col" class="px-4 py-3">Train</th>
                        <th scope="col" class="px-4 py-3">Route</th>
                        <th scope="col" class="px-4 py-3">Total Person</th>
                        <th scope="col" class="px-4 py-3">Total Price</th>
                        <th scope="col" class="px-4 py-3">Payment Method</th>
                        <th scope="col" class="px-4 py-3">Payment Status</th>
                        <th scope="col" class="px-4 py-3">Status</th>
                        <th scope="col" class="px-4 py-3">
                            <span class="sr-only">Actions</span>
                        </th>
                    </tr>
                </x-table.thead>
                <tbody>
                    @forelse($trainBookings as $tb)
                    <tr class="border-b ">
                        <th scope="row" class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap">
                            {{ $loop->iteration }}
                        </th>
                        <td class="px-4 py-3">{{ $tb->user->name }}</td>
                        <td class="px-4 py-3">{{ $tb->schedule->train->name }}</td>
                        <td class="px-4 py-3">{{ $tb->schedule->departureStation->name }} -> {{ $tb->schedule->arrivalStation->name }}</td>
                        <td class="px-4 py-3">{{ $tb->total_passengers }}</td>
                        <td class="px-4 py-3"><sup>Rp.</sup> {{ number_format($tb->total_price, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">{{ $tb->payment_method }}</td>
                        <td class="px-4 py-3">{{ $tb->payment_status }}</td>
                        <td class="px-4 py-3">{{ $tb->status }}</td>
                        @if($tb->payment_method == 'cash' && $tb->payment_status == 'pending')
                            <td x-data="{ open: false }" class="relative px-4 py-3 flex items-center justify-end">

                                <button @click="open = !open" class="inline-flex items-center p-0.5 text-sm font-medium text-center text-gray-500 hover:text-gray-800 rounded-lg focus:outline-none" type="button">
                                    <svg class="w-5 h-5" aria-hidden="true" fill="currentColor" viewbox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M6 10a2 2 0 11-4 0 2 2 0 014 0zM12 10a2 2 0 11-4 0 2 2 0 014 0zM16 12a2 2 0 100-4 2 2 0 000 4z" />
                                    </svg>
                                </button>
                                
                                <div x-show="open" @click.outside="open = false" class="absolute top-8 right-10 z-10 w-44 bg-white rounded divide-y divide-gray-100 shadow">
                                    <ul class="py-1 text-sm text-gray-700">
                                        <!-- <li>
                                            <a href="{{ route('bus.edit', $tb) }}" class="text-start block py-2 px-4 hover:bg-gray-100 w-full">Edit</a>
                                        </li> -->
                                        <!-- <li>
                                            <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'modal-delete-{{$tb->id}}')" type="button" class="text-start block py-2 px-4 hover:bg-gray-100 w-full">Delete</button>

                                            <x-modal name="modal-delete-{{$tb->id}}" focusable>
                                                <form action="{{ route('bus.destroy', $tb->id) }}" method="post" class="p-6">
                                                    @csrf
                                                    @method('delete') 
                                                    <h2 class="text-lg font-medium text-zinc-900 mb-3 border-b border-gray-600">
                                                    Are you sure you want to delete this bus?
                                                    </h2>

                                                    <h3 class="text-lg font-medium text-zinc-900 mb-3">
                                                        {{ $tb->name }}
                                                        <br>
                                                        <p class="text-sm">Seat Capacity : ({{ $tb->seat_capacity }})</p>
                                                    </h3>

                                                    <div class="mt-6 flex justify-end">
                                                        <x-secondary-button x-on:click="$dispatch('close')">
                                                            {{ __('Cancel') }}
                                                        </x-secondary-button>

                                                        <x-danger-button class="ms-3">
                                                            {{ __('Delete') }}
                                                        </x-danger-button>
                                                    </div>
                                                </form>
                                            </x-modal>
                                        </li> -->
                                        
                                        <li>
                                            <form action="{{ route('bus-bookings.pay', $tb) }}" method="post">
                                                @csrf

                                                <button type="submit" class="text-start block py-2 px-4 hover:bg-gray-100 w-full">Pay</button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>

                            </td>
                        @endif

                    </tr>
                    @empty
                    <tr>
                        <th colspan="4" class="text-center py-4">You haven't make any bus yet.</th>
                    </tr>
                    @endforelse
                </tbody>
            </x-table.content>
        </x-table>
    </x-container>
    
</x-app-layout>
