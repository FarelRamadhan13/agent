<?php

namespace App\Http\Controllers\Train;

use App\Http\Controllers\Controller;
use App\Models\Station;
use Illuminate\Http\Request;

class StationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $stations = Station::all();
        return view('train.stations.index', ['stations' => $stations]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('train.stations.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = $request->validate([
            'name' => ['required', 'string'],
            'city' => ['required', 'string'],
        ]);


        $validate['code'] = strtoupper(
                collect(str_split(str_replace(' ', '', $validate['name'])))->only([
                    0,
                    (int)((strlen($validate['name']) - 1) / 2),
                    strlen($validate['name']) - 1
                ])->implode('')
            );

        Station::create($validate);
        return to_route('stations.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Station $station)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Station $station)
    {
        return view('train.stations.edit', ['station' => $station]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Station $station)
    {
        $validate = $request->validate([
            'name' => ['required', 'string'],
            'city' => ['required', 'string'],
        ]);

        $validate['code'] = strtoupper(
                collect(str_split(str_replace(' ', '', $validate['name'])))->only([
                    0,
                    (int)((strlen($validate['name']) - 1) / 2),
                    strlen($validate['name']) - 1
                ])->implode('')
            );

        $station->update($validate);
        return to_route('stations.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Station $station)
    {
        $station->delete();
        return to_route('stations.index');
    }
}
