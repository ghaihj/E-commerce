<?php

namespace App\Http\Controllers;

use App\Http\Resources\ReviewResource;
use App\Models\Market;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = Review::with('market')->get();

        return ReviewResource::collection($reviews);
    }

    public function show(int $review_id)
    {
        $review = Review::with('market')->where('id', $review_id)->first();

        if (!$review) {
            return response()->json(['status' => 404, 'message' => 'Review Not Found!'], 404);
        }

        return new ReviewResource($review);
    }

    public function update(Request $request, int $review_id)
    {
        $validate = $request->validate([
            'rating' => 'required | between:0,5',
            'comment' => 'nullable | string | max:255',
        ]);

        $review = Review::with('market')->where('id', $review_id)->first();

        if (!$review) {
            return response()->json(['status' => 404, 'message' => 'Review Not Found!'], 404);
        }

        $review->update($validate);

        return new ReviewResource($review);
    }

    public function destroy(int $review_id)
    {
        $review = Review::with('market')->where('id', $review_id)->first();

        if (!$review) {
            return response()->json(['status' => 404, 'message' => 'Review Not Found!'], 404);
        }

        $review->delete();

        return response()->json(['status' => 201, 'message' => 'Review Deleted!'], 201);
    }
}
