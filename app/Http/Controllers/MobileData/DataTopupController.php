<?php

namespace App\Http\Controllers\MobileData;

use App\Models\Provider;
use App\Models\DataTopup;
use App\Models\DataPackage;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class DataTopupController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('mobile-data.data-topups.index', [
            'dataTopups' => DataTopup::all()
        ]);
    }

    public function order()
    {
        return view('mobile-data.data-topups.order', [
            'providers' => Provider::all(),
            'dataPackages' => DataPackage::all()
        ]);
    }

    public function confirm(Request $request)
    {
        $provider = Provider::find($request->provider_id);
        $dataPackage = DataPackage::find($request->data_package_id);
        
        return view('mobile-data.data-topups.confirm',[
            'phoneNumber' => $request->phone_number,
            'provider' => $provider,
            'dataPackage' => $dataPackage
        ]);
    }

    public function receipt(DataTopup $dataTopup)
    {
        if(auth()->user()->id !== $dataTopup->user_id) {
            abort(403, 'Unauthorized action.');
        }
        return view('receipts.mobile-data', ['dataTopup' => $dataTopup]);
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
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(DataTopup $dataTopup)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(DataTopup $dataTopup)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, DataTopup $dataTopup)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DataTopup $dataTopup)
    {
        //
    }
}
