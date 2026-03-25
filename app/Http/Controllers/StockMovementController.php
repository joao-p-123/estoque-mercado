<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class StockMovementController extends Controller
{
    public function index(): View
    {
        return view('stock-movements.index', [
            'movements' => StockMovement::query()->with('product')->latest('movement_date')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('stock-movements.create', [
            'products' => Product::query()->where('status', true)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'type' => ['required', 'in:entrada,saida,ajuste'],
            'quantity' => ['required', 'integer', 'min:1'],
            'reason' => ['required', 'string', 'max:120'],
            'note' => ['nullable', 'string', 'max:500'],
            'movement_date' => ['required', 'date'],
        ]);

        DB::transaction(function () use ($validated) {
            $product = Product::query()->lockForUpdate()->findOrFail($validated['product_id']);

            $newStock = match ($validated['type']) {
                'entrada' => $product->stock + $validated['quantity'],
                'saida' => $product->stock - $validated['quantity'],
                'ajuste' => $validated['quantity'],
            };

            if ($newStock < 0) {
                throw ValidationException::withMessages([
                    'quantity' => 'Estoque insuficiente para realizar a saida.',
                ]);
            }

            StockMovement::create($validated);
            $product->update(['stock' => $newStock]);
        });

        return redirect()->route('stock-movements.index')->with('success', 'Movimentacao registrada com sucesso.');
    }
}
