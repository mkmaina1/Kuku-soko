<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FarmerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Temporary demo data (replace later with DB)
        $farmers = [
            [
                'name' => 'John Kamau',
                'location' => 'Nakuru',
                'birds' => 450,
                'status' => 'active',
            ],
            [
                'name' => 'Mary Wanjiku',
                'location' => 'Kiambu',
                'birds' => 320,
                'status' => 'inactive',
            ],
        ];

        return view('farmers.index', compact('farmers'));
    }
}
