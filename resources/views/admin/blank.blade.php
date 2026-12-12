@extends('layouts.admin')

@section('title', 'Blank Page - TastyBite Admin')
@section('header_title', 'Blank Page')

@section('content')
<div class="space-y-6">
    <div>
        <p class="text-sm text-zinc-500">Starter page</p>
        <h2 class="mt-1 text-2xl font-semibold tracking-tight">Page Title</h2>
    </div>
    
    <section class="min-h-[420px] rounded-2xl border border-zinc-200 bg-white p-6">
        <div class="flex h-full min-h-[360px] items-center justify-center rounded-xl border border-dashed border-zinc-300 bg-zinc-50/60">
            <div class="max-w-sm text-center">
                <h3 class="font-medium">Your content goes here</h3>
                <p class="mt-2 text-sm leading-6 text-zinc-500">Copy this page whenever you need a new admin screen. The sidebar and topbar will stay consistent.</p>
            </div>
        </div>
    </section>
</div>
@endsection