<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Http;

class ProductController extends Controller
{
    
public function fetchFromExternal() {
    $response = Http::get('https://fakestoreapi.com/products');
    $products = $response->json();

    $saved = 0;

    foreach ($products as $item) {
        $product = Product::firstOrNew(['title' => $item['title']]);
        $product->description = $item['description'];
        $product->price = $item['price'];
        $product->category = $item['category'];
        $product->image = $item['image'];
        $product->save();
        $saved++;
    }

    return response()->json([
        'message' => "$saved products fetched and stored",
    ]);
}

  public function index(Request $request)
{
    $query = Product::query();

    if ($request->has('search')) {
        $query->where('title', 'like', '%' . $request->search . '%');
    }

    $products = $query->paginate(5);
    return response()->json($products, 200);
}

   public function store(Request $request)
{
    $request->validate([
        'title' => 'required|unique:products,title',
        'description' => 'nullable',
        'price' => 'required|numeric',
        'category' => 'nullable|string',
        'image' => 'nullable|url',
    ]);

    $product = Product::create($request->all());
    return response()->json($product, 201);
}

  public function show(Product $product)
{
    return response()->json($product, 200);
}



   public function update(Request $request, Product $product)
{
    $request->validate([
        'title' => 'required|unique:products,title,' . $product->id,
        'description' => 'nullable',
        'price' => 'required|numeric',
        'category' => 'nullable|string',
        'image' => 'nullable|url',
    ]);

    $product->update($request->all());
    return response()->json($product, 200);
}


 
  public function destroy(Product $product)
{
    $product->delete();
    return response()->json(['message' => 'Product deleted'], 200);
}

public function toggleStatus($id)
{
    $product = Product::where('id', $id)->first();

    if (!$product) {
        return response()->json([
            'message' => 'Product not found'
        ], 404);
    }

    $product->status = $product->status ? 0 : 1;
    $product->save();

    return response()->json([
        'message' => 'Product status updated successfully',
        'status'  => $product->status ? 'Active' : 'Inactive'
    ]);
}
}
