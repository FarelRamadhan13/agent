<?php

namespace App\Http\Controllers\Bus;

use App\Http\Controllers\Controller;
use App\Models\BusBooking;
use App\Models\BusRoute;
use App\Models\BusSchedule;
use Illuminate\Http\Request;

class BusBookingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('bus.booking.index', [
            'busBooking' => BusBooking::orderBy('payment_method', 'asc')
                            ->orderBy('payment_status', 'asc')
                            ->get()
        ]);
    }

    public function booking(Request $request)
    {

        $busRoute = BusRoute::where('from_city', $request->from_city)
            ->where('to_city', $request->to_city)
            ->first();

        if(!$busRoute) {
            $schedules = [];
        }
        else {
            $schedules = BusSchedule::where('route_id', $busRoute->id)
                ->whereDate('departure_time', $request->date)
                ->get();
        }

        // dd($schedules);

        return view('bus.booking.booking', [
            'routes' => BusRoute::all(),
            'schedules' => $schedules
        ]);
    }

    public function confirm(BusSchedule $busSchedule)
    {
        return view('bus.booking.confirm', ['bs' => $busSchedule]);
    }

    public function pay(BusBooking $busBooking)
    {
        $busBooking->update(['payment_status' => 'paid']);

        return to_route('bus-bookings.index');
    }

    public function cancel(BusBooking $busBooking)
    {
        $busBooking->update([
            'payment_status' => 'failed',
            'status' => 'cancelled'
        ]);

        return to_route('histories.bus');
    }

    public function receipt(BusBooking $busBooking)
    {
        if(auth()->user()->id !== $busBooking->user_id) {
            abort(403, 'Unauthorized action.');
        }
        return view('receipts.bus', ['booking' => $busBooking]);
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
            'schedule_id' => ['required', 'integer'],
            'total_person' => ['required', 'integer'],
            'payment_method' => ['required', 'in:cash,e-money']
        ]);

        $schedule = BusSchedule::find($validated['schedule_id']);

        $validated['total_price'] = $validated['total_person'] * $schedule->price;
        $validated['user_id'] = $request->user()->id;

        BusBooking::create($validated);

        return to_route('histories.bus');
    }

    /**
     * Display the specified resource.
     */
    public function show(BusBooking $busBooking)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(BusBooking $busBooking)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, BusBooking $busBooking)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BusBooking $busBooking)
    {
        //
    }
}
