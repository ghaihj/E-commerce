<?php

namespace App\Http\Controllers;

use App\Http\Resources\MarketResource;
use App\Http\Resources\ReviewResource;
use App\Models\Market;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MarketController extends Controller
{
    public function index()
    {
        $markets = Market::all();

        return MarketResource::collection($markets);
    }

    public function markets_products()
    {
        $markets = Market::with('products')->get();

        return MarketResource::collection($markets);
    }

    public function markets_reviews()
    {
        $markets = Market::with('reviews')->get();

        return MarketResource::collection($markets);
    }

    public function show(int $market_id)
    {
        $market = Market::where('id', $market_id)->first();

        if (!$market) {
            return response()->json(['status' => 404, 'message' => 'Market Not Found!'], 404);
        }

        return new MarketResource($market);
    }

    public function store(Request $request)
    {
        $user_role = Auth::user()->role;

        if ($user_role != 1) {
            return response()->json(['status' => 403, 'You Dont have Access'], 403);
        }

        $validate = $request->validate([
            'name' => 'required|string|max:110',
            'description' => 'nullable|string',
        ]);

        if (Market::where('name', $request->name)->first()) {
            return response()->json(['status' => 201, 'message' => 'Market Already Exist!'], 201);
        }

        Market::create($validate);

        return response()->json(['status' => 200, 'message' => 'Market Added Successfully.'], 200);
    }

    public function get_reviews_market(int $market_id)
    {
        $market = Market::where('id', $market_id)->first();

        if (!$market) {
            return response()->json(['status' => 404, 'message' => 'Market Not Found!'], 404);
        }

        return response()->json(['status' => 200, 'market_reviews' => $market->reviews], 200);
    }

    public function get_products_market(int $market_id)
    {
        $market = Market::where('id', $market_id)->first();

        if (!$market) {
            return response()->json(['status' => 404, 'message' => 'Market Not Found!'], 404);
        }

        return response()->json(['status' => 200, 'market_products' => $market->products], 200);
    }

    public function add_reviews_to_market(Request $request, int $market_id)
    {
        $validate = $request->validate([
            'rating' => 'required | between:0,5',
            'comment' => 'nullable | string | max:255',
        ]);

        if (!Market::where('id', $market_id)->first()) {
            return response()->json(['status' => 404, 'message' => 'Market Not Found!'], 404);
        }

        $validate['market_id'] = Market::where('id', $market_id)->first()->id;

        $review = Review::create($validate);

        return new ReviewResource($review);
    }
}
