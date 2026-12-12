@extends('layouts.admin')

@section('title', 'Edit Food')
@section('header_title', 'Edit Food Item')

@section('content')
<div class="mb-6">
    <h2 class="text-lg font-semibold text-zinc-900">Edit Food Item</h2>
</div>

<div class="max-w-2xl bg-white p-6 rounded-xl border border-zinc-200 shadow-sm">
    <form action="{{ route('admin.food.update', $food->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <!-- Category ရွေးရန် နေရာ (ဒီနေရာတွင် Category ကို လိုသလို ပြောင်းလဲ Edit လုပ်နိုင်ပါသည်) -->
        <div class="mb-4">
            <label for="category_id" class="block text-sm font-medium text-zinc-700">Category</label>
            <select name="category_id" id="category_id" class="mt-2 block w-full rounded-lg border-zinc-300 shadow-sm focus:border-zinc-900 focus:ring-zinc-900 sm:text-sm p-2.5 border" required>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ $food->category_id == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Food Name -->
        <div class="mb-4">
            <label for="name" class="block text-sm font-medium text-zinc-700">Food Name</label>
            <input type="text" name="name" id="name" value="{{ $food->name }}" class="mt-2 block w-full rounded-lg border-zinc-300 shadow-sm focus:border-zinc-900 focus:ring-zinc-900 sm:text-sm p-2.5 border" required>
        </div>

        <!-- Price -->
        <div class="mb-4">
            <label for="price" class="block text-sm font-medium text-zinc-700">Price (MMK)</label>
            <input type="number" step="0.01" name="price" id="price" value="{{ $food->price }}" class="mt-2 block w-full rounded-lg border-zinc-300 shadow-sm focus:border-zinc-900 focus:ring-zinc-900 sm:text-sm p-2.5 border" required>
        </div>

        <!-- Description -->
        <div class="mb-4">
            <label for="description" class="block text-sm font-medium text-zinc-700">Description</label>
            <textarea name="description" id="description" rows="3" class="mt-2 block w-full rounded-lg border-zinc-300 shadow-sm focus:border-zinc-900 focus:ring-zinc-900 sm:text-sm p-2.5 border">{{ $food->description }}</textarea>
        </div>

        <!-- Image URL -->
        <div class="mb-4">
            <label for="image" class="block text-sm font-medium text-zinc-700">Image URL</label>
            <input type="text" name="image" id="image" value="{{ $food->image }}" class="mt-2 block w-full rounded-lg border-zinc-300 shadow-sm focus:border-zinc-900 focus:ring-zinc-900 sm:text-sm p-2.5 border">
        </div>

        <div class="flex gap-4 mt-6">
            <button type="submit" class="inline-flex items-center rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-indigo-700">
                Update Food
            </button>
            <a href="{{ route('admin.food.index') }}" class="inline-flex items-center rounded-xl border border-zinc-300 bg-white px-5 py-2.5 text-sm font-medium text-zinc-700 hover:bg-zinc-50">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection