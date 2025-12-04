<?php

namespace App\Http\Controllers;

use App\Models\Variant;
use App\Models\Product;
use Illuminate\Http\Request;

class VariantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $variants = Variant::with('product')->get();

        return view('variants.index', [
            'variants' => $variants
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        return view('variants.form', [
            'variant' => new Variant(),
            'products' => Product::all(),
            'route' => route('variants.store'),
            'method' => 'POST',
            'selectedProduct' => $request->product_id
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'processor' => 'nullable|string',
            'memory' => 'nullable|string',
            'storage' => 'nullable|string',
        ]);

        Variant::create($validated);

        return redirect()->route('products.index')
            ->with('success', 'Varian berhasil ditambahkan');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Variant $variant)
    {
        return view('variants.form', [
            'title' => 'Edit Variant',
            'variant' => $variant,
            'products' => Product::all(),
            'route' => route('variants.update', $variant),
            'method' => 'PUT',
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Variant $variant)
    {
        $validated = $request->validate([
            'name'        => 'required|min:3',
            'description' => 'required|min:5',
            'processor'   => 'required',
            'memory'      => 'required',
            'storage'     => 'required',
            'product_id'  => 'required|integer',
        ]);

        $variant->update($validated);

        return redirect()->route('variants.index')->with('success', 'Variant berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Variant $variant)
    {
        $variant->delete();

        return redirect()->route('variants.index')->with('success', 'Variant berhasil dihapus');
    }
}
