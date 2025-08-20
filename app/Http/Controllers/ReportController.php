<?php

namespace App\Http\Controllers;

use App\Models\DataTopup;
use App\Models\BusBooking;
use App\Models\MobileTopup;
use App\Models\TrainBooking;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\BusReportExport;
use App\Models\ElectricityTopup;
use App\Exports\TrainReportExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\MobileDataReportExport;
use App\Exports\MobileCreditReportExport;
use App\Exports\ElectricityTokenReportExport;

class ReportController extends Controller
{
    //BUS
    public function bus()
    {
        return view('reports.bus.bus', ['busBooking' => BusBooking::all()]);
    }

    public function busExportPdf()
    {
        $report = BusBooking::all(); // atau pakai filter, sort, dsb

        $pdf = Pdf::loadView('reports.bus.pdf', ['report' => $report]);

        return $pdf->download('reports-bus.pdf');
    }

    public function busExportExcel()
    {
        return Excel::download(new BusReportExport, 'bus-report.xlsx');
    }

    //MOBILE CREDIT
    public function mobileCredit()
    {
        return view('reports.mobile-credit.index', ['mobileTopups' => MobileTopup::all()]);
    }

    public function mobileCreditExportPdf()
    {
        $report = MobileTopup::all(); // atau pakai filter, sort, dsb

        $pdf = Pdf::loadView('reports.mobile-credit.pdf', ['report' => $report]);

        return $pdf->download('reports-mobile-topup.pdf');
    }

    public function mobileCreditExportExcel()
    {
        return Excel::download(new MobileCreditReportExport, 'mobile-topups-report.xlsx');
    }

    //MOBILE DATA
    public function mobileData()
    {
        return view('reports.mobile-data.index', ['dataTopups' => DataTopup::all()]);
    }

    public function mobileDataExportPdf()
    {
        $report = DataTopup::all(); // atau pakai filter, sort, dsb

        $pdf = Pdf::loadView('reports.mobile-data.pdf', ['report' => $report]);

        return $pdf->download('reports-data-topup.pdf');
    }

    public function mobileDataExportExcel()
    {
        return Excel::download(new MobileDataReportExport, 'mobile-data-topups-report.xlsx');
    }

    //ELECTRICITY TOKEN
    public function electricityToken()
    {
        return view('reports.electricity-token.index', ['electricityTopups' => ElectricityTopup::all()]);
    }

    public function electricityTokenExportPdf()
    {
        $report = ElectricityTopup::all();

        $pdf = Pdf::loadView('reports.electricity-token.pdf', ['report' => $report]);

        return $pdf->download('reports-electricity-token.pdf');
    }

    public function electricityTokenExportExcel()
    {
        return Excel::download(new ElectricityTokenReportExport, 'electricity-token-topups-report.xlsx');
    }

    //TRAIN
    public function train()
    {
        return view('reports.train.index', ['trainBookings' => TrainBooking::all()]);
    }

    public function trainExportPdf()
    {
        $report = TrainBooking::all();

        $pdf = Pdf::loadView('reports.train.pdf', ['report' => $report]);

        return $pdf->download('reports-train.pdf');
    }

    public function trainExportExcel()
    {
        return Excel::download(new TrainReportExport, 'train-bookings-report.xlsx');
    }
}
