@extends('layouts.frontend')

@section('title', 'My Orders — TastyBite')

@section('content')
    <main class="max-w-4xl mx-auto px-5 sm:px-6 py-12 lg:py-16">
        <div class="max-w-2xl">
            <span class="eyebrow">Account</span>
            <h1 class="text-4xl sm:text-5xl font-extrabold tracking-[-.05em] mt-4">My orders.</h1>
            <p class="muted mt-4 leading-7">A simple history of the orders placed with this account.</p>
        </div>

        <div class="grid gap-4 mt-9">
            @forelse($orders as $order)
                <article class="card p-5 sm:p-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <div class="flex items-center gap-2 flex-wrap">
                                <!-- Database မှ Order Number -->
                                <h2 class="font-extrabold text-lg">#{{ $order->order_number }}</h2>
                                <!-- Status အလိုက် အရောင်ပြောင်းလဲပေးမည့် Badge -->
                                @php
                                    $statusLower = strtolower($order->status);
                                    $badgeClass = match ($statusLower) {
                                        'completed' => 'bg-green-100 text-green-800',
                                        'cancelled' => 'bg-red-100 text-red-800',
                                        'ready' => 'bg-blue-100 text-blue-800',
                                        'preparing' => 'bg-yellow-100 text-yellow-800',
                                        default => 'bg-zinc-100 text-zinc-850',
                                    };
                                @endphp
                                <!-- Database မှ Status -->
                                <span
                                    class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $badgeClass }}">{{ $order->status }}</span>
                            </div>
                            <!-- နေ့စွဲ၊ ပစ္စည်းအရေအတွက် စုစုပေါင်းနှင့် Order Type -->
                            <p class="text-sm muted mt-2">
                                {{ $order->created_at->format('M d, Y') }} ·
                                {{ $order->items->sum('quantity') }} items ·
                                {{ $order->order_type }}
                                @if($order->table_number) · {{ $order->table_number }} @endif
                            </p>
                        </div>
                        <div class="sm:text-right">
                            <!-- Database မှ Total Amount -->
                            <p class="price text-lg">{{ number_format($order->total_amount) }} MMK</p>
                            <!-- Success Page သို့မဟုတ် Detail မျက်နှာပြင်သို့ သွားရန် Route ချိတ်ခြင်း -->
                            <a href="{{ route('orders.track', $order->id) }}"
                                class="inline-block text-sm font-bold mt-2 hover:underline">View order →</a>
                        </div>
                    </div>
                </article>
            @empty
                <!-- အော်ဒါမရှိသေးပါက ပြသမည့် Card -->
                <div class="card p-8 sm:p-10 text-center">
                    <h2 class="text-xl font-extrabold">No orders found.</h2>
                    <p class="muted mt-2">You haven't placed any orders yet.</p>
                    <a href="{{ url('/menu') }}" class="btn-primary inline-block px-5 py-3 mt-5">Browse menu</a>
                </div>
            @endforelse
        </div>
    </main>
@endsection