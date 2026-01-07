<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Farmer;
use App\Models\Agent;
use App\Models\Client;
use App\Models\Order;
use App\Models\Veterinary;

class DashboardController extends Controller
{
    public function index()
    {
        $farmers = Farmer::count();
        $agents = Agent::count();
        $clients = Client::count();
        $orders = Order::count();
        $veterinaries = Veterinary::count();

        return view('dashboard', compact('farmers', 'agents', 'clients', 'orders', 'veterinaries'));
    }
}
