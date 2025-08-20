<?php

namespace App\Http\Controllers\Bus;

use Carbon\Carbon;
use App\Models\Bus;
use App\Models\BusRoute;
use App\Models\BusSchedule;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class BusScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('bus.schedules.index', ['busSchedules' => BusSchedule::all()]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('bus.schedules.create', [
            'buses' => Bus::all(),
            'routes' => BusRoute::all(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'bus_id' => ['required', 'integer'],
            'route_id' => ['required', 'integer'],
            'departure_time' => ['required', 'date'],
            'price' => ['required', 'integer']
        ]);

        $existing = BusSchedule::where('bus_id', $request->bus_id)
            ->whereBetween('departure_time', [
                Carbon::parse($request->departure_time)->subHours(2),
                Carbon::parse($request->departure_time)->addHours(2)
            ])->exists();

        if($existing) {
            return back()->withErrors([
                'bus_id' => 'Bus ini sudah memiliki jadwal dekat waktu tersebut.'
            ])->withInput();
        }

        BusSchedule::create($validated);

        return to_route('bus-schedules.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(BusSchedule $busSchedule)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(BusSchedule $busSchedule)
    {
        return view('bus.schedules.edit', [
            'busSchedule' => $busSchedule,
            'buses' => Bus::all(),
            'routes' => BusRoute::all()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, BusSchedule $busSchedule)
    {
        $validated = $request->validate([
            'departure_time' => ['required', 'date'],
            'price' => ['required', 'integer']
        ]);

        $existing = BusSchedule::whereNot('id', $busSchedule->id)
            ->where('bus_id', $busSchedule->bus_id)
            ->where('route_id', $busSchedule->route_id)
            ->whereBetween('departure_time', [
                Carbon::parse($request->departure_time)->subHours(2),
                Carbon::parse($request->departure_time)->addHours(2)
            ])->exists();

        if($existing) {
            return back()->withErrors([
                'bus_id' => 'Bus ini sudah memiliki jadwal dekat waktu tersebut.'
            ])->withInput();
        }
                
        $busSchedule->update($validated);

        return to_route('bus-schedules.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BusSchedule $busSchedule)
    {
        $busSchedule->delete();
        return to_route('bus-schedules.index');
    }
}
