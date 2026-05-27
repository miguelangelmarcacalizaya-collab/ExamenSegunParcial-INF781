<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Editar Producto
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('products.update', $product) }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-4">
                        <label class="block font-medium">Nombre</label>
                        <input type="text" name="name"
                                class="border rounded w-full p-2 mt-1"
                                value="{{ old('name', $product->name) }}" required>
                    </div>
                    <div class="mb-4">
                        <label class="block font-medium">Descripción</label>
                        <textarea name="description"
                                    class="border rounded w-full p-2 mt-1">{{ old('description', $product->description) }}</textarea>
                    </div>
                    <div class="mb-4">
                        <label class="block font-medium">Stock</label>
                        <input type="number" name="stock"
                                class="border rounded w-full p-2 mt-1"
                                value="{{ old('stock', $product->stock) }}" required>
                    </div>
                    <div class="mb-4">
                        <label class="block font-medium">Precio</label>
                        <input type="number" step="0.01" name="price"
                                class="border rounded w-full p-2 mt-1"
                                value="{{ old('price', $product->price) }}" required>
                    </div>
                    <button type="submit"
                            class="bg-yellow-500 text-white px-4 py-2 rounded">
                        Actualizar
                    </button>
                    <a href="{{ route('products.index') }}"
                        class="ml-4 text-gray-600">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>