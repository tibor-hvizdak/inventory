<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;

class CarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cars = Car::all();
        return view('cars.index', compact('cars'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('cars.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'is_registered' => 'required|boolean',
            'registration_number' => 'nullable|string|required_if:is_registered,1|max:255',
        ]);

        Car::create($validated);

        return redirect()->route('cars.index')->with('success', 'Auto bolo pridané.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    public function edit(Car $car)
    {
        return view('cars.edit', compact('car'));
    }

    public function update(Request $request, Car $car)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'is_registered' => 'required|boolean',
            'registration_number' => 'nullable|required_if:is_registered,1|string|max:255',
        ]);

        $car->update($validated);

        return redirect()->route('cars.index')->with('success', 'Auto bolo upravené.');
    }

    public function destroy(Car $car)
    {
        $car->delete();

        return redirect()->route('cars.index')->with('success', 'Auto bolo vymazané.');
    }
}
