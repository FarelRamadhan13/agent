<?php

namespace App\Http\Controllers\MobileData;

use App\Http\Controllers\Controller;
use App\Models\DataPackage;
use App\Models\Provider;
use Illuminate\Http\Request;

class DataPackageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('mobile-data.data-packages.index', ['dataPackages' => DataPackage::latest()->get()]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('mobile-data.data-packages.create',[
            'providers' => Provider::all()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'provider_id' => ['required', 'integer'],
            'name' => ['required', 'string'],
            'quota' => ['required', 'string'],
            'validity_period' => ['required', 'string'],
            'description' => ['required', 'string'],
            'price' => ['required', 'integer']
        ]);

        DataPackage::create($validated);
        return to_route('data-packages.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(DataPackage $dataPackage)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(DataPackage $dataPackage)
    {
        return view('mobile-data.data-packages.edit', [
            'providers' => Provider::all(),
            'dataPackage' => $dataPackage
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, DataPackage $dataPackage)
    {
        $validated = $request->validate([
            'provider_id' => ['required', 'integer'],
            'name' => ['required', 'string'],
            'quota' => ['required', 'string'],
            'validity_period' => ['required', 'string'],
            'description' => ['required', 'string'],
            'price' => ['required', 'integer']
        ]);

        $dataPackage->update($validated);
        return to_route('data-packages.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DataPackage $dataPackage)
    {
        $dataPackage->delete();
        return to_route('data-packages.index');
    }
}
