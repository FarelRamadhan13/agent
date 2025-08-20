<x-app-layout>

    @slot('title', 'Bus Booking')

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Bus Booking') }}
        </h2>
    </x-slot>

    
    <x-container>
        <x-table>
            <x-table.header>
                <div class="w-full text-end">
                    <a href="{{ route('reports.bus.pdf') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">Print PDF</a>
                    <a href="{{ route('reports.bus.excel') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">Print Excel</a>
                </div>
            </x-table.header>
            <x-table.content>
                <x-table.thead>
                    <tr>
                        <th scope="col" class="px-4 py-3">No</th>
                        <th scope="col" class="px-4 py-3">Name</th>
                        <th scope="col" class="px-4 py-3">Bus</th>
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
                    @forelse($busBooking as $bb)
                    <tr class="border-b ">
                        <th scope="row" class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap">
                            {{ $loop->iteration }}
                        </th>
                        <td class="px-4 py-3">{{ $bb->user->name }}</td>
                        <td class="px-4 py-3">{{ $bb->schedule->bus->name }}</td>
                        <td class="px-4 py-3">{{ $bb->schedule->route->from_city }} -> {{ $bb->schedule->route->from_city }}</td>
                        <td class="px-4 py-3">{{ $bb->total_person }}</td>
                        <td class="px-4 py-3"><sup>Rp.</sup> {{ number_format($bb->total_price, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">{{ $bb->payment_method }}</td>
                        <td class="px-4 py-3">{{ $bb->payment_status }}</td>
                        <td class="px-4 py-3">{{ $bb->status }}</td>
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
