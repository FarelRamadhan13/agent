<?php

namespace App\Http\Controllers\Train;

use App\Models\Train;
use App\Models\Station;
use Illuminate\Http\Request;
use App\Models\TrainSchedule;
use App\Http\Controllers\Controller;

class TrainScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $trainSchedules = TrainSchedule::all();
        return view('train.schedules.index', ['trainSchedules' => $trainSchedules]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('train.schedules.create', [
            'trains' => Train::all(),
            'stations' => Station::all()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'train_id' => ['required', 'exists:trains,id'],
            'departure_station_id' => ['required', 'exists:stations,id'],
            'arrival_station_id' => ['required', 'exists:stations,id'],
            'departure_time' => ['required', 'date'],
            'arrival_time' => ['required', 'date', 'after:departure_time'],
            'price' => ['required', 'numeric', 'min:0'],
        ]);

        if ($validated['departure_station_id'] == $validated['arrival_station_id']) {
            return back()->withErrors([
                'arrival_station_id' => 'Stasiun keberangkatan dan tujuan tidak boleh sama.'
            ])->withInput();
        }

        TrainSchedule::create($validated);
        return to_route('train-schedules.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(TrainSchedule $trainSchedule)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TrainSchedule $trainSchedule)
    {
        return view('train.schedules.edit', [
            'trainSchedule' => $trainSchedule,
            'trains' => Train::all(),
            'stations' => Station::all()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, TrainSchedule $trainSchedule)
    {
        $validated = $request->validate([
            'train_id' => ['required', 'exists:trains,id'],
            'departure_station_id' => ['required', 'exists:stations,id'],
            'arrival_station_id' => ['required', 'exists:stations,id'],
            'departure_time' => ['required', 'date'],
            'arrival_time' => ['required', 'date', 'after:departure_time'],
            'price' => ['required', 'numeric', 'min:0'],
        ]);

        if ($validated['departure_station_id'] == $validated['arrival_station_id']) {
            return back()->withErrors([
                'arrival_station_id' => 'Stasiun keberangkatan dan tujuan tidak boleh sama.'
            ])->withInput();
        }

        $trainSchedule->update($validated);
        return to_route('train-schedules.index');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TrainSchedule $trainSchedule)
    {
        $trainSchedule->delete();
        return to_route('train-schedules.index');
    }
}
