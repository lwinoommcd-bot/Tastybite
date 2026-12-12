@extends('layouts.frontend')

@section('title', 'TastyBite — Simple food, done well.')

@section('content')
    <section class="max-w-7xl mx-auto px-5 sm:px-6 pt-12 pb-20 lg:pt-20 lg:pb-28">
        <div class="grid lg:grid-cols-[.95fr_1.05fr] gap-12 lg:gap-16 items-center">
            <div>
                <span class="eyebrow">Made fresh every day</span>
                <h1 class="mt-6 text-5xl sm:text-6xl lg:text-[4.7rem] leading-[.98] tracking-[-.055em] font-extrabold">
                    Good food,<br>without the fuss.</h1>
                <p class="mt-6 text-lg leading-8 muted max-w-xl">A focused menu of comfort favorites, cooked when
                    you order and ready for dine-in or takeaway.</p>
                <div class="mt-8 flex flex-col sm:flex-row gap-3">
                    <a href="{{ route('menu') }}" class="btn-primary px-6 py-3.5">View the menu <span>→</span></a>
                    <a href="" class="btn-secondary px-6 py-3.5">Track an order</a>
                </div>
                <div class="mt-11 grid grid-cols-3 max-w-lg text-sm">
                    <div class="metric">
                        <p class="font-extrabold text-lg">25–35 min</p>
                        <p class="muted mt-1">Average prep</p>
                    </div>
                    <div class="metric">
                        <p class="font-extrabold text-lg">4.8 / 5</p>
                        <p class="muted mt-1">Guest rating</p>
                    </div>
                    <div class="metric">
                        <p class="font-extrabold text-lg">30+</p>
                        <p class="muted mt-1">Menu items</p>
                    </div>
                </div>
            </div>
            <div class="relative">
                <img class="hero-image w-full h-[430px] sm:h-[560px] object-cover"
                    src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=1300&q=88"
                    alt="Fresh dishes on a table">
                <div
                    class="absolute left-4 bottom-4 sm:left-6 sm:bottom-6 bg-white/95 backdrop-blur rounded-2xl border border-white px-4 py-3 flex items-center gap-3 shadow-sm">
                    <span class="w-8 h-8 rounded-full accent-bg grid place-items-center"><span
                            class="status-dot"></span></span>
                    <div>
                        <p class="font-bold text-sm">Kitchen is open</p>
                        <p class="text-xs muted">10:00 AM — 10:00 PM</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-white border-y border-[#e8e7e2]">
        <div class="max-w-7xl mx-auto px-5 sm:px-6 py-20">
            <div class="flex items-end justify-between gap-5">
                <div>
                    <span class="eyebrow">Most ordered</span>
                    <h2 class="text-3xl sm:text-4xl tracking-[-.04em] font-extrabold mt-3">Favorites, kept simple.</h2>
                </div>
                <a href="{{ route('menu') }}" class="hidden sm:inline font-bold text-sm">See full menu →</a>
            </div>

            <!-- Dynamic Food Cards Loop -->
            <div class="grid md:grid-cols-3 gap-6 mt-10">
                @foreach($foods as $food)
                    <article class="food-card">
                        <a href="{{ route('menu') }}"><img src="{{ $food->image }}" class="w-full h-60 object-cover"
                                alt="{{ $food->name }}"></a>
                        <div class="p-5">
                            <div class="flex justify-between gap-4">
                                <div>
                                    <p class="text-xs font-bold muted">{{ strtoupper($food->category->name ?? 'GENERAL') }} · 20
                                        MIN</p>
                                    <h3 class="text-xl font-extrabold tracking-[-.025em] mt-2">{{ $food->name }}</h3>
                                </div>
                                <span class="price whitespace-nowrap">{{ number_format($food->price) }}</span>
                            </div>
                            <p class="text-sm muted mt-2">{{ $food->description }}</p>
                            <button type="button" data-add="{{ $food->id }}"
                                class="btn-secondary block text-center w-full py-3 mt-5 text-sm cursor-pointer">
                                Add to cart
                            </button>
                        </div>
                    </article>
                @endforeach
            </div>

            <a href="{{ route('menu') }}" class="sm:hidden btn-secondary w-full py-3 mt-6">See full menu</a>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-5 sm:px-6 py-20 lg:py-24">
        <div class="grid lg:grid-cols-[.8fr_1.2fr] gap-10 items-start">
            <div>
                <span class="eyebrow">Why TastyBite</span>
                <h2 class="text-3xl sm:text-4xl tracking-[-.04em] font-extrabold mt-3">A restaurant experience that stays
                    out of your way.</h2>
            </div>
            <div class="grid sm:grid-cols-3 border-t sm:border-t-0 sm:divide-x divide-[#deddd7]">
                <div class="pt-6 sm:pt-0 sm:px-6 sm:first:pl-0">
                    <p class="text-4xl tracking-[-.05em] font-extrabold">01</p>
                    <h3 class="font-extrabold mt-5">Choose</h3>
                    <p class="text-sm muted mt-2 leading-6">A short menu designed to be easy to browse.</p>
                </div>
                <div class="pt-6 mt-6 border-t sm:mt-0 sm:border-t-0 sm:pt-0 sm:px-6">
                    <p class="text-4xl tracking-[-.05em] font-extrabold">02</p>
                    <h3 class="font-extrabold mt-5">Order</h3>
                    <p class="text-sm muted mt-2 leading-6">Dine in or take away, with only the details we need.</p>
                </div>
                <div class="pt-6 mt-6 border-t sm:mt-0 sm:border-t-0 sm:pt-0 sm:px-6">
                    <p class="text-4xl tracking-[-.05em] font-extrabold">03</p>
                    <h3 class="font-extrabold mt-5">Enjoy</h3>
                    <p class="text-sm muted mt-2 leading-6">Track the kitchen status until your order is ready.</p>
                </div>
            </div>
        </div>
    </section>
@endsection