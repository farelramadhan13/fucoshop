<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Order;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Game $game)
    {
        return view('games.show', ['game' => $game]);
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
            'game_id' => ['required', 'integer'],
            'package_id' => ['required', 'integer'],
            'id_game' => ['required', 'integer'],
            'server_game' => ['required', 'integer'],
        ], [
            'package_id.*' => 'Silahkan Pilih Nominal Top Up Terlebih Dahulu'
        ]);

        $createdOrder = Order::where($validated)->latest()->first();    

        if ($createdOrder) {
            return response()->json([
                'success' => true,
                'message' => 'Order has been already created',
                'order'   => $createdOrder,
                'payment_url' => $createdOrder->url,
            ]);
        }

        $package = Package::find($validated['package_id']);

        //JDJ5JDEzJHlKemZZbWs4YmFzQVRwZnguSmtRZi5FQUV2WTlwV1dtNi9lazRtaEhuZXlwclliYjdrdFZp

        $apiKey = base64_encode(config('app.flip.api_key') . ':');
        $response = Http::withHeaders([
            'Content-Type' => 'application/x-www-form-urlencoded',
            'Authorization' => 'Basic ' . $apiKey,
        ])
            ->acceptJson()
            ->asForm()
            ->post('https://bigflip.id/big_sandbox_api/v2/pwf/bill', [
                'title' => 'Top Up ' . $package->name,
                'type' => 'SINGLE',
                'amount' => $package->price,
                'step' => 1,
            ]);

        $response = (object) $response->json();

        $order = [
            ...$validated,
            'title' => $response->title,
            'external_id' => $response->link_id,
            'url' => $response->link_url,
            'amount' => $package->amount,
            'total_price' => $response->amount,
            'status' => 'pending',
        ];

        Order::create($order);

        return redirect()->away('https://'.$response->link_url)->send();
        // exit();

        return response()->json([
            'success' => true,
            'message' => 'Order created successfully',
            'order'   => $order,
            'payment_url' => $response->link_url,
        ]);

        // dd($response);
    }

    public function notification(Request $request)
    {
        $response = $request->data;
        $data = json_decode($response);

        //https://bigflip.id/big_sandbox_api/v2/pwf/:bill_id/bill
        ///https://bigflip.id/big_sandbox_api/v2/pwf/:bill_id/bill?start_date&end_date&pagination&page&sort_by&sort_type

        $apiKey = base64_encode(config('app.flip.api_key') . ':');
        $response = Http::withHeaders([
            'Content-Type' => 'application/x-www-form-urlencoded',
            'Authorization' => 'Basic ' . $apiKey,
        ])
            ->acceptJson()
            ->get('https://bigflip.id/big_sandbox_api/v2/pwf/' . $data->bill_link_id . '/payment');

        $data = json_decode($response);

        // Log::info(json_encode($bill));

        $order = Order::where('external_id', $data->link_id)->first();

        if ($order && $order->status == 'pending') {
            $order->update([
                'status' => strtolower($data->data[0]->status),
                'payment_method' => $data->data[0]->sender_bank
            ]);
        }

        return response()->json('success');
    }

    public function history(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'game_id' => ['required', 'integer'],
            'id_game' => ['required', 'integer'],
            'server_game' => ['required']
        ]);

        if ($validator->fails()) {
            return view('orders.history', [
                'games' => Game::all(),
                'orders' => []
            ])->withErrors($validator);
        }

        $orders = Order::where('game_id', $request->game_id)
            ->where('id_game', $request->id_game)
            ->where('server_game', $request->server_game)
            ->latest()
            ->get();

        return view('orders.history', [
            'games' => Game::all(),
            'orders' => $orders
        ]);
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
