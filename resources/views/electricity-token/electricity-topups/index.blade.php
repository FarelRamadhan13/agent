<x-app-layout>

    @slot('title', 'Electricity Topup')

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Electricity Topup') }}
        </h2>
    </x-slot>

    
    <x-container>
        <x-table>
            <x-table.header>
                <div></div>
            </x-table.header>
            <x-table.content>
                <x-table.thead>
                    <tr>
                        <th scope="col" class="px-4 py-3">No</th>
                        <th scope="col" class="px-4 py-3">Name</th>
                        <th scope="col" class="px-4 py-3">Meter Number</th>
                        <th scope="col" class="px-4 py-3">Package</th>
                        <th scope="col" class="px-4 py-3">Nominal</th>
                        <th scope="col" class="px-4 py-3">Price</th>
                        <th scope="col" class="px-4 py-3">Status</th>
                        <th scope="col" class="px-4 py-3">Token Code</th>
                        <th scope="col" class="px-4 py-3">
                            <span class="sr-only">Actions</span>
                        </th>
                    </tr>
                </x-table.thead>
                <tbody>
                    @forelse($electricityTopups as $et)
                    <tr class="border-b ">
                        <th scope="row" class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap">
                            {{ $loop->iteration }}
                        </th>
                        <td class="px-4 py-3">{{ $et->user->name }}</td>
                        <td class="px-4 py-3">{{ $et->meter_number }}</td>
                        <td class="px-4 py-3">{{ $et->plnNominal->name }}</td>
                        <td class="px-4 py-3">{{ $et->plnNominal->nominal }}</td>
                        <td class="px-4 py-3">{{ $et->plnNominal->price }}</td>
                        <td class="px-4 py-3">Rp. {{ $et->status }}</td>
                        <td class="px-4 py-3">Rp. {{ $et->token_code }}</td>
                    </tr>
                    @empty
                    <tr>
                        <th colspan="8" class="text-center py-4">You haven't make any transaction yet.</th>
                    </tr>
                    @endforelse
                </tbody>
            </x-table.content>
        </x-table>
    </x-container>
    
</x-app-layout>
