@extends('layouts.admin')

@section('title', 'Manage Orders')
@section('header_title', 'Orders Management')

@section('content')
    <div class="mb-6">
        <h2 class="text-lg font-semibold text-zinc-900">Orders Management</h2>
        <p class="mt-1 text-sm text-zinc-500">Customer များမှာယူထားသော အော်ဒါများကို ကြည့်ရှုပြီး အခြေအနေ (Status)
            ပြောင်းလဲနိုင်ပါသည်။</p>
    </div>

    @if(session('success'))
        <div class="mb-4 rounded-xl bg-green-50 p-4 text-sm text-green-800 border border-green-200">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto rounded-xl border border-zinc-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-zinc-200">
            <thead class="bg-zinc-50">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase">Order No.</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase">Date</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase">Customer Info
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase">Order Type</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase">Total</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase">Status</th>
                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-zinc-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-200 bg-white">
                @forelse($orders as $order)
                    <tr>
                        <!-- Order Number -->
                        <td class="whitespace-nowrap px-6 py-4 text-sm font-bold text-zinc-900">{{ $order->order_number }}</td>

                        <!-- Date -->
                        <td class="whitespace-nowrap px-6 py-4 text-sm text-zinc-500">
                            {{ $order->created_at->format('d M Y, h:i A') }}
                        </td>

                        <!-- Customer Info -->
                        <td class="whitespace-nowrap px-6 py-4">
                            <div class="text-sm font-medium text-zinc-900">{{ $order->customer_name }}</div>
                            <div class="text-sm text-zinc-500">{{ $order->phone_number }}</div>
                        </td>

                        <!-- Order Type (Takeaway ကို စစ်ဆေးထားသော အမှန်) -->
                        <td class="whitespace-nowrap px-6 py-4 text-sm text-zinc-900">
                            <span class="font-medium">{{ $order->order_type }}</span>
                            @if($order->table_number && strtolower($order->order_type) !== 'takeaway')
                                <span class="text-zinc-500 text-xs block">{{ $order->table_number }}</span>
                            @endif
                        </td>

                        <!-- Total -->
                        <td class="whitespace-nowrap px-6 py-4 text-sm font-bold text-zinc-900">
                            {{ number_format($order->total_amount) }} MMK
                        </td>

                        <!-- Status -->
                        <td class="whitespace-nowrap px-6 py-4 text-sm">
                            @php
                                $statusColors = [
                                    'pending' => 'bg-yellow-100 text-yellow-800',
                                    'preparing' => 'bg-blue-100 text-blue-800',
                                    'completed' => 'bg-green-100 text-green-800',
                                    'cancelled' => 'bg-red-100 text-red-800',
                                ];
                                $colorClass = $statusColors[strtolower($order->status)] ?? 'bg-gray-100 text-gray-800';
                            @endphp
                            <span
                                class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $colorClass }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>

                        <!-- Action Column -->
                        <td class="whitespace-nowrap px-6 py-4 text-right text-sm">
                            <div class="flex items-center justify-end gap-4">
                                <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST"
                                    class="flex items-center gap-2">
                                    @csrf
                                    @method('PUT')
                                    <select name="status"
                                        class="block w-28 rounded-md border-zinc-300 py-1 text-xs shadow-sm focus:border-zinc-900 focus:ring-zinc-900">
                                        <option value="Pending" {{ strtolower($order->status) == 'pending' ? 'selected' : '' }}>
                                            Pending</option>
                                            <option value="Preparing" {{ strtolower($order->status) == 'preparing' ? 'selected' : '' }}>Preparing</option>
                                            <option value="Ready" {{ strtolower($order->status) == 'ready' ? 'selected' : '' }}>Ready
                                            </option>
                                        <option value="Completed" {{ strtolower($order->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                                        <option value="Cancelled" {{ strtolower($order->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    </select>
                                    <button type="submit"
                                        class="rounded-md bg-zinc-900 px-3 py-1.5 text-xs font-semibold text-white hover:bg-zinc-800">
                                        Update
                                    </button>
                                </form>

                                <!-- Details Link -->
                                <a href="{{ route('admin.orders.show', $order->id) }}"
                                    class="text-xs font-medium text-indigo-600 hover:text-indigo-900 hover:underline">
                                    Details &rarr;
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center text-sm text-zinc-500">
                            လက်ရှိတွင် အော်ဒါမှာယူထားမှု မရှိသေးပါ။
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection