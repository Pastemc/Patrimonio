@extends('layouts.app')

@section('title', 'Detalle de Movimiento')
@section('subtitle', 'Información del movimiento de activo')

@section('content')
<div class="max-w-4xl">
    
    <div class="bg-white rounded-xl shadow-sm p-6">
        <div class="flex items-start justify-between mb-6">
            <div>
                <h3 class="text-2xl font-bold text-gray-800">Movimiento #{{ $movement->id }}</h3>
                <p class="text-sm text-gray-500 mt-1">Registrado {{ $movement->created_at->format('d/m/Y H:i') }}</p>
            </div>
            <div class="flex space-x-2">
                <a href="{{ route('movements.edit', $movement) }}" class="px-4 py-2 bg-green-50 text-green-600 rounded-lg hover:bg-green-100 transition text-sm font-medium">
                    Editar
                </a>
                <a href="{{ route('movements.index') }}" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition text-sm font-medium">
                    Volver
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="md:col-span-2">
                <label class="text-xs font-semibold text-gray-500 uppercase">Activo</label>
                <div class="mt-2 flex items-center">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-gray-800">{{ $movement->asset->name }}</p>
                        <p class="text-xs text-gray-500">{{ $movement->asset->code }}</p>
                    </div>
                </div>
            </div>

            <div>
                <label class="text-xs font-semibold text-gray-500 uppercase">Tipo de Movimiento</label>
                <p class="mt-2">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                        @if($movement->movement_type == 'Ingreso') bg-green-100 text-green-800
                        @elseif($movement->movement_type == 'Traslado') bg-blue-100 text-blue-800
                        @elseif($movement->movement_type == 'Asignación') bg-purple-100 text-purple-800
                        @else bg-red-100 text-red-800
                        @endif">
                        {{ $movement->movement_type }}
                    </span>
                </p>
            </div>

            <div>
                <label class="text-xs font-semibold text-gray-500 uppercase">Fecha del Movimiento</label>
                <p class="mt-1 text-sm text-gray-800">{{ $movement->movement_date->format('d/m/Y') }}</p>
            </div>

            <div>
                <label class="text-xs font-semibold text-gray-500 uppercase">Ubicación Origen</label>
                <p class="mt-1 text-sm text-gray-800">{{ $movement->fromLocation->name ?? 'N/A' }}</p>
            </div>

            <div>
                <label class="text-xs font-semibold text-gray-500 uppercase">Ubicación Destino</label>
                <div class="mt-1 flex items-center">
                    <svg class="w-4 h-4 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                    <p class="text-sm font-semibold text-gray-800">{{ $movement->toLocation->name }}</p>
                </div>
            </div>

            <div>
                <label class="text-xs font-semibold text-gray-500 uppercase">Registrado Por</label>
                <p class="mt-1 text-sm text-gray-800">{{ $movement->user->name }}</p>
            </div>

            <div>
                <label class="text-xs font-semibold text-gray-500 uppercase">Email Usuario</label>
                <p class="mt-1 text-sm text-gray-800">{{ $movement->user->email }}</p>
            </div>

            <div class="md:col-span-2">
                <label class="text-xs font-semibold text-gray-500 uppercase">Motivo del Movimiento</label>
                <div class="mt-2 p-4 bg-gray-50 rounded-lg">
                    <p class="text-sm text-gray-800">{{ $movement->reason ?? 'Sin motivo especificado' }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Información adicional del activo -->
    <div class="bg-white rounded-xl shadow-sm p-6 mt-6">
        <h4 class="text-lg font-bold text-gray-800 mb-4">Información del Activo</h4>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <label class="text-xs font-semibold text-gray-500 uppercase">Categoría</label>
                <p class="mt-1 text-sm text-gray-800">{{ $movement->asset->category->name }}</p>
            </div>
            <div>
                <label class="text-xs font-semibold text-gray-500 uppercase">Estado Actual</label>
                <p class="mt-1">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                        @if($movement->asset->status == 'Disponible') bg-green-100 text-green-800
                        @elseif($movement->asset->status == 'En Uso') bg-blue-100 text-blue-800
                        @elseif($movement->asset->status == 'En Mantenimiento') bg-yellow-100 text-yellow-800
                        @else bg-red-100 text-red-800
                        @endif">
                        {{ $movement->asset->status }}
                    </span>
                </p>
            </div>
            <div>
                <label class="text-xs font-semibold text-gray-500 uppercase">Valor Actual</label>
                <p class="mt-1 text-sm font-semibold text-green-600">S/. {{ number_format($movement->asset->current_value, 2) }}</p>
            </div>
        </div>
    </div>

</div>
@endsection