<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Nominal;
use App\Models\Voucher;
use App\Models\DataTopup;
use App\Models\BusBooking;
use App\Models\PlnNominal;
use App\Models\DataPackage;
use App\Models\MobileTopup;
use App\Models\TrainBooking;
use Illuminate\Http\Request;
use GuzzleHttp\Psr7\Response;
use App\Models\ElectricityTopup;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    public function confirm(BusBooking $busBooking)
    {
        return view('orders.confirm', [
            'bb' => $busBooking
        ]);
    }

    public function confirmTrain(TrainBooking $trainBooking)
    {
        return view('orders.confirm-train', [
            'tb' => $trainBooking
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id' => ['required', 'integer'],
            'order_type' => ['required', 'in:bus,mobile-credit,mobile-data,electricity-token,train'],
            'orderable_id' => ['required', 'integer'],
            'voucher_code' => ['required', 'string'],
        ]);

        //UNTUK YANG TABLE ORDERNYA SUDAH DIBUAT
        if($order = Order::find($validated['order_id'])) {
            return redirect()->away('https://'.$order->url)->send();
        }   

        $existingTopup = null;
        //INI TABLE ORDERNYA BELUM DUBUAT
        switch ($validated['order_type']) {
            case 'mobile-credit':
                $existingTopup = MobileTopup::where([
                    ['user_id', $request->user_id],
                    ['phone_number', $request->phone_number],
                    ['provider_id', $request->provider_id],
                    ['nominal_id', $request->nominal_id],
                    ['status', 'pending'],
                ])->latest()->first();
                break;

            case 'mobile-data':
                $existingTopup = DataTopup::where([
                    ['user_id', $request->user_id],
                    ['phone_number', $request->phone_number],
                    ['provider_id', $request->provider_id],
                    ['data_package_id', $request->data_package_id],
                    ['status', 'pending'],
                ])->latest()->first();
                break;

            case 'electricity-token':
                $existingTopup = ElectricityTopup::where([
                    ['user_id', $request->user_id],
                    ['meter_number', $request->meter_number],
                    ['pln_nominal_id', $request->pln_nominal_id],
                    ['status', 'pending'],
                ])->latest()->first();
                break;

        }
        
        if($existingTopup) {
            return redirect()->away('https://'.$existingTopup->order->url)->send();
        }

        switch ($validated['order_type']) {
            case 'bus':
                $order = BusBooking::find($validated['orderable_id']);
                $title = 'Ticket Bus';
                $orderPrice = $order->total_price;
                break;

            case 'mobile-credit':
                $data = [
                    'user_id' => $request->user_id,
                    'phone_number' => $request->phone_number,
                    'provider_id' => $request->provider_id,
                    'nominal_id' => $request->nominal_id,
                ];

                $order = MobileTopup::create($data);
                $title = 'Mobile Topup';
                $orderPrice = Nominal::find($data['nominal_id'])->price;
                break;

            case 'mobile-data':
                $data = [
                    'user_id' => $request->user_id,
                    'phone_number' => $request->phone_number,
                    'provider_id' => $request->provider_id,
                    'data_package_id' => $request->data_package_id,
                ];

                $order = DataTopup::create($data);
                $title = 'Mobile Data Topup';
                $orderPrice = DataPackage::find($data['data_package_id'])->price;
                break;

            case 'electricity-token':
                $data = [
                    'user_id' => $request->user_id,
                    'meter_number' => $request->meter_number,
                    'pln_nominal_id' => $request->pln_nominal_id
                ];

                $order = ElectricityTopup::create($data);
                $title = 'Electricity Token';
                $orderPrice = PlnNominal::find($data['pln_nominal_id'])->price;
                break;

            case 'train':
                $order = TrainBooking::find($validated['orderable_id']);
                $title = 'Train Ticket';
                $orderPrice = $order->total_price;
                break;
        }

        if($validated['voucher_code']) {
            $voucher = Voucher::where('code', $validated['voucher_code'])->first();
            $discount = $voucher->discount_type == 'amount' ? $voucher->value : $order->total_price * $voucher->value / 100;
        }

        $apiKey = base64_encode(config('app.flip.api_key').':');
        $response = Http::withHeaders([
            'Content-Type' => 'application/x-www-form-urlencoded',
            'Authorization' => 'Basic ' . $apiKey,
        ])
        ->acceptJson()
        ->asForm()
        ->post('https://bigflip.id/big_sandbox_api/v2/pwf/bill', [
            'title' => $title,
            'type' => 'SINGLE',
            'amount' => (integer) ($orderPrice - ($discount ?? 0)),
            'step' => 1,
        ]);

        $response = (object) $response->json();

        $data = [
            'orderable_id' => $order->id,
            'orderable_type' => get_class($order),
            'title' => $title,
            'external_id' => $response->link_id,
            'url' => $response->link_url,
            'voucher_code' => $voucher->code ?? null,
            'discount_amount' => $discount ?? null,
            'amount' => $response->amount,     
        ];

        Order::create($data);

        return redirect()->away('https://'.$response->link_url)->send();    

        dd($response);
    }


    public function notification(Request $request)
    {
        $response = $request->data;
        $data = json_decode($response);

        $apiKey = base64_encode(config('app.flip.api_key').':');
        $response = Http::withHeaders([
            'Content-Type' => 'application/x-www-form-urlencoded',
            'Authorization' => 'Basic ' . $apiKey
        ])
        ->acceptJson()
        ->get('https://bigflip.id/big_sandbox_api/v2/pwf/' . $data->bill_link_id . '/payment');

        $data = json_decode($response);

        // Log::info(json_encode($data));

        $order = Order::where('external_id', $data->link_id)->first();

        if($order && $order->status == 'pending') {

            $order->update(['status' => strtolower($data->data[0]->status)]);

            switch (get_class($order->orderable)) {

                case 'App\Models\BusBooking':
                    $order->orderable->update(['payment_status' => 'paid']);
                    break;
                
                case 'App\Models\ElectricityTopup':
                    $order->orderable->update([
                        'status' => 'success',
                        'token_code' => random_int(1000000000000000, 9999999999999999)
                    ]);
                    // Log::info('masuk ke ElectricityTopup');
                    break;

                case 'App\Models\TrainBooking':
                    $order->orderable->update(['payment_status' => 'paid']);
                    break;
                
                default:
                    $order->orderable->update(['status' => 'success']);
                    // Log::info(get_class($order->orderable));
                    break;
            }
        }

        return response()->json('success');
    }

    public function cancel(Order $order)
    {
        $apiKey = base64_encode(config('app.flip.api_key').':');
        $response = Http::withHeaders([
            'Content-Type' => 'application/x-www-form-urlencoded',
            'Authorization' => 'Basic ' . $apiKey,
        ])
        ->acceptJson()
        ->asForm()
        ->put('https://bigflip.id/big_sandbox_api/v2/pwf/'.$order->external_id.'/bill', [
            'status' => 'INACTIVE',
            'is_address_required' => 0,
            'is_phone_number_required' => 0
        ]);

        $response = (object) $response->json();

        $order->orderable->update(['status' => 'failed']);
        return back();

        dd($response);
    }
    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Order $order)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Order $order)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        //
    }
}
