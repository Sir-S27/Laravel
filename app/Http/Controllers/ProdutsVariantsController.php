<?php

namespace App\Http\Controllers;

use App\Models\Products;
use App\Models\ProductsVariants;
use Illuminate\Http\Request;

class ProdutsVariantsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = ProductsVariants::with('product')->get();
        $products = Products::all();

        return view('page.produk.button.variants')->with([
            'data' => $data,
            'products' => $products,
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
            'product_id' => 'required',
            'color_name' => 'required',
            'color_code' => 'required',
        ]);

        try {
            ProductsVariants::create([
                'product_id' => $request->input('product_id'),
                'color_name' => $request->input('color_name'),
                'color_code' => $request->input('color_code'),
            ]);

            return redirect()->route('products.show', $request->input('product_id'))
                ->with('success', 'Variant berhasil disimpan!');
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
