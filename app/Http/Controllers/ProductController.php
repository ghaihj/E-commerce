<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Http\Resources\ProductResource;
use App\Http\Resources\TagResource;
use App\Models\Market;
use App\Models\Product;
use App\Models\Tag;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();

        return ProductResource::collection($products);
    }

    public function products_tags()
    {
        $products = Product::with('tag')->get();

        return ProductResource::collection($products);
    }

    public function show(int $product_id)
    {
        $product = Product::where('id', $product_id)->first();

        if (!$product) {
            return response()->json(['status' => 404, 'message' => 'Product Not Found'], 404);
        }

        return new ProductResource($product);
    }

    public function new_product(ProductRequest $request, int $tag_id, int $makret_id)
    {
        $user_role = Auth::user()->role;

        if ($user_role != 1) {
            return response()->json(['status' => 403, 'You Dont have Access'], 403);
        }

        $validated = $request->validated();

        if (!Tag::where('id', $tag_id)->first()) {
            return response()->json(['status' => 404, 'message' => 'Tag Not Found!'], 404);
        }

        $validated['tag_id'] = Tag::where('id', $tag_id)->first()->id;

        $validated['market_id'] = Market::where('id', $makret_id)->first()->id;

        if ($request->hasFile('poster')) {
            $validated['poster'] = $request->file('poster')->store('/images', 'public');
        }

        $product = Product::create($validated);

        return new ProductResource($product);
    }

    public function get_product_tag(int $product_id)
    {
        $product = Product::where('id', $product_id)->first();

        if (!$product) {
            return response()->json(['status' => 404, 'message' => 'Product Not Found'], 404);
        }

        return new TagResource($product->tag);
    }

    public function update(ProductRequest $request, int $product_id)
    {
        $user_role = Auth::user()->role;

        if ($user_role != 1) {
            return response()->json(['status' => 403, 'You Dont have Access'], 403);
        }

        $product = Product::where('id', $product_id)->first();

        if (!$product) {
            return response()->json(['status' => 404, 'message' => 'Product Not Found'], 404);
        }

        $validated = $request->validated();

        if ($request->hasFile('poster')) {
            $validated['poster'] = $request->file('poster')->store('/images', 'public');
        }

        $product->update($validated);

        return new ProductResource($product);
    }

    public function destory(int $product_id)
    {
        $user_role = Auth::user()->role;

        if ($user_role != 1) {
            return response()->json(['status' => 403, 'You Dont have Access'], 403);
        }

        $product = Product::where('id', $product_id)->first();

        if (!$product) {
            return response()->json(['status' => 404, 'message' => 'Product Not Found'], 404);
        }
        $product->delete();

        return response()->json(['status' => 200, 'message' => 'Product Deleted.'], 200);
    }
}
