<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Http\Resources\ProductResource;
use App\Http\Resources\TagResource;
use App\Models\Market;
use App\Models\Product;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TagController extends Controller
{
    public function index()
    {
        $tags = Tag::all();

        return TagResource::collection($tags);
    }

    public function show(int $tag_id)
    {
        $tag = Tag::where('id', $tag_id)->first();

        if (!$tag) {
            return response()->json(['status' => 404, 'message' => 'Tag Not Found!'], 404);
        }

        return new TagResource($tag);
    }

    public function tag_products(int $tag_id)
    {
        $tag = Tag::where('id', $tag_id)->first();

        if (!$tag) {
            return response()->json(['status' => 404, 'message' => 'Tag Not Found!'], 404);
        }

        return ProductResource::collection($tag->products);
    }

    public function store(Request $request)
    {
        $user_role = Auth::user()->role;

        if ($user_role != 1) {
            return response()->json(['status' => 403, 'You Dont have Access'], 403);
        }

        $validate = $request->validate([
            'name' => 'required | string | max:110',
        ]);

        if (Tag::where('name', $request->name)->first()) {
            return response()->json(['status' => 200, 'message' => 'This Tag Already Exist'], 200);
        }

        $tag = Tag::create($validate);

        return new TagResource($tag);
    }

    public function update(Request $request, int $tag_id)
    {
        $user_role = Auth::user()->role;

        if ($user_role != 1) {
            return response()->json(['status' => 403, 'You Dont have Access'], 403);
        }

        $validate = $request->validate([
            'name' => 'required | string | max:110',
        ]);

        if (Tag::where('name', $request->name)->first()) {
            return response()->json(['status' => 200, 'message' => 'This Tag Already Exist'], 200);
        }

        $tag = Tag::where('id', $tag_id)->first();

        if (!$tag) {
            return response()->json(['status' => 404, 'message' => 'Tag Not Found!'], 404);
        }

        $tag->update($validate);

        return new TagResource($tag);
    }

    public function destroy(int $tag_id)
    {
        $user_role = Auth::user()->role;

        if ($user_role != 1) {
            return response()->json(['status' => 403, 'You Dont have Access'], 403);
        }

        $tag = Tag::where('id', $tag_id)->first();

        if (!$tag) {
            return response()->json(['status' => 404, 'message' => 'Tag Not Found!'], 404);
        }

        $tag->delete();

        return response()->json(['status' => 200, 'message' => 'Tag Deleted'], 200);
    }
}
