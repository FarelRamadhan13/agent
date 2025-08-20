<?php

namespace App\Http\Controllers\Train;

use App\Models\Station;
use App\Models\TrainBooking;
use Illuminate\Http\Request;
use App\Models\TrainSchedule;
use App\Http\Controllers\Controller;

class TrainBookingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $trainBookings = TrainBooking::all();
        return view('train.bookings.index', ['trainBookings' => $trainBookings]);
    }

    public function booking(Request $request)
    {
        $trainSchedules = TrainSchedule::where('departure_station_id', $request->departure_station_id)
            ->where('arrival_station_id', $request->arrival_station_id)
            ->whereDate('departure_time', $request->date)
            ->get();

        return view('train.bookings.booking', [
            'schedules' => $trainSchedules,
            'stations' => Station::all()
        ]);
    }

    public function confirm(TrainSchedule $trainSchedule)
    {
        $availableSeats = $trainSchedule->seatAvailable();
        return view('train.bookings.confirm', [
            'trainSchedule' => $trainSchedule,
            'availableSeats' => $availableSeats
        ]);
    }

    public function cancel(TrainBooking $trainBooking)
    {
        $trainBooking->update([
            'payment_status' => 'failed',
            'status' => 'cancelled'
        ]);

        return to_route('histories.train');
    }

    public function receipt(TrainBooking $trainBooking)
    {
        if (auth()->user()->id !== $trainBooking->user_id) {
            abort(403, 'Unauthorized action.');
        }
        return view('receipts.train', ['booking' => $trainBooking]);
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
        $validated = $request->validate([
            'schedule_id' => 'required|exists:train_schedules,id',
            'total_passengers' => 'required|integer|min:1',
            'payment_method' => 'required|string',
        ]);

        $trainSchedule = TrainSchedule::findOrFail($validated['schedule_id']);

        if ($trainSchedule->seatAvailable() < $validated['total_passengers']) {
            return redirect()->back()->withErrors(['message' => 'Not enough seats available']);
        }

        $validated['total_price'] = $trainSchedule->price * $validated['total_passengers'];
        $validated['user_id'] = $request->user()->id;

        TrainBooking::create($validated);
        return to_route('histories.train');
    }

    /**
     * Display the specified resource.
     */
    public function show(TrainBooking $trainBooking)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TrainBooking $trainBooking)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, TrainBooking $trainBooking)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TrainBooking $trainBooking)
    {
        //
    }
}
