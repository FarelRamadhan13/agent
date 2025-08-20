<?php

namespace App\Exports;

use App\Models\ElectricityTopup;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ElectricityTokenReportExport implements FromQuery, WithHeadings
{
    
    public function query()
    {
        $query = ElectricityTopup::query()
            ->select('u.name as username', 'electricity_topups.meter_number', 'pn.name as package', 'pn.nominal', 'pn.price', 'electricity_topups.status')
            ->join('users as u', 'electricity_topups.user_id', '=', 'u.id')
            ->join('pln_nominals as pn', 'electricity_topups.pln_nominal_id', '=', 'pn.id');

        return $query;
    }

    public function headings(): array
    {
        return ['User Name', 'Meter Number', 'Package', 'Nominal', 'Price', 'Status'];
    }
}
