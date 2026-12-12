<?php

namespace App\Http\Controllers;

use App\Models\Food;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function show($id)
{
    $food = Food::findOrFail($id);
    $relatedFoods = Food::where('id', '!=', $id)->take(3)->get(); // အခြားနှိုင်းယှဉ်ပြရန် မီနူးများ
    
    return view('frontend.product', compact('food', 'relatedFoods'));
}
}
