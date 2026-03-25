<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\StockMovement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SaleController extends Controller
{
    public function index(): View
    {
        return view('sales.index', [
            'sales' => Sale::query()->with('items.product')->latest('sale_date')->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('sales.create', [
            'products' => Product::query()->where('status', true)->where('stock', '>', 0)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => ['nullable', 'string', 'max:120'],
            'payment_method' => ['required', 'string', 'max:50'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['nullable', 'exists:products,id'],
            'items.*.quantity' => ['nullable', 'integer', 'min:1'],
        ]);

        $items = collect($validated['items'])
            ->filter(fn ($item) => ! empty($item['product_id']) && ! empty($item['quantity']))
            ->values();

        if ($items->isEmpty()) {
            throw ValidationException::withMessages([
                'items' => 'Informe ao menos um item valido para a venda.',
            ]);
        }

        $requestedByProduct = $items
            ->groupBy('product_id')
            ->map(fn ($group) => $group->sum('quantity'));

        DB::transaction(function () use ($validated, $items, $requestedByProduct) {
            $saleDate = now();

            $sale = Sale::create([
                'user_id' => auth()->id(),
                'customer_name' => $validated['customer_name'] ?? null,
                'payment_method' => $validated['payment_method'],
                'discount' => (float) ($validated['discount'] ?? 0),
                'sale_date' => $saleDate,
                'notes' => $validated['notes'] ?? null,
                'total' => 0,
            ]);

            $total = 0;

            foreach ($requestedByProduct as $productId => $requestedQuantity) {
                $product = Product::query()->lockForUpdate()->findOrFail($productId);

                if ($product->stock < $requestedQuantity) {
                    throw ValidationException::withMessages([
                        'items' => "Estoque insuficiente para o produto {$product->name}. Disponivel: {$product->stock}.",
                    ]);
                }
            }

            foreach ($items as $itemData) {
                $product = Product::query()->lockForUpdate()->findOrFail($itemData['product_id']);

                $subtotal = $product->sale_price * $itemData['quantity'];

                $sale->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $itemData['quantity'],
                    'unit_price' => $product->sale_price,
                    'subtotal' => $subtotal,
                ]);

                $product->decrement('stock', $itemData['quantity']);

                StockMovement::create([
                    'product_id' => $product->id,
                    'type' => 'saida',
                    'quantity' => $itemData['quantity'],
                    'reason' => 'Venda registrada',
                    'note' => 'Venda #' . $sale->id,
                    'movement_date' => $saleDate,
                ]);

                $total += $subtotal;
            }

            $sale->update([
                'total' => max($total - (float) ($validated['discount'] ?? 0), 0),
            ]);
        });

        return redirect()->route('sales.index')->with('success', 'Venda registrada com sucesso.');
    }

    public function show(Sale $sale): View
    {
        $sale->load('items.product', 'user');

        return view('sales.show', compact('sale'));
    }
}
