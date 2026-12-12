<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Food;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
   public function index()
    {
        $foods = Food::with('category')->take(3)->get();
        return view('frontend.index', compact('foods'));
    }

    // Menu မျက်နှာပြင်အတွက်
    public function menu()
    {
        $foods = Food::with('category')->get();
        $categories = Category::all();        
        return view('frontend.menu', compact('foods', 'categories'));
    }
}
