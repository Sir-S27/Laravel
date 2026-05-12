<?php

namespace App\Http\Controllers;

use App\Models\ProductsSize;
use Illuminate\Http\Request;

class ProdutsSizeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
{
    $data = ProductsSize::all();
    return view('page.produk.button.size')->with([
        'data'       => $data,
        'product_id' => $request->query('product_id')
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
            'size_name'  => 'required',
            'product_id' => 'required',
        ]);

        try {
            ProductsSize::create([
                'product_id' => $request->input('product_id'),
                'size_name'  => $request->input('size_name'),
            ]);

            return redirect()->route('products.show', $request->input('product_id'))
                ->with('success', 'Size berhasil disimpan!');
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
