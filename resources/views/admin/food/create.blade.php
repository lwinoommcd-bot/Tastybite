@extends('layouts.admin')

@section('title', 'Add Food')
@section('header_title', 'Add New Food')

@section('content')
<div class="mb-6">
    <h2 class="text-lg font-semibold text-zinc-900">Add New Food</h2>
</div>

<div class="max-w-2xl bg-white p-6 rounded-xl border border-zinc-200 shadow-sm">
    <form action="{{ route('admin.food.store') }}" method="POST">
        @csrf
        
        <!-- Category ရွေးချယ်ရန် -->
        <div class="mb-4">
            <label for="category_id" class="block text-sm font-medium text-zinc-700">Category</label>
            <select name="category_id" id="category_id" class="mt-2 block w-full rounded-lg border-zinc-300 shadow-sm focus:border-zinc-900 focus:ring-zinc-900 sm:text-sm p-2.5 border" required>
                <option value="">Select a Category</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
            @error('category_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <!-- Food Name -->
        <div class="mb-4">
            <label for="name" class="block text-sm font-medium text-zinc-700">Food Name</label>
            <input type="text" name="name" id="name" class="mt-2 block w-full rounded-lg border-zinc-300 shadow-sm focus:border-zinc-900 focus:ring-zinc-900 sm:text-sm p-2.5 border" required>
            @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <!-- Price -->
        <div class="mb-4">
            <label for="price" class="block text-sm font-medium text-zinc-700">Price (MMK)</label>
            <input type="number" step="0.01" name="price" id="price" class="mt-2 block w-full rounded-lg border-zinc-300 shadow-sm focus:border-zinc-900 focus:ring-zinc-900 sm:text-sm p-2.5 border" placeholder="e.g. 15000" required>
            @error('price') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <!-- Description -->
        <div class="mb-4">
            <label for="description" class="block text-sm font-medium text-zinc-700">Description</label>
            <textarea name="description" id="description" rows="3" class="mt-2 block w-full rounded-lg border-zinc-300 shadow-sm focus:border-zinc-900 focus:ring-zinc-900 sm:text-sm p-2.5 border"></textarea>
            @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <!-- Image URL -->
        <div class="mb-4">
            <label for="image" class="block text-sm font-medium text-zinc-700">Image URL</label>
            <input type="text" name="image" id="image" class="mt-2 block w-full rounded-lg border-zinc-300 shadow-sm focus:border-zinc-900 focus:ring-zinc-900 sm:text-sm p-2.5 border" placeholder="https://example.com/image.jpg">
            <p class="mt-1 text-xs text-zinc-500">ပုံလင့်ခ် (URL) ကို ထည့်သွင်းပါ။</p>
        </div>

        <div class="flex gap-4 mt-6">
            <button type="submit" class="inline-flex items-center rounded-xl bg-zinc-900 px-5 py-2.5 text-sm font-medium text-white hover:bg-zinc-800">
                Save Food
            </button>
            <a href="{{ route('admin.food.index') }}" class="inline-flex items-center rounded-xl border border-zinc-300 bg-white px-5 py-2.5 text-sm font-medium text-zinc-700 hover:bg-zinc-50">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection