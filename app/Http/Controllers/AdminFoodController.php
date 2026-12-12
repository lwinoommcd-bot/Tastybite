<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Food;
use Illuminate\Http\Request;

class AdminFoodController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       // Database ထဲမှ အစားအသောက်များကို နောက်ဆုံးထည့်ထားသည့်အရာမှ စ၍ ခေါ်မည်
        $foods = Food::latest()->get(); 
        
        return view('admin.food.index', compact('foods'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       // Category များကို ဖောင်တွင် ရွေးချယ်နိုင်ရန် ဆွဲထုတ်မည်
        $categories = Category::all();
        return view('admin.food.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       // Data များ မှန်/မမှန် စစ်ဆေးခြင်း
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric',
            'image'       => 'nullable|string', // Database တွင် URL များဖြစ်နေသဖြင့် string အဖြစ် လက်ခံမည်
        ]);

        // Database ထဲသို့ သိမ်းခြင်း
        Food::create([
            'category_id' => $request->category_id,
            'name'        => $request->name,
            'description' => $request->description,
            'price'       => $request->price,
            'image'       => $request->image,
        ]);

        return redirect()->route('admin.food.index')
                         ->with('success', 'အစားအသောက်အသစ် အောင်မြင်စွာ ထည့်သွင်းပြီးပါပြီ။');
    
    }

    /**
     * Display the specified resource.
     */
    public function show(Food $food)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Food $food)
    {
        // Category များကို ပြောင်းလဲရွေးချယ်နိုင်ရန် ပြန်ဆွဲထုတ်ပေးရပါမည်
        $categories = Category::all(); 
        return view('admin.food.edit', compact('food', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Food $food)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric',
            'image'       => 'nullable|string',
        ]);

        $food->update([
            'category_id' => $request->category_id,
            'name'        => $request->name,
            'description' => $request->description,
            'price'       => $request->price,
            'image'       => $request->image,
        ]);

        return redirect()->route('admin.food.index')
                         ->with('success', 'အစားအသောက် အချက်အလက်များကို အောင်မြင်စွာ ပြင်ဆင်ပြီးပါပြီ။');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Food $food)
    {
       $food->delete();

        return redirect()->route('admin.food.index')
                         ->with('success', 'အစားအသောက်ကို အောင်မြင်စွာ ဖျက်ပစ်လိုက်ပါပြီ။');
    }
}
