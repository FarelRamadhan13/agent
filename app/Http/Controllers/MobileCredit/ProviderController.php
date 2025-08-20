<?php

namespace App\Http\Controllers\MobileCredit;

use App\Http\Controllers\Controller;
use App\Models\Provider;
use Illuminate\Http\Request;

class ProviderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('mobile-credit.providers.index', ['providers' => Provider::all()]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('mobile-credit.providers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string'],
            'prefixes' => ['required', 'regex:/^(\d{4})(,\d{4})*$/']
        ]);
        $validated['prefixes'] = json_encode(explode(',', $validated['prefixes']));

        Provider::create($validated);

        return to_route('providers.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Provider $provider)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Provider $provider)
    {
        return view('mobile-credit.providers.edit', ['provider' => $provider]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Provider $provider)
    {
        $validated = $request->validate([
            'name' => ['required', 'string'],
            'prefixes' => ['required', 'regex:/^(\d{4})(,\d{4})*$/']
        ]);
        $validated['prefixes'] = json_encode(explode(',', $validated['prefixes']));

        $provider->update($validated);

        return to_route('providers.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Provider $provider)
    {
        $provider->delete();
        return to_route('providers.index');
    }
}
