<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Crear Producto
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('products.store') }}">
                    @csrf
                    <div class="mb-4">
                        <label class="block font-medium">Nombre</label>
                        <input type="text" name="name"
                               class="border rounded w-full p-2 mt-1"
                               value="{{ old('name') }}" required>
                        @error('name') <p class="text-red-500">{{ $message }}</p> @enderror
                    </div>
                    <div class="mb-4">
                        <label class="block font-medium">Descripción</label>
                        <textarea name="description"
                                  class="border rounded w-full p-2 mt-1">{{ old('description') }}</textarea>
                    </div>
                    <div class="mb-4">
                        <label class="block font-medium">Stock</label>
                        <input type="number" name="stock"
                               class="border rounded w-full p-2 mt-1"
                               value="{{ old('stock', 0) }}" required>
                    </div>
                    <div class="mb-4">
                        <label class="block font-medium">Precio</label>
                        <input type="number" step="0.01" name="price"
                               class="border rounded w-full p-2 mt-1"
                               value="{{ old('price', 0) }}" required>
                    </div>
                    <button type="submit"
                            class="bg-blue-600 text-white px-4 py-2 rounded">
                        Guardar
                    </button>
                    <a href="{{ route('products.index') }}"
                       class="ml-4 text-gray-600">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>