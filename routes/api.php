<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Product;

Route::middleware('auth:sanctum')->group(function () {

    Route::get('/me', function (Request $request) {
        $user = $request->user();
        return [
            'id'    => $user->id,
            'name'  => $user->name,
            'roles' => $user->getRoleNames(),
            'all_permissions' => $user->getAllPermissions()->map(function ($p) {
                return ['name' => $p->name, 'guard' => $p->guard_name];
            }),
            'has_ver_productos' => $user->hasPermissionTo('ver productos', 'api'),
            'can_via_role'      => $user->hasRole('repartidor', 'api'),
        ];
    });

    // GET /api/products — requiere permiso 'ver productos' guard api
    Route::get('/products', function (Request $request) {
        if (!$request->user()->hasPermissionTo('ver productos', 'api')) {
            return response()->json(['message' => 'No autorizado.'], 403);
        }
        return Product::all();
    });

    // POST /api/deliveries/{id}/confirm — requiere permiso 'confirmar entrega' guard api
    Route::post('/deliveries/{id}/confirm', function (Request $request, $id) {
        if (!$request->user()->hasPermissionTo('confirmar entrega', 'api')) {
            return response()->json(['message' => 'No autorizado.'], 403);
        }
        return response()->json([
            'message'     => 'Entrega confirmada',
            'delivery_id' => $id,
        ]);
    });

});