@extends('layouts.frontend')

@section('title', 'Your Profile — TastyBite')

{{-- Profile Header/Navbar သီးသန့်ပြောင်းလဲခြင်း --}}
@section('navbar')
    <div class="max-w-7xl mx-auto px-5 sm:px-6 py-4 flex items-center justify-between">
        <a href="{{ url('/') }}" class="flex items-center gap-2.5 font-extrabold tracking-[-.03em] text-lg">
            <span class="logo-mark">TB</span>tastybite.
        </a>
        <div class="flex items-center gap-3">
            <a href="{{ url('/my-orders') }}" class="text-sm font-bold">My orders</a>
            <a href="{{ url('/cart') }}" class="btn-secondary px-3.5 py-2.5 text-sm">Cart</a>
        </div>
    </div>
@endsection

@section('content')
    <main class="max-w-5xl mx-auto px-5 sm:px-6 py-12 lg:py-16">
        <div class="grid lg:grid-cols-[.68fr_1.32fr] gap-7 items-start">
            <aside class="card p-6 sm:p-7 lg:sticky lg:top-28">
                <div
                    class="w-16 h-16 rounded-full border-2 border-blue-200 overflow-hidden bg-[#171716] text-white grid place-items-center text-xl font-extrabold shrink-0">
                    @if(Auth::user()->avatar)
                        {{-- ဓာတ်ပုံရှိပါက အဝိုင်းပုံစံပေါ်စေရန် --}}
                        <img src="{{ asset(Auth::user()->avatar) }}" alt="{{ Auth::user()->name }}"
                            class="w-full h-full object-cover "> 
                    @else
                        {{-- ပုံမရှိပါက နာမည်အစစာလုံး ၂ လုံးကို ပြမည် --}}
                        {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                    @endif
                </div>
                <h1 class="text-2xl font-extrabold tracking-[-.035em] mt-5">{{ Auth::user()->name }}</h1>
                <p class="muted text-sm mt-1">{{ Auth::user()->email }}</p>
                <div class="border-t border-[#e8e7e2] mt-6 pt-5 text-sm">
                    <div class="flex justify-between">
                        <span class="muted">Member since</span>
                        <span class="font-bold">{{ Auth::user()->created_at->format('M Y') }}</span>
                    </div>
                </div>
                <div class="grid gap-2 mt-6">
                    <a href="{{ url('/my-orders') }}" class="btn-secondary py-3 text-center">My orders</a>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-secondary py-3 text-center w-full">Sign out</button>
                    </form>
                </div>
            </aside>

            <section class="card p-6 sm:p-8">
                <span class="eyebrow">Account</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold tracking-[-.045em] mt-4">Your details.</h2>
                <p class="muted mt-3">These values are used to prefill checkout.</p>

                {{-- Profile Update လုပ်မည့် Route ကို ချိတ်ရန် (ဥပမာ: route('profile.update')) --}}
                <form action="#" method="POST" class="mt-8">
                    @csrf
                    @method('PUT')
                    <div class="grid sm:grid-cols-2 gap-5">
                        <div class="sm:col-span-2">
                            <label class="font-bold text-sm">Full name</label>
                            <input name="name" value="{{ old('name', Auth::user()->name) }}" class="input-ui mt-2"
                                autocomplete="name">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="font-bold text-sm">Email</label>
                            <input name="email" value="{{ old('email', Auth::user()->email) }}" type="email"
                                class="input-ui mt-2" autocomplete="email">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="font-bold text-sm">Phone</label>
                            <input name="phone" value="{{ old('phone', Auth::user()->phone ?? '') }}" class="input-ui mt-2"
                                autocomplete="tel">
                        </div>
                    </div>
                    <button class="btn-primary px-6 py-3.5 mt-6" type="submit">Save changes</button>
                </form>
            </section>
        </div>
    </main>
@endsection