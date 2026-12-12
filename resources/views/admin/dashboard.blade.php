@extends('layouts.admin')

@section('title', 'Dashboard - AdminKit')
@section('header_title', 'Dashboard')

@section('content')
    <div class="space-y-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm text-zinc-500">Overview</p>
                <h2 class="mt-1 text-2xl font-semibold tracking-tight">Welcome back</h2>
            </div>
            <div class="flex gap-2">
                <button
                    class="rounded-xl border border-zinc-300 bg-white px-4 py-2.5 text-sm font-medium hover:bg-zinc-50">Export</button>
                <a href="{{ route('admin.food.create') }}"
                    class="rounded-xl bg-zinc-900 px-4 py-2.5 text-sm font-medium text-white hover:bg-zinc-800">Create</a>
            </div>
        </div>

        <!-- Stats Cards Section -->
        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <!-- Total Users -->
            <article class="rounded-2xl border border-zinc-200 bg-white p-5">
                <p class="text-sm text-zinc-500">Total Users</p>
                <div class="mt-2 flex items-end justify-between">
                    <p class="text-3xl font-semibold">{{ number_format($totalUsers) }}</p>
                    <span class="rounded-full bg-emerald-50 px-2 py-1 text-xs text-emerald-700">Active</span>
                </div>
            </article>

            <!-- Orders -->
            <article class="rounded-2xl border border-zinc-200 bg-white p-5">
                <p class="text-sm text-zinc-500">Orders</p>
                <div class="mt-2 flex items-end justify-between">
                    <p class="text-3xl font-semibold">{{ number_format($totalOrders) }}</p>
                    <span class="rounded-full bg-sky-50 px-2 py-1 text-xs text-sky-700">Total</span>
                </div>
            </article>

            <!-- Revenue -->
            <article class="rounded-2xl border border-zinc-200 bg-white p-5">
                <p class="text-sm text-zinc-500">Revenue</p>
                <div class="mt-2 flex items-end justify-between">
                    <p class="text-3xl font-semibold">${{ number_format($totalRevenue, 2) }}</p>
                    <span class="rounded-full bg-emerald-50 px-2 py-1 text-xs text-emerald-700">Earned</span>
                </div>
            </article>

            <!-- Pending -->
            <article class="rounded-2xl border border-zinc-200 bg-white p-5">
                <p class="text-sm text-zinc-500">Pending</p>
                <div class="mt-2 flex items-end justify-between">
                    <p class="text-3xl font-semibold">{{ $pendingOrders }}</p>
                    <span class="rounded-full bg-amber-50 px-2 py-1 text-xs text-amber-700">Review</span>
                </div>
            </article>
        </section>

        <!-- Recent Records & Quick Actions -->
        <section class="grid gap-6 xl:grid-cols-3">
            <!-- Table -->
            <div class="overflow-hidden rounded-2xl border border-zinc-200 bg-white xl:col-span-2">
                <div class="flex items-center justify-between border-b border-zinc-200 px-5 py-4">
                    <div>
                        <h3 class="font-semibold">Recent records</h3>
                        <p class="mt-1 text-xs text-zinc-500">Latest orders from customers</p>
                    </div>
                    <a href="{{ route('admin.orders.index') }}"
                        class="text-sm font-medium text-zinc-600 hover:text-zinc-950">View all</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-zinc-50 text-left text-zinc-500">
                            <tr>
                                <th class="px-5 py-3 font-medium">Name</th>
                                <th class="px-5 py-3 font-medium">Status</th>
                                <th class="px-5 py-3 font-medium">Date</th>
                                <th class="px-5 py-3 text-right font-medium">Amount</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-100">
                            @forelse($recentOrders as $order)
                                <tr>
                                    <td class="px-5 py-4 font-medium">{{ $order->user->name ?? 'Guest User' }}</td>
                                    <td class="px-5 py-4">
                                        <span
                                            class="rounded-full px-2.5 py-1 text-xs 
                                                {{ $order->status == 'pending' ? 'bg-amber-50 text-amber-700' : 'bg-emerald-50 text-emerald-700' }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 text-zinc-500">{{ $order->created_at->format('M d, Y') }}</td>
                                    <td class="px-5 py-4 text-right">${{ number_format($order->total, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-5 py-6 text-center text-zinc-500">No recent orders found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="rounded-2xl border border-zinc-200 bg-white p-5">
                <h3 class="font-semibold">Quick actions</h3>
                <div class="mt-5 space-y-3">
                    <a href="{{ route('admin.food.create') }}"
                        class="block rounded-xl border border-zinc-200 p-4 hover:bg-zinc-50">
                        <p class="text-sm font-medium">Create new food item</p>
                        <p class="mt-1 text-xs text-zinc-500">Add a new item to the menu.</p>
                    </a>
                    <a href="{{ route('admin.orders.index') }}"
                        class="block rounded-xl border border-zinc-200 p-4 hover:bg-zinc-50">
                        <p class="text-sm font-medium">Manage orders</p>
                        <p class="mt-1 text-xs text-zinc-500">View and update order status.</p>
                    </a>
                    <a href="{{ route('admin.users.index') }}"
                        class="block rounded-xl border border-zinc-200 p-4 hover:bg-zinc-50">
                        <p class="text-sm font-medium">Manage users</p>
                        <p class="mt-1 text-xs text-zinc-500">View registered customers and admins.</p>
                    </a>
                </div>
            </div>
        </section>
    </div>
@endsection