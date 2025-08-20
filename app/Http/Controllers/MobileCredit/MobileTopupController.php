<?php

namespace App\Http\Controllers\MobileCredit;

use App\Http\Controllers\Controller;
use App\Models\MobileTopup;
use App\Models\Nominal;
use App\Models\Provider;
use Illuminate\Http\Request;

class MobileTopupController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('mobile-credit.mobile-topups.index', [
            'mobileTopups' => MobileTopup::all()
        ]);
    }

    public function order()
    {
        return view('mobile-credit.mobile-topups.order', [
            'providers' => Provider::all(), 
            'nominals' => Nominal::all()
        ]);
    }

    public function confirm(Request $request)
    {
        $provider = Provider::find($request->provider_id);
        $nominal = Nominal::find($request->nominal_id);
        
        return view('mobile-credit.mobile-topups.confirm',[
            'phoneNumber' => $request->phone_number,
            'provider' => $provider,
            'nominal' => $nominal
        ]);
    }

    public function receipt(MobileTopup $mobileTopup)
    {
        if(auth()->user()->id !== $mobileTopup->user_id) {
            abort(403, 'Unauthorized action.');
        }
        return view('receipts.mobile-credit', ['mobileTopup' => $mobileTopup]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        dd($request->all());
    }

    /**
     * Display the specified resource.
     */
    public function show(MobileTopup $mobileTopup)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(MobileTopup $mobileTopup)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, MobileTopup $mobileTopup)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MobileTopup $mobileTopup)
    {
        //
    }
}
