<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ProductController extends Controller
{
    public function index(): View
    {
        $products = Product::ordered()->paginate(20);

        $stats = [
            'total' => Product::active()->count(),
            'available' => Product::active()->where('stock_status', 'available')->count(),
            'low' => Product::active()->where('stock_status', 'low')->count(),
            'out_of_stock' => Product::active()->where('stock_status', 'out_of_stock')->count(),
        ];

        return view('products.index', compact('products', 'stats'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'is_active' => 'boolean',
            'sort_order' => 'integer|min:0',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $product = Product::create($validated);

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'Produto Criado',
            'details' => "Produto \"{$product->name}\" cadastrado. Estoque: {$product->stock_quantity}.",
        ]);

        return redirect()->route('products.index')
            ->with('success', "Produto \"{$product->name}\" cadastrado!");
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'is_active' => 'boolean',
            'sort_order' => 'integer|min:0',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $product->update($validated);

        return redirect()->route('products.index')
            ->with('success', "Produto \"{$product->name}\" atualizado!");
    }

    public function destroy(Product $product): RedirectResponse
    {
        $name = $product->name;
        $product->delete();

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'Produto Excluído',
            'details' => "Produto \"{$name}\" removido.",
        ]);

        return redirect()->route('products.index')
            ->with('success', "Produto \"{$name}\" removido.");
    }
}
