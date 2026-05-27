<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RoleController extends Controller implements HasMiddleware
{
    // Solo usuarios con permiso 'gestionar roles' pueden acceder
    public static function middleware(): array
    {
        return [
            new Middleware('permission:gestionar roles'),
        ];
    }

    // GET /roles — listar roles del guard web
    public function index()
    {
        $roles = Role::where('guard_name', 'web')->with('permissions')->get();
        return view('roles.index', compact('roles'));
    }

    // GET /roles/create
    public function create()
    {
        $permissions = Permission::where('guard_name', 'web')->get();
        return view('roles.create', compact('permissions'));
    }

    // POST /roles
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255|unique:roles,name',
            'permissions' => 'nullable|array',
        ]);

        $role = Role::create([
            'name'       => $request->name,
            'guard_name' => 'web',
        ]);

        if ($request->permissions) {
            $role->syncPermissions(
                Permission::whereIn('id', $request->permissions)
                          ->where('guard_name', 'web')
                          ->get()
            );
        }

        // Refrescar caché de permisos (Parte E - punto 15)
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        return redirect()->route('roles.index')
                         ->with('success', 'Rol creado correctamente.');
    }

    // GET /roles/{role}/edit
    public function edit(Role $role)
    {
        $permissions    = Permission::where('guard_name', 'web')->get();
        $rolePermissions = $role->permissions->pluck('id')->toArray();
        return view('roles.edit', compact('role', 'permissions', 'rolePermissions'));
    }

    // PUT /roles/{role}
    public function update(Request $request, Role $role)
    {
        $request->validate([
            'name'        => 'required|string|max:255|unique:roles,name,' . $role->id,
            'permissions' => 'nullable|array',
        ]);

        // Impedir renombrar el rol admin
        if ($role->name === 'admin') {
            return redirect()->route('roles.index')
                             ->with('error', 'No se puede modificar el nombre del rol admin.');
        }

        $role->update(['name' => $request->name]);

        $role->syncPermissions(
            Permission::whereIn('id', $request->permissions ?? [])
                      ->where('guard_name', 'web')
                      ->get()
        );

        // Refrescar caché de permisos (Parte E - punto 15)
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        return redirect()->route('roles.index')
                         ->with('success', 'Rol actualizado correctamente.');
    }

    // DELETE /roles/{role}
    public function destroy(Role $role)
    {
        // Punto 16 — Impedir eliminar el rol 'admin'
        if ($role->name === 'admin') {
            return redirect()->route('roles.index')
                             ->with('error', 'El rol admin es crítico y no puede eliminarse.');
        }

        $role->delete();

        // Refrescar caché de permisos (Parte E - punto 15)
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        return redirect()->route('roles.index')
                         ->with('success', 'Rol eliminado correctamente.');
    }
}