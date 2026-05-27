<?php

namespace App\Policies;

use App\Models\Movement;
use App\Models\User;

class MovementPolicy
{
    // Admin puede hacer todo
    public function before(User $user, string $ability): bool|null
    {
        if ($user->hasRole('admin')) {
            return true;
        }
        return null;
    }

    // 'aprobar movimiento': solo quien tenga ese permiso
    public function aprobar(User $user, Movement $movement): bool
    {
        return $user->hasPermissionTo('aprobar movimiento');
    }

    // 'registrar movimiento': almacenista solo en SU almacén
    public function registrar(User $user, Movement $movement): bool
    {
        // supervisor puede en cualquier almacén
        if ($user->hasPermissionTo('aprobar movimiento')) {
            return true;
        }

        // almacenista solo en su almacén
        if ($user->hasPermissionTo('registrar movimiento')) {
            // si no tiene warehouse_id asignado, permite cualquier almacén
            if (is_null($user->warehouse_id)) {
                return true;
            }
            return $user->warehouse_id === $movement->warehouse_id;
        }

        return false;
    }
}