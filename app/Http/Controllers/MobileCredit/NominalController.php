<?php

namespace App\Http\Controllers\MobileCredit;

use App\Http\Controllers\Controller;
use App\Models\Nominal;
use App\Models\Provider;
use Illuminate\Http\Request;

class NominalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('mobile-credit.nominals.index', ['nominals' => Nominal::all()]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('mobile-credit.nominals.create', [
            'providers' => Provider::all()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Nominal::create($request->validate([
            'provider_id' => ['required', 'integer'],
            'amount' => ['required', 'integer'],
            'price' => ['required', 'integer'],
        ]));

        return to_route('nominals.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Nominal $nominal)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Nominal $nominal)
    {
        return view('mobile-credit.nominals.edit', [
            'providers' => Provider::all(),
            'nominal' => $nominal
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Nominal $nominal)
    {
        $nominal->update($request->validate([
            'provider_id' => ['required', 'integer'],
            'amount' => ['required', 'integer'],
            'price' => ['required', 'integer'],
        ]));

        return to_route('nominals.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Nominal $nominal)
    {
        $nominal->delete();
        return to_route('nominals.index');
    }
}
