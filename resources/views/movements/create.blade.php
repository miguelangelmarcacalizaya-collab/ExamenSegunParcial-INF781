<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Registrar Movimiento
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('movements.store') }}">
                    @csrf

                    <div class="mb-4">
                        <label class="block font-medium">Producto</label>
                        <select name="product_id"
                                class="border rounded w-full p-2 mt-1" required>
                            <option value="">-- Seleccionar --</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}">
                                    {{ $product->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium">ID de Almacén</label>
                        <input type="number" name="warehouse_id"
                               class="border rounded w-full p-2 mt-1"
                               value="{{ old('warehouse_id') }}" required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium">Tipo</label>
                        <select name="type"
                                class="border rounded w-full p-2 mt-1" required>
                            <option value="entrada">Entrada</option>
                            <option value="salida">Salida</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium">Cantidad</label>
                        <input type="number" name="quantity" min="1"
                               class="border rounded w-full p-2 mt-1"
                               value="{{ old('quantity') }}" required>
                    </div>

                    <button type="submit"
                            class="bg-blue-600 text-white px-4 py-2 rounded">
                        Registrar
                    </button>
                    <a href="{{ route('movements.index') }}"
                       class="ml-4 text-gray-600">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>