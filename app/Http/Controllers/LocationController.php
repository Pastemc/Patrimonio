<?php

namespace App\Http\Controllers;

use App\Models\Location;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function index()
    {
        $locations = Location::withCount('assets')->orderBy('name')->get();
        return view('locations.index', compact('locations'));
    }

    public function create()
    {
        return view('locations.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:locations',
            'building' => 'nullable|string|max:255',
            'floor' => 'nullable|string|max:255',
            'area' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        Location::create($validated);

        return redirect()->route('locations.index')
            ->with('success', 'Ubicación creada exitosamente.');
    }

    public function show(Location $location)
    {
        $location->load('assets');
        return view('locations.show', compact('location'));
    }

    public function edit(Location $location)
    {
        return view('locations.edit', compact('location'));
    }

    public function update(Request $request, Location $location)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:locations,code,' . $location->id,
            'building' => 'nullable|string|max:255',
            'floor' => 'nullable|string|max:255',
            'area' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        $location->update($validated);

        return redirect()->route('locations.index')
            ->with('success', 'Ubicación actualizada exitosamente.');
    }

    public function destroy(Location $location)
    {
        if ($location->assets()->count() > 0) {
            return redirect()->route('locations.index')
                ->with('error', 'No se puede eliminar la ubicación porque tiene activos asociados.');
        }

        $location->delete();

        return redirect()->route('locations.index')
            ->with('success', 'Ubicación eliminada exitosamente.');
    }
}