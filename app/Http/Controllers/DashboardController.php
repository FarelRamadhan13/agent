<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $vouchers = Voucher::where('expires_at', '>', now())->get();
        $orders = DB::table('orders')
            ->select('orderable_type', DB::raw('COUNT(*) as total'))
            ->groupBy('orderable_type')
            ->orderBy('total', 'desc')
            ->get();

        return view('dashboard', ['totalOrders' => $orders, 'vouchers' => $vouchers]);
    }
}
