@extends('layouts.app')

@section('page_title', 'Point of Sale')

@section('content')
<div class="flex flex-col lg:flex-row gap-8 h-[calc(100vh-140px)]">
    <!-- Product Selection -->
    <div class="flex-1 flex flex-col min-h-0">
        <div class="flex items-center gap-4 mb-6">
            <div class="relative flex-1">
                <i data-lucide="search" class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 w-5 h-5"></i>
                <input type="text" id="productSearch" placeholder="Cari produk atau scan barcode..." 
                    class="w-full bg-white/5 border border-white/10 rounded-2xl pl-12 pr-4 py-4 text-white focus:border-brand-neon outline-none">
            </div>
            <select id="categoryFilter" class="bg-white/5 border border-white/10 rounded-2xl px-6 py-4 text-slate-300 focus:border-brand-neon outline-none">
                <option value="all">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex-1 overflow-y-auto pr-2 grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 gap-4" id="productList">
            @foreach($products as $product)
            <div class="product-card card-glass rounded-3xl p-4 cursor-pointer hover:border-brand-neon/50 transition-all group" 
                data-id="{{ $product->id }}" 
                data-name="{{ $product->name }}" 
                data-price="{{ $product->price }}" 
                data-category="{{ $product->category_id }}">
                <div class="aspect-square rounded-2xl bg-slate-800 mb-4 flex items-center justify-center relative overflow-hidden">
                    <i data-lucide="image" class="text-slate-600 w-10 h-10"></i>
                    <div class="absolute inset-0 bg-brand-primary/20 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <i data-lucide="plus" class="text-white w-8 h-8"></i>
                    </div>
                </div>
                <h4 class="text-sm font-bold text-white truncate mb-1">{{ $product->name }}</h4>
                <p class="text-xs text-slate-400 mb-3">{{ $product->category->name }}</p>
                <div class="flex justify-between items-center">
                    <span class="text-brand-neon font-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                    <span class="text-[10px] text-slate-500">Stok: {{ $product->stock }}</span>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Cart Section -->
    <div class="w-full lg:w-96 flex flex-col min-h-0">
        <div class="card-glass rounded-3xl flex-1 flex flex-col overflow-hidden">
            <div class="p-6 border-b border-white/5 flex items-center justify-between">
                <h3 class="text-xl font-bold text-white">Keranjang</h3>
                <button onclick="clearCart()" class="text-xs text-red-400 hover:text-red-300">Kosongkan</button>
            </div>

            <!-- Cart Items -->
            <div class="flex-1 overflow-y-auto p-6 space-y-4" id="cartItems">
                <!-- Cart items will be injected here -->
                <div class="h-full flex flex-col items-center justify-center text-slate-500 opacity-50" id="emptyCart">
                    <i data-lucide="shopping-cart" class="w-16 h-16 mb-4"></i>
                    <p>Keranjang masih kosong</p>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="p-6 bg-white/5 border-t border-white/5 space-y-3">
                <div class="flex justify-between text-sm">
                    <span class="text-slate-400">Subtotal</span>
                    <span class="text-white font-medium" id="subtotal">Rp 0</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-slate-400">Pajak (10%)</span>
                    <span class="text-white font-medium" id="tax">Rp 0</span>
                </div>
                <div class="flex justify-between text-xl font-bold pt-3 border-t border-white/5">
                    <span class="text-white">Total</span>
                    <span class="text-brand-neon" id="total">Rp 0</span>
                </div>
                
                <button onclick="openCheckoutModal()" class="w-full mt-6 bg-brand-primary hover:bg-blue-600 text-white font-bold py-4 rounded-2xl shadow-lg shadow-blue-500/20 transition-all transform hover:-translate-y-1">
                    Bayar Sekarang
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Checkout Modal -->
<div id="checkoutModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm p-4">
    <div class="card-glass w-full max-w-md rounded-3xl p-8 shadow-2xl relative">
        <button onclick="closeModal('checkoutModal')" class="absolute top-6 right-6 text-slate-400 hover:text-white">
            <i data-lucide="x"></i>
        </button>
        <h3 class="text-2xl font-bold text-white mb-6">Pembayaran</h3>
        
        <div class="space-y-6">
            <div class="text-center p-6 bg-white/5 rounded-2xl border border-white/10">
                <p class="text-slate-400 text-sm mb-1">Total Tagihan</p>
                <p class="text-4xl font-bold text-brand-neon" id="checkoutTotal">Rp 0</p>
            </div>

            <div>
                <label class="block text-sm text-slate-400 mb-2">Metode Pembayaran</label>
                <div class="grid grid-cols-3 gap-3">
                    <label class="cursor-pointer">
                        <input type="radio" name="payment_method" value="cash" checked class="hidden peer">
                        <div class="p-3 text-center rounded-xl border border-white/10 text-slate-400 peer-checked:border-brand-neon peer-checked:text-brand-neon peer-checked:bg-brand-neon/5 transition-all">
                            <i data-lucide="banknote" class="w-6 h-6 mx-auto mb-1"></i>
                            <span class="text-xs font-bold">Cash</span>
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="payment_method" value="qris" class="hidden peer">
                        <div class="p-3 text-center rounded-xl border border-white/10 text-slate-400 peer-checked:border-brand-neon peer-checked:text-brand-neon peer-checked:bg-brand-neon/5 transition-all">
                            <i data-lucide="qr-code" class="w-6 h-6 mx-auto mb-1"></i>
                            <span class="text-xs font-bold">QRIS</span>
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="payment_method" value="transfer" class="hidden peer">
                        <div class="p-3 text-center rounded-xl border border-white/10 text-slate-400 peer-checked:border-brand-neon peer-checked:text-brand-neon peer-checked:bg-brand-neon/5 transition-all">
                            <i data-lucide="arrow-right-left" class="w-6 h-6 mx-auto mb-1"></i>
                            <span class="text-xs font-bold">TF</span>
                        </div>
                    </label>
                </div>
            </div>

            <div id="cashInputGroup">
                <label class="block text-sm text-slate-400 mb-2">Uang Bayar (Cash)</label>
                <input type="number" id="payAmount" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-4 text-2xl font-bold text-white focus:border-brand-neon outline-none" placeholder="0">
                <div class="mt-4 p-4 bg-white/5 rounded-xl border border-white/5 flex justify-between">
                    <span class="text-slate-400">Kembalian</span>
                    <span class="text-white font-bold" id="changeAmount">Rp 0</span>
                </div>
            </div>

            <button onclick="processPayment()" class="w-full mt-6 bg-brand-neon text-black font-bold py-4 rounded-2xl shadow-lg shadow-cyan-500/20 transition-all">
                Konfirmasi Pembayaran
            </button>
        </div>
    </div>
