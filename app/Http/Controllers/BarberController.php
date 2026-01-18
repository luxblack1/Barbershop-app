<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barber;

class BarberController extends Controller
{
    /**
     * Display a listing of barbers.
     */
    public function index()
    {
        $barbers = Barber::all();
        return view('barbers.index', compact('barbers'));
    }

    /**
     * Show the form for creating a new barber.
     */
    public function create()
    {
        return view('barbers.create');
    }

    /**
     * Store a newly created barber in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'barber_name' => 'required|string|max:100',
            'skill_level' => 'nullable|string|max:50',
        ]);

        Barber::create($request->all());

        return redirect()->route('barbers.index')->with('success', 'Data barber berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified barber.
     */
    public function edit(Barber $barber)
    {
        return view('barbers.edit', compact('barber'));
    }

    /**
     * Update the specified barber in storage.
     */
    public function update(Request $request, Barber $barber)
    {
        $request->validate([
            'barber_name' => 'required|string|max:100',
            'skill_level' => 'nullable|string|max:50',
        ]);

        $barber->update($request->all());

        return redirect()->route('barbers.index')->with('success', 'Data barber berhasil diperbarui!');
    }

    /**
     * Remove the specified barber from storage.
     */
    public function destroy(Barber $barber)
    {
        $barber->delete();

        return redirect()->route('barbers.index')->with('success', 'Data barber berhasil dihapus!');
    }
}
