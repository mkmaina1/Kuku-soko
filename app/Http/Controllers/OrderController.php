<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Client;
use App\Models\Farmer;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Load all orders with related client and farmer
        $orders = Order::with(['client', 'farmer'])->latest()->get();

        return view('orders.index', compact('orders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $clients = Client::all();
        $farmers = Farmer::all();

        return view('orders.create', compact('clients', 'farmers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'farmer_id' => 'required|exists:farmers,id',
            'status' => 'required|in:pending,completed',
        ]);

        Order::create($request->all());

        return redirect()->route('orders.index')->with('success', 'Order added successfully.');
    }

    public function show(string $id)
    {
        $order = Order::with(['client', 'farmer'])->findOrFail($id);
        return view('orders.show', compact('order'));
    }

    public function edit(string $id)
    {
        $order = Order::findOrFail($id);
        $clients = Client::all();
        $farmers = Farmer::all();

        return view('orders.edit', compact('order', 'clients', 'farmers'));
    }

    public function update(Request $request, string $id)
    {
        $order = Order::findOrFail($id);

        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'farmer_id' => 'required|exists:farmers,id',
            'status' => 'required|in:pending,completed',
        ]);

        $order->update($request->all());

        return redirect()->route('orders.index')->with('success', 'Order updated successfully.');
    }

    public function destroy(string $id)
    {
        $order = Order::findOrFail($id);
        $order->delete();

        return redirect()->route('orders.index')->with('success', 'Order deleted successfully.');
    }
}
