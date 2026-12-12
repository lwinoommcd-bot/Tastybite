@extends('layouts.admin')

@section('title', 'Manage Categories')
@section('header_title', 'Categories')

@section('content')
    <div class="sm:flex sm:items-center sm:justify-between mb-6">
        @if(session('success'))
            <div class="mb-4 rounded-xl bg-green-50 p-4 text-sm text-green-800 border border-green-200">
                {{ session('success') }}
            </div>
        @endif
        <div>
            <h2 class="text-lg font-semibold text-zinc-900">Categories</h2>
            <p class="mt-1 text-sm text-zinc-500">Manage your menu categories here.</p>
        </div>
        <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
            <!-- အသစ်ထည့်မည့် ခလုတ် (နောက်အဆင့်တွင် ရေးပါမည်) -->
            <a href="{{ route('admin.categories.create') }}"
                class="inline-flex items-center gap-1.5 rounded-xl bg-zinc-900 px-3.5 py-2.5 text-sm font-medium text-white hover:bg-zinc-800">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round">
                    <path d="M12 5v14M5 12h14" />
                </svg>
                Add Category
            </a>
        </div>
    </div>

    <div class="overflow-hidden rounded-xl border border-zinc-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-zinc-200">
            <thead class="bg-zinc-50">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase">ID</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase">Category Name
                    </th>
                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-zinc-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-200 bg-white">
                @forelse($categories as $category)
                    <tr>
                        <td class="whitespace-nowrap px-6 py-4 text-sm text-zinc-500">{{ $loop->iteration}}</td>
                        <!-- $category->name နေရာတွင် သင့် Database ရှိ column အမည်အတိုင်း (ဥပမာ- title) ပြင်နိုင်သည် -->
                        <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-zinc-900">{{ $category->name }}</td>
                        <td class="whitespace-nowrap px-6 py-4 text-right text-sm font-medium">

                            <!-- Edit Button -->
                            <a href="{{ route('admin.categories.edit', $category->id) }}"
                                class="text-indigo-600 hover:text-indigo-900 mr-4">Edit</a>

                            <!-- Delete Button (ဖျက်ရန်အတွက် Form ဖြင့် ပို့ရပါသည်) -->
                            <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST"
                                class="inline-block" onsubmit="return confirm('ဒီ Category ကို တကယ် ဖျက်မှာ သေချာပါသလား?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                            </form>

                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-6 py-8 text-center text-sm text-zinc-500">
                            No categories found. Click "Add Category" to create one.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection