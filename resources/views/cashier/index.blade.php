@extends('layouts.app')

@section('title', 'Kasir - Kasir Kantin')
@section('heading', 'Kasir')

@section('content')

<div class="cashier-page">

    <div class="cashier-header">
        <div>
            <h2>Transaksi Penjualan</h2>
            <p>Pilih barang untuk memulai transaksi.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="success-alert">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="error-alert">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="error-alert">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="cashier-layout">

        <div class="product-section">

            <form action="{{ route('cashier.index') }}" method="GET" class="search-form">
                <input type="text" name="search"
                       value="{{ request('search') }}"
                       placeholder="Cari nama atau kode barang...">
                <button type="submit">Cari</button>
            </form>

            <div class="product-grid">
                @forelse($products as $product)
                    <div class="product-card">

                        <div class="product-image">
                            @if($product->image)
                                <img src="{{ asset('storage/'.$product->image) }}"
                                     alt="{{ $product->name }}">
                            @else
                                <span>📦</span>
                            @endif
                        </div>

                        <div class="product-info">
                            <h4>{{ $product->name }}</h4>
                            <p>{{ $product->category->name ?? 'Tanpa kategori' }}</p>

                            <strong>
                                Rp {{ number_format($product->selling_price, 0, ',', '.') }}
                            </strong>

                            <small>Stok: {{ $product->stock }} {{ $product->unit }}</small>

                            <button type="button"
                                class="add-button"
                                data-id="{{ $product->id }}"
                                data-name="{{ $product->name }}"
                                data-price="{{ $product->selling_price }}"
                                data-stock="{{ $product->stock }}">
                                + Tambah
                            </button>
                        </div>
                    </div>
                @empty
                    <p>Barang tidak ditemukan atau stok habis.</p>
                @endforelse
            </div>

        </div>

        <div class="cart-section">

            <h3>🛒 Keranjang Belanja</h3>

            <form action="{{ route('cashier.store') }}" method="POST" id="checkout-form">
                @csrf

                <div id="cart-items">
                    <p class="empty-cart">Belum ada barang dipilih.</p>
                </div>

                <div class="cart-summary">
                    <div class="summary-row">
                        <span>Total Belanja</span>
                        <strong id="total-display">Rp 0</strong>
                    </div>

                    <label>Uang Pembayaran</label>
                    <input type="number" name="paid_amount"
                           id="paid-amount" min="0"
                           placeholder="Masukkan uang pembayaran" required>

                    <div class="summary-row change-row">
                        <span>Kembalian</span>
                        <strong id="change-display">Rp 0</strong>
                    </div>

                    <button type="submit" class="checkout-button" id="checkout-button" disabled>
                        Bayar Sekarang
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<style>
.cashier-page { color:#344e41; }
.cashier-header { margin-bottom:22px; }
.cashier-header h2 { margin:0 0 6px; }
.cashier-header p { color:#89958d; margin:0; }

.cashier-layout {
    display:grid;
    grid-template-columns:1fr 360px;
    gap:22px;
    align-items:start;
}

.search-form {
    display:flex;
    gap:10px;
    margin-bottom:18px;
}
.search-form input {
    flex:1;
    padding:13px;
    border:1px solid #dce5df;
    border-radius:9px;
}
.search-form button, .add-button {
    background:#527c61;
    color:white;
    border:0;
    padding:11px 16px;
    border-radius:8px;
    cursor:pointer;
}

.product-grid {
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(155px,1fr));
    gap:15px;
}
.product-card {
    background:white;
    padding:12px;
    border-radius:13px;
    box-shadow:0 3px 12px rgba(0,0,0,.04);
}
.product-image {
    height:125px;
    background:#f3f7f3;
    border-radius:9px;
    display:flex;
    align-items:center;
    justify-content:center;
    overflow:hidden;
}
.product-image img {
    width:100%;
    height:100%;
    object-fit:cover;
}
.product-image span { font-size:38px; }
.product-info h4 { margin:12px 0 5px; }
.product-info p, .product-info small {
    display:block;
    color:#89958d;
    margin:5px 0;
}
.product-info strong { display:block; margin:8px 0; }
.add-button { width:100%; margin-top:10px; }

.cart-section {
    background:white;
    padding:20px;
    border-radius:14px;
    box-shadow:0 3px 15px rgba(0,0,0,.05);
    position:sticky;
    top:20px;
}
.cart-section h3 { margin-top:0; }
.empty-cart { color:#999; text-align:center; padding:25px 0; }

.cart-item {
    display:flex;
    justify-content:space-between;
    gap:10px;
    padding:13px 0;
    border-bottom:1px solid #edf1ee;
}
.cart-item-info { flex:1; }
.cart-item-info strong { display:block; }
.cart-item-info small { color:#89958d; }
.quantity-control {
    display:flex;
    align-items:center;
    gap:8px;
    margin-top:8px;
}
.quantity-control button {
    border:0;
    background:#edf3ee;
    padding:4px 9px;
    border-radius:5px;
    cursor:pointer;
}
.remove-button {
    color:#d9534f;
    background:none;
    border:0;
    cursor:pointer;
}
.cart-summary { margin-top:20px; }
.summary-row {
    display:flex;
    justify-content:space-between;
    margin-bottom:17px;
}
.cart-summary label {
    display:block;
    margin-bottom:8px;
    font-weight:600;
}
.cart-summary input {
    width:100%;
    padding:12px;
    box-sizing:border-box;
    border:1px solid #dce5df;
    border-radius:8px;
    margin-bottom:18px;
}
.change-row { color:#527c61; }
.checkout-button {
    width:100%;
    padding:14px;
    border:0;
    background:#527c61;
    color:white;
    border-radius:9px;
    font-weight:bold;
    cursor:pointer;
}
.checkout-button:disabled {
    background:#aaa;
    cursor:not-allowed;
}
.success-alert, .error-alert {
    padding:13px;
    border-radius:8px;
    margin-bottom:15px;
}
.success-alert { background:#d1fae5; color:#166534; }
.error-alert { background:#fee2e2; color:#b42318; }

@media(max-width:900px) {
    .cashier-layout { grid-template-columns:1fr; }
    .cart-section { position:static; }
}
</style>

<script>
const cart = {};

const rupiah = number =>
    'Rp ' + Number(number).toLocaleString('id-ID');

function renderCart() {
    const container = document.getElementById('cart-items');
    let total = 0;
    let html = '';

    Object.values(cart).forEach(item => {
        const subtotal = item.price * item.quantity;
        total += subtotal;

        html += `
            <div class="cart-item">
                <div class="cart-item-info">
                    <strong>${escapeHTML(item.name)}</strong>
                    <small>${rupiah(item.price)}</small>
                    <div class="quantity-control">
                        <button type="button" onclick="changeQty(${item.id}, -1)">−</button>
                        <span>${item.quantity}</span>
                        <button type="button" onclick="changeQty(${item.id}, 1)">+</button>
                    </div>
                    <input type="hidden" name="items[${item.id}][product_id]" value="${item.id}">
                    <input type="hidden" name="items[${item.id}][quantity]" value="${item.quantity}">
                </div>
                <div>
                    <strong>${rupiah(subtotal)}</strong>
                    <button type="button" class="remove-button"
                        onclick="removeItem(${item.id})">Hapus</button>
                </div>
            </div>
        `;
    });

    container.innerHTML = html || '<p class="empty-cart">Belum ada barang dipilih.</p>';

    document.getElementById('total-display').textContent = rupiah(total);

    const paid = Number(document.getElementById('paid-amount').value) || 0;
    document.getElementById('change-display').textContent =
        rupiah(Math.max(0, paid - total));

    document.getElementById('checkout-button').disabled =
        total <= 0 || paid < total;
}

function escapeHTML(value) {
    return String(value).replace(/[&<>"']/g, char => ({
        '&':'&amp;', '<':'&lt;', '>':'&gt;',
        '"':'&quot;', "'":'&#039;'
    })[char]);
}

document.querySelectorAll('.add-button').forEach(button => {
    button.addEventListener('click', () => {
        const id = Number(button.dataset.id);

        if (!cart[id]) {
            cart[id] = {
                id,
                name: button.dataset.name,
                price: Number(button.dataset.price),
                stock: Number(button.dataset.stock),
                quantity: 0
            };
        }

        if (cart[id].quantity < cart[id].stock) {
            cart[id].quantity++;
        }

        renderCart();
    });
});

function changeQty(id, amount) {
    if (!cart[id]) return;

    const next = cart[id].quantity + amount;

    if (next <= 0) {
        delete cart[id];
    } else if (next <= cart[id].stock) {
        cart[id].quantity = next;
    }

    renderCart();
}

function removeItem(id) {
    delete cart[id];
    renderCart();
}

document.getElementById('paid-amount').addEventListener('input', renderCart);

document.getElementById('checkout-form').addEventListener('submit', function(event) {
    if (Object.keys(cart).length === 0) {
        event.preventDefault();
        alert('Keranjang masih kosong.');
        return;
    }

    const total = Object.values(cart).reduce(
        (sum, item) => sum + item.price * item.quantity, 0
    );

    const paid = Number(document.getElementById('paid-amount').value);

    if (paid < total) {
        event.preventDefault();
        alert('Uang pembayaran masih kurang.');
    }
});

renderCart();
</script>

@endsection
