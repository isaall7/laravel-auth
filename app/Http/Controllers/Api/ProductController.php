<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use storage;


class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $product = Product::latest()->get();
        $item = [
            'success'   =>true,
            'data'      =>$product,
            'message'   => 'List Product',
        ];
        return response()->json($item, 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required',
            'description' => 'required',
            'price'       => 'required|numeric',
            'image'       => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);
    
        $product = new Product;
        $product->name = $request->name;
        $product->description = $request->description;
        $product->price = $request->price;
    
        if($request->hasFile('image')){
            $path = $request->file('image')->store('products', 'public');
            $product->image = $path;
        }
    
        $product->save();
    
        return response()->json([
            'success' => true,
            'data'    => $product,
            'message' => 'Store Product',
        ], 201);
    }
    
    

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product = Product::find($id);
        if (! $product) {
            return response()->json([
                'message' => 'Data Not Found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $product,
            'message' =>'Show Data',
        ], 200);
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'name'        => 'required',
            'description' => 'required',
            'price'       => 'required|numeric',
            'image'       => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);
    
        $product = Product::find($id);
        $product->name = $request->name;
        $product->description = $request->description;
        $product->price = $request->price;
    
        if($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($product->image && storage::disk('public')->exists($product->image)) {
                storage::disk('public')->delete($product->image);
            }
    
            // Upload dan simpan gambar baru
            $path = $request->file('image')->store('products', 'public');
            $product->image = $path;
        }
    
        $product->save();
    
        return response()->json([
            'success' => true,
            'data'    => $product,
            'message' => 'Update Product',
        ], 200);
    }
        

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::find($id);
        if(!$product) {
            return response()->json(['message'=>'Data Not Found'], 404);
        }
        // delete image di storage
        if ($product->image && storage::disk('public')->exists($product->image)) {
                storage::disk('public')->delete($product->image);
    }

    $product->delete();
    return response()->json([
        'success' => true,
        'message' => 'Data Deleted',
    ], 200);
}
}