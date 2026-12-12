@extends('layouts.admin')

@section('title', 'Order Details')
@section('header_title', 'Order Details')

@section('content')
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-lg font-semibold text-zinc-900">Order {{ $order->order_number }}</h2>
            <p class="mt-1 text-sm text-zinc-500">Date: {{ $order->created_at->format('d M Y, h:i A') }}</p>
        </div>
        <a href="{{ route('admin.orders.index') }}"
            class="inline-flex items-center gap-1.5 rounded-xl border border-zinc-300 bg-white px-3.5 py-2 text-sm font-medium text-zinc-700 hover:bg-zinc-50">
            &larr; Back to Orders
        </a>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <!-- Customer & Order Info -->
        <div class="col-span-1 space-y-6">
            <div class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm">
                <h3 class="font-bold text-zinc-900 mb-4">Customer Info</h3>
                <div class="space-y-3 text-sm text-zinc-700">
                    <p><strong>Name:</strong> {{ $order->customer_name }}</p>
                    <p><strong>Phone:</strong> {{ $order->phone_number }}</p>
                    <p><strong>Order Type:</strong> {{ $order->order_type }}</p>
                    @if($order->table_number)
                        <p><strong>Table:</strong> {{ $order->table_number }}</p>
                    @endif
                </div>
            </div>

            <div class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm">
                <h3 class="font-bold text-zinc-900 mb-4">Order Status</h3>
                <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <select name="status"
                        class="block w-full rounded-md border-zinc-300 mb-3 py-2 text-sm shadow-sm focus:border-zinc-900 focus:ring-zinc-900">
                        <option value="Pending" {{ strtolower($order->status) == 'pending' ? 'selected' : '' }}>Pending
                        </option>
                        <option value="Preparing" {{ strtolower($order->status) == 'preparing' ? 'selected' : '' }}>Preparing
                        </option>
                        <option value="Completed" {{ strtolower($order->status) == 'completed' ? 'selected' : '' }}>Completed
                        </option>
                        <option value="Cancelled" {{ strtolower($order->status) == 'cancelled' ? 'selected' : '' }}>Cancelled
                        </option>
                    </select>
                    <button type="submit"
                        class="w-full rounded-md bg-zinc-900 px-3 py-2 text-sm font-semibold text-white hover:bg-zinc-800">
                        Update Status
                    </button>
                </form>
            </div>
        </div>

        <!-- Order Items List -->
        <div class="col-span-1 lg:col-span-2">
            <div class="rounded-xl border border-zinc-200 bg-white shadow-sm overflow-hidden">
                <div class="bg-zinc-50 px-5 py-4 border-b border-zinc-200">
                    <h3 class="font-bold text-zinc-900">Ordered Items</h3>
                </div>

                <ul class="divide-y divide-zinc-200">
                    @forelse($order->items as $item)
                        <li class="p-5 flex justify-between items-center">
                            <div>
                                <!-- food relationship မှတဆင့် ဟင်းပွဲအမည်ကို လှမ်းခေါ်ခြင်း -->
                                <p class="font-semibold text-zinc-900">
                                    {{ $item->food ? $item->food->name : 'Unknown Food' }}
                                    <span class="text-zinc-500 font-normal">x {{ $item->quantity }}</span>
                                </p>
                            </div>
                            <!-- ဈေးနှုန်းကို quantity ဖြင့် မြှောက်၍ပြခြင်း -->
                            <p class="font-bold text-zinc-900">{{ number_format($item->price * $item->quantity) }} MMK</p>
                        </li>
                    @empty
                        <li class="p-5 text-center text-sm text-zinc-500">
                            ဟင်းပွဲ အသေးစိတ်များ မတွေ့ရှိပါ။
                        </li>
                    @endforelse
                </ul>
                
                <div class="bg-zinc-50 p-5 border-t border-zinc-200 flex justify-between items-center">
                    <p class="font-bold text-zinc-900">Total Amount</p>
                    <p class="font-extrabold text-lg text-zinc-900">{{ number_format($order->total_amount) }} MMK</p>
                </div>
            </div>

            @if($order->special_note)
                <div class="mt-6 rounded-xl border border-yellow-200 bg-yellow-50 p-5 shadow-sm">
                    <h3 class="font-bold text-yellow-800 mb-2">Order Special Note</h3>
                    <p class="text-sm text-yellow-700">{{ $order->special_note }}</p>
                </div>
            @endif
        </div>
    </div>
@endsection