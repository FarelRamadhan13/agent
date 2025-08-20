<?php

namespace App\Http\Controllers\Train;

use App\Http\Controllers\Controller;
use App\Models\Train;
use Illuminate\Http\Request;

class TrainController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $trains = Train::all();
        return view('train.lists.index', ['trains' => $trains]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('train.lists.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string'],
            'class' => ['required', 'string'],
            'max_passengers' => ['required', 'integer'],
        ]);
        $validated['code'] = (collect(explode(' ', $validated['name']))->map(fn($n) => str_split($n)[0])->implode('') .'-'. rand(111, 999));

        Train::create($validated);
        return to_route('train.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Train $train)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Train $train)
    {
        return view('train.lists.edit', ['train' => $train]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Train $train)
    {
        $validated = $request->validate([
            'name' => ['required', 'string'],
            'class' => ['required', 'string'],
            'max_passengers' => ['required', 'integer'],
        ]);
        $validated['code'] = (collect(explode(' ', $validated['name']))->map(fn($n) => str_split($n)[0])->implode('') .'-'. rand(111, 999));

        $train->update($validated);
        return to_route('train.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Train $train)
    {
        $train->delete();
        return to_route('train.index');
    }
}
