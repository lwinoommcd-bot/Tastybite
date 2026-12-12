const sampleFoods = Object.freeze({
  1: { id: '1', name: 'Smoky House Burger', price: 12500, image: 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?auto=format&fit=crop&w=700&q=85' },
  2: { id: '2', name: 'Garden Fire Pizza', price: 18500, image: 'https://images.unsplash.com/photo-1574071318508-1cdbab80d002?auto=format&fit=crop&w=700&q=85' },
  3: { id: '3', name: 'Sesame Chicken Noodles', price: 9500, image: 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?auto=format&fit=crop&w=700&q=85' },
  4: { id: '4', name: 'Creamy Iced Coffee', price: 4500, image: 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?auto=format&fit=crop&w=700&q=85' },
  5: { id: '5', name: 'Dark Chocolate Cake', price: 6500, image: 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=700&q=85' },
  6: { id: '6', name: 'Crispy Chicken Bowl', price: 10500, image: 'https://images.unsplash.com/photo-1547592180-85f173990554?auto=format&fit=crop&w=700&q=85' }
});

const CART_KEY = 'tastybite_cart_v2';
const LEGACY_CART_KEY = 'tastybite_cart';
const ORDER_NOTE_KEY = 'tastybite_order_note';
const LAST_ORDER_KEY = 'tastybite_last_order';
const MAX_QTY = 99;
const CART_EVENT = 'tastybite:cart-changed';

function money(value) {
  const amount = Number(value);
  return `${new Intl.NumberFormat('en-US').format(Number.isFinite(amount) ? amount : 0)} MMK`;
}

function safeJsonParse(value, fallback) {
  try { return JSON.parse(value); } catch (_) { return fallback; }
}

function escapeHtml(value) {
  return String(value)
    .replaceAll('&', '&amp;')
    .replaceAll('<', '&lt;')
    .replaceAll('>', '&gt;')
    .replaceAll('"', '&quot;')
    .replaceAll("'", '&#039;');
}

function escapeAttr(value) { return escapeHtml(value); }

function setText(selector, value) {
  const el = document.querySelector(selector);
  if (el) el.textContent = value == null ? '' : String(value);
}

function normalizeNote(value) {
  return String(value || '').trim().replace(/\s+/g, ' ').slice(0, 240);
}

function createLineId(foodId, note = '') {
  return `${foodId}::${normalizeNote(note).toLowerCase() || 'default'}`;
}

function normalizeStoredCart(raw) {
  if (!Array.isArray(raw)) return [];
  const lines = [];

  raw.forEach(row => {
    const foodId = String(row?.id || '');
    if (!row) return;
    const note = normalizeNote(row.note);
    const qty = Math.max(1, Math.min(MAX_QTY, Math.floor(Number(row.qty || row.quantity) || 1)));
    const lineId = createLineId(foodId, note);
    const existing = lines.find(line => line.lineId === lineId);

    if (existing) {
      existing.qty = Math.min(MAX_QTY, existing.qty + qty);
    } else {
      lines.push({
        id: foodId,
        qty: qty,
        note: note,
        lineId: lineId,
        name: row.name || sampleFoods[foodId]?.name || 'Food Item',
        price: Number(row.price || sampleFoods[foodId]?.price || 0),
        image: row.image || sampleFoods[foodId]?.image || ''
      });
    }
  }); 

  return lines;
}


function readRawCart() {
  const current = safeJsonParse(localStorage.getItem(CART_KEY) || 'null', null);
  if (Array.isArray(current)) return current;

  const legacy = safeJsonParse(localStorage.getItem(LEGACY_CART_KEY) || '[]', []);
  if (Array.isArray(legacy) && legacy.length) {
    const migrated = normalizeStoredCart(legacy);
    localStorage.setItem(CART_KEY, JSON.stringify(migrated));
    localStorage.removeItem(LEGACY_CART_KEY);
    return migrated;
  }

  return [];
}

function getCart() {
  const normalized = normalizeStoredCart(readRawCart());
  localStorage.setItem(CART_KEY, JSON.stringify(normalized));
  return normalized;
}

function saveCart(cart) {
  const normalized = normalizeStoredCart(cart);
  localStorage.setItem(CART_KEY, JSON.stringify(normalized));
  localStorage.removeItem(LEGACY_CART_KEY);
  window.dispatchEvent(new CustomEvent(CART_EVENT));
  return normalized;
}

function hydrateLine(line) {
  return {
    id: String(line.id),
    name: line.name || sampleFoods[String(line.id)]?.name || 'Food Item',
    price: Number(line.price || sampleFoods[String(line.id)]?.price || 0),
    image: line.image || sampleFoods[String(line.id)]?.image || '',
    qty: Number(line.qty || 1),
    note: line.note || '',
    lineId: line.lineId || createLineId(line.id, line.note)
  };
}

function getHydratedCart() {
  return getCart().map(hydrateLine).filter(Boolean);
}

function getCartCount() {
  return getCart().reduce((sum, line) => sum + line.qty, 0);
}

function getCartTotal() {
  return getHydratedCart().reduce((sum, item) => sum + (item.price * item.qty), 0);
}

function addToCart(id, qty = 1, note = '', productData = {}) {
  const foodId = String(id);
  const cart = getCart();
  const cleanNote = normalizeNote(note);
  const lineId = createLineId(foodId, cleanNote);
  const existing = cart.find(line => line.lineId === lineId);
  const amount = Math.max(1, Math.min(MAX_QTY, Math.floor(Number(qty) || 1)));

  if (existing) {
    existing.qty = Math.min(MAX_QTY, existing.qty + amount);
  } else {
    cart.push({
      id: foodId,
      qty: amount,
      note: cleanNote,
      lineId,
      name: productData.name || 'Food Item',
      price: Number(productData.price) || 0,
      image: productData.image || ''
    });
  }

  saveCart(cart);
}

function updateCartLine(lineId, qty) {
  const amount = Math.floor(Number(qty) || 0);
  const cart = getCart();
  const index = cart.findIndex(line => line.lineId === lineId);
  if (index < 0) return;

  if (amount <= 0) cart.splice(index, 1);
  else cart[index].qty = Math.min(MAX_QTY, amount);

  saveCart(cart);
}

function removeCartLine(lineId) {
  saveCart(getCart().filter(line => line.lineId !== lineId));
}

function updateCartCount() {
  const count = getCartCount();
  document.querySelectorAll('[data-cart-count]').forEach(el => {
    el.textContent = String(count);
    el.classList.toggle('hidden', count === 0 && el.dataset.hideZero === 'true');
  });
}

function cartItemTemplate(item) {
  return `<article class="card p-4 sm:p-5 flex gap-4 sm:gap-5 items-start" data-cart-line="${escapeAttr(item.lineId)}">
    <img src="${escapeAttr(item.image)}" alt="${escapeAttr(item.name)}" class="w-24 h-24 sm:w-28 sm:h-28 rounded-2xl object-cover shrink-0">
    <div class="flex-1 min-w-0">
      <div class="flex justify-between gap-4">
        <div><h2 class="font-extrabold text-lg tracking-[-.02em]">${escapeHtml(item.name)}</h2>${item.note ? `<p class="text-xs muted mt-1">${escapeHtml(item.note)}</p>` : ''}</div>
        <p class="price whitespace-nowrap">${money(item.price * item.qty)}</p>
      </div>
      <div class="flex items-center justify-between gap-4 mt-5">
        <div class="inline-flex items-center border border-[#dcdad4] rounded-xl bg-white p-1">
          <button type="button" data-cart-minus class="w-9 h-9 rounded-lg hover:bg-[#f4f4f1] text-lg" aria-label="Decrease quantity">−</button>
          <span data-cart-qty class="w-9 text-center text-sm font-extrabold">${item.qty}</span>
          <button type="button" data-cart-plus class="w-9 h-9 rounded-lg hover:bg-[#f4f4f1] text-lg" aria-label="Increase quantity">+</button>
        </div>
        <button type="button" data-cart-remove class="text-sm font-bold muted hover:text-[#9e4b3d]">Remove</button>
      </div>
    </div>
  </article>`;
}

function renderCart() {
  const mount = document.querySelector('[data-cart-items]');
  if (!mount) return;
  const cart = getHydratedCart();

  mount.innerHTML = cart.length
    ? cart.map(cartItemTemplate).join('')
    : `<div class="card p-8 sm:p-10 text-center"><div class="w-12 h-12 rounded-full bg-[#f4f4f1] grid place-items-center mx-auto">↗</div><h2 class="text-xl font-extrabold mt-4">Your cart is empty.</h2><p class="muted mt-2">Choose something from the menu to get started.</p><a href="/menu" class="btn-primary px-5 py-3 mt-5">Browse menu</a></div>`;

  const total = getCartTotal();
  document.querySelectorAll('[data-subtotal]').forEach(el => el.textContent = money(total));
  document.querySelectorAll('[data-total]').forEach(el => el.textContent = money(total));

  const checkout = document.querySelector('[data-checkout-link]');
  if (checkout) {
    const disabled = cart.length === 0;
    checkout.classList.toggle('opacity-40', disabled);
    checkout.classList.toggle('pointer-events-none', disabled);
    checkout.setAttribute('aria-disabled', disabled ? 'true' : 'false');
  }
}

function setupCartActions() {
  document.addEventListener('click', event => {
    const card = event.target.closest('[data-cart-line]');
    if (!card) return;
    const lineId = card.dataset.cartLine;
    const line = getCart().find(item => item.lineId === lineId);
    if (!line) return;

    if (event.target.closest('[data-cart-plus]')) updateCartLine(lineId, line.qty + 1);
    if (event.target.closest('[data-cart-minus]')) updateCartLine(lineId, line.qty - 1);
    if (event.target.closest('[data-cart-remove]')) removeCartLine(lineId);
  });
}

function setupMobileNav() {
  const button = document.querySelector('[data-mobile-btn]');
  const menu = document.querySelector('[data-mobile-menu]');
  if (!button || !menu) return;
  button.setAttribute('aria-expanded', 'false');
  button.addEventListener('click', () => {
    const wasOpen = !menu.classList.contains('hidden');
    menu.classList.toggle('hidden');
    button.setAttribute('aria-expanded', String(!wasOpen));
  });
}

function setupAddButtons() {
  document.querySelectorAll('[data-add]').forEach(button => {
    button.addEventListener('click', () => {
      const id = button.dataset.add;
      const name = button.dataset.name || sampleFoods[id]?.name || 'Food Item';
      const price = parseFloat(button.dataset.price || sampleFoods[id]?.price || 0);
      const image = button.dataset.image || sampleFoods[id]?.image || '';
      
      addToCart(id, 1, '', { name, price, image });
    });
  });
}

// Search နှင့် Filter လုပ်ဆောင်ချက်များကို ပြန်လည်ထည့်သွင်းခြင်း
function setupMenuFilter() {
  const buttons = [...document.querySelectorAll('[data-filter]')];
  const cards = [...document.querySelectorAll('[data-category]')];
  const search = document.querySelector('[data-search]');
  if (!cards.length) return;

  let activeFilter = 'all';
  let query = '';
  const apply = () => cards.forEach(card => {
    const matchesCategory = activeFilter === 'all' || card.dataset.category === activeFilter;
    const matchesSearch = card.textContent.toLowerCase().includes(query);
    card.hidden = !(matchesCategory && matchesSearch);
  });

  buttons.forEach(button => button.addEventListener('click', () => {
    activeFilter = button.dataset.filter || 'all';
    buttons.forEach(item => item.classList.toggle('active', item === button));
    apply();
  }));

  search?.addEventListener('input', () => {
    query = search.value.trim().toLowerCase();
    apply();
  });
}

function refreshCartUI() {
  updateCartCount();
  renderCart();
}

window.addEventListener(CART_EVENT, refreshCartUI);
window.addEventListener('storage', event => {
  if ([CART_KEY, LEGACY_CART_KEY].includes(event.key)) refreshCartUI();
});

// Checkout မျက်နှာပြင်အတွက် Subtotal, Total နှင့် Item များကို တွက်ချက်ဖော်ပြရန်
function renderCheckout() {
  const mount = document.querySelector('[data-checkout-items]');
  const cart = getHydratedCart();
  
  // အကယ်၍ checkout item list ပြမည့်နေရာ ရှိပါက render လုပ်မည်
  if (mount) {
    mount.innerHTML = cart.length
      ? cart.map(item => `
          <div class="flex justify-between items-center py-2 border-b border-[#f4f4f1]">
            <div>
              <p class="font-bold text-sm">${escapeHtml(item.name)} (x${item.qty})</p>
              ${item.note ? `<p class="text-xs text-gray-500">${escapeHtml(item.note)}</p>` : ''}
            </div>
            <p class="font-bold text-sm">${money(item.price * item.qty)}</p>
          </div>
        `).join('')
      : '<p class="text-gray-500 text-sm">Your cart is empty.</p>';
  }

  const total = getCartTotal();
  
  // Subtotal နှင့် Total များကို data selector ဖြင့် ရှာပြီး တန်ဖိုးထည့်ခြင်း
  document.querySelectorAll('[data-subtotal]').forEach(el => el.textContent = money(total));
  document.querySelectorAll('[data-total]').forEach(el => el.textContent = money(total));
}



function setupOrderTypeToggle() {
    const orderTypeSelect = document.querySelector('[data-order-type]');
    const tableWrap = document.querySelector('[data-table-wrap]');

    if (!orderTypeSelect || !tableWrap) return;

    function toggleTable() {
        if (orderTypeSelect.value === 'Dine In') {
            tableWrap.classList.remove('hidden'); // Dine In ဆိုလျှင် Table ပေါ်မည်
        } else {
            tableWrap.classList.add('hidden');    // Takeaway ဆိုလျှင် Table ဖျောက်မည်
        }
    }

    // စဝင်လာချင်း စစ်ဆေးရန်
    toggleTable();

    // Order type ပြောင်းလဲသည့်အခါ마다 စစ်ဆေးရန်
    orderTypeSelect.addEventListener('change', toggleTable);
}

// Product Detail Page နှင့် အခြား Setup များကို ပေါင်းစပ်ခြင်း
document.addEventListener('DOMContentLoaded', function () {
    setupMobileNav();
    setupAddButtons();
    setupCartActions();
    setupMenuFilter();
    refreshCartUI();
    renderCheckout();
    setupOrderTypeToggle();

    const minusBtn = document.querySelector('[data-qty-minus]');
    const plusBtn = document.querySelector('[data-qty-plus]');
    const qtyValue = document.querySelector('[data-qty-value]');
    const addBtn = document.querySelector('[data-product-add]');
    const noteInput = document.querySelector('[data-product-note]');

    if (!addBtn) return;

    const productId = String(addBtn.getAttribute('data-id')).trim();
    const basePrice = parseFloat(addBtn.getAttribute('data-price')) || 0;

    // Cart ထဲတွင် ရှိပြီးသား Quantity ကို Type အမှန်နဲ့ တိကျစွာ ရှာယူရန်
    const cart = getCart();
    const existingLine = cart.find(item => String(item.id) === productId);
    let quantity = existingLine ? Number(existingLine.qty) : 0;
    if (qtyValue) qtyValue.textContent = quantity;

    function updateAddButtonPrice() {
        const totalPrice = basePrice * quantity;
        const formattedPrice = totalPrice.toLocaleString();
        if (quantity === 0) {
            addBtn.textContent = `Remove from cart`;
        } else {
            addBtn.textContent = `Add to cart · ${formattedPrice} MMK`;
        }
    }

    updateAddButtonPrice();

    if (minusBtn) {
        minusBtn.addEventListener('click', () => {
            if (quantity > 0) {
                quantity--;
                qtyValue.textContent = quantity;
                updateAddButtonPrice();
            }
        });
    }

    if (plusBtn) {
        plusBtn.addEventListener('click', () => {
            quantity++;
            qtyValue.textContent = quantity;
            updateAddButtonPrice();
        });
    }

    addBtn.addEventListener('click', () => {
        let currentCart = getCart();
        const note = noteInput ? noteInput.value : '';
        const cleanNote = normalizeNote(note);
        const lineId = createLineId(productId, cleanNote);

        // အရေအတွက် 0 ဖြစ်နေလျှင် Cart ထဲမှ ရှာပြီး ဖယ်ရှားမည်
        if (quantity === 0) {
            currentCart = currentCart.filter(item => item.lineId !== lineId);
            saveCart(currentCart);
            window.location.href = "/cart";
            return;
        }

        // အရေအတွက် 1 နှင့်အထက်ဆိုလျှင် ပုံမှန်အတိုင်း Cart ထဲသို့ ထည့်/ပြင်မည်
        const productName = addBtn.getAttribute('data-name');
        const productImage = addBtn.getAttribute('data-image');

        currentCart = currentCart.filter(item => item.lineId !== lineId);
        currentCart.push({
            id: productId,
            qty: quantity,
            note: cleanNote,
            lineId: lineId,
            name: productName,
            price: basePrice,
            image: productImage
        });

        saveCart(currentCart);
        window.location.href = "/cart";
    });
});