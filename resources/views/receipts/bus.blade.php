<x-app-layout>

    @slot('title', 'Bus Receipt')

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Bus Receipt') }}
        </h2>
    </x-slot>

    <!-- resources/views/agent/bookings/struk.blade.php -->

<div class="mt-4">
    <div class="max-w-sm mx-auto p-6 pt-0 border border-gray-300 rounded-md shadow">
        <div class="grid place-content-center">
            <x-application-logo class="w-24"></x-application-logo>
        </div>
        <div class="text-center text-sm mb-3">
            <h3 class="text-xl font-bold">Agent Shop</h3>
            <p>Jalan Angkasa No. 23, Bumi Bima Sakti </p>
            <p>No. Telp 1233456770</p>
        </div>

        <div class="border-t border-dashed border-gray-500 mb-3"></div>

        <h2 class="text-xl font-bold mb-2">Struk Pembayaran</h2>
    
        <div class="text-sm mb-4">
            <p class="flex justify-between"><strong>Kode Booking:</strong> {{ $booking->id }}</p>
            <p class="flex justify-between"><strong>Tanggal Pesan:</strong> {{ $booking->created_at->format('d M Y, H:i') }}</p>
            <p class="flex justify-between"><strong>Rute:</strong> <span class="max-w-32">{{ $booking->schedule->route->from_city }} → {{ $booking->schedule->route->to_city }}</span></p>
            <p class="flex justify-between"><strong>Tanggal Berangkat:</strong> {{ Carbon\Carbon::parse($booking->schedule->departure_time)->format('d M Y, H:i') }}</p>
            <p class="flex justify-between"><strong>Bus:</strong> {{ $booking->schedule->bus->name }}</p>
        </div>
    
        <!-- <div class="mb-4">
            <h3 class="font-semibold">Detail Penumpang:</h3>
            <ul class="list-disc pl-5">
                <li>{{ $booking->user->name }}</li>
            </ul>
        </div> -->

        <div class="border-t border-dashed border-gray-500 mb-3"></div>
    
        <div class="mb-4 text-sm">
            <p class="flex justify-between"><strong>Jumlah Penumpang:</strong> {{ $booking->total_person }}</p>
            <p class="flex justify-between"><strong>Metode Pembayaran:</strong> {{ ucfirst($booking->payment_method) }}</p>
            <p class="flex justify-between"><strong>Status Pembayaran:</strong> {{ ucfirst($booking->payment_status) }}</p>
            <p class="flex justify-between"><strong>Total Bayar:</strong> Rp. {{ number_format($booking->total_price, 0, ',', '.') }}</p>
        </div>
    
        <p class="text-center text-xs text-gray-500">-- Terima kasih telah melakukan pemesanan --</p>
    </div>
</div>

</x-app-layout>
