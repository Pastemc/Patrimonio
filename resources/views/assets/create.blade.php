@extends('layouts.app')

@section('title', 'Nuevo Activo')
@section('subtitle', 'Registrar un nuevo activo patrimonial')

@section('content')
<div class="max-w-4xl">
    
    <div class="bg-white rounded-xl shadow-sm p-6">
        <form action="{{ route('assets.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="space-y-8">
                
                <!-- Información Básica -->
                <div>
                    <h3 class="text-lg font-bold text-gray-800 mb-4 pb-2 border-b">Información Básica</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="code" class="block text-sm font-semibold text-gray-700 mb-2">Código <span class="text-red-500">*</span></label>
                            <input type="text" name="code" id="code" value="{{ old('code') }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('code') border-red-500 @enderror">
                            @error('code')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">Nombre <span class="text-red-500">*</span></label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('name') border-red-500 @enderror">
                            @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">Descripción</label>
                            <textarea name="description" id="description" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('description') border-red-500 @enderror">{{ old('description') }}</textarea>
                            @error('description')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Clasificación -->
                <div>
                    <h3 class="text-lg font-bold text-gray-800 mb-4 pb-2 border-b">Clasificación</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label for="category_id" class="block text-sm font-semibold text-gray-700 mb-2">Categoría <span class="text-red-500">*</span></label>
                            <select name="category_id" id="category_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('category_id') border-red-500 @enderror">
                                <option value="">Seleccione...</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="location_id" class="block text-sm font-semibold text-gray-700 mb-2">Ubicación <span class="text-red-500">*</span></label>
                            <select name="location_id" id="location_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('location_id') border-red-500 @enderror">
                                <option value="">Seleccione...</option>
                                @foreach($locations as $location)
                                    <option value="{{ $location->id }}" {{ old('location_id') == $location->id ? 'selected' : '' }}>{{ $location->name }}</option>
                                @endforeach
                            </select>
                            @error('location_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="supplier_id" class="block text-sm font-semibold text-gray-700 mb-2">Proveedor</label>
                            <select name="supplier_id" id="supplier_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('supplier_id') border-red-500 @enderror">
                                <option value="">Seleccione...</option>
                                @foreach($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>{{ $supplier->name }}</option>
                                @endforeach
                            </select>
                            @error('supplier_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Detalles Técnicos -->
                <div>
                    <h3 class="text-lg font-bold text-gray-800 mb-4 pb-2 border-b">Detalles Técnicos</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label for="brand" class="block text-sm font-semibold text-gray-700 mb-2">Marca</label>
                            <input type="text" name="brand" id="brand" value="{{ old('brand') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                        </div>

                        <div>
                            <label for="model" class="block text-sm font-semibold text-gray-700 mb-2">Modelo</label>
                            <input type="text" name="model" id="model" value="{{ old('model') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                        </div>

                        <div>
                            <label for="serial_number" class="block text-sm font-semibold text-gray-700 mb-2">Número de Serie</label>
                            <input type="text" name="serial_number" id="serial_number" value="{{ old('serial_number') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                        </div>
                    </div>
                </div>

                <!-- Información Financiera -->
                <div>
                    <h3 class="text-lg font-bold text-gray-800 mb-4 pb-2 border-b">Información Financiera</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label for="purchase_price" class="block text-sm font-semibold text-gray-700 mb-2">Precio de Compra</label>
                            <input type="number" name="purchase_price" id="purchase_price" value="{{ old('purchase_price') }}" step="0.01" min="0" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                        </div>

                        <div>
                            <label for="purchase_date" class="block text-sm font-semibold text-gray-700 mb-2">Fecha de Compra</label>
                            <input type="date" name="purchase_date" id="purchase_date" value="{{ old('purchase_date') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                        </div>

                        <div>
                            <label for="current_value" class="block text-sm font-semibold text-gray-700 mb-2">Valor Actual</label>
                            <input type="number" name="current_value" id="current_value" value="{{ old('current_value') }}" step="0.01" min="0" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                        </div>
                    </div>
                </div>

                <!-- Estado y Condición -->
                <div>
                    <h3 class="text-lg font-bold text-gray-800 mb-4 pb-2 border-b">Estado y Condición</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="condition" class="block text-sm font-semibold text-gray-700 mb-2">Condición <span class="text-red-500">*</span></label>
                            <select name="condition" id="condition" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                <option value="Excelente" {{ old('condition') == 'Excelente' ? 'selected' : '' }}>Excelente</option>
                                <option value="Bueno" {{ old('condition') == 'Bueno' ? 'selected' : '' }}>Bueno</option>
                                <option value="Regular" {{ old('condition') == 'Regular' ? 'selected' : '' }}>Regular</option>
                                <option value="Malo" {{ old('condition') == 'Malo' ? 'selected' : '' }}>Malo</option>
                                <option value="Inoperativo" {{ old('condition') == 'Inoperativo' ? 'selected' : '' }}>Inoperativo</option>
                            </select>
                        </div>

                        <div>
                            <label for="status" class="block text-sm font-semibold text-gray-700 mb-2">Estado <span class="text-red-500">*</span></label>
                            <select name="status" id="status" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                <option value="Disponible" {{ old('status') == 'Disponible' ? 'selected' : '' }}>Disponible</option>
                                <option value="En Uso" {{ old('status') == 'En Uso' ? 'selected' : '' }}>En Uso</option>
                                <option value="En Mantenimiento" {{ old('status') == 'En Mantenimiento' ? 'selected' : '' }}>En Mantenimiento</option>
                                <option value="De Baja" {{ old('status') == 'De Baja' ? 'selected' : '' }}>De Baja</option>
                            </select>
                        </div>

                        <div class="md:col-span-2">
                            <label for="observations" class="block text-sm font-semibold text-gray-700 mb-2">Observaciones</label>
                            <textarea name="observations" id="observations" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">{{ old('observations') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Imagen -->
                <div>
                    <h3 class="text-lg font-bold text-gray-800 mb-4 pb-2 border-b">Imagen del Activo</h3>
                    <div>
                        <label for="image" class="block text-sm font-semibold text-gray-700 mb-2">Subir Imagen</label>
                        <input type="file" name="image" id="image" accept="image/*" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                        <p class="mt-1 text-xs text-gray-500">Formatos permitidos: JPG, PNG. Tamaño máximo: 2MB</p>
                    </div>
                </div>

            </div>

            <div class="mt-8 flex items-center justify-end space-x-3">
                <a href="{{ route('assets.index') }}" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">
                    Cancelar
                </a>
                <button type="submit" class="px-6 py-2 bg-gradient-to-r from-green-500 to-green-600 text-white font-semibold rounded-lg hover:from-green-600 hover:to-green-700 transition shadow-md">
                    Guardar Activo
                </button>
            </div>
        </form>
    </div>

</div>
@endsection