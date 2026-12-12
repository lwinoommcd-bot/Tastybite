@extends('layouts.admin')

@section('title', 'Manage Food Menu')
@section('header_title', 'Food Menu')

@section('content')
<div class="sm:flex sm:items-center sm:justify-between mb-6">
    <div>
        <h2 class="text-lg font-semibold text-zinc-900">Food Menu</h2>
        <p class="mt-1 text-sm text-zinc-500">Manage your food items, prices, and categories.</p>
    </div>
    <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
        <a href="{{ route('admin.food.create') }}" class="inline-flex items-center gap-1.5 rounded-xl bg-zinc-900 px-3.5 py-2.5 text-sm font-medium text-white hover:bg-zinc-800">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <path d="M12 5v14M5 12h14" />
            </svg>
            Add Food
        </a>
    </div>
</div>

@if(session('success'))
    <div class="mb-4 rounded-xl bg-green-50 p-4 text-sm text-green-800 border border-green-200">
        {{ session('success') }}
    </div>
@endif

<div class="overflow-hidden rounded-xl border border-zinc-200 bg-white shadow-sm">
    <table class="min-w-full divide-y divide-zinc-200">
        <thead class="bg-zinc-50">
            <tr>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase">No.</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase">Image</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase">Food Name</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase">Description</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase">Price</th>
                <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-zinc-500 uppercase">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-zinc-200 bg-white">
            @forelse($foods as $food)
            <tr>
                <td class="whitespace-nowrap px-6 py-4 text-sm text-zinc-500">{{ $loop->iteration }}</td>
                
                <!-- ပုံပြရန် (Image Thumbnail) -->
                <td class="whitespace-nowrap px-6 py-4">
                    @if($food->image)
                        <img src="{{ $food->image }}" alt="{{ $food->name }}" class="h-12 w-12 rounded-lg object-cover border border-zinc-200">
                    @else
                        <div class="h-12 w-12 rounded-lg bg-zinc-100 flex items-center justify-center text-xs text-zinc-400 border border-zinc-200">No Img</div>
                    @endif
                </td>

                <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-zinc-900">{{ $food->name }}</td>
                
                <!-- Description ကို စာလုံးရေ ၅၀ သာ ကန့်သတ်ပြရန် -->
                <td class="px-6 py-4 text-sm text-zinc-500 max-w-xs truncate">
                    {{ \Illuminate\Support\Str::limit($food->description, 50) }}
                </td>

                <!-- MMK ပြောင်းထားသည် -->
                <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-zinc-900">{{ number_format($food->price) }} MMK</td>
                
                <td class="whitespace-nowrap px-6 py-4 text-right text-sm font-medium">
                    <a href="{{ route('admin.food.edit', $food->id) }}" class="text-indigo-600 hover:text-indigo-900 mr-4">Edit</a>

                    <form action="{{ route('admin.food.destroy', $food->id) }}" method="POST" class="inline-block" onsubmit="return confirm('ဒီ ဟင်းပွဲကို ဖျက်မှာ သေချာပါသလား?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <!-- Column အရေအတွက် ၄ မှ ၆ သို့ ပြောင်းထားသည် -->
                <td colspan="6" class="px-6 py-8 text-center text-sm text-zinc-500">
                    No food items found. Click "Add Food" to create one.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection