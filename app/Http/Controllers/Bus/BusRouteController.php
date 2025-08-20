<?php

namespace App\Http\Controllers\Bus;

use App\Http\Controllers\Controller;
use App\Models\BusRoute;
use Illuminate\Http\Request;

class BusRouteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('bus.routes.index', ['busRoutes' => BusRoute::all()]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('bus.routes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        BusRoute::create($request->validate([
            'from_city' => ['required', 'string'],
            'to_city' => ['required', 'string'],
        ]));

        return to_route('bus-routes.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(BusRoute $busRoute)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(BusRoute $busRoute)
    {
        return view('bus.routes.edit', ['busRoute' => $busRoute]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, BusRoute $busRoute)
    {
        $busRoute->update($request->validate([
            'from_city' => ['required', 'string'],
            'to_city' => ['required', 'string'],
        ]));

        return to_route('bus-routes.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BusRoute $busRoute)
    {
        $busRoute->delete();
        return to_route('bus-routes.index');
    }
}
