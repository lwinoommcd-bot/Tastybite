@extends('layouts.frontend')

@section('title', 'Track Order — TastyBite')

{{-- Track Order စာမျက်နှာအတွက် Header/Navbar သီးသန့်ပြောင်းလဲခြင်း --}}
@section('navbar')
    <div class="max-w-7xl mx-auto px-5 sm:px-6 py-4 flex items-center justify-between">
        <a href="{{ url('/') }}" class="flex items-center gap-2.5 font-extrabold tracking-[-.03em] text-lg">
            <span class="logo-mark">TB</span>tastybite.
        </a>
        <div class="flex items-center gap-3">
            <a href="{{ url('/login') }}" class="text-sm font-bold px-2">Sign in</a>
            <a href="{{ url('/menu') }}" class="btn-secondary px-4 py-2.5 text-sm">Menu</a>
        </div>
    </div>
@endsection

@section('content')
    <main data-track-root class="max-w-4xl mx-auto px-5 sm:px-6 py-12 lg:py-16">
        <div class="text-center max-w-2xl mx-auto">
            <!-- Database မှ Order Number ကို ထုတ်ပြခြင်း -->
            <span class="eyebrow">Order #{{ $order->order_number }}</span>
            <h1 class="text-4xl sm:text-3xl font-extrabold tracking-[-.05em] mt-4">
                @if(strtolower($order->status) == 'completed')
                    Your order is completed.
                @elseif(strtolower($order->status) == 'ready')
                    Your order is ready!
                @elseif(strtolower($order->status) == 'preparing')
                    Your order is being prepared.
                @elseif(strtolower($order->status) == 'cancelled')
                    <span class="text-red-400">This order has been cancelled.</span>
                @else
                    Your order has been received.
                @endif
            </h1>
            <!-- Order Type နှင့် Table နံပါတ်ကို ထုတ်ပြခြင်း -->
            <p class="muted mt-4">
                {{ $order->order_type }}
                @if($order->table_number) · {{ $order->table_number }} @endif
            </p>
        </div>

        <section class="card p-6 sm:p-9 mt-10">
            @if(strtolower($order->status) == 'cancelled')
                <!-- အော်ဒါ Cancel ဖြစ်သွားသောအခါ ပြမည့် ပုံစံ (Progress Bar အစား) -->
                <div class="rounded-2xl bg-red-50 border border-red-200 p-6 text-center mb-6">
                    <div class="w-12 h-12 rounded-full bg-red-100 text-red-600 flex items-center justify-center mx-auto mb-3 text-xl font-bold">
                        ✕
                    </div>
                    <h3 class="text-lg font-bold text-red-900 mb-1">Order Cancelled</h3>
                </div>
            @else
                <!-- Progress Steps (Status အလိုက် active ဖြစ်မှုကို PHP/Blade ဖြင့် ထိန်းညှိခြင်း) -->
                @php
                    $statusMap = [
                        'Pending' => 1,
                        'Preparing' => 2,
                        'Ready' => 3,
                        'Completed' => 4,
                    ];
                    $orderStatus = ucfirst($order->status);
                    $currentStep = $statusMap[$orderStatus] ?? 1;
                @endphp

                <div class="flex items-center">
                    <div class="step-node {{ $currentStep >= 1 ? 'current' : '' }}">1</div>
                    <div class="step-line {{ $currentStep > 1 ? 'active' : '' }}"></div>
                    <div class="step-node {{ $currentStep >= 2 ? 'current' : '' }}">2</div>
                    <div class="step-line {{ $currentStep > 2 ? 'active' : '' }}"></div>
                    <div class="step-node {{ $currentStep >= 3 ? 'current' : '' }}">3</div>
                    <div class="step-line {{ $currentStep > 3 ? 'active' : '' }}"></div>
                    <div class="step-node {{ $currentStep >= 4 ? 'current' : '' }}">4</div>
                </div>

                <div class="grid grid-cols-4 text-center gap-1 mt-3 text-[11px] sm:text-sm font-bold">
                    <span class="{{ $order->status == 'Pending' ? 'accent' : 'muted' }}">Pending</span>
                    <span class="{{ $order->status == 'Preparing' ? 'accent' : 'muted' }}">Preparing</span>
                    <span class="{{ $order->status == 'Ready' ? 'accent' : 'muted' }}">Ready</span>
                    <span class="{{ $order->status == 'Completed' ? 'accent' : 'muted' }}">Completed</span>
                </div>

                <div class="card-subtle p-5 mt-8 flex items-start gap-4">
                    <span class="w-10 h-10 rounded-full accent-bg grid place-items-center shrink-0">
                        <span class="status-dot"></span>
                    </span>
                    <div>
                        <p class="font-extrabold">
                            @if($order->status == 'Pending') The restaurant has received your order.
                            @elseif($order->status == 'Preparing') The kitchen is currently preparing your food.
                            @elseif($order->status == 'Ready') Your food is ready to serve or pickup!
                            @else This order has been completed. Thank you!
                            @endif
                        </p>
                        <p class="text-sm muted mt-1">We’ll keep this page updated with the latest status.</p>
                    </div>
                </div>
            @endif

            <div class="mt-9">
                <div class="flex items-center justify-between">
                    <h2 class="text-xl font-extrabold">Order details</h2>
                    <!-- Database မှ စုစုပေါင်း ပစ္စည်းအရေအတွက် -->
                    <span class="text-sm muted">{{ $order->items->sum('quantity') }} items</span>
                </div>

                <!-- Database မှ Order Items များကို Loop ပတ်၍ ဖော်ပြခြင်း -->
                <div class="divide-y divide-[#e8e7e2] mt-3">
                    @foreach($order->items as $item)
                        <div class="py-3 flex justify-between items-center">
                            <div>
                                <!-- Item # အစား ဟင်းပွဲနာမည် အမှန်ကို ပြရန် -->
                                <p class="font-bold">{{ $item->food ? $item->food->name : 'Unknown Food' }}</p>
                                <p class="text-xs muted">Qty: {{ $item->quantity }}</p>
                            </div>
                            <p class="font-bold">{{ number_format($item->price * $item->quantity) }} MMK</p>
                        </div>
                    @endforeach
                </div>

                <div class="border-t border-[#e8e7e2] pt-5 flex justify-between items-end mt-4">
                    <span class="font-extrabold">Total</span>
                    <!-- Database မှ Total Amount -->
                    <span class="price text-2xl">{{ number_format($order->total_amount) }} MMK</span>
                </div>
            </div>
        </section>

        <div class="text-center mt-6">
            <a href="{{ url('/my-orders') }}" class="text-sm font-bold">Add something else? Browse my Orders →</a>
        </div>
    </main>
@endsection