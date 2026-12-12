<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title', 'TastyBite — Simple food, done well.')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}">
</head>

<body class="page-shell antialiased flex flex-col min-h-screen">
    <!-- Site Header / Navbar -->
    <header class="site-header sticky top-0 z-50">
        @if(request()->is('cart'))
            {{-- Cart  --}}
            <div class="max-w-7xl mx-auto px-5 sm:px-6 h-18 py-4 flex items-center justify-between">
                <a href="{{ url('/') }}" class="flex items-center gap-2.5 font-extrabold tracking-[-.03em] text-lg">
                    <span class="logo-mark">TB</span>tastybite.
                </a>
                <div class="flex items-center gap-3">
                    @auth
                        <a href="{{ url('/profile') }}" class="text-sm font-bold">Profile</a>
                    @else
                        <a href="{{ url('/login') }}" class="text-sm font-bold px-2">Sign in</a>
                    @endauth
                    <a href="{{ url('/menu') }}" class="text-sm font-bold">← Continue shopping</a>
                </div>
            </div>
        @elseif(request()->is('checkout'))
            {{-- Checkout  --}}
            <div class="max-w-7xl mx-auto px-5 sm:px-6 h-18 py-4 flex items-center justify-between">
                <a href="{{ url('/') }}" class="flex items-center gap-2.5 font-extrabold tracking-[-.03em] text-lg">
                    <span class="logo-mark">TB</span>tastybite.
                </a>
                <div class="flex items-center gap-3">
                    @auth
                        <a href="{{ url('/profile') }}" class="text-sm font-bold">Profile</a>
                    @else
                        <a href="{{ url('/login') }}" class="text-sm font-bold px-2">Sign in</a>
                    @endauth
                    <a href="{{ url('/cart') }}" class="text-sm font-bold">← Back to cart</a>
                </div>
            </div>
        @elseif(request()->is('my-orders'))
            {{-- My Orders  --}}
            <div class="max-w-7xl mx-auto px-5 sm:px-6 h-18 py-4 flex items-center justify-between">
                <a href="{{ url('/') }}" class="flex items-center gap-2.5 font-extrabold tracking-[-.03em] text-lg">
                    <span class="logo-mark">TB</span>tastybite.
                </a>
                <div class="flex items-center gap-4 text-sm font-semibold">
                    <a href="{{ url('/menu') }}" class="nav-link">Menu</a>
                    <a href="{{ url('/profile') }}" class="nav-link">Profile</a>
                    <a href="{{ url('/cart') }}" class="btn-secondary px-3.5 py-2.5 text-sm">Cart</a>
                </div>
            </div>
        @elseif(request()->is('product*'))
            {{-- Product  --}}
            <div class="max-w-7xl mx-auto px-5 sm:px-6 h-18 py-4 flex items-center justify-between">
                <a href="{{ url('/') }}" class="flex items-center gap-2.5 font-extrabold tracking-[-.03em] text-lg">
                    <span class="logo-mark">TB</span>tastybite.
                </a>
                <div class="flex items-center gap-3">
                    @auth
                        <a href="{{ url('/profile') }}" class="text-sm font-bold">Profile</a>
                    @else
                        <a href="{{ url('/login') }}" class="text-sm font-bold px-2">Sign in</a>
                    @endauth
                    <a href="{{ url('/menu') }}" class="btn-secondary px-4 py-2.5 text-sm">← Back to menu</a>
                </div>
            </div>
        @elseif(request()->is('profile'))
            {{-- Profile  --}}
            <div class="max-w-7xl mx-auto px-5 sm:px-6 h-18 py-4 flex items-center justify-between">
                <a href="{{ url('/') }}" class="flex items-center gap-2.5 font-extrabold tracking-[-.03em] text-lg">
                    <span class="logo-mark">TB</span>tastybite.
                </a>
                <div class="flex items-center gap-3">
                    <a href="{{ url('/my-orders') }}" class="text-sm font-bold">My orders</a>
                    
                    <a href="{{ url('/cart') }}" class="btn-secondary px-3.5 py-2.5 text-sm">Cart</a>
                </div>
            </div>
        @elseif(request()->is('track-order'))
            {{-- Track Order  --}}
            <div class="max-w-7xl mx-auto px-5 sm:px-6 h-18 py-4 flex items-center justify-between">
                <a href="{{ url('/') }}" class="flex items-center gap-2.5 font-extrabold tracking-[-.03em] text-lg">
                    <span class="logo-mark">TB</span>tastybite.
                </a>
                <div class="flex items-center gap-3">
                    @auth
                        <a href="{{ url('/profile') }}" class="text-sm font-bold">Profile</a>
                    @else
                        <a href="{{ url('/login') }}" class="text-sm font-bold px-2">Sign in</a>
                    @endauth
                    <a href="{{ url('/menu') }}" class="btn-secondary px-4 py-2.5 text-sm">Menu</a>
                </div>
            </div>
        @elseif(request()->is('menu'))
            {{-- Menu  --}}
            <div class="max-w-7xl mx-auto px-5 sm:px-6 h-18 py-4 flex items-center justify-between">
                <a href="{{ url('/') }}" class="flex items-center gap-2.5 font-extrabold tracking-[-.03em] text-lg">
                    <span class="logo-mark">TB</span>tastybite.
                </a>
                <nav class="hidden md:flex items-center gap-8 text-sm font-semibold">
                    <a class="nav-link" href="{{ url('/') }}">Home</a>
                    <a class="nav-link active" href="{{ url('/menu') }}">Menu</a>
                    <a class="nav-link" href="{{ route('orders.index') }}">Track order</a>
                </nav>
                <div class="flex items-center gap-3">
                    @auth
                        <a href="{{ url('/profile') }}" class="text-sm font-bold">Profile</a>
                    @else
                        <a href="{{ url('/login') }}" class="text-sm font-bold px-2">Sign in</a>
                    @endauth
                    <a href="{{ url('/cart') }}" class="btn-secondary px-3.5 py-2.5 text-sm">Cart
                        <span data-cart-count data-hide-zero="false"
                            class="min-w-5 h-5 px-1 grid place-items-center rounded-full bg-[#171716] text-white text-[10px]">0</span>
                    </a>
                </div>
            </div>
        @else
            {{--  Home  --}}
            <div class="max-w-7xl mx-auto px-5 sm:px-6 h-18 py-4 flex items-center justify-between">
                <a href="{{ url('/') }}" class="flex items-center gap-2.5 font-extrabold tracking-[-.03em] text-lg">
                    <span class="logo-mark">TB</span>tastybite.
                </a>
                <nav class="hidden md:flex items-center gap-8 text-sm font-semibold">
                    <a class="nav-link active" href="{{ url('/') }}">Home</a>
                    <a class="nav-link" href="{{ url('/menu') }}">Menu</a>
                    <a class="nav-link" href="{{ route('orders.index') }}">Track order</a>
                </nav>
                <div class="flex items-center gap-3">
                    @auth
                        <a href="{{ url('/profile') }}" class="text-sm font-bold">Profile</a>
                    @else
                        <a href="{{ url('/login') }}" class="text-sm font-bold px-2">Sign in</a>
                    @endauth
                    <a href="{{ url('/cart') }}" class="btn-secondary px-3.5 py-2.5 text-sm">Cart
                        <span data-cart-count data-hide-zero="false"
                            class="min-w-5 h-5 px-1 grid place-items-center rounded-full bg-[#171716] text-white text-[10px]">0</span>
                    </a>
                </div>
            </div>
        @endif
    </header>

    <!-- Main Content Dynamic Area -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="border-t border-[#e8e7e2] bg-white mt-auto">
        <div class="max-w-7xl mx-auto px-5 sm:px-6 py-8 flex flex-col sm:flex-row justify-between gap-3 text-sm muted">
            <p><span class="font-extrabold text-[#171716]">tastybite.</span> Restaurant ordering demo</p>

            @if(request()->is('menu'))
                <div class="flex items-center justify-between sm:justify-end gap-6 text-sm">
                    <a href="{{ url('/') }}" class="font-bold text-[#171716] hover:underline">Back home</a>
                </div>
            @else
                <p>HTML · Tailwind CSS · JavaScript</p>
            @endif
        </div>
    </footer>

    <script src="{{ asset('assets/js/app.js') }}"></script>
</body>

</html>