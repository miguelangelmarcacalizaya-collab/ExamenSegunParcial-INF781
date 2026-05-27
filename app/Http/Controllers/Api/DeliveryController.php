<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

class DeliveryController extends Controller
{
    public function confirm($id)
    {
        return response()->json([
            'message' => 'Entrega confirmada',
            'delivery_id' => $id
        ]);
    }
}