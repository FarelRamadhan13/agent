<?php

namespace App\Http\Controllers\ElectricityToken;

use App\Http\Controllers\Controller;
use App\Models\PlnNominal;
use Illuminate\Http\Request;

class PlnNominalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $plnNominals = PlnNominal::latest()->get();
        return view('electricity-token.pln-nominals.index', ['plnNominals' => $plnNominals]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('electricity-token.pln-nominals.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        PlnNominal::create($request->validate([
            'name' => ['required', 'string'],
            'nominal' => ['required', 'integer'],
            'price' => ['required', 'integer'],
        ]));

        return to_route('pln-nominals.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(PlnNominal $plnNominal)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PlnNominal $plnNominal)
    {
        return view('electricity-token.pln-nominals.edit', ['pn' => $plnNominal]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PlnNominal $plnNominal)
    {
        $plnNominal->update($request->validate([
            'name' => ['required', 'string'],
            'nominal' => ['required', 'integer'],
            'price' => ['required', 'integer'],
        ]));

        return to_route('pln-nominals.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PlnNominal $plnNominal)
    {
        $plnNominal->delete();
        return to_route('pln-nominals.index');
    }
}
