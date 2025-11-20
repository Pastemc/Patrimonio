@extends('layouts.app')

@section('title', 'Editar Movimiento')
@section('subtitle', 'Modificar información del movimiento')

@section('content')
<div class="max-w-3xl">
    
    <div class="bg-white rounded-xl shadow-sm p-6">
        <form action="{{ route('movements.update', $movement) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="space-y-6">
                
                <div>
                    <label for="asset_id" class="block text-sm font-semibold text-gray-700 mb-2">Activo <span class="text-red-500">*</span></label>
                    <select name="asset_id" id="asset_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('asset_id') border-red-500 @enderror">
                        <option value="">Seleccione un activo...</option>
                        @foreach($assets as $asset)
                            <option value="{{ $asset->id }}" {{ old('asset_id', $movement->asset_id) == $asset->id ? 'selected' : '' }}>
                                {{ $asset->code }} - {{ $asset->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('asset_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="movement_type" class="block text-sm font-semibold text-gray-700 mb-2">Tipo de Movimiento <span class="text-red-500">*</span></label>
                    <select name="movement_type" id="movement_type" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('movement_type') border-red-500 @enderror">
                        <option value="">Seleccione...</option>
                        <option value="Ingreso" {{ old('movement_type', $movement->movement_type) == 'Ingreso' ? 'selected' : '' }}>Ingreso</option>
                        <option value="Traslado" {{ old('movement_type', $movement->movement_type) == 'Traslado' ? 'selected' : '' }}>Traslado</option>
                        <option value="Asignación" {{ old('movement_type', $movement->movement_type) == 'Asignación' ? 'selected' : '' }}>Asignación</option>
                        <option value="Baja" {{ old('movement_type', $movement->movement_type) == 'Baja' ? 'selected' : '' }}>Baja</option>
                    </select>
                    @error('movement_type')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="from_location_id" class="block text-sm font-semibold text-gray-700 mb-2">Ubicación Origen</label>
                        <select name="from_location_id" id="from_location_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('from_location_id') border-red-500 @enderror">
                            <option value="">N/A</option>
                            @foreach($locations as $location)
                                <option value="{{ $location->id }}" {{ old('from_location_id', $movement->from_location_id) == $location->id ? 'selected' : '' }}>{{ $location->name }}</option>
                            @endforeach
                        </select>
                        @error('from_location_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="to_location_id" class="block text-sm font-semibold text-gray-700 mb-2">Ubicación Destino <span class="text-red-500">*</span></label>
                        <select name="to_location_id" id="to_location_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('to_location_id') border-red-500 @enderror">
                            <option value="">Seleccione...</option>
                            @foreach($locations as $location)
                                <option value="{{ $location->id }}" {{ old('to_location_id', $movement->to_location_id) == $location->id ? 'selected' : '' }}>{{ $location->name }}</option>
                            @endforeach
                        </select>
                        @error('to_location_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="movement_date" class="block text-sm font-semibold text-gray-700 mb-2">Fecha de Movimiento <span class="text-red-500">*</span></label>
                    <input type="date" name="movement_date" id="movement_date" value="{{ old('movement_date', $movement->movement_date->format('Y-m-d')) }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('movement_date') border-red-500 @enderror">
                    @error('movement_date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="reason" class="block text-sm font-semibold text-gray-700 mb-2">Motivo del Movimiento</label>
                    <textarea name="reason" id="reason" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('reason') border-red-500 @enderror">{{ old('reason', $movement->reason) }}</textarea>
                    @error('reason')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <div class="mt-8 flex items-center justify-end space-x-3">
                <a href="{{ route('movements.index') }}" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">
                    Cancelar
                </a>
                <button type="submit" class="px-6 py-2 bg-gradient-to-r from-green-500 to-green-600 text-white font-semibold rounded-lg hover:from-green-600 hover:to-green-700 transition shadow-md">
                    Actualizar Movimiento
                </button>
            </div>
        </form>
    </div>

</div>
@endsection