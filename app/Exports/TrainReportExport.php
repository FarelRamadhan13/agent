<?php

namespace App\Exports;

use App\Models\TrainBooking;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;

class TrainReportExport implements FromQuery, WithHeadings
{
    public function query()
    {
        return TrainBooking::query()
            ->select(
                'train_bookings.created_at',
                'users.name as username',
                'trains.name as train_name',
                'train_schedules.departure_station_id',
                'train_schedules.arrival_station_id',
                'train_bookings.total_passengers',
                'train_bookings.total_price',
                'train_bookings.payment_method',
                'train_bookings.payment_status',
                'train_bookings.status'
            )
            ->join('users', 'train_bookings.user_id', '=', 'users.id')
            ->join('train_schedules', 'train_bookings.schedule_id', '=', 'train_schedules.id')
            ->join('trains', 'train_schedules.train_id', '=', 'trains.id');
    }

    public function headings(): array
    {
        return [
            'Datetime',
            'User Name',
            'Train',
            'Departure Station',
            'Arrival Station',
            'Total Passengers',
            'Total Price',
            'Payment Method',
            'Payment Status',
            'Status'
        ];
    }
}
