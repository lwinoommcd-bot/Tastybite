<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    // အော်ဒါစာရင်းများကို ပြသရန်
    public function index()
    {
        // နောက်ဆုံးဝင်ထားတဲ့ အော်ဒါကို အပေါ်ဆုံးမှာ ပြမည်
        $orders = Order::latest()->get();
        return view('admin.orders.index', compact('orders'));
    }
    // အော်ဒါ အသေးစိတ်ကို ကြည့်ရှုရန်
    public function show(Order $order)
    {
        // အကယ်၍ သင့်တွင် OrderItem model နှင့် relationship ချိတ်ထားပါက အောက်ပါအတိုင်း ခေါ်နိုင်ပါသည်
       $order->load('items.food');
        
        return view('admin.orders.show', compact('order'));
    }

    // အော်ဒါ၏ Status ကို ပြောင်းလဲရန်
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|string',
        ]);

        $order->update([
            'status' => $request->status,
        ]);

        return redirect()->back()->with('success', 'Order #' . $order->order_number . ' updated Status');
    }
}
