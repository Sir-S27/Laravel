<?php

namespace App\Http\Controllers;

use App\Models\ProductImage;
use App\Models\ProductsVariants;
use Illuminate\Http\Request;

class ProductImageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = ProductImage::all();
        $variant = ProductsVariants::all();
        return view('page.produk.button.image')->with([
            'data' => $data,
            'variant' => $variant
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
{
    $request->validate([
        'variant_id' => 'required',
        'image_url'  => 'required',
        'is_primary' => 'required',
    ]);

    try {
        ProductImage::create([
            'variant_id' => $request->input('variant_id'),
            'image_url'  => $request->input('image_url'),
            'is_primary' => $request->input('is_primary'),
        ]);

        // Ambil product_id dari variant yang dipilih
        $variant = ProductsVariants::find($request->input('variant_id'));

        return redirect()->route('products.show', $variant->product_id)
            ->with('success', 'Image berhasil disimpan!');

    } catch (\Exception $e) {
        return redirect()->back()
            ->with('error', $e->getMessage())
            ->withInput();
    }
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
