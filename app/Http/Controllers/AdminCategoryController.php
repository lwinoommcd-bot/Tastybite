<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class AdminCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Database ထဲက Category အားလုံးကို ယူမည်
        $categories = Category::latest()->get();

        // Admin View ဖိုင်ဆီသို့ Data ပို့ပေးမည်
        return view('admin.category.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.category.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Data မှန်/မမှန် စစ်ဆေးခြင်း (Validation)
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
        ]);

        // Database ထဲသို့ အသစ်ထည့်ခြင်း
        Category::create([
            'name' => $request->name,
        ]);

        // အောင်မြင်ကြောင်း စာသားဖြင့် မူလစာမျက်နှာသို့ ပြန်ပို့ခြင်း
        return redirect()->route('admin.categories.index')
            ->with('success', 'Category Added..');
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        return view('admin.category.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $request->validate([
            // နာမည်တူမရှိစေရန် စစ်ဆေးသော်လည်း၊ မိမိလက်ရှိ ID ကိုတော့ ချန်လှပ်ထားမည်
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
        ]);

        $category->update([
            'name' => $request->name,
        ]);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category Updated..');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category Deleted.');
    }
}
