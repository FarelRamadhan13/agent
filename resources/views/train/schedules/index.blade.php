<x-app-layout>

    @slot('title', 'Train Schedule')

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Train Schedule') }}
        </h2>
    </x-slot>

    
    <x-container>
        <x-table>
            <x-table.header>
                <div></div>
                <a href="{{ route('train-schedules.create') }}" class="inline-flex items-center px-4 py-1.5 bg-gray-800 border border-transparent rounded-md font-semibold text-sm text-white hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150'">+ New Train Schedule</a>
            </x-table.header>
            <x-table.content>
                <x-table.thead>
                    <tr>
                        <th scope="col" class="px-4 py-3">No</th>
                        <th scope="col" class="px-4 py-3">Train</th>
                        <th scope="col" class="px-4 py-3">Route</th>
                        <th scope="col" class="px-4 py-3">Departure Time</th>
                        <th scope="col" class="px-4 py-3">Arrival Time</th>
                        <th scope="col" class="px-4 py-3">Price</th>
                        <th scope="col" class="px-4 py-3">
                            <span class="sr-only">Actions</span>
                        </th>
                    </tr>
                </x-table.thead>
                <tbody>
                    @forelse($trainSchedules as $ts)
                    <tr class="border-b ">
                        <th scope="row" class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap">
                            {{ $loop->iteration }}
                        </th>
                        <td class="px-4 py-3">{{ $ts->train->name }}</td>
                        <td class="px-4 py-3">{{ $ts->departureStation->name }} &nbsp; <span class="font-bold">-></span> &nbsp; {{ $ts->arrivalStation->name }}</td>
                        <td class="px-4 py-3">{{ $ts->departure_time }}</td>
                        <td class="px-4 py-3">{{ $ts->arrival_time }}</td>
                        <td class="px-4 py-3"><sup>Rp.</sup> {{ number_format($ts->price, 0, ',', '.') }}</td>
                        <td x-data="{ open: false }" class="relative px-4 py-3 flex items-center justify-end">

                            <button @click="open = !open" class="inline-flex items-center p-0.5 text-sm font-medium text-center text-gray-500 hover:text-gray-800 rounded-lg focus:outline-none" type="button">
                                <svg class="w-5 h-5" aria-hidden="true" fill="currentColor" viewbox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M6 10a2 2 0 11-4 0 2 2 0 014 0zM12 10a2 2 0 11-4 0 2 2 0 014 0zM16 12a2 2 0 100-4 2 2 0 000 4z" />
                                </svg>
                            </button>
                            
                            <div x-show="open" @click.outside="open = false" class="absolute top-8 right-10 z-10 w-44 bg-white rounded divide-y divide-gray-100 shadow">
                                <ul class="py-1 text-sm text-gray-700">
                                    <li>
                                        <a href="{{ route('train-schedules.edit', $ts) }}" class="text-start block py-2 px-4 hover:bg-gray-100 w-full">Edit</a>
                                    </li>
                                    <li>
                                        <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'modal-delete-{{$ts->id}}')" type="button" class="text-start block py-2 px-4 hover:bg-gray-100 w-full">Delete</button>

                                        <x-modal name="modal-delete-{{$ts->id}}" focusable>
                                            <form action="{{ route('train-schedules.destroy', $ts->id) }}" method="post" class="p-6">
                                                @csrf
                                                @method('delete') 
                                                <h2 class="text-lg font-medium text-zinc-900 mb-3 border-b border-gray-600">
                                                   Are you sure you want to delete this train schedule?
                                                </h2>

                                                <h3 class="text-lg font-medium text-zinc-900 mb-3">
                                                    {{ $ts->train->name }} ({{ $ts->train->code }} - {{ $ts->train->class }})
                                                    <br>
                                                    <p class="text-sm">Route : {{ $ts->departureStation->name }} -> {{ $ts->arrivalStation->name }}</p>
                                                    <p class="text-sm">Departure Time : {{ $ts->departure_time }}</p>
                                                    <p class="text-sm">Arrival Time : {{ $ts->arrival_time }}</p>
                                                    <p class="text-sm">Price : {{ $ts->price }}</p>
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
                                    </li>
                                </ul>
                                <!-- <div class="py-1">
                                        <a href="#" class="block py-2 px-4 text-sm text-gray-700 hover:bg-gray-100">Delete</a>
                                    </div> -->
                            </div>

                        </td>
                    </tr>
                    @empty
                    <tr>
                        <th colspan="7" class="text-center py-4">You haven't make any train yet.</th>
                    </tr>
                    @endforelse
                </tbody>
            </x-table.content>
        </x-table>
    </x-container>
    
</x-app-layout>
