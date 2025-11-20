@extends('layouts.app')

@section('title', 'Detalle de Ubicación')
@section('subtitle', $location->name)

@section('content')
<div class="space-y-6">
    
    <div class="bg-white rounded-xl shadow-sm p-6">
        <div class="flex items-start justify-between mb-6">
            <div>
                <h3 class="text-2xl font-bold text-gray-800">{{ $location->name }}</h3>
                <p class="text-sm font-mono text-gray-500 mt-1">{{ $location->code }}</p>
            </div>
            <div class="flex space-x-2">
                <a href="{{ route('locations.edit', $location) }}" class="px-4 py-2 bg-green-50 text-green-600 rounded-lg hover:bg-green-100 transition text-sm font-medium">
                    Editar
                </a>
                <a href="{{ route('locations.index') }}" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition text-sm font-medium">
                    Volver
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <label class="text-xs font-semibold text-gray-500 uppercase">Edificio</label>
                <p class="mt-1 text-sm text-gray-800">{{ $location->building ?? 'N/A' }}</p>
            </div>

            <div>
                <label class="text-xs font-semibold text-gray-500 uppercase">Piso</label>
                <p class="mt-1 text-sm text-gray-800">{{ $location->floor ?? 'N/A' }}</p>
            </div>

            <div>
                <label class="text-xs font-semibold text-gray-500 uppercase">Área</label>
                <p class="mt-1 text-sm text-gray-800">{{ $location->area ?? 'N/A' }}</p>
            </div>

            <div class="md:col-span-2">
                <label class="text-xs font-semibold text-gray-500 uppercase">Dirección</label>
                <p class="mt-1 text-sm text-gray-800">{{ $location->address ?? 'N/A' }}</p>
            </div>

            <div>
                <label class="text-xs font-semibold text-gray-500 uppercase">Estado</label>
                <p class="mt-1">
                    @if($location->is_active)
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                        Activo
                    </span>
                    @else
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                        Inactivo
                    </span>
                    @endif
                </p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6">
        <h4 class="text-lg font-bold text-gray-800 mb-4">Activos en esta Ubicación ({{ $location->assets->count() }})</h4>
        
        @if($location->assets->count() > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Código</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Nombre</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Categoría</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Estado</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Valor</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-600 uppercase">Acciones</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($location->assets as $asset)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-mono text-gray-900">{{ $asset->code }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-800">{{ $asset->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $asset->category->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                @if($asset->status == 'Disponible') bg-green-100 text-green-800
                                @elseif($asset->status == 'En Uso') bg-blue-100 text-blue-800
                                @elseif($asset->status == 'En Mantenimiento') bg-yellow-100 text-yellow-800
                                @else bg-red-100 text-red-800
                                @endif">
                                {{ $asset->status }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">S/. {{ number_format($asset->current_value, 2) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                            <a href="{{ route('assets.show', $asset) }}" class="text-blue-600 hover:text-blue-800 font-medium">
                                Ver detalles
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center py-8">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
            </svg>
            <p class="mt-2 text-sm text-gray-500">No hay activos en esta ubicación</p>
        </div>
        @endif
    </div>

</div>
@endsection