<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Create Account — TastyBite</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}">
</head>

<body class="page-shell antialiased">
    <main class="min-h-screen grid lg:grid-cols-[1.05fr_.95fr]">
        <section class="px-5 sm:px-8 py-8 lg:py-12 flex flex-col">
            <a href="{{ url('/') }}"
                class="inline-flex items-center gap-2.5 font-extrabold tracking-[-.03em] text-lg w-fit">
                <span class="logo-mark">TB</span>tastybite.
            </a>
            <div class="w-full max-w-lg mx-auto my-auto py-10">
                <span class="eyebrow">Create account</span>
                <h1 class="text-4xl sm:text-5xl font-extrabold tracking-[-.05em] mt-4">Your next order, simpler.</h1>
                <p class="muted mt-4 leading-7">Create your customer account with a simple, focused form.</p>
                
                <form action="{{ route('register.store') }}" method="POST" class="mt-8" enctype="multipart/form-data">
                    @csrf
                    <div class="grid sm:grid-cols-2 gap-5">
                        <div class="sm:col-span-2">
                            <label class="font-bold text-sm">Full name</label>
                            <input name="name" class="input-ui mt-2" placeholder="Your name" autocomplete="name" required>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="font-bold text-sm">Email</label>
                            <input name="email" type="email" class="input-ui mt-2" placeholder="you@example.com" autocomplete="email" required>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="font-bold text-sm">Profile Picture</label>
                            <input type="file" name="avatar" class="input-ui mt-2 file:mr-4 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-zinc-100 file:text-zinc-700 hover:file:bg-zinc-200">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="font-bold text-sm">Phone</label>
                            <input name="phone" class="input-ui mt-2" placeholder="09xxxxxxxxx" autocomplete="tel" required>
                        </div>
                        <div>
                            <label class="font-bold text-sm">Password</label>
                            <input name="password" type="password" class="input-ui mt-2" placeholder="At least 6 characters" autocomplete="new-password" required>
                        </div>
                        <div>
                            <label class="font-bold text-sm">Confirm password</label>
                            <input name="password_confirmation" type="password" class="input-ui mt-2" placeholder="Repeat password" autocomplete="new-password" required>
                        </div>
                    </div>
                    <button class="btn-primary w-full py-4 mt-6" type="submit">Create account <span>→</span></button>
                </form>
                
                <p class="text-sm muted mt-6">Already have an account? <a href="{{ url('/login') }}" class="font-extrabold text-[#171716]">Sign in</a></p>
            </div>
        </section>
        
        <section class="hidden lg:block p-5">
            <div class="relative h-full">
                <img class="auth-side-image w-full h-full object-cover"
                    src="https://images.unsplash.com/photo-1515003197210-e0cd71810b5f?auto=format&fit=crop&w=1400&q=88"
                    alt="Fresh plated food">
                <div class="absolute inset-x-8 bottom-8 card p-5 bg-white/95 backdrop-blur">
                    <p class="font-extrabold text-xl tracking-[-.03em]">Built for repeat favorites.</p>
                    <p class="muted text-sm mt-2">Designed as a polished frontend screen ready to connect to Laravel authentication.</p>
                </div>
            </div>
        </section>
    </main>
</body>

</html>