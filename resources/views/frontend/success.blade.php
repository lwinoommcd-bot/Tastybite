<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Order Placed — TastyBite</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}">
</head>

<body class="page-shell antialiased">
    <main class="min-h-screen grid place-items-center px-5 py-12">
        <div class="max-w-xl w-full text-center">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5 font-extrabold tracking-[-.03em] text-lg">
                <span class="logo-mark">TB</span>tastybite.
            </a>
            <div class="w-20 h-20 rounded-full bg-white border border-[#deddd7] grid place-items-center mx-auto mt-12">
                <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#4d7258" stroke-width="2">
                    <path d="m5 12 4 4L19 6" />
                </svg>
            </div>
            <span class="eyebrow mt-7">Order confirmed</span>
            <h1 class="text-4xl sm:text-5xl font-extrabold tracking-[-.05em] mt-4">Your order is in.</h1>
            <p class="muted text-lg mt-4">The kitchen has received it. Follow the status whenever you like.</p>

            <div class="card p-6 sm:p-7 mt-8 text-left">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <p class="text-xs muted">Order number</p>
                        <!-- Database မှ Order Number ကို ထုတ်ပြခြင်း -->
                        <p class="text-xl font-extrabold mt-1">#{{ $order->order_number }}</p>
                    </div>
                    <span class="inline-flex items-center gap-2 text-sm font-bold px-3 py-2 rounded-full accent-bg">
                        <span class="status-dot"></span>
                        <!-- Database မှ Status ကို ထုတ်ပြခြင်း -->
                        <span>{{ $order->status }}</span>
                    </span>
                </div>
                <div class="grid grid-cols-3 gap-4 mt-6 pt-6 border-t border-[#e8e7e2]">
                    <div>
                        <p class="text-xs muted">Order type</p>
                        <!-- Database မှ Order Type ကို ထုတ်ပြခြင်း -->
                        <p class="font-bold mt-1">{{ $order->order_type }}</p>
                    </div>
                    <div>
                        <p class="text-xs muted">Table</p>
                        <!-- Database မှ Table Number ကို ထုတ်ပြခြင်း (မရှိရင် — ပြမည်) -->
                        <p class="font-bold mt-1">{{ $order->table_number ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-xs muted">Total</p>
                        <!-- Database မှ Total Amount ကို ထုတ်ပြခြင်း -->
                        <p class="font-bold mt-1">{{ number_format($order->total_amount) }} MMK</p>
                    </div>
                </div>
            </div>

            <div class="grid sm:grid-cols-3 gap-3 mt-5">
                <a href="{{ url('/menu') }}" class="btn-secondary py-3.5">Menu</a>
                <a href="{{ url('/my-orders') }}" class="btn-secondary py-3.5">My orders</a>
                <a href="{{ route('orders.track', $order->id) }}" class="btn-primary py-3.5">Track order &rarr;</a>
            </div>
        </div>
    </main>
    <!-- LocalStorage ရှိ Cart နှင့် အချက်အလက်ဟောင်းများကို ရှင်းလင်းခြင်း -->
    <script>
        localStorage.removeItem('tastybite_cart_v2');
        localStorage.removeItem('tastybite_order_note');
        localStorage.removeItem('tastybite_cart'); // Legacy cart key ရှိလျှင်ပါ ရှင်းရန်
    </script>
</body>

</html>
</body>

</html>