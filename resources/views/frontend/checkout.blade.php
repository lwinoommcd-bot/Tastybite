@extends('layouts.frontend')

@section('title', 'Checkout — TastyBite')

@section('content')
    <!-- Form ဖြင့် အစပြုခြင်း -->
    <form action="{{ url('/orders') }}" method="POST" id="checkout-form"
        class="max-w-6xl mx-auto px-5 sm:px-6 py-12 lg:py-16">
        @csrf

        <!-- LocalStorage မှ Cart ဒေတာများကို Backend သို့ ပို့ရန် Hidden Inputs များ -->
        <input type="hidden" name="items" id="input-items">
        <input type="hidden" name="total" id="input-total">

        <div class="max-w-2xl">
            <span class="eyebrow">Checkout</span>
            <h1 class="text-4xl sm:text-5xl font-extrabold tracking-[-.05em] mt-4">A few details, then you’re done.</h1>
            <p class="muted mt-4">Choose dine-in or takeaway and review your order before placing it.</p>
        </div>

        <div class="grid lg:grid-cols-[1.12fr_.88fr] gap-8 mt-10">
            <section data-checkout-details class="card p-6 sm:p-8">
                <h2 class="text-xl font-extrabold">Customer details</h2>
                <div class="grid sm:grid-cols-2 gap-5 mt-6">
                    <div class="sm:col-span-2">
                        <label class="font-bold text-sm">Full name</label>
                        <input type="text" value="{{ Auth::user()->name }}" name="customerName" data-customer-name class="input-ui mt-2"
                            placeholder="Your name" autocomplete="name" required>
                    </div>
                    <div>
                        <label class="font-bold text-sm">Phone number</label>
                        <input type="text" value="{{ Auth::user()->phone }}" name="phone" data-customer-phone class="input-ui mt-2" placeholder="09xxxxxxxxx"
                            autocomplete="tel" required>
                    </div>
                    <div>
                        <label class="font-bold text-sm">Order type</label>
                        <select name="orderType" data-order-type class="input-ui mt-2">
                            <option value="Takeaway">Takeaway</option>
                            <option value="Dine In">Dine In</option>
                        </select>
                    </div>
                    <div data-table-wrap class="hidden">
                        <label class="font-bold text-sm">Table number</label>
                        <select name="table" data-table-number class="input-ui mt-2">
                            <option value="Table 01">Table 01</option>
                            <option value="Table 02">Table 02</option>
                            <option value="Table 03">Table 03</option>
                            <option value="Table 04">Table 04</option>
                            <option value="Table 05">Table 05</option>
                        </select>
                    </div>

                    <div>
                        <label class="font-bold text-sm">Preferred time</label>
                        <select name="preferredTime" data-preferred-time class="input-ui mt-2">
                            <option value="As soon as possible">As soon as possible</option>
                            <option value="In 30 minutes">In 30 minutes</option>
                            <option value="In 1 hour">In 1 hour</option>
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="font-bold text-sm">Special note <span
                                class="muted font-normal">(optional)</span></label>
                        <textarea name="note" data-checkout-note class="input-ui mt-2 min-h-24"
                            placeholder="Any details for the restaurant"></textarea>
                    </div>
                </div>
            </section>

            <!-- Order review -->
            <aside class="card p-6 sm:p-8 h-fit lg:sticky lg:top-28">
                <h2 class="text-xl font-extrabold">Order review</h2>

                <div data-checkout-items class="divide-y divide-[#e8e7e2] mt-4"></div>

                <div class="border-t border-[#e8e7e2] mt-4 pt-4 flex justify-between text-sm">
                    <span class="muted">Subtotal</span>
                    <span data-subtotal class="font-bold">0 MMK</span>
                </div>
                <div class="mt-4 flex justify-between items-end">
                    <span class="font-extrabold">Total</span>
                    <span data-total class="price text-2xl">0 MMK</span>
                </div>

                <!-- Submit ခလုတ်အဖြစ် ပြောင်းလဲခြင်း -->
                <button type="submit" data-place-order class="btn-primary w-full py-4 mt-6 cursor-pointer">Place
                    order</button>
                <p class="text-xs text-center muted mt-3">Demo checkout — no real transaction.</p>
            </aside>
        </div>
    </form>

    <script>
        document.getElementById('checkout-form').addEventListener('submit', function (e) {
            // ဈေးနှုန်းများ အပြည့်အစုံပါဝင်သော getHydratedCart() ကို သုံးပါ
            const cart = typeof getHydratedCart === 'function' ? getHydratedCart() : [];

            if (cart.length === 0) {
                e.preventDefault();
                alert('Your cart is empty!');
                return;
            }

            // Hidden input တွေထဲသို့ items နဲ့ total ကို ထည့်ခြင်း
            document.getElementById('input-items').value = JSON.stringify(cart);

            const total = cart.reduce((sum, item) => sum + (Number(item.price) * Number(item.qty)), 0);
            document.getElementById('input-total').value = total;

            // Order အောင်မြင်စွာ တင်ပြီးမှ LocalStorage ရှိ Cart ကို ရှင်းလင်းရန် 
            // (Controller ဘက်သို့ အချက်အလက်များ အရင်ရောက်သွားစေရန် ဤနေရာတွင် မဖျက်သေးဘဲ ထားနိုင်သည်)
        });
    </script>

@endsection