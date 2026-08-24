<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // GET PRODUCTS /api/products
    public function index()
    {
        return Product::all();
    }

    // POST /api/products
    public function store(Request $request)
    {
        $product = Product::create($request->all());
        return response()->json($product, 201);
    }

    // GET ONE PRODUCTE /api/products/id
    public function show($id)
    {
        $product = Product::find($id);
        if ($product === null) {
            return response()->json(["error" => "producte no trobat"]);
        }
        return response()->json($product);
    }

    // PUT ONE PRODUCTE /api/products/id
    public function update(Request $request, $id)
    {
        $product = Product::find($id);
        if ($product === null) {
            return response()->json(["error" => "producte no trobat"]);
        }
        $product->update($request->all());
        return response()->json($product, 200);
    }

    // DELETE ONE PRODUCTE /api/products/id
    public function destroy($id)
    {
        $product = Product::find($id);
        if ($product === null) {
            return response()->json(["error" => "producte no trobat"]);
        }
        $product->delete();
        return response()->json(["deleted" => "ok"]);
    }

    // DELETE /api/products/deleteall
    public function deleteAll()
    {
        Product::truncate();
        return response()->json(["deleted" => "all products deleted"]);
    }
}