</div>

<script>
    let cart = [];
    
    document.querySelectorAll('.product-card').forEach(card => {
        card.addEventListener('click', () => {
            const id = card.dataset.id;
            const name = card.dataset.name;
            const price = parseFloat(card.dataset.price);
            addToCart(id, name, price);
        });
    });

    function addToCart(id, name, price) {
        const existing = cart.find(item => item.id === id);
        if (existing) {
            existing.qty++;
        } else {
            cart.push({ id, name, price, qty: 1 });
        }
        renderCart();
    }

    function removeFromCart(id) {
        cart = cart.filter(item => item.id !== id);
        renderCart();
    }

    function updateQty(id, delta) {
        const item = cart.find(item => item.id === id);
        if (item) {
            item.qty += delta;
            if (item.qty <= 0) removeFromCart(id);
            else renderCart();
        }
    }

    function renderCart() {
        const cartContainer = document.getElementById('cartItems');
        const emptyState = document.getElementById('emptyCart');
        
        if (cart.length === 0) {
            emptyState.classList.remove('hidden');
            cartContainer.innerHTML = '';
            cartContainer.appendChild(emptyState);
            updateTotals();
            return;
        }

        emptyState.classList.add('hidden');
        cartContainer.innerHTML = cart.map(item => `
            <div class="flex items-center justify-between group">
                <div class="flex-1">
                    <h5 class="text-sm font-bold text-white truncate">${item.name}</h5>
                    <p class="text-xs text-brand-neon">Rp ${item.price.toLocaleString('id-ID')}</p>
                </div>
                <div class="flex items-center gap-3">
                    <div class="flex items-center bg-white/5 rounded-lg border border-white/10">
                        <button onclick="updateQty('${item.id}', -1)" class="p-1 hover:text-brand-neon"><i data-lucide="minus" class="w-3 h-3"></i></button>
                        <span class="px-2 text-xs font-bold text-white">${item.qty}</span>
                        <button onclick="updateQty('${item.id}', 1)" class="p-1 hover:text-brand-neon"><i data-lucide="plus" class="w-3 h-3"></i></button>
                    </div>
                    <button onclick="removeFromCart('${item.id}')" class="text-slate-500 hover:text-red-400">
                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>
        `).join('');
        
        lucide.createIcons();
        updateTotals();
    }

    function updateTotals() {
        const subtotal = cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
        const tax = subtotal * 0.1;
        const total = subtotal + tax;
        
        document.getElementById('subtotal').innerText = `Rp ${subtotal.toLocaleString('id-ID')}`;
        document.getElementById('tax').innerText = `Rp ${tax.toLocaleString('id-ID')}`;
        document.getElementById('total').innerText = `Rp ${total.toLocaleString('id-ID')}`;
        document.getElementById('checkoutTotal').innerText = `Rp ${total.toLocaleString('id-ID')}`;
        
        calculateChange();
    }

    function clearCart() {
        cart = [];
        renderCart();
    }

    function openCheckoutModal() {
        if (cart.length === 0) {
            Swal.fire('Oops!', 'Keranjang masih kosong', 'warning');
            return;
        }
        document.getElementById('checkoutModal').classList.remove('hidden');
    }

    function closeModal(id) {
        document.getElementById(id).classList.add('hidden');
    }

    document.getElementById('payAmount').addEventListener('input', calculateChange);

    function calculateChange() {
        const totalStr = document.getElementById('checkoutTotal').innerText.replace('Rp ', '').replace(/\./g, '');
        const total = parseFloat(totalStr);
        const payAmount = parseFloat(document.getElementById('payAmount').value) || 0;
        const change = Math.max(0, payAmount - total);
        document.getElementById('changeAmount').innerText = `Rp ${change.toLocaleString('id-ID')}`;
    }

    function processPayment() {
        const method = document.querySelector('input[name="payment_method"]:checked').value;
        const payAmount = parseFloat(document.getElementById('payAmount').value) || 0;
        const totalStr = document.getElementById('checkoutTotal').innerText.replace('Rp ', '').replace(/\./g, '');
        const total = parseFloat(totalStr);

        if (method === 'cash' && payAmount < total) {
            Swal.fire('Error', 'Pembayaran tunai kurang!', 'error');
            return;
        }

        const data = {
            items: cart,
            pay_amount: payAmount,
            payment_method: method,
            _token: '{{ csrf_token() }}'
        };

        fetch('{{ route("kasir.pos.store") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        })
        .then(res => res.json())
        .then(res => {
            if (res.success) {
                Swal.fire({
                    title: 'Sukses!',
                    text: 'Transaksi berhasil disimpan',
                    icon: 'success',
                    showCancelButton: true,
                    confirmButtonText: 'Cetak Struk',
                    cancelButtonText: 'Selesai'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.open(`/kasir/pos/receipt/${res.sale_id}`, '_blank');
                    }
                    location.reload();
                });
            } else {
                Swal.fire('Error', res.message, 'error');
            }
        });
    }

    // Search & Filter Logic
    document.getElementById('productSearch').addEventListener('input', filterProducts);
    document.getElementById('categoryFilter').addEventListener('change', filterProducts);

    function filterProducts() {
        const query = document.getElementById('productSearch').value.toLowerCase();
        const category = document.getElementById('categoryFilter').value;
        
        document.querySelectorAll('.product-card').forEach(card => {
            const name = card.dataset.name.toLowerCase();
            const cat = card.dataset.category;
            const matchesSearch = name.includes(query);
            const matchesCategory = category === 'all' || cat === category;
            
            card.classList.toggle('hidden', !(matchesSearch && matchesCategory));
        });
    }
</script>
@endsection
