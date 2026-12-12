@extends('layouts.admin')

@section('title', 'Add Category')
@section('header_title', 'Add New Category')

@section('content')
<div class="mb-6">
    <h2 class="text-lg font-semibold text-zinc-900">Add New Category</h2>
</div>

<div class="max-w-2xl bg-white p-6 rounded-xl border border-zinc-200 shadow-sm">
    <form action="{{ route('admin.categories.store') }}" method="POST">
        @csrf <div class="mb-4">
            <label for="name" class="block text-sm font-medium text-zinc-700">Category Name</label>
            <input type="text" name="name" id="name" 
                   class="mt-2 block w-full rounded-lg border-zinc-300 shadow-sm focus:border-zinc-900 focus:ring-zinc-900 sm:text-sm p-2.5 border" 
                   placeholder="e.g. Seafood, Soups" required>
            
            @error('name')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex gap-4 mt-6">
            <button type="submit" class="inline-flex items-center rounded-xl bg-zinc-900 px-5 py-2.5 text-sm font-medium text-white hover:bg-zinc-800">
                Save Category
            </button>
            <a href="{{ route('admin.categories.index') }}" class="inline-flex items-center rounded-xl border border-zinc-300 bg-white px-5 py-2.5 text-sm font-medium text-zinc-700 hover:bg-zinc-50">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection