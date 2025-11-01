<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Part;
use App\Models\Car; 

class PartController extends Controller
{
    public function index() {
        $parts = Part::with('car')->get();
        $cars = Car::all();
        return view('parts.index', compact('parts', 'cars'));
    }

    public function create()
    {
        $cars = Car::all();
        return view('parts.create', compact('cars'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'serialnumber' => 'required|unique:parts,serialnumber',
            'car_id' => 'required|exists:cars,id',
        ]);

        Part::create($request->all());

        return redirect()->route('parts.index')->with('success', 'Diel bol pridaný.');
    }

    public function edit(Part $part)
    {
        $cars = Car::all();
        return view('parts.edit', compact('part', 'cars'));
    }

    public function update(Request $request, Part $part)
    {
        $request->validate([
            'name' => 'required',
            'serialnumber' => 'required|unique:parts,serialnumber,' . $part->id,
            'car_id' => 'required|exists:cars,id',
        ]);

        $part->update($request->all());

        return redirect()->route('parts.index')->with('success', 'Diel bol upravený.');
    }

    public function destroy(Part $part)
    {
        $part->delete();
        return redirect()->route('parts.index')->with('success', 'Diel bol odstránený.');
    }
}
