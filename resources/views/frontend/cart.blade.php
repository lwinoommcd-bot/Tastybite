@extends('layouts.frontend')

@section('title', 'Your Cart — TastyBite')

@section('content')
    <main class="max-w-7xl mx-auto px-5 sm:px-6 py-12 lg:py-16">
        <div>
            <span class="eyebrow">Your order</span>
            <h1 class="text-4xl sm:text-5xl font-extrabold tracking-[-.05em] mt-4">Cart</h1>
        </div>

        <div class="grid lg:grid-cols-[1.4fr_.72fr] gap-8 lg:gap-10 mt-9">
            <div data-cart-items class="space-y-3"></div>

            <aside class="card p-6 lg:sticky lg:top-28 h-fit">
                <h2 class="text-xl font-extrabold">Summary</h2>
                <div class="mt-6 space-y-4 text-sm">
                    <div class="flex justify-between">
                        <span class="muted">Subtotal</span>
                        <span data-subtotal class="font-bold">0 MMK</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="muted">Service fee</span>
                        <span class="font-bold">Free</span>
                    </div>
                </div>

                <div class="border-t border-[#e8e7e2] mt-5 pt-5 flex justify-between items-end">
                    <span class="font-extrabold">Total</span>
                    <span data-total class="price text-2xl">0 MMK</span>
                </div>

                <div class="mt-6">
                    <label class="font-bold text-sm">Order note</label>
                    <textarea data-order-note class="input-ui mt-2 min-h-24"
                        placeholder="Anything we should know?"></textarea>
                </div>

                <a data-checkout-link href="{{ url('/checkout') }}" class="btn-primary block text-center w-full py-4 mt-5">
                    Checkout <span>→</span>
                </a>

                <p class="text-center text-xs muted mt-4">Demo project — no real payment.</p>
            </aside>
        </div>
    </main>
@endsection