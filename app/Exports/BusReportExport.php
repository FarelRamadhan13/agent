<?php

namespace App\Exports;

use App\Models\BusBooking;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;

class BusReportExport implements FromQuery, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function query()
    {
        $query = BusBooking::query()
            ->select('bus_bookings.created_at', 'users.name as username', 'buses.name as bus_name', 'bus_routes.from_city', 'bus_routes.to_city', 'bus_bookings.total_person', 'bus_bookings.total_price', 'bus_bookings.payment_method', 'bus_bookings.payment_status', 'bus_bookings.status')
            ->join('users', 'bus_bookings.user_id', '=', 'users.id')
            ->join('bus_schedules', 'bus_bookings.schedule_id', '=', 'bus_schedules.id')
            ->join('bus_routes', 'bus_schedules.route_id', '=', 'bus_routes.id')
            ->join('buses', 'bus_schedules.bus_id', '=', 'buses.id');

        return $query;
    }

    public function headings(): array
    {
        return ['Datetime', 'User Name', 'Bus', 'From City', 'To City', 'Total_person', 'Total Price', 'Payment Method', 'Payment Status', 'Status'];
    }
}
