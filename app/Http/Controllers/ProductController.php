<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();

        $products = Product::query()
            ->with(['category', 'supplier'])
            ->when($search, function ($query, $searchTerm) {
                $query->where(function ($subQuery) use ($searchTerm) {
                    $subQuery
                        ->where('name', 'like', "%{$searchTerm}%")
                        ->orWhere('sku', 'like', "%{$searchTerm}%")
                        ->orWhere('barcode', 'like', "%{$searchTerm}%");
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('products.index', compact('products', 'search'));
    }

    public function create(): View
    {
        return view('products.create', $this->formData(new Product()));
    }

    public function store(Request $request): RedirectResponse
    {
        Product::create($this->validateProduct($request));

        return redirect()->route('products.index')->with('success', 'Produto cadastrado com sucesso.');
    }

    public function show(Product $product): View
    {
        $product->load([
            'category',
            'supplier',
            'stockMovements' => fn ($query) => $query->latest('movement_date')->limit(10),
            'saleItems.sale',
        ]);

        return view('products.show', compact('product'));
    }

    public function edit(Product $product): View
    {
        return view('products.edit', $this->formData($product));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $product->update($this->validateProduct($request, $product->id));

        return redirect()->route('products.index')->with('success', 'Produto atualizado com sucesso.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        if ($product->stockMovements()->exists() || $product->saleItems()->exists()) {
            return redirect()->route('products.index')->with('error', 'Nao e possivel excluir um produto com historico de estoque ou vendas.');
        }

        $product->delete();

        return redirect()->route('products.index')->with('success', 'Produto removido com sucesso.');
    }

    private function validateProduct(Request $request, ?int $productId = null): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'sku' => ['required', 'string', 'max:50', 'unique:products,sku,' . $productId],
            'barcode' => ['nullable', 'string', 'max:50', 'unique:products,barcode,' . $productId],
            'description' => ['nullable', 'string', 'max:500'],
            'category_id' => ['required', 'exists:categories,id'],
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'purchase_price' => ['required', 'numeric', 'min:0'],
            'sale_price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'minimum_stock' => ['required', 'integer', 'min:0'],
            'unit' => ['required', 'string', 'max:20'],
            'status' => ['required', 'boolean'],
        ]);

        $validated['barcode'] = $validated['barcode'] ?: null;
        $validated['description'] = $validated['description'] ?: null;

        return $validated;
    }

    private function formData(Product $product): array
    {
        return [
            'product' => $product,
            'categories' => Category::query()->orderBy('name')->get(),
            'suppliers' => Supplier::query()->orderBy('name')->get(),
        ];
    }
}
