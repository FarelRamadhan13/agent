<?php

namespace App\Http\Controllers;

use App\Models\DataTopup;
use App\Models\BusBooking;
use App\Models\MobileTopup;
use App\Models\TrainBooking;
use Illuminate\Http\Request;
use App\Models\ElectricityTopup;

class HistoryController extends Controller
{
    public function busHistory()
    {
        return view('histories.bus', [
            'busBookings' => BusBooking::where('user_id', auth()->user()->id)->latest()->get()
        ]);
    }

    public function mobileCreditHistory()
    {
        return view('histories.mobile-credit', [
            'mobileTopups' => MobileTopup::where('user_id', auth()->user()->id)->latest()->get()
        ]);
    }

    public function mobileDataHistory()
    {
        return view('histories.mobile-data', [
            'dataTopups' => DataTopup::where('user_id', auth()->user()->id)->latest()->get()
        ]);
    }

    public function electricityTokenHistory()
    {
        return view('histories.electricity-token', [
            'electricityTopups'=> ElectricityTopup::where('user_id', auth()->user()->id)->latest()->get()
        ]);
    }

    public function trainHistory()
    {
        return view('histories.train', [
            'trainBookings' => TrainBooking::where('user_id', auth()->user()->id)->latest()->get()
        ]);
    }

    
}
