<x-app-layout>

    @slot('title', 'Mobile Data Topups')

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Mobile Data Topups') }}
        </h2>
    </x-slot>

    
    <x-container>
        <x-table>
            <x-table.header>
                <div class="w-full text-end">
                    <a href="{{ route('reports.mobile-data.pdf') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">Print PDF</a>
                    <a href="{{ route('reports.mobile-data.excel') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">Print Excel</a>
                </div>
            </x-table.header>
            <x-table.content>
                <x-table.thead>
                    <tr>
                        <th scope="col" class="px-4 py-3">No</th>
                        <th scope="col" class="px-4 py-3">Name</th>
                        <th scope="col" class="px-4 py-3">Phone Number</th>
                        <th scope="col" class="px-4 py-3">Provider</th>
                        <th scope="col" class="px-4 py-3">Quota</th>
                        <th scope="col" class="px-4 py-3">Validity Period</th>
                        <th scope="col" class="px-4 py-3">Price</th>
                        <th scope="col" class="px-4 py-3">Status</th>
                        <th scope="col" class="px-4 py-3">
                            <span class="sr-only">Actions</span>
                        </th>
                    </tr>
                </x-table.thead>
                <tbody>
                    @forelse($dataTopups as $dt)
                    <tr class="border-b ">
                        <th scope="row" class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap">
                            {{ $loop->iteration }}
                        </th>
                        <td class="px-4 py-3">{{ $dt->user->name }}</td>
                        <td class="px-4 py-3">{{ $dt->phone_number }}</td>
                        <td class="px-4 py-3">{{ $dt->provider->name }}</td>
                        <td class="px-4 py-3">{{ $dt->dataPackage->name }}, quota: {{ $dt->dataPackage->quota }}</td>
                        <td class="px-4 py-3">{{ $dt->dataPackage->validity_period }}</td>
                        <td class="px-4 py-3"><sup>Rp.</sup> {{ number_format($dt->dataPackage->price, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">{{ $dt->status }}</td>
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
