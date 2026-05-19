<?php

namespace App\Http\Controllers;

use App\Http\Resources\OrderResource;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $user_id = Auth::user()->id;

        $request['user_id'] = $user_id;

        $orders = Order::with('products')->get();

        return OrderResource::collection($orders);
    }

    public function show(Request $request, int $order_id)
    {
        $user_id = Auth::user()->id;

        $request['user_id'] = $user_id;

        $order = Order::with('products')->where('id', $order_id)->first();

        if (!$order) {
            return response()->json(['status' => 404, 'message' => 'Order Not Found!'], 404);
        }

        return new OrderResource($order);
    }

    public function get_order_products(Request $request, int $order_id)
    {
        $user_id = Auth::user()->id;

        $request['user_id'] = $user_id;

        $order = Order::where('id', $order_id)->first();

        if (!$order) {
            return response()->json(['status' => 404, 'message' => 'Order Not Found!'], 404);
        }

        return response()->json(['status' => 200, 'order_products' => $order->products], 200);
    }

    public function store(Request $request)
    {
        $user_id = Auth::user()->id;

        $validate = $request->validate([
            'total_qauntity' => 'required',
            'total_price' => 'required',
        ]);

        $validate['user_id'] = $user_id;

        $order = Order::create($validate);

        return new OrderResource($order);
    }

    public function add_product_to_order(Request $request, $order_id)
    {
        $user_id = Auth::user()->id;

        $request['user_id'] = $user_id;

        $order = Order::with('products')->where('id', $order_id)->first();

        if (!$order) {
            return response()->json(['status' => 404, 'message' => 'Order Not Found!'], 404);
        }

        $order->products()->attach($request->products_id);

        return response()->json([$order->products], 200);
    }

    public function delete_product_from_order(Request $request, $order_id)
    {
        $user_id = Auth::user()->id;

        $request['user_id'] = $user_id;

        $order = Order::with('products')->where('id', $order_id)->first();

        if (!$order) {
            return response()->json(['status' => 404, 'message' => 'Order Not Found!'], 404);
        }

        $order->products()->detach($request->products_id);

        return response()->json([$order->products], 200);
    }
}
