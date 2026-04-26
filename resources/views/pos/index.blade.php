@extends('layouts.app', ['title' => 'Point of Sale (Kasir Online)'])

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Item Selection -->
    <div class="lg:col-span-2 space-y-6">
        <div class="card p-4 flex flex-col sm:flex-row items-center gap-4">
            <div class="w-full relative">
                <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400"></i>
                <input type="text" id="pos-search" onkeyup="filterItems()" placeholder="Cari Nama Barang atau SKU..." class="w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 outline-none">
            </div>
            <button class="w-full sm:w-auto p-3 bg-slate-100 text-slate-600 rounded-xl hover:bg-slate-200 transition-all flex items-center justify-center gap-2">
                <i data-lucide="scan-barcode" class="w-6 h-6"></i>
                <span class="sm:hidden font-bold">Scan Barcode</span>
            </button>
        </div>

        <div class="flex items-center gap-2 overflow-x-auto pb-2 scrollbar-hide">
            <button onclick="filterCategory('all')" class="category-tab whitespace-nowrap px-5 py-2 rounded-xl bg-blue-600 text-white font-bold text-sm shadow-lg shadow-blue-500/20 transition-all" data-category="all">Semua</button>
            @foreach($items->pluck('category')->unique() as $cat)
                @if($cat)
                    <button onclick="filterCategory('{{ $cat }}')" class="category-tab whitespace-nowrap px-5 py-2 rounded-xl bg-white text-slate-500 border border-slate-100 font-bold text-sm hover:bg-slate-50 transition-all" data-category="{{ $cat }}">{{ $cat }}</button>
                @endif
            @endforeach
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 gap-3 sm:gap-4">
            @foreach($items as $item)
            <button onclick="addToCart({{ $item->id }}, '{{ $item->name }}', {{ $item->price }}, {{ $item->stock }})" 
                    data-name="{{ strtolower($item->name) }}" 
                    data-sku="{{ strtolower($item->sku) }}"
                    data-category="{{ $item->category }}"
                    class="pos-item-card card p-3 sm:p-4 text-left hover:border-blue-500 hover:shadow-lg transition-all group {{ $item->stock <= 0 ? 'opacity-50 cursor-not-allowed' : '' }}">
                <div class="w-full aspect-square bg-slate-100 rounded-lg mb-3 flex items-center justify-center overflow-hidden group-hover:bg-blue-50 transition-colors">
                    @if($item->image)
                        <img src="{{ $item->image }}" alt="{{ $item->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                        <i data-lucide="package" class="w-8 h-8 text-slate-300 group-hover:text-blue-400 hidden"></i>
                    @else
                        <i data-lucide="package" class="w-8 h-8 text-slate-300 group-hover:text-blue-400"></i>
                    @endif
                </div>
                <h4 class="font-bold text-slate-800 text-xs sm:text-sm line-clamp-2">{{ $item->name }}</h4>
                <p class="text-blue-600 font-bold mt-1 text-xs sm:text-sm">Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                <p class="text-[10px] text-slate-400 mt-2 uppercase font-bold">Stok: {{ $item->stock }}</p>
            </button>
            @endforeach
        </div>
    </div>

    <!-- Cart & Payment -->
    <div class="lg:col-span-1">
        <div class="card h-[auto] lg:h-[calc(100vh-12rem)] flex flex-col lg:sticky lg:top-24">
            <div class="p-6 border-b border-slate-100 bg-white">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-bold text-lg text-slate-900 flex items-center gap-2">
                        <i data-lucide="shopping-bag" class="w-5 h-5 text-blue-600"></i>
                        Pesanan Baru
                    </h3>
                    <button onclick="clearCart()" class="text-[10px] uppercase tracking-wider font-black text-rose-500 hover:bg-rose-50 px-2 py-1 rounded-lg transition-all flex items-center gap-1">
                        <i data-lucide="trash-2" class="w-3 h-3"></i>
                        Hapus Semua
                    </button>
                </div>
                <div class="relative">
                    <i data-lucide="user" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400"></i>
                    <select id="pos-customer" class="w-full pl-10 pr-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold outline-none focus:ring-2 focus:ring-blue-500/20 appearance-none transition-all">
                        <option value="">Pelanggan: Umum</option>
                        @foreach($customers as $cust)
                            <option value="{{ $cust->id }}">{{ $cust->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div id="cart-items" class="flex-1 overflow-y-auto p-6 space-y-3 bg-slate-50/30">
                <!-- Cart items will appear here -->
                <div id="empty-cart" class="text-center py-20 text-slate-400">
                    <div class="w-16 h-16 bg-white rounded-2xl shadow-sm flex items-center justify-center mx-auto mb-4 border border-slate-100">
                        <i data-lucide="shopping-basket" class="w-8 h-8 opacity-20"></i>
                    </div>
                    <p class="text-sm font-medium">Keranjang masih kosong</p>
                </div>
            </div>

            <div class="p-6 bg-white border-t border-slate-100 space-y-5">
                <div class="space-y-2">
                    <div class="flex items-center justify-between text-xs font-medium text-slate-500">
                        <span>Subtotal</span>
                        <span id="subtotal" class="text-slate-900 font-bold">Rp 0</span>
                    </div>
                    <div class="flex items-center justify-between text-xs font-medium text-slate-500">
                        <span>Pajak (PPN 11%)</span>
                        <span id="tax" class="text-slate-900 font-bold">Rp 0</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-medium text-slate-500">Diskon</span>
                        <div class="relative flex items-center">
                            <span class="absolute left-2 text-[10px] font-bold text-slate-400">Rp</span>
                            <input type="number" id="discount" onkeyup="renderCart()" value="0" class="w-28 pl-7 pr-2 py-1.5 text-right font-bold text-rose-500 bg-slate-50 border border-slate-100 rounded-lg outline-none focus:border-rose-400 text-sm [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
                        </div>
                    </div>
                </div>

                <div class="pt-4 border-t border-dashed border-slate-200 flex items-center justify-between">
                    <span class="text-sm font-bold text-slate-400 uppercase tracking-widest">Total Tagihan</span>
                    <span id="total" class="text-2xl font-black text-blue-600">Rp 0</span>
                </div>

                <button onclick="openPaymentModal()" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-black py-4 rounded-2xl shadow-xl shadow-blue-500/30 transition-all transform active:scale-[0.98] flex items-center justify-center gap-3 mt-2">
                    <i data-lucide="check-circle" class="w-5 h-5"></i>
                    PROSES PEMBAYARAN
                </button>
            </div>
        </div>
    </div>
</div>

    </div>
</div>

    </div>
</div>

<!-- Final Modal Fix -->
<div id="payment-modal" class="fixed inset-0 z-[9999] hidden flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-slate-900/80 backdrop-blur-md" onclick="closePaymentModal()"></div>
    <div class="relative w-full max-w-md animate-in fade-in zoom-in duration-300">
        <div class="bg-white rounded-[2.5rem] shadow-[0_32px_64px_-12px_rgba(0,0,0,0.4)] overflow-hidden border border-slate-100">
            <div class="p-8 space-y-6">
                <!-- Header -->
                <div class="flex items-center justify-between">
                    <h2 class="text-2xl font-black text-slate-900 tracking-tight">Checkout</h2>
                    <button onclick="closePaymentModal()" class="w-10 h-10 flex items-center justify-center rounded-full bg-slate-100 text-slate-400 hover:bg-rose-50 hover:text-rose-500 transition-all">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>

                <!-- Total Display -->
                <div class="p-6 bg-blue-600 rounded-3xl text-white shadow-xl shadow-blue-500/30">
                    <p class="text-[10px] font-black uppercase tracking-widest opacity-70 mb-1">Total Tagihan</p>
                    <h3 id="modal-total" class="text-4xl font-black tracking-tighter leading-none">Rp 0</h3>
                </div>

                <!-- Payment Methods -->
                <div class="space-y-3">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest block px-1">Pilih Pembayaran</label>
                    <div class="grid grid-cols-1 gap-2 max-h-[300px] overflow-y-auto pr-2 custom-scrollbar">
                        @foreach($paymentMethods as $pm)
                        <button onclick="selectPaymentMethod({{ json_encode($pm) }})" id="btn-pm-{{ $pm->id }}" class="payment-btn w-full flex items-center gap-4 p-4 rounded-2xl border-2 border-slate-100 bg-white text-slate-400 hover:border-slate-200 transition-all group overflow-hidden">
                            <div class="w-12 h-12 shrink-0 bg-slate-100 text-slate-400 rounded-xl flex items-center justify-center transition-colors">
                                @if($pm->type == 'cash') <i data-lucide="banknote" class="w-6 h-6"></i>
                                @elseif($pm->type == 'qris') <i data-lucide="qr-code" class="w-6 h-6"></i>
                                @elseif($pm->type == 'ewallet') <i data-lucide="wallet" class="w-6 h-6"></i>
                                @elseif($pm->type == 'bank') <i data-lucide="building-2" class="w-6 h-6"></i>
                                @endif
                            </div>
                            <div class="text-left flex-1 min-w-0">
                                <p class="font-black text-sm uppercase tracking-tight leading-tight truncate">{{ $pm->name }}</p>
                                <p class="text-[10px] opacity-60 leading-tight mt-0.5 truncate">{{ $pm->provider }}</p>
                            </div>
                            <div class="ml-auto-check shrink-0 opacity-0 transition-opacity">
                                <i data-lucide="check-circle-2" class="w-6 h-6"></i>
                            </div>
                        </button>
                        @endforeach
                    </div>
                </div>

                <!-- Cash Input Section -->
                <div id="cash-input-group" class="space-y-3 p-5 bg-slate-50 rounded-[2rem] border border-slate-100">
                    <div class="flex items-center justify-between px-1">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Uang Masuk</label>
                        <span id="modal-change" class="text-[11px] font-bold text-emerald-600 bg-emerald-100/50 px-3 py-1 rounded-full">Kembali: Rp 0</span>
                    </div>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-xl font-black text-slate-400 pointer-events-none">Rp</span>
                        <input type="number" id="amount-received" onkeyup="calculateChange()" placeholder="0" class="w-full pl-14 pr-4 py-4 bg-white border-2 border-slate-200 rounded-2xl focus:border-blue-500 outline-none font-black text-3xl [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none transition-all">
                    </div>
                </div>

                <!-- QRIS Display Section -->
                <div id="qris-display-group" class="hidden space-y-4 p-6 bg-slate-50 rounded-[2rem] border border-slate-100 text-center animate-in fade-in zoom-in duration-300">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Pindai QRIS untuk membayar</p>
                    <div class="bg-white p-4 rounded-3xl inline-block shadow-sm border border-slate-100 relative group">
                        <img id="qris-img-target" src="" alt="QRIS Code" class="w-44 h-auto mx-auto rounded-xl">
                        <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity bg-white/10 backdrop-blur-[1px]">
                            <i data-lucide="scan" class="w-8 h-8 text-blue-600 animate-pulse"></i>
                        </div>
                    </div>
                    <div class="flex items-center justify-center gap-2 text-blue-600">
                        <i data-lucide="shield-check" class="w-4 h-4"></i>
                        <span class="text-[10px] font-black uppercase">Pembayaran Aman & Terverifikasi</span>
                    </div>
                </div>

                <!-- Bank/E-Wallet Display Section -->
                <div id="bank-display-group" class="hidden space-y-4 p-6 bg-slate-50 rounded-[2rem] border border-slate-100 text-center animate-in fade-in zoom-in duration-300">
                    <p id="bank-info-label" class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Informasi Transfer</p>
                    <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 space-y-4">
                        <div id="bank-icon-container" class="w-16 h-16 bg-indigo-600 text-white rounded-2xl flex items-center justify-center mx-auto shadow-lg shadow-indigo-500/20">
                            <i id="bank-icon-target" data-lucide="building-2" class="w-8 h-8"></i>
                        </div>
                        <div>
                            <p class="text-xs font-black text-slate-400 uppercase tracking-tighter mb-1">Provider</p>
                            <p id="bank-name-target" class="text-xl font-black text-slate-900 tracking-tight">-</p>
                        </div>
                        <div class="pt-2 border-t border-slate-50">
                            <p class="text-xs font-black text-slate-400 uppercase tracking-tighter mb-1">Nomor Rekening/HP</p>
                            <p id="bank-account-target" class="text-2xl font-black text-indigo-600 tracking-tight">-</p>
                        </div>
                        <div class="pt-2">
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-tighter mb-1">Atas Nama</p>
                            <p id="bank-owner-target" class="text-sm font-black text-slate-700 tracking-tight">-</p>
                        </div>
                    </div>
                </div>


                <!-- Footer Action -->
                <button onclick="processCheckout()" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-black py-5 rounded-[1.5rem] shadow-xl shadow-blue-500/30 transition-all transform active:scale-[0.98] flex items-center justify-center gap-3 text-sm">
                    KONFIRMASI PEMBAYARAN
                    <i data-lucide="arrow-right" class="w-5 h-5"></i>
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

<style>
    .scrollbar-hide::-webkit-scrollbar { display: none; }
    .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
</style>

@push('scripts')
<script>
    let cart = JSON.parse(localStorage.getItem('pos_cart')) || [];
    let currentPaymentMethod = 'cash';
    let currentCategory = 'all';

    window.onload = function() {
        renderCart();
        filterCategory('all');
    };

    function openPaymentModal() {
        if (cart.length === 0) {
            Swal.fire({ icon: 'error', title: 'Oops...', text: 'Keranjang masih kosong!', customClass: { popup: 'rounded-[2rem]' } });
            return;
        }
        
        const subtotal = cart.reduce((sum, item) => sum + (item.qty * item.price), 0);
        const discount = parseFloat(document.getElementById('discount').value) || 0;
        const total = (subtotal - discount) * 1.11;
        
        document.getElementById('modal-total').innerText = 'Rp ' + Math.round(total).toLocaleString('id-ID');
        document.getElementById('payment-modal').classList.remove('hidden');
        setPaymentMethod('cash');
        calculateChange();
    }

    function closePaymentModal() {
        document.getElementById('payment-modal').classList.add('hidden');
    }

    function filterCategory(category) {
        currentCategory = category;
        document.querySelectorAll('.category-tab').forEach(tab => {
            tab.classList.remove('bg-blue-600', 'text-white', 'shadow-lg', 'shadow-blue-500/20');
            tab.classList.add('bg-white', 'text-slate-500', 'border-slate-100');
        });
        const activeTab = document.querySelector(`.category-tab[data-category="${category}"]`);
        activeTab.classList.add('bg-blue-600', 'text-white', 'shadow-lg', 'shadow-blue-500/20');
        activeTab.classList.remove('bg-white', 'text-slate-500', 'border-slate-100');
        filterItems();
    }

    let currentPMId = null;

    function selectPaymentMethod(pm) {
        currentPMId = pm.id;
        currentPaymentMethod = pm.type;

        // Reset all buttons
        document.querySelectorAll('.payment-btn').forEach(btn => {
            btn.classList.remove('border-blue-600', 'bg-blue-50', 'text-blue-600');
            btn.classList.add('border-slate-100', 'bg-white', 'text-slate-400');
            btn.querySelector('.ml-auto-check').classList.add('opacity-0');
            btn.querySelector('.ml-auto-check').classList.remove('opacity-100');
            btn.querySelector('div').classList.add('bg-slate-100', 'text-slate-400');
            btn.querySelector('div').classList.remove('bg-blue-600', 'text-white', 'shadow-lg', 'shadow-blue-500/30');
        });

        // Highlight active button
        const activeBtn = document.getElementById(`btn-pm-${pm.id}`);
        activeBtn.classList.add('border-blue-600', 'bg-blue-50', 'text-blue-600');
        activeBtn.classList.remove('border-slate-100', 'bg-white', 'text-slate-400');
        activeBtn.querySelector('.ml-auto-check').classList.remove('opacity-0');
        activeBtn.querySelector('.ml-auto-check').classList.add('opacity-100');
        activeBtn.querySelector('div').classList.remove('bg-slate-100', 'text-slate-400');
        activeBtn.querySelector('div').classList.add('bg-blue-600', 'text-white', 'shadow-lg', 'shadow-blue-500/30');

        // Hide all extra groups
        const cashGroup = document.getElementById('cash-input-group');
        const qrisGroup = document.getElementById('qris-display-group');
        const bankGroup = document.getElementById('bank-display-group');
        
        cashGroup.classList.add('hidden');
        qrisGroup.classList.add('hidden');
        bankGroup.classList.add('hidden');

        if (pm.type === 'cash') {
            cashGroup.classList.remove('hidden');
        } else if (pm.type === 'qris') {
            qrisGroup.classList.remove('hidden');
            const qrisImg = pm.image_path ? `/storage/${pm.image_path}` : `https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=PAYMENT_${pm.id}`;
            document.getElementById('qris-img-target').src = qrisImg;
        } else if (pm.type === 'bank' || pm.type === 'ewallet') {
            bankGroup.classList.remove('hidden');
            document.getElementById('bank-name-target').innerText = pm.name;
            document.getElementById('bank-account-target').innerText = pm.account_number || '-';
            document.getElementById('bank-owner-target').innerText = pm.account_name || '-';
            document.getElementById('bank-info-label').innerText = pm.type === 'bank' ? 'Informasi Transfer Bank' : 'Informasi E-Wallet';
            
            // Icon
            const icon = document.getElementById('bank-icon-target');
            icon.setAttribute('data-lucide', pm.type === 'bank' ? 'building-2' : 'wallet');
            lucide.createIcons();
        }
    }


    function calculateChange() {
        const subtotal = cart.reduce((sum, item) => sum + (item.qty * item.price), 0);
        const discount = parseFloat(document.getElementById('discount').value) || 0;
        const total = (subtotal - discount) * 1.11;
        const received = parseFloat(document.getElementById('amount-received').value) || 0;
        const change = received - total;
        document.getElementById('modal-change').innerText = 'Kembali: Rp ' + (change > 0 ? Math.round(change).toLocaleString('id-ID') : 0);
    }

    function addToCart(id, name, price, stock) {
        const index = cart.findIndex(item => item.id === id);
        if (index > -1) {
            if (cart[index].qty + 1 > stock) {
                Swal.fire({ icon: 'warning', title: 'Stok Terbatas', text: `Stok '${name}' tidak mencukupi!`, customClass: { popup: 'rounded-[2rem]' } });
                return;
            }
            cart[index].qty++;
        } else {
            cart.push({ id, name, price, qty: 1, stock });
        }
        renderCart();
    }

    function updateQty(id, delta) {
        const index = cart.findIndex(item => item.id === id);
        if (index > -1) {
            const newQty = cart[index].qty + delta;
            if (newQty <= 0) {
                removeFromCart(id);
            } else if (newQty > cart[index].stock) {
                Swal.fire({ icon: 'warning', title: 'Stok Terbatas', text: 'Stok tidak mencukupi!', customClass: { popup: 'rounded-[2rem]' } });
            } else {
                cart[index].qty = newQty;
                renderCart();
            }
        }
    }

    function filterItems() {
        const query = document.getElementById('pos-search').value.toLowerCase();
        const items = document.querySelectorAll('.pos-item-card');
        items.forEach(item => {
            const matchQuery = item.getAttribute('data-name').includes(query) || item.getAttribute('data-sku').includes(query);
            const matchCategory = currentCategory === 'all' || item.getAttribute('data-category') === currentCategory;
            if (matchQuery && matchCategory) item.classList.remove('hidden');
            else item.classList.add('hidden');
        });
    }

    function removeFromCart(id) {
        cart = cart.filter(item => item.id !== id);
        renderCart();
    }

    function clearCart() {
        if (cart.length === 0) return;
        Swal.fire({
            title: 'Hapus Keranjang?',
            text: "Semua item di keranjang akan dihapus.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Hapus!',
            confirmButtonColor: '#ef4444',
            customClass: { popup: 'rounded-[2rem]' }
        }).then((result) => {
            if (result.isConfirmed) {
                cart = [];
                renderCart();
            }
        });
    }

    function renderCart() {
        const container = document.getElementById('cart-items');
        const emptyMsg = document.getElementById('empty-cart');
        document.querySelectorAll('.cart-item-row').forEach(el => el.remove());

        // Save to localStorage
        localStorage.setItem('pos_cart', JSON.stringify(cart));

        if (cart.length === 0) {
            emptyMsg.classList.remove('hidden');
        } else {
            emptyMsg.classList.add('hidden');
            cart.forEach(item => {
                const div = document.createElement('div');
                div.className = 'cart-item-row flex items-center justify-between group bg-white p-4 rounded-2xl border border-slate-100 shadow-sm';
                div.innerHTML = `
                    <div class="flex-1">
                        <h5 class="text-sm font-black text-slate-800">${item.name}</h5>
                        <p class="text-[10px] text-slate-400 font-bold">Rp ${item.price.toLocaleString('id-ID')}</p>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="flex items-center bg-slate-50 border border-slate-100 rounded-xl p-1">
                            <button onclick="updateQty(${item.id}, -1)" class="w-7 h-7 flex items-center justify-center hover:bg-white hover:shadow-sm rounded-lg transition-all">
                                <i data-lucide="minus" class="w-3 h-3"></i>
                            </button>
                            <span class="w-8 text-center text-xs font-black text-slate-700">${item.qty}</span>
                            <button onclick="updateQty(${item.id}, 1)" class="w-7 h-7 flex items-center justify-center hover:bg-white hover:shadow-sm rounded-lg transition-all">
                                <i data-lucide="plus" class="w-3 h-3"></i>
                            </button>
                        </div>
                        <div class="text-right min-w-[90px]">
                            <p class="font-black text-slate-900 text-sm">Rp ${(item.qty * item.price).toLocaleString('id-ID')}</p>
                        </div>
                    </div>
                `;
                container.appendChild(div);
            });
            lucide.createIcons();
        }

        const subtotal = cart.reduce((sum, item) => sum + (item.qty * item.price), 0);
        const discount = parseFloat(document.getElementById('discount').value) || 0;
        const tax = Math.max(0, (subtotal - discount) * 0.11);
        const total = Math.max(0, (subtotal - discount) + tax);

        document.getElementById('subtotal').innerText = 'Rp ' + subtotal.toLocaleString('id-ID');
        document.getElementById('tax').innerText = 'Rp ' + Math.round(tax).toLocaleString('id-ID');
        document.getElementById('total').innerText = 'Rp ' + Math.round(total).toLocaleString('id-ID');
    }

    function processCheckout() {
        const subtotal = cart.reduce((sum, item) => sum + (item.qty * item.price), 0);
        const discount = parseFloat(document.getElementById('discount').value) || 0;
        const total = (subtotal - discount) * 1.11;
        const received = parseFloat(document.getElementById('amount-received').value) || 0;

        if (currentPaymentMethod === 'cash' && received < total) {
            Swal.fire({ icon: 'error', title: 'Uang Kurang', text: 'Jumlah uang yang diterima kurang dari total belanja!', customClass: { popup: 'rounded-[2rem]' } });
            return;
        }

        fetch("{{ route('pos.store') }}", {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify({
                items: cart,
                customer_id: document.getElementById('pos-customer').value,
                total_price: total,
                payment_method: document.getElementById(`btn-pm-${currentPMId}`)?.querySelector('p')?.innerText || currentPaymentMethod,
                amount_received: currentPaymentMethod === 'cash' ? received : total,
                discount: discount
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.message.includes('berhasil')) {
                localStorage.removeItem('pos_cart');
                Swal.fire({
                    icon: 'success',
                    title: 'Transaksi Berhasil!',
                    text: 'Kembalian: Rp ' + (received > total ? Math.round(received - total).toLocaleString('id-ID') : 0),
                    showConfirmButton: true,
                    confirmButtonText: 'Cetak Struk & Selesai',
                    confirmButtonColor: '#2563eb',
                    customClass: { popup: 'rounded-[2rem]', confirmButton: 'rounded-2xl px-8 py-4' }
                }).then(() => {
                    cart = [];
                    window.location.reload();
                });
            } else {
                Swal.fire({ icon: 'error', title: 'Gagal', text: data.message, customClass: { popup: 'rounded-[2rem]' } });
            }
        });
    }

    let barcodeBuffer = '';
    document.addEventListener('keydown', (e) => {
        if (e.target.tagName !== 'INPUT') {
            if (e.key === 'Enter') {
                if (barcodeBuffer.length > 2) {
                    const item = document.querySelector(`.pos-item-card[data-sku="${barcodeBuffer.toLowerCase()}"]`);
                    if (item) item.click();
                    barcodeBuffer = '';
                }
            } else if (e.key.length === 1) {
                barcodeBuffer += e.key;
                setTimeout(() => { barcodeBuffer = ''; }, 200);
            }
        }
    });
</script>
@endpush
