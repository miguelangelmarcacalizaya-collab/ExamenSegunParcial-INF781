<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // ── PERMISOS GUARD WEB ──────────────────────
        foreach ([
            'ver productos',
            'crear productos',
            'editar productos',
            'eliminar productos',
            'registrar movimiento',
            'aprobar movimiento',
            'gestionar roles',
        ] as $p) {
            Permission::firstOrCreate(['name' => $p, 'guard_name' => 'web']);
        }

        // ── PERMISOS GUARD API ──────────────────────
        foreach ([
            'ver productos',
            'confirmar entrega',
        ] as $p) {
            Permission::firstOrCreate(['name' => $p, 'guard_name' => 'api']);
        }

        // ── ADMIN (web) — todos los permisos web ───
        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $admin->syncPermissions(
            Permission::where('guard_name', 'web')->get()
        );

        // ── SUPERVISOR (web) ────────────────────────
        $supervisor = Role::firstOrCreate(['name' => 'supervisor', 'guard_name' => 'web']);
        $supervisor->syncPermissions(
            Permission::whereIn('name', [
                'ver productos',
                'editar productos',
                'registrar movimiento',
                'aprobar movimiento',
            ])->where('guard_name', 'web')->get()
        );

        // ── ALMACENISTA (web) ───────────────────────
        $almacenista = Role::firstOrCreate(['name' => 'almacenista', 'guard_name' => 'web']);
        $almacenista->syncPermissions(
            Permission::whereIn('name', [
                'ver productos',
                'registrar movimiento',
            ])->where('guard_name', 'web')->get()
        );

        // ── REPARTIDOR (api) ────────────────────────
        $repartidor = Role::firstOrCreate(['name' => 'repartidor', 'guard_name' => 'api']);
        $repartidor->syncPermissions(
            Permission::whereIn('name', [
                'ver productos',
                'confirmar entrega',
            ])->where('guard_name', 'api')->get()
        );
    }
}