<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Gestión de Roles
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="bg-green-100 text-green-800 p-4 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 text-red-800 p-4 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif

            <a href="{{ route('roles.create') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded mb-4 inline-block">
                + Crear Rol
            </a>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b">
                            <th class="py-2">Rol</th>
                            <th class="py-2">Guard</th>
                            <th class="py-2">Permisos</th>
                            <th class="py-2">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($roles as $role)
                        <tr class="border-b">
                            <td class="py-2 font-medium">{{ $role->name }}</td>
                            <td class="py-2">{{ $role->guard_name }}</td>
                            <td class="py-2 text-sm text-gray-600">
                                {{ $role->permissions->pluck('name')->join(', ') ?: '—' }}
                            </td>
                            <td class="py-2 flex gap-2 items-center">
                                <a href="{{ route('roles.edit', $role) }}"
                                   class="text-yellow-600">Editar</a>

                                @if($role->name !== 'admin')
                                    <form method="POST"
                                          action="{{ route('roles.destroy', $role) }}"
                                          onsubmit="return confirm('¿Eliminar rol?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-red-600">Eliminar</button>
                                    </form>
                                @else
                                    <span class="text-gray-400 text-sm">(protegido)</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-4 text-center text-gray-500">
                                    No hay roles registrados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>