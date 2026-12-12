@extends('layouts.frontend')

@section('title', $food->name . ' — TastyBite')

@section('navbar')
    <div class="max-w-7xl mx-auto px-5 sm:px-6 py-4 flex items-center justify-between">
        <a href="{{ url('/') }}" class="flex items-center gap-2.5 font-extrabold tracking-[-.03em] text-lg">
            <span class="logo-mark">TB</span>tastybite.
        </a>
        <div class="flex items-center gap-3">
            <a href="{{ url('/login') }}" class="text-sm font-bold px-2">Sign in</a>
            <a href="{{ url('/menu') }}" class="btn-secondary px-4 py-2.5 text-sm">← Back to menu</a>
        </div>
    </div>
@endsection

@section('content')
    <main class="max-w-7xl mx-auto px-5 sm:px-6 py-10 lg:py-14">
        <div class="grid lg:grid-cols-[1.05fr_.95fr] gap-10 lg:gap-14 items-start">
            <!-- Database မှ ပုံ (Image) -->
            <img src="{{ $food->image ?? 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?auto=format&fit=crop&w=1200&q=90' }}"
                class="w-full h-[420px] lg:h-[650px] rounded-[1.75rem] object-cover" alt="{{ $food->name }}">

            <div class="lg:sticky lg:top-28 py-2">
                <span class="eyebrow">{{ $food->category->name ?? 'Burgers' }} · 20 min</span>
                <!-- Database မှ အစားအစာအမည် -->
                <h1 class="text-4xl sm:text-5xl font-extrabold tracking-[-.05em] mt-5">{{ $food->name }}</h1>
                <!-- Database မှ အသေးစိတ်ဖော်ပြချက် -->
                <p class="mt-5 text-lg leading-8 muted">{{ $food->description }}</p>
                <!-- Database မှ ဈေးနှုန်း -->
                <p class="price text-3xl mt-7">{{ number_format($food->price) }} MMK</p>

                <div class="border-y border-[#dfded8] py-6 mt-8">
                    <div class="flex items-center justify-between">
                        <p class="font-bold">Quantity</p>
                        <div class="inline-flex items-center border border-[#dcdad4] rounded-xl bg-white p-1">
                            <button data-qty-minus class="w-10 h-10 rounded-lg hover:bg-[#f4f4f1] text-xl">−</button>
                            <span data-qty-value class="w-9 text-center font-extrabold">0</span>
                            <button data-qty-plus class="w-10 h-10 rounded-lg hover:bg-[#f4f4f1] text-xl">+</button>
                        </div>
                    </div>
                </div>

                <div class="mt-6">
                    <label class="font-bold text-sm">Special instructions <span
                            class="muted font-normal">(optional)</span></label>
                    <textarea data-product-note class="input-ui mt-2 min-h-28"
                        placeholder="No onion, sauce on the side…"></textarea>
                </div>

                <button type="button" data-product-add data-id="{{ $food->id }}" data-name="{{ $food->name }}"
                    data-price="{{ $food->price }}" data-image="{{ $food->image }}" class="btn-primary w-full py-4 mt-6">
                    Add to cart · {{ number_format($food->price) }} MMK
                </button>
            </div>
        </div>
    </main>
@endsection

