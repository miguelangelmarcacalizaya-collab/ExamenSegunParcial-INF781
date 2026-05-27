<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detalle del Producto
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <p><strong>ID:</strong> {{ $product->id }}</p>
                <p><strong>Nombre:</strong> {{ $product->name }}</p>
                <p><strong>Descripción:</strong> {{ $product->description }}</p>
                <p><strong>Stock:</strong> {{ $product->stock }}</p>
                <p><strong>Precio:</strong> ${{ $product->price }}</p>
                <a href="{{ route('products.index') }}"
                    class="mt-4 inline-block text-blue-600">← Volver</a>
            </div>
        </div>
    </div>
</x-app-layout>