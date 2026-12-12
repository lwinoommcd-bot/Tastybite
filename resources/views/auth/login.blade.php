<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Sign In — TastyBite</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}">
</head>

<body class="page-shell antialiased">
    <main class="min-h-screen grid lg:grid-cols-2">
        <section class="px-5 sm:px-8 py-8 lg:py-12 flex flex-col">
            <a href="{{ url('/') }}"
                class="inline-flex items-center gap-2.5 font-extrabold tracking-[-.03em] text-lg w-fit"><span
                    class="logo-mark">TB</span>tastybite.</a>
            <div class="w-full max-w-md mx-auto my-auto py-12">
                <span class="eyebrow">Welcome back</span>
                <h1 class="text-4xl sm:text-5xl font-extrabold tracking-[-.05em] mt-4">Sign in to order.</h1>
                <p class="muted mt-4 leading-7">Sign in to manage your profile and keep your restaurant experience
                    simple.</p>
                <form action="#" method="POST" class="mt-8 space-y-5">
                    @csrf
                    <div>
                        <label class="font-bold text-sm">Email</label>
                        <input name="email" type="email" class="input-ui mt-2" placeholder="you@example.com"
                            autocomplete="email" required>
                    </div>
                    <div>
                        <label class="font-bold text-sm">Password</label>
                        <input name="password" type="password" class="input-ui mt-2" placeholder="Your password"
                            autocomplete="current-password" required>
                    </div>
                    <button class="btn-primary w-full py-4" type="submit">Sign in <span>→</span></button>
                </form>
                <p class="text-sm muted mt-6">New here? <a href="{{ url('/register') }}"
                        class="font-extrabold text-[#171716]">Create an account</a></p>
            </div>
        </section>
        <section class="hidden lg:block p-5">
            <div class="relative h-full">
                <img class="auth-side-image w-full h-full object-cover"
                    src="https://images.unsplash.com/photo-1552566626-52f8b828add9?auto=format&fit=crop&w=1400&q=88"
                    alt="Minimal restaurant interior">
                <div class="absolute inset-x-8 bottom-8 card p-5 bg-white/95 backdrop-blur">
                    <p class="font-extrabold text-xl tracking-[-.03em]">One account. Less typing.</p>
                    <p class="muted text-sm mt-2">A clean sign-in experience designed to connect with Laravel
                        authentication later.</p>
                </div>
            </div>
        </section>
    </main>
</body>

</html>