<?php

namespace App\Http\Controllers\ElectricityToken;

use App\Http\Controllers\Controller;
use App\Models\ElectricityTopup;
use App\Models\PlnNominal;
use Illuminate\Http\Request;

class ElectricityTopupController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $electricityTopups = ElectricityTopup::all();
        return view('electricity-token.electricity-topups.index', ['electricityTopups' => $electricityTopups]);
    }

    public function order()
    {
        $plnNominals = PlnNominal::all();
        return view('electricity-token.electricity-topups.order', ['plnNominals' => $plnNominals]);
    }

    public function confirm(Request $request)
    {
        $plnNominal = PlnNominal::find($request->pln_nominal_id);

        return view('electricity-token.electricity-topups.confirm', [
            'plnNominal' => $plnNominal,
            'meterNumber' => $request->meter_number
        ]);
    }

    public function receipt(ElectricityTopup $electricityTopup)
    {
        if(auth()->user()->id !== $electricityTopup->user_id) {
            abort(403, 'Unauthorized action.');
        }
        return view('receipts.electricity-token', ['electricityToken' => $electricityTopup]);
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
    public function show(ElectricityTopup $electricityTopup)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ElectricityTopup $electricityTopup)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ElectricityTopup $electricityTopup)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ElectricityTopup $electricityTopup)
    {
        //
    }
}
