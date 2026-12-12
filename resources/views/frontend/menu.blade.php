@extends('layouts.frontend')

@section('title', 'Menu — TastyBite')

@section('content')
    <div class="max-w-7xl mx-auto px-5 sm:px-6 py-12 lg:py-16">
        <div class="max-w-2xl">
            <span class="eyebrow">The menu</span>
            <h1 class="text-4xl sm:text-5xl tracking-[-.05em] font-extrabold mt-4">Pick what sounds good.</h1>
            <p class="muted mt-4 leading-7">A small, focused menu of familiar favorites. Search or use a category to narrow
                things down.</p>
        </div>

        <div class="mt-10 grid lg:grid-cols-[1fr_auto] gap-4 items-center">
            <div class="relative max-w-xl">
                <svg class="absolute left-4 top-1/2 -translate-y-1/2 text-[#99968e]" width="18" height="18"
                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <circle cx="11" cy="11" r="7" />
                    <path d="m20 20-3.5-3.5" />
                </svg>
                <input data-search class="input-ui pl-11" placeholder="Search the menu">
            </div>
            <div class="flex gap-2 flex-wrap">
                <button data-filter="all" class="pill active">All</button>
                @foreach($categories as $category)
                    <button data-filter="{{ strtolower($category->name) }}" class="pill">{{ $category->name }}</button>
                @endforeach
            </div>
        </div>

        <!-- Dynamic Food Items Loop -->
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 mt-10">
            @foreach($foods as $food)
                <article data-category="{{ strtolower($food->category->name ?? 'general') }}" class="food-card">
                    <a href="{{ route('product.show', $food->id) }}"><img src="{{ $food->image }}" class="w-full h-60 object-cover" alt="{{ $food->name }}"></a>
                    <div class="p-5">
                        <p class="text-xs font-bold muted">
                            {{ strtoupper($food->category->name ?? 'GENERAL') }} · 20 MIN
                        </p>
                        <div class="flex justify-between gap-4 mt-2">
                            <h2 class="text-xl font-extrabold tracking-[-.025em]">{{ $food->name }}</h2>
                            <span class="price whitespace-nowrap">{{ number_format($food->price) }}</span>
                        </div>
                        <p class="text-sm muted mt-2">{{ $food->description }}</p>

                        <!-- localStorage နှင့် အလုပ်လုပ်ရန် data-add ကို အသုံးပြုခြင်း -->
                        <button type="button" data-add="{{ $food->id }}"
                            class="btn-secondary w-full py-3 mt-5 text-sm cursor-pointer">
                            Add to cart
                        </button>
                    </div>
                </article>
            @endforeach
        </div>
</div>
@endsection