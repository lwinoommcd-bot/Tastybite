<?php

namespace App\Http\Controllers;

use App\Models\Food;
use Illuminate\Http\Request;

class CartController extends Controller
{
 
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('frontend.cart', compact('cart'));
    }

//     // Cart 
//     public function addToCart($id)
//     {
//         $food = Food::findOrFail($id);
//         $cart = session()->get('cart', []);

//         // အကယ်၍ ပစ္စည်းက Cart ထဲမှာ ရှိပြီးသားဆိုရင် အရေအတွက် (quantity) ကို ၁ တိုးမည်
//         if (isset($cart[$id])) {
//             $cart[$id]['quantity']++;
//         } else {
//             // မရှိသေးရင် အသစ်ထည့်မည်
//             $cart[$id] = [
//                 "name" => $food->name,
//                 "price" => $food->price,
//                 "image" => $food->image,
//                 "quantity" => 1
//             ];
//         }

//         session()->put('cart', $cart);

//         return redirect()->back()->with('success', 'Food added to cart successfully!');
//     }

//     // အရေအတွက် ၁ ခု တိုးရန် (+)
// public function increment($id)
// {
//     $cart = session()->get('cart', []);

//     if (isset($cart[$id])) {
//         $cart[$id]['quantity']++;
//         session()->put('cart', $cart);
//     }

//     return redirect()->back();
// }

// // အရေအတွက် ၁ ခု လျှော့ရန် (-)
// public function decrement($id)
// {
//     $cart = session()->get('cart', []);

//     if (isset($cart[$id])) {
//         $cart[$id]['quantity']--;

//         // အကယ်၍ အရေအတွက်က 0 သို့မဟုတ် အောက်ရောက်သွားရင် Cart ထဲမှ ဖယ်ရှားမည်
//         if ($cart[$id]['quantity'] <= 0) {
//             unset($cart[$id]);
//         }

//         session()->put('cart', $cart);
//     }

//     return redirect()->back();
// }
}
