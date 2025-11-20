@extends('layouts.app')

@section('title', 'Reportes')
@section('subtitle', 'Generación de reportes en PDF, Excel y Word')

@section('content')
<div class="space-y-6">
    
    <!-- Estadísticas -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm opacity-90">Total de Activos</p>
                    <p class="text-4xl font-bold mt-2">{{ $totalAssets }}</p>
                </div>
                <div class="w-16 h-16 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm opacity-90">Valor Total</p>
                    <p class="text-4xl font-bold mt-2">S/. {{ number_format($totalValue, 2) }}</p>
                </div>
                <div class="w-16 h-16 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Generador de Reportes -->
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h3 class="text-xl font-bold text-gray-800 mb-6">Generar Reporte Personalizado</h3>
        
        <form action="{{ route('reports.generate') }}" method="POST" id="reportForm">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                <div>
                    <label for="report_type" class="block text-sm font-semibold text-gray-700 mb-2">Tipo de Reporte</label>
                    <select name="report_type" id="report_type" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                        <option value="">Seleccione...</option>
                        <option value="general">General (Todos los Activos)</option>
                        <option value="category">Por Categoría</option>
                        <option value="location">Por Ubicación</option>
                        <option value="status">Por Estado</option>
                    </select>
                </div>

                <div>
                    <label for="format" class="block text-sm font-semibold text-gray-700 mb-2">Formato</label>
                    <div class="grid grid-cols-3 gap-3">
                        <label class="relative flex items-center justify-center p-3 border-2 border-gray-300 rounded-lg cursor-pointer hover:border-green-500 transition">
                            <input type="radio" name="format" value="pdf" class="sr-only" required>
                            <div class="text-center">
                                <svg class="w-8 h-8 mx-auto text-red-600" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8l-6-6z"/>
                                    <path d="M14 2v6h6"/>
                                    <path fill="white" d="M10 11h4v1h-4zM10 13h4v1h-4zM10 15h2v1h-2z"/>
                                </svg>
                                <span class="text-xs font-medium mt-1 block">PDF</span>
                            </div>
                        </label>

                        <label class="relative flex items-center justify-center p-3 border-2 border-gray-300 rounded-lg cursor-pointer hover:border-green-500 transition">
                            <input type="radio" name="format" value="excel" class="sr-only" required>
                            <div class="text-center">
                                <svg class="w-8 h-8 mx-auto text-green-600" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8l-6-6z"/>
                                    <path d="M14 2v6h6"/>
                                </svg>
                                <span class="text-xs font-medium mt-1 block">Excel</span>
                            </div>
                        </label>

                        <label class="relative flex items-center justify-center p-3 border-2 border-gray-300 rounded-lg cursor-pointer hover:border-green-500 transition">
                            <input type="radio" name="format" value="word" class="sr-only" required>
                            <div class="text-center">
                                <svg class="w-8 h-8 mx-auto text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8l-6-6z"/>
                                    <path d="M14 2v6h6"/>
                                </svg>
                                <span class="text-xs font-medium mt-1 block">Word</span>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Filtro por Categoría -->
                <div id="categoryFilter" class="hidden">
                    <label for="category_id" class="block text-sm font-semibold text-gray-700 mb-2">Categoría</label>
                    <select name="category_id" id="category_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                        <option value="">Seleccione una categoría...</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }} ({{ $category->assets_count }} activos)</option>
                        @endforeach
                    </select>
                </div>

                <!-- Filtro por Ubicación -->
                <div id="locationFilter" class="hidden">
                    <label for="location_id" class="block text-sm font-semibold text-gray-700 mb-2">Ubicación</label>
                    <select name="location_id" id="location_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                        <option value="">Seleccione una ubicación...</option>
                        @foreach($locations as $location)
                            <option value="{{ $location->id }}">{{ $location->name }} ({{ $location->assets_count }} activos)</option>
                        @endforeach
                    </select>
                </div>

                <!-- Filtro por Estado -->
                <div id="statusFilter" class="hidden">
                    <label for="status" class="block text-sm font-semibold text-gray-700 mb-2">Estado</label>
                    <select name="status" id="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                        <option value="">Seleccione un estado...</option>
                        <option value="Disponible">Disponible</option>
                        <option value="En Uso">En Uso</option>
                        <option value="En Mantenimiento">En Mantenimiento</option>
                        <option value="De Baja">De Baja</option>
                    </select>
                </div>

            </div>

            <div class="mt-8 flex justify-end">
                <button type="submit" class="px-6 py-3 bg-gradient-to-r from-green-500 to-green-600 text-white font-semibold rounded-lg hover:from-green-600 hover:to-green-700 transition shadow-md">
                    <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Generar Reporte
                </button>
            </div>
        </form>
    </div>

    <!-- Reportes Rápidos por Categoría -->
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h3 class="text-xl font-bold text-gray-800 mb-6">Reportes Rápidos por Categoría</h3>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($categories as $category)
            <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition">
                <div class="flex items-start justify-between mb-3">
                    <div>
                        <h4 class="font-semibold text-gray-800">{{ $category->name }}</h4>
                        <p class="text-sm text-gray-500">{{ $category->assets_count }} activos</p>
                    </div>
                    <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                        </svg>
                    </div>
                </div>
                <div class="flex space-x-2">
                    <a href="{{ route('reports.category', ['category' => $category->id, 'format' => 'pdf']) }}" class="flex-1 text-center px-3 py-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition text-xs font-medium">
                        PDF
                    </a>
                    <a href="{{ route('reports.category', ['category' => $category->id, 'format' => 'excel']) }}" class="flex-1 text-center px-3 py-2 bg-green-50 text-green-600 rounded-lg hover:bg-green-100 transition text-xs font-medium">
                        Excel
                    </a>
                    <a href="{{ route('reports.category', ['category' => $category->id, 'format' => 'word']) }}" class="flex-1 text-center px-3 py-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition text-xs font-medium">
                        Word
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const reportType = document.getElementById('report_type');
    const categoryFilter = document.getElementById('categoryFilter');
    const locationFilter = document.getElementById('locationFilter');
    const statusFilter = document.getElementById('statusFilter');

    reportType.addEventListener('change', function() {
        categoryFilter.classList.add('hidden');
        locationFilter.classList.add('hidden');
        statusFilter.classList.add('hidden');

        if (this.value === 'category') {
            categoryFilter.classList.remove('hidden');
        } else if (this.value === 'location') {
            locationFilter.classList.remove('hidden');
        } else if (this.value === 'status') {
            statusFilter.classList.remove('hidden');
        }
    });

    // Estilo para radio buttons seleccionados
    document.querySelectorAll('input[name="format"]').forEach(radio => {
        radio.addEventListener('change', function() {
            document.querySelectorAll('input[name="format"]').forEach(r => {
                r.closest('label').classList.remove('border-green-500', 'bg-green-50');
            });
            if (this.checked) {
                this.closest('label').classList.add('border-green-500', 'bg-green-50');
            }
        });
    });
});
</script>
@endsection