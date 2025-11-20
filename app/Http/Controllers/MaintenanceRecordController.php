<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceRecord;
use App\Models\Asset;
use Illuminate\Http\Request;

class MaintenanceRecordController extends Controller
{
    public function index()
    {
        $maintenances = MaintenanceRecord::with(['asset', 'user'])
            ->orderBy('maintenance_date', 'desc')
            ->paginate(20);
        
        return view('maintenance.index', compact('maintenances'));
    }

    public function create()
    {
        $assets = Asset::orderBy('name')->get();
        
        return view('maintenance.create', compact('assets'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'asset_id' => 'required|exists:assets,id',
            'maintenance_type' => 'required|in:Preventivo,Correctivo,Predictivo',
            'description' => 'required|string',
            'cost' => 'nullable|numeric|min:0',
            'maintenance_date' => 'required|date',
            'next_maintenance_date' => 'nullable|date|after:maintenance_date',
            'performed_by' => 'nullable|string|max:255',
            'status' => 'required|in:Pendiente,En Proceso,Completado,Cancelado'
        ]);

        $validated['user_id'] = auth()->id();

        MaintenanceRecord::create($validated);

        return redirect()->route('maintenance.index')
            ->with('success', 'Mantenimiento registrado exitosamente.');
    }

    public function show(MaintenanceRecord $maintenance)
    {
        $maintenance->load(['asset', 'user']);
        return view('maintenance.show', compact('maintenance'));
    }

    public function edit(MaintenanceRecord $maintenance)
    {
        $assets = Asset::orderBy('name')->get();
        
        return view('maintenance.edit', compact('maintenance', 'assets'));
    }

    public function update(Request $request, MaintenanceRecord $maintenance)
    {
        $validated = $request->validate([
            'asset_id' => 'required|exists:assets,id',
            'maintenance_type' => 'required|in:Preventivo,Correctivo,Predictivo',
            'description' => 'required|string',
            'cost' => 'nullable|numeric|min:0',
            'maintenance_date' => 'required|date',
            'next_maintenance_date' => 'nullable|date|after:maintenance_date',
            'performed_by' => 'nullable|string|max:255',
            'status' => 'required|in:Pendiente,En Proceso,Completado,Cancelado'
        ]);

        $maintenance->update($validated);

        return redirect()->route('maintenance.index')
            ->with('success', 'Mantenimiento actualizado exitosamente.');
    }

    public function destroy(MaintenanceRecord $maintenance)
    {
        $maintenance->delete();

        return redirect()->route('maintenance.index')
            ->with('success', 'Mantenimiento eliminado exitosamente.');
    }
}