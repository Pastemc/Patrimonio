<?php

namespace App\Http\Controllers;

use App\Models\AssetMovement;
use App\Models\Asset;
use App\Models\Location;
use Illuminate\Http\Request;

class AssetMovementController extends Controller
{
    public function index()
    {
        $movements = AssetMovement::with(['asset', 'fromLocation', 'toLocation', 'user'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        return view('movements.index', compact('movements'));
    }

    public function create()
    {
        $assets = Asset::orderBy('name')->get();
        $locations = Location::where('is_active', true)->get();
        
        return view('movements.create', compact('assets', 'locations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'asset_id' => 'required|exists:assets,id',
            'from_location_id' => 'nullable|exists:locations,id',
            'to_location_id' => 'required|exists:locations,id',
            'movement_type' => 'required|in:Ingreso,Traslado,Asignación,Baja',
            'reason' => 'nullable|string',
            'movement_date' => 'required|date'
        ]);

        $validated['user_id'] = auth()->id();

        AssetMovement::create($validated);

        // Actualizar ubicación del activo
        $asset = Asset::find($validated['asset_id']);
        $asset->update(['location_id' => $validated['to_location_id']]);

        return redirect()->route('movements.index')
            ->with('success', 'Movimiento registrado exitosamente.');
    }

    public function show(AssetMovement $movement)
    {
        $movement->load(['asset', 'fromLocation', 'toLocation', 'user']);
        return view('movements.show', compact('movement'));
    }

    public function edit(AssetMovement $movement)
    {
        $assets = Asset::orderBy('name')->get();
        $locations = Location::where('is_active', true)->get();
        
        return view('movements.edit', compact('movement', 'assets', 'locations'));
    }

    public function update(Request $request, AssetMovement $movement)
    {
        $validated = $request->validate([
            'asset_id' => 'required|exists:assets,id',
            'from_location_id' => 'nullable|exists:locations,id',
            'to_location_id' => 'required|exists:locations,id',
            'movement_type' => 'required|in:Ingreso,Traslado,Asignación,Baja',
            'reason' => 'nullable|string',
            'movement_date' => 'required|date'
        ]);

        $movement->update($validated);

        return redirect()->route('movements.index')
            ->with('success', 'Movimiento actualizado exitosamente.');
    }

    public function destroy(AssetMovement $movement)
    {
        $movement->delete();

        return redirect()->route('movements.index')
            ->with('success', 'Movimiento eliminado exitosamente.');
    }
}