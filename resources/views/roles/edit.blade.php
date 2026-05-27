<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Editar Rol: {{ $role->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('roles.update', $role) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block font-medium">Nombre del Rol</label>
                        <input type="text" name="name"
                               class="border rounded w-full p-2 mt-1"
                               value="{{ old('name', $role->name) }}"
                               {{ $role->name === 'admin' ? 'readonly' : '' }}
                               required>
                        @if($role->name === 'admin')
                            <p class="text-gray-500 text-sm mt-1">
                                El nombre del rol admin no puede modificarse.
                            </p>
                        @endif
                        @error('name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-2">Permisos (guard web)</label>
                        <div class="grid grid-cols-2 gap-2">
                            @foreach($permissions as $permission)
                                <label class="flex items-center gap-2">
                                    <input type="checkbox"
                                           name="permissions[]"
                                           value="{{ $permission->id }}"
                                           {{ in_array($permission->id, $rolePermissions) ? 'checked' : '' }}>
                                    {{ $permission->name }}
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <button type="submit"
                            class="bg-yellow-500 text-white px-4 py-2 rounded">
                        Actualizar Rol
                    </button>
                    <a href="{{ route('roles.index') }}"
                       class="ml-4 text-gray-600">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>