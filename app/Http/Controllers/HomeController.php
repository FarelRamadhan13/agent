<?php

namespace App\Http\Controllers;

use App\Models\Voucher;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $vouchers = Voucher::where('expires_at', '>', now())->get();
        return view('home', [
            'vouchers' => $vouchers
        ]);
    }
}
