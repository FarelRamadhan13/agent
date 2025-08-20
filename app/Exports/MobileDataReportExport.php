<?php

namespace App\Exports;

use App\Models\DataTopup;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;

class MobileDataReportExport implements FromQuery, WithHeadings
{
    public function query()
    {
        $query = DataTopup::query()
            ->select('u.name as username', 'data_topups.phone_number', 'p.name', 'dp.name as quota_name', 'dp.quota', 'dp.validity_period', 'dp.price', 'data_topups.status')
            ->join('users as u', 'data_topups.user_id', '=', 'u.id')
            ->join('providers as p', 'data_topups.provider_id', '=', 'p.id')
            ->join('data_packages as dp', 'data_topups.data_package_id', '=', 'dp.id');

        return $query;
    }

    public function headings(): array
    {
        return ['User Name', 'Phone Number', 'Provider', 'Quota', 'Quota Amount', 'Validity Period', 'Price', 'Status'];
    }
}
