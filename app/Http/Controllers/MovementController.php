<?php

namespace App\Http\Controllers;

use App\Models\Movement;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Gate;

class MovementController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:registrar movimiento', only: ['create', 'store']),
            new Middleware('permission:aprobar movimiento', only: ['approve']),
        ];
    }

    public function index()
    {
        $movements = Movement::with(['product', 'user'])->latest()->get();
        return view('movements.index', compact('movements'));
    }

    public function create()
    {
        $products = Product::all();
        return view('movements.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id'   => 'required|exists:products,id',
            'warehouse_id' => 'required|integer',
            'type'         => 'required|in:entrada,salida',
            'quantity'     => 'required|integer|min:1',
        ]);

        $movement = new Movement($request->all());
        $movement->user_id = auth()->id();

        // Usar Gate directamente en vez de $this->authorize()
        if (Gate::denies('registrar', $movement)) {
            abort(403, 'No autorizado para registrar en este almacén.');
        }

        $movement->save();

        return redirect()->route('movements.index')
                         ->with('success', 'Movimiento registrado.');
    }

    public function approve(Movement $movement)
    {
        // Usar Gate directamente en vez de $this->authorize()
        if (Gate::denies('aprobar', $movement)) {
            abort(403, 'No autorizado para aprobar movimientos.');
        }

        $movement->update(['status' => 'aprobado']);

        return redirect()->route('movements.index')
                         ->with('success', 'Movimiento aprobado.');
    }
}