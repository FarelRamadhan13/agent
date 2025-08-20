<?php

namespace App\Http\Controllers;

use App\Models\Voucher;
use Illuminate\Http\Request;

class VoucherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('vouchers.index', [
            'vouchers' => Voucher::all()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('vouchers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Voucher::create($request->validate([
            'code' => ['required', 'string'],
            'discount_type' => ['required', 'in:amount,percentage'],
            'value' => ['required', 'integer'],
            'expires_at' => ['required', 'date']
        ]));

        return to_route('vouchers.index');
    }

    public function check(Request $request)
    {
        $voucher = Voucher::where('code', $request->voucher_code)
            ->where('expires_at', '>', now())
            ->first();

        if(!$voucher) {
            return back()->withErrors([
                'voucher_code' => "The voucher code doesn't valid"
            ])->withInput();
        }

        return back()->with([
            'voucher' => $voucher
        ])->withInput();
    }

    /**
     * Display the specified resource.
     */
    public function show(Voucher $voucher)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Voucher $voucher)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Voucher $voucher)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Voucher $voucher)
    {
        $voucher->delete();
        return to_route('vouchers.index');
    }
}
