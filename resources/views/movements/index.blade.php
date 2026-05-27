<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Movimientos
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="bg-green-100 text-green-800 p-4 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @can('registrar movimiento')
                <a href="{{ route('movements.create') }}"
                   class="bg-blue-600 text-white px-4 py-2 rounded mb-4 inline-block">
                    + Registrar Movimiento
                </a>
            @endcan

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b">
                            <th class="py-2">Producto</th>
                            <th class="py-2">Usuario</th>
                            <th class="py-2">Almacén</th>
                            <th class="py-2">Tipo</th>
                            <th class="py-2">Cantidad</th>
                            <th class="py-2">Estado</th>
                            <th class="py-2">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($movements as $movement)
                        <tr class="border-b">
                            <td class="py-2">{{ $movement->product->name }}</td>
                            <td class="py-2">{{ $movement->user->name }}</td>
                            <td class="py-2">{{ $movement->warehouse_id }}</td>
                            <td class="py-2">{{ $movement->type }}</td>
                            <td class="py-2">{{ $movement->quantity }}</td>
                            <td class="py-2">
                                <span class="{{ $movement->status === 'aprobado' ? 'text-green-600' : 'text-yellow-600' }}">
                                    {{ $movement->status }}
                                </span>
                            </td>
                            <td class="py-2">
                                @can('aprobar', $movement)
                                    @if($movement->status === 'pendiente')
                                        <form method="POST"
                                              action="{{ route('movements.approve', $movement) }}">
                                            @csrf
                                            <button class="text-green-600">Aprobar</button>
                                        </form>
                                    @endif
                                @endcan
                            </td>
                        </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-4 text-center text-gray-500">
                                    No hay movimientos registrados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>