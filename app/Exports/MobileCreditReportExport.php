<?php

namespace App\Exports;

use App\Models\MobileTopup;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;

class MobileCreditReportExport implements FromQuery, WithHeadings
{
    
    public function query()
    {
        $query = MobileTopup::query()
            ->select('u.name', 'mobile_topups.phone_number', 'p.name', 'n.amount', 'n.price', 'mobile_topups.status')
            ->join('users as u', 'mobile_topups.user_id', '=', 'u.id')
            ->join('providers as p', 'mobile_topups.provider_id', '=', 'p.id')
            ->join('nominals as n', 'mobile_topups.nominal_id', '=', 'n.id');

        return $query;
    }

    public function headings(): array
    {
        return ['User Name', 'Phone Number', 'Provider', 'Nominal', 'Price', 'Status'];
    }
}
