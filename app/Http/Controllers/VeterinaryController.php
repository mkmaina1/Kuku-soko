<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Veterinary;

class VeterinaryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $veterinaries = Veterinary::latest()->get();
        return view('veterinaries.index', compact('veterinaries'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('veterinaries.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'license_number' => 'nullable|string|max:255',
            'location' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
        ]);

        Veterinary::create([
            'user_id' => auth()->id(),
            'name' => $request->name,
            'license_number' => $request->license_number,
            'location' => $request->location,
            'phone' => $request->phone,
            'status' => 'active',
        ]);

        return redirect()
            ->route('veterinaries.index')
            ->with('success', 'Veterinary registered successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Veterinary $veterinary)
    {
        return view('veterinaries.show', compact('veterinary'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Veterinary $veterinary)
    {
        return view('veterinaries.edit', compact('veterinary'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Veterinary $veterinary)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'license_number' => 'nullable|string|max:255',
            'location' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'status' => 'required|in:active,inactive',
        ]);

        $veterinary->update($request->all());

        return redirect()
            ->route('veterinaries.index')
            ->with('success', 'Veterinary updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Veterinary $veterinary)
    {
        $veterinary->delete();

        return redirect()
            ->route('veterinaries.index')
            ->with('success', 'Veterinary deleted successfully.');
    }
}
