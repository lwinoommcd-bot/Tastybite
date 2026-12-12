@extends('layouts.admin')

@section('title', 'Edit Category')
@section('header_title', 'Edit Category')

@section('content')
<div class="mb-6">
    <h2 class="text-lg font-semibold text-zinc-900">Edit Category</h2>
    <p class="mt-1 text-sm text-zinc-500">Category အမည်ကို ပြင်ဆင်ပါ။</p>
</div>

<div class="max-w-2xl bg-white p-6 rounded-xl border border-zinc-200 shadow-sm">
    <!-- Update လုပ်ရန်အတွက် Route ကို id နှင့်တကွ ပို့ပေးရမည် -->
    <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
        @csrf
        @method('PUT') <!-- Update လုပ်ရန် PUT method ကို သုံးရပါမည် -->
        
        <div class="mb-4">
            <label for="name" class="block text-sm font-medium text-zinc-700">Category Name</label>
            <!-- value အကွက်တွင် $category->name ဟုထည့်ထားသဖြင့် မူလအမည် အသင့်ပေါ်နေမည်ဖြစ်သည် -->
            <input type="text" name="name" id="name" value="{{ $category->name }}"
                   class="mt-2 block w-full rounded-lg border-zinc-300 shadow-sm focus:border-zinc-900 focus:ring-zinc-900 sm:text-sm p-2.5 border" 
                   required>
            
            @error('name')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex gap-4 mt-6">
            <button type="submit" class="inline-flex items-center rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-indigo-700">
                Update Category
            </button>
            <a href="{{ route('admin.categories.index') }}" class="inline-flex items-center rounded-xl border border-zinc-300 bg-white px-5 py-2.5 text-sm font-medium text-zinc-700 hover:bg-zinc-50">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection