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

        <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 gap-3 sm:gap-4">
            @foreach($items as $item)
            <button onclick="addToCart({{ $item->id }}, '{{ $item->name }}', {{ $item->price }}, {{ $item->stock }})" 
                    data-name="{{ strtolower($item->name) }}" 
                    data-sku="{{ strtolower($item->sku) }}"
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
            <div class="p-6 border-b border-slate-100">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="font-bold text-lg text-slate-900">Pesanan Baru</h3>
                </div>
                <select id="pos-customer" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs font-bold outline-none focus:ring-2 focus:ring-blue-500/20">
                    <option value="">Pelanggan: Umum</option>
                    @foreach($customers as $cust)
                        <option value="{{ $cust->id }}">{{ $cust->name }}</option>
                    @endforeach
                </select>
            </div>

            <div id="cart-items" class="flex-1 overflow-y-auto p-6 space-y-4">
                <!-- Cart items will appear here -->
                <div id="empty-cart" class="text-center py-12 text-slate-400">
                    <i data-lucide="shopping-basket" class="w-12 h-12 mx-auto mb-4 opacity-20"></i>
                    <p>Keranjang masih kosong</p>
                </div>
            </div>

            <div class="p-6 border-t border-slate-100 bg-slate-50/50 space-y-4">
                <div class="flex items-center justify-between text-sm">
                    <span class="text-slate-500">Subtotal</span>
                    <span id="subtotal" class="font-bold text-slate-900">Rp 0</span>
                </div>
                <div class="flex items-center justify-between text-sm">
                    <span class="text-slate-500">Pajak (PPN 11%)</span>
                    <span id="tax" class="font-bold text-slate-900">Rp 0</span>
                </div>
                <div class="pt-4 border-t border-slate-200 flex items-center justify-between">
                    <span class="text-lg font-bold text-slate-900">Total</span>
                    <span id="total" class="text-2xl font-black text-blue-600">Rp 0</span>
                </div>

                <button onclick="checkout()" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-2xl shadow-xl shadow-blue-500/20 transition-all mt-4 flex items-center justify-center gap-2">
                    <i data-lucide="credit-card" class="w-5 h-5"></i>
                    Bayar Sekarang
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let cart = [];

    function addToCart(id, name, price, stock) {
        const index = cart.findIndex(item => item.id === id);
        const currentQty = index > -1 ? cart[index].qty : 0;

        if (currentQty + 1 > stock) {
            Swal.fire({ icon: 'warning', title: 'Stok Terbatas', text: `Stok '${name}' tidak mencukupi!`, customClass: { popup: 'rounded-2xl' } });
            return;
        }

        if (index > -1) {
            cart[index].qty++;
        } else {
            cart.push({ id, name, price, qty: 1 });
        }
        renderCart();
    }

    function filterItems() {
        const query = document.getElementById('pos-search').value.toLowerCase();
        const items = document.querySelectorAll('.pos-item-card');
        
        items.forEach(item => {
            const name = item.getAttribute('data-name');
            const sku = item.getAttribute('data-sku');
            if (name.includes(query) || sku.includes(query)) {
                item.classList.remove('hidden');
            } else {
                item.classList.add('hidden');
            }
        });
    }

    function removeFromCart(id) {
        cart = cart.filter(item => item.id !== id);
        renderCart();
    }

    function renderCart() {
        const container = document.getElementById('cart-items');
        const emptyMsg = document.getElementById('empty-cart');
        
        if (cart.length === 0) {
            emptyMsg.classList.remove('hidden');
            document.querySelectorAll('.cart-item-row').forEach(el => el.remove());
        } else {
            emptyMsg.classList.add('hidden');
            document.querySelectorAll('.cart-item-row').forEach(el => el.remove());
            
            cart.forEach(item => {
                const div = document.createElement('div');
                div.className = 'cart-item-row flex items-center justify-between group';
                div.innerHTML = `
                    <div class="flex-1">
                        <h5 class="text-sm font-bold text-slate-800">${item.name}</h5>
                        <p class="text-xs text-slate-500">${item.qty} x Rp ${item.price.toLocaleString('id-ID')}</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="font-bold text-slate-900 text-sm">Rp ${(item.qty * item.price).toLocaleString('id-ID')}</span>
                        <button onclick="removeFromCart(${item.id})" class="text-rose-400 opacity-0 group-hover:opacity-100 transition-opacity">
                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                        </button>
                    </div>
                `;
                container.appendChild(div);
            });
            lucide.createIcons();
        }

        const subtotal = cart.reduce((sum, item) => sum + (item.qty * item.price), 0);
        const tax = subtotal * 0.11;
        const total = subtotal + tax;

        document.getElementById('subtotal').innerText = 'Rp ' + subtotal.toLocaleString('id-ID');
        document.getElementById('tax').innerText = 'Rp ' + tax.toLocaleString('id-ID');
        document.getElementById('total').innerText = 'Rp ' + total.toLocaleString('id-ID');
    }

    function checkout() {
        if (cart.length === 0) {
            Swal.fire({ icon: 'error', title: 'Oops...', text: 'Keranjang masih kosong!', customClass: { popup: 'rounded-2xl' } });
            return;
        }

        Swal.fire({
            title: 'Konfirmasi Pembayaran',
            text: "Apakah Anda ingin memproses transaksi ini?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Bayar Sekarang!',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#2563eb',
            customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-3', cancelButton: 'rounded-xl px-6 py-3' }
        }).then((result) => {
            if (result.isConfirmed) {
                fetch("{{ route('pos.store') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        items: cart,
                        customer_id: document.getElementById('pos-customer').value,
                        total_price: cart.reduce((sum, item) => sum + (item.qty * item.price), 0) * 1.11
                    })
                })
                .then(res => res.json())
                .then(data => {
                    Swal.fire({
                        icon: 'success',
                        title: 'Transaksi Berhasil!',
                        text: data.message,
                        customClass: { popup: 'rounded-2xl' }
                    }).then(() => {
                        cart = [];
                        window.location.reload();
                    });
                });
            }
        });
    }
</script>
@endpush
