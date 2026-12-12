<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        //Data 
        $request->validate([
            'customerName' => 'required|string|max:255',
            'phone' => 'required|string|max:50',
            'orderType' => 'required|string',
            'total' => 'required|numeric',
            'items' => 'required|string',
        ]);

        try {
            DB::beginTransaction();
            $tableNumber = $request->orderType === 'Takeaway' ? null : $request->table;

            //Orders 
            $order = Order::create([
                'user_id' => Auth::id(),
                'order_number' => 'TB-' . random_int(100000, 999999),
                'customer_name' => $request->customerName,
                'phone_number' => $request->phone,
                'order_type' => $request->orderType,
                'table_number' => $tableNumber,
                'total_amount' => $request->total,
                'status' => 'Pending',
                'special_note' => $request->note,
            ]);

            //Order Items 
            $items = json_decode($request->items, true);

            if ($items) {
                foreach ($items as $item) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'food_id' => $item['id'],
                        'quantity' => $item['qty'],
                        'price' => $item['price'],
                    ]);
                }
            }

            DB::commit();

            return redirect()->route('orders.success', $order->id)->with('success', 'Order placed successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }

    public function success(Order $order)
    {
        return view('frontend.success', compact('order'));
    }

    public function index()
    {
        // Database 
        $orders = Order::where('user_id', Auth::id())->with('items')->latest()->get();

        return view('frontend.my-orders', compact('orders'));
    }

    public function track(Order $order)
    {// Order 
        $order->load('items.food');

        return view('frontend.track-order', compact('order'));
    }
}
