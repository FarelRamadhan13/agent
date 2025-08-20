<?php

namespace App\Http\Controllers\Bus;

use App\Http\Controllers\Controller;
use App\Models\Bus;
use Illuminate\Http\Request;

class BusController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $buses = Bus::all();
        return view('bus.list.index', ['bus' => $buses]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('bus.list.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Bus::create($request->validate([
            'name' => ['required', 'string'],
            'seat_capacity' => ['required', 'integer']
        ]));

        return to_route('bus.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Bus $bus)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Bus $bu)
    {
        return view('bus.list.edit', ['bus' => $bu]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Bus $bu)
    {
        $bu->update($request->validate([
            'name' => ['required', 'string'],
            'seat_capacity' => ['required', 'integer']
        ]));
        return to_route('bus.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Bus $bu)
    {
        $bu->delete();
        return back();
    }
}
