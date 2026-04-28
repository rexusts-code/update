@extends('layouts.app', ['title' => 'Point of Sale (Kasir Online)'])

@section('content')
<div class="relative pb-32">
    <!-- Item Selection -->
    <div class="space-y-6">
        <!-- POS Mode Indicator -->
        <div class="flex items-center justify-between bg-white p-4 rounded-3xl border border-slate-100 shadow-sm">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 {{ $mode === 'online' ? 'bg-slate-900' : 'bg-blue-50' }} rounded-xl flex items-center justify-center">
                    <i data-lucide="{{ $mode === 'online' ? 'globe' : 'shopping-bag' }}" class="w-5 h-5 {{ $mode === 'online' ? 'text-blue-400' : 'text-blue-600' }}"></i>
                </div>
                <div>
                    <h3 class="font-black text-slate-800 leading-none">Kasir {{ ucfirst($mode) }}</h3>
                    <p class="text-[10px] text-slate-400 uppercase tracking-widest font-bold mt-1">Sesi Aktif</p>
                </div>
            </div>
            <a href="{{ route('pos.selector') }}" class="px-4 py-2 bg-slate-50 text-slate-400 hover:text-slate-600 rounded-xl text-xs font-bold transition-all flex items-center gap-2">
                <i data-lucide="arrow-left" class="w-3 h-3"></i> Ganti
            </a>
        </div>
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

        <div class="flex flex-col sm:flex-row items-center gap-4 pb-2">
            <div class="w-full sm:w-1/2">
                <label for="category-filter" class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-1">Kategori</label>
                <select id="category-filter" onchange="updateBrandOptions()" class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 outline-none font-bold text-sm text-slate-700">
                    <option value="all">Semua Kategori</option>
                    @foreach($items->pluck('category')->unique() as $cat)
                        @if($cat)
                            <option value="{{ $cat }}">{{ $cat }}</option>
                        @endif
                    @endforeach
                </select>
            </div>
            <div class="w-full sm:w-1/2">
                <label for="brand-filter" class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-1">Brand</label>
                <select id="brand-filter" onchange="filterItems()" class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 outline-none font-bold text-sm text-slate-700">
                    <option value="all">Semua Brand</option>
                    @foreach($items->pluck('brand.name')->unique() as $brandName)
                        @if($brandName)
                            <option value="{{ $brandName }}">{{ $brandName }}</option>
                        @endif
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 gap-3 sm:gap-4">
            @foreach($items as $item)
            <button onclick="addToCart({{ $item->id }}, '{{ $item->name }}', {{ $item->price }}, {{ $item->stock }})" 
                    data-name="{{ strtolower($item->name) }}" 
                    data-sku="{{ strtolower($item->sku) }}"
                    data-category="{{ $item->category }}"
                    data-brand="{{ $item->brand?->name }}"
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

    </div>

    <!-- Floating Checkout Bar -->
    <div id="floating-cart" class="fixed bottom-8 left-1/2 -translate-x-1/2 w-full max-w-2xl px-4 z-40 transform translate-y-32 transition-all duration-500">
        <div class="bg-slate-900 text-white p-4 rounded-[2.5rem] shadow-2xl flex items-center justify-between border border-white/10 backdrop-blur-xl">
            <div class="flex items-center gap-4 pl-4">
                <div class="relative">
                    <div class="w-12 h-12 bg-blue-500 rounded-2xl flex items-center justify-center">
                        <i data-lucide="shopping-cart" class="w-6 h-6"></i>
                    </div>
                    <span id="cart-count-badge" class="absolute -top-2 -right-2 bg-rose-500 text-white text-[10px] font-black px-2 py-1 rounded-full border-2 border-slate-900">0</span>
                </div>
                <div>
                    <p class="text-[10px] text-slate-400 uppercase tracking-widest font-black">Total Tagihan</p>
                    <p id="floating-total" class="text-xl font-black">Rp 0</p>
                </div>
            </div>
            <button onclick="openCartModal()" class="bg-white text-slate-900 px-8 py-4 rounded-[1.5rem] font-black text-sm hover:bg-blue-400 hover:text-white transition-all flex items-center gap-2">
                LIHAT PESANAN
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </button>
        </div>
    </div>

    <!-- Cart Summary Modal (Drawer Style) -->
    <div id="cart-modal" class="fixed inset-0 z-[9999] hidden">
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" onclick="closeCartModal()"></div>
        <div class="absolute right-0 top-0 bottom-0 w-full max-w-md bg-white shadow-2xl flex flex-col transform translate-x-full transition-transform duration-500" id="cart-modal-content">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center text-white">
                        <i data-lucide="shopping-cart" class="w-5 h-5"></i>
                    </div>
                    <h2 class="text-xl font-black text-slate-800">Review Pesanan</h2>
                </div>
                <button onclick="closeCartModal()" class="w-10 h-10 flex items-center justify-center hover:bg-slate-100 rounded-xl text-slate-400 transition-all">
                    <i data-lucide="x" class="w-6 h-6"></i>
                </button>
            </div>

            <div class="flex-1 overflow-y-auto p-6 space-y-4" id="cart-items-modal">
                <!-- Items -->
            </div>

            <div class="p-8 border-t border-slate-100 bg-slate-50/50 space-y-6">
                <div class="space-y-4">
                    <div class="flex justify-between items-center text-slate-500">
                        <span class="font-bold">Subtotal</span>
                        <span id="subtotal-modal" class="font-black text-slate-800">Rp 0</span>
                    </div>
                    <div class="flex justify-between items-center text-slate-500">
                        <span class="font-bold">Pajak (PPN 11%)</span>
                        <span id="tax-modal" class="font-black text-slate-800">Rp 0</span>
                    </div>
                    <div class="flex items-center gap-4 py-4 px-6 bg-rose-50 rounded-2xl border border-rose-100">
                        <i data-lucide="percent" class="w-5 h-5 text-rose-500"></i>
                        <input type="number" id="discount-modal" onkeyup="syncDiscount(this.value)" value="0" class="w-full bg-transparent border-none p-0 focus:ring-0 font-black text-rose-600 placeholder:text-rose-300">
                        <span class="text-[10px] font-black text-rose-400 uppercase tracking-widest">Diskon</span>
                    </div>
                </div>

                <div class="flex justify-between items-end">
                    <div>
                        <p class="text-[10px] text-slate-400 uppercase tracking-widest font-black mb-1 text-xs">Total Tagihan</p>
                        <h2 id="total-modal" class="text-4xl font-black text-blue-600 tracking-tighter">Rp 0</h2>
                    </div>
                    <button onclick="openPaymentModal()" class="bg-blue-600 text-white px-8 py-4 rounded-[1.5rem] font-black shadow-xl shadow-blue-600/20 hover:bg-blue-700 transition-all">
                        BAYAR SEKARANG
                    </button>
                </div>
                
                <button onclick="clearCartAndClose()" class="w-full py-3 text-rose-500 font-bold text-sm hover:bg-rose-50 rounded-xl transition-all">
                    KOSONGKAN KERANJANG
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Final Modal (3-Step Checkout) -->
<div id="payment-modal" class="fixed inset-0 z-[10000] hidden flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-slate-900/80 backdrop-blur-md" onclick="closePaymentModal()"></div>
    <div class="relative w-full max-w-md animate-in fade-in zoom-in duration-300">
        <div class="bg-white rounded-[2.5rem] shadow-[0_32px_64px_-12px_rgba(0,0,0,0.4)] overflow-hidden border border-slate-100">
            
            <!-- Step 1: Pilih Metode -->
            <div id="checkout-step-1" class="p-8 space-y-6">
                <div class="flex items-center justify-between">
                    <h2 class="text-2xl font-black text-slate-900 tracking-tight">Metode Bayar</h2>
                    <button onclick="closePaymentModal()" class="w-10 h-10 flex items-center justify-center rounded-full bg-slate-100 text-slate-400 hover:bg-rose-50 hover:text-rose-500 transition-all">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>

                <div class="p-6 bg-blue-600 rounded-3xl text-white shadow-xl shadow-blue-500/30">
                    <p class="text-[10px] font-black uppercase tracking-widest opacity-70 mb-1">Total Tagihan</p>
                    <h3 class="modal-total-display text-4xl font-black tracking-tighter leading-none">Rp 0</h3>
                </div>

                <div class="space-y-3">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest block px-1">Pilih Salah Satu</label>
                    <div class="grid grid-cols-1 gap-2">
                        @foreach($paymentMethods as $index => $pm)
                        <button onclick="selectPaymentMethodByIndex({{ $index }})" class="w-full flex items-center gap-4 p-5 rounded-2xl border-2 border-slate-100 bg-white text-slate-600 hover:border-blue-500 hover:bg-blue-50 transition-all group">
                            <div class="w-12 h-12 shrink-0 bg-slate-100 text-slate-400 group-hover:bg-blue-600 group-hover:text-white rounded-xl flex items-center justify-center transition-all">
                                @if($pm->type == 'cash') <i data-lucide="banknote" class="w-6 h-6"></i>
                                @elseif($pm->type == 'qris') <i data-lucide="qr-code" class="w-6 h-6"></i>
                                @elseif($pm->type == 'bank') <i data-lucide="building-2" class="w-6 h-6"></i>
                                @endif
                            </div>
                            <div class="text-left flex-1">
                                <p class="font-black text-sm uppercase tracking-tight">{{ $pm->name }}</p>
                                <p class="text-[10px] opacity-60 leading-tight mt-0.5">{{ $pm->provider }}</p>
                            </div>
                            <i data-lucide="chevron-right" class="w-5 h-5 text-slate-300 group-hover:text-blue-600"></i>
                        </button>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Step 2: Detail Pembayaran -->
            <div id="checkout-step-2" class="p-8 space-y-6 hidden">
                <div class="flex items-center gap-4">
                    <button onclick="goToStep(1)" class="w-10 h-10 flex items-center justify-center rounded-full bg-slate-100 text-slate-400 hover:bg-blue-50 hover:text-blue-600 transition-all">
                        <i data-lucide="arrow-left" class="w-5 h-5"></i>
                    </button>
                    <h2 class="text-2xl font-black text-slate-900 tracking-tight">Konfirmasi</h2>
                </div>

                <div class="p-6 bg-slate-900 rounded-3xl text-white">
                    <div class="flex items-center justify-between mb-1">
                        <p class="text-[10px] font-black uppercase tracking-widest opacity-50">Metode</p>
                        <p id="selected-pm-name" class="text-[10px] font-black uppercase tracking-widest text-blue-400">TUNAI</p>
                    </div>
                    <h3 class="modal-total-display text-3xl font-black tracking-tighter leading-none">Rp 0</h3>
                </div>

                <!-- Tunai Input -->
                <div id="step-2-cash" class="space-y-3 p-5 bg-slate-50 rounded-[2rem] border border-slate-100 hidden">
                    <div class="flex items-center justify-between px-1">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Uang Diterima</label>
                        <span id="modal-change-display" class="text-[11px] font-bold text-emerald-600 bg-emerald-100/50 px-3 py-1 rounded-full">Kembali: Rp 0</span>
                    </div>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-xl font-black text-slate-400 pointer-events-none">Rp</span>
                        <input type="number" id="amount-received-input" onkeyup="updateChange()" placeholder="0" class="w-full pl-14 pr-4 py-4 bg-white border-2 border-slate-200 rounded-2xl focus:border-blue-500 outline-none font-black text-3xl transition-all">
                    </div>
                </div>

                <!-- Non-Tunai Info -->
                <div id="step-2-non-cash" class="space-y-4 p-6 bg-slate-50 rounded-[2rem] border border-slate-100 hidden">
                    <div id="step-2-qris" class="text-center space-y-3 hidden">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Silakan Pindai QRIS</p>
                        <div class="bg-white p-3 rounded-2xl inline-block shadow-sm border border-slate-100">
                            <img id="step-2-qris-img" src="" class="w-40 h-auto mx-auto rounded-lg">
                        </div>
                    </div>
                    <div id="step-2-bank" class="space-y-3">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">Tujuan Transfer</p>
                        <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-100 text-center space-y-2">
                            <p id="step-2-bank-name" class="text-xs font-black text-slate-400 uppercase">-</p>
                            <p id="step-2-bank-account" class="text-2xl font-black text-blue-600 tracking-tighter">-</p>
                            <p id="step-2-bank-owner" class="text-xs font-bold text-slate-600">-</p>
                        </div>
                    </div>
                </div>

                <button onclick="processCheckout()" id="confirm-payment-btn" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-black py-5 rounded-[1.5rem] shadow-xl shadow-blue-500/30 transition-all flex items-center justify-center gap-3 text-sm">
                    KONFIRMASI BAYAR
                    <i data-lucide="check-circle" class="w-5 h-5"></i>
                </button>
            </div>

            <!-- Step 3: Success -->
            <div id="checkout-step-3" class="p-10 text-center space-y-8 hidden">
                <div class="w-24 h-24 bg-emerald-100 text-emerald-600 rounded-[2.5rem] flex items-center justify-center mx-auto animate-bounce">
                    <i data-lucide="check" class="w-12 h-12 stroke-[3]"></i>
                </div>
                
                <div class="space-y-2">
                    <h2 class="text-3xl font-black text-slate-900 tracking-tight">Pembayaran Berhasil!</h2>
                    <p class="text-slate-500 font-medium">Transaksi telah tercatat di sistem.</p>
                </div>

                <div class="p-6 bg-slate-50 rounded-[2rem] border border-slate-100 divide-y divide-slate-200">
                    <div class="flex justify-between py-3">
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Total Bayar</span>
                        <span id="final-total" class="text-sm font-black text-slate-900">Rp 0</span>
                    </div>
                    <div class="flex justify-between py-3">
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Kembalian</span>
                        <span id="final-change" class="text-sm font-black text-emerald-600">Rp 0</span>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <button onclick="printReceipt()" class="w-full bg-slate-900 text-white font-black py-4 rounded-2xl hover:bg-slate-800 transition-all flex items-center justify-center gap-2 text-sm">
                        <i data-lucide="printer" class="w-4 h-4"></i>
                        CETAK STRUK
                    </button>
                    <button onclick="window.location.reload()" class="w-full bg-blue-600 text-white font-black py-4 rounded-2xl hover:bg-blue-700 transition-all text-sm">
                        SELESAI
                    </button>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Receipt Print Area - Style seperti struk Alfamart dengan ukuran 58mm -->
<div id="receipt-print-area" class="hidden">
    <div class="receipt-copy" style="width: 58mm; margin: 0 auto; padding: 2mm 1.5mm; font-family: 'Courier New', Courier, 'Lucida Sans Typewriter', monospace; color: #000; line-height: 1.25; font-size: 10px; background: white;">
        
        <!-- Header Toko - Style Alfamart -->
        <div style="text-align: center; margin-bottom: 3px;">
            <div style="font-size: 14px; font-weight: 900; letter-spacing: 2px; margin: 0;">{{ strtoupper($storeName ?? 'TOKO ABANG') }}</div>
            <div style="font-size: 8px; font-weight: bold; margin-top: 2px;">{{ strtoupper($storeAddress ?? 'JL. ROROJONGRANG RAYA B1 NO.13') }}</div>
            <div style="font-size: 7px;">{{ strtoupper($storeCity ?? 'KEL. MELONG - CIMAHI') }}</div>
            <div style="font-size: 7px; letter-spacing: 1px;">NPWP: {{ $storeNpwp ?? '84.558.510.8-525.000' }}</div>
            <div style="border-top: 1px dashed #000; margin: 4px 0 2px 0;"></div>
            <div style="font-size: 9px; font-weight: bold; letter-spacing: 1px;">{{ strtoupper($storeBranch ?? 'SOMOPURO/F [SROO]') }}</div>
            <div style="border-top: 1px dashed #000; margin: 2px 0 4px 0;"></div>
        </div>

        <!-- Judul STRUK -->
        <div style="text-align: center; margin-bottom: 6px;">
            <div style="font-size: 11px; font-weight: 900; letter-spacing: 3px;">BON BELANJA</div>
        </div>

        <!-- Info Kasir & Transaksi -->
        <div style="margin-bottom: 6px;">
            <div style="display: flex; justify-content: space-between; font-size: 8px; font-weight: bold;">
                <span>Kasir : <span class="r-cashier">{{ $cashierName ?? 'FINA A' }}</span></span>
                <span>Bon OB99-<span class="r-ref-short">127-02099272</span></span>
            </div>
        </div>

        <!-- Header Kolom Barang -->
        <div style="border-top: 1px dotted #000; border-bottom: 1px dotted #000; padding: 2px 0; margin-bottom: 4px;">
            <div style="display: flex; justify-content: space-between; font-size: 9px; font-weight: 900;">
                <span style="width: 55%;">NAMA BARANG</span>
                <span style="width: 15%; text-align: center;">QTY</span>
                <span style="width: 30%; text-align: right;">HARGA</span>
            </div>
        </div>

        <!-- Daftar Item Belanja -->
        <div class="r-items-container" style="margin-bottom: 6px;">
            <!-- Items akan diisi via JS -->
        </div>

        <!-- Separator -->
        <div style="border-top: 1px dotted #000; margin: 3px 0;"></div>

        <!-- Ringkasan Belanja -->
        <div style="margin-bottom: 6px;">
            <div style="display: flex; justify-content: space-between; font-size: 8px;">
                <span>Total item</span>
                <span class="r-total-qty" style="font-weight: bold;">0</span>
            </div>
            <div style="display: flex; justify-content: space-between; font-size: 8px;">
                <span>Total Belanja</span>
                <span class="r-subtotal" style="font-weight: bold;">Rp 0</span>
            </div>
            <div style="display: flex; justify-content: space-between; font-size: 8px; color: #d32f2f;">
                <span>Total Diskon</span>
                <span class="r-discount" style="font-weight: bold;">Rp 0</span>
            </div>
            <div style="display: flex; justify-content: space-between; font-size: 8px;">
                <span>PPN 11%</span>
                <span class="r-tax" style="font-weight: bold;">Rp 0</span>
            </div>
            <div style="border-top: 1px dotted #000; margin: 3px 0;"></div>
            <div style="display: flex; justify-content: space-between; font-size: 10px; font-weight: 900;">
                <span>TOTAL BAYAR</span>
                <span class="r-total" style="font-weight: 900;">Rp 0</span>
            </div>
            <div style="display: flex; justify-content: space-between; font-size: 8px;">
                <span>Tunai</span>
                <span class="r-received">Rp 0</span>
            </div>
            <div style="display: flex; justify-content: space-between; font-size: 8px;">
                <span>Kembalian</span>
                <span class="r-change">Rp 0</span>
            </div>
        </div>

        <!-- PPN Detail -->
        <div style="border-top: 1px dotted #000; padding-top: 3px; margin-bottom: 6px; font-size: 7px;">
            <div>PPN</div>
            <div>DPP: <span class="r-dpp">0</span></div>
            <div>PPN: <span class="r-tax-amount">0</span></div>
        </div>

        <!-- Footer Tanggal & Member -->
        <div style="border-top: 1px dotted #000; padding-top: 4px; margin-bottom: 4px; font-size: 7px;">
            <div style="display: flex; justify-content: space-between;">
                <span>Tgl. <span class="r-date">-</span></span>
                <span>V.2025.9.0</span>
            </div>
            <div style="margin-top: 2px;">MEMBER : <span class="r-member">MUSHO ******</span></div>
        </div>

        <!-- Footer A-Poin -->
        <div style="text-align: center; margin-top: 4px; font-size: 7px; border-top: 1px dashed #000; padding-top: 4px;">
            <div>A-POIN ANDA <span class="r-points">2361</span></div>
        </div>

        <!-- Footer Terima Kasih -->
        <div style="text-align: center; margin-top: 6px;">
            <div style="font-size: 9px; font-weight: 900;">TERIMA KASIH</div>
            <div style="font-size: 7px;">ATAS KUNJUNGAN ANDA</div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@php
    $categoryBrands = [];
    foreach($items as $item) {
        if ($item->category && $item->brand) {
            $categoryBrands[$item->category][] = $item->brand->name;
        }
    }
    foreach($categoryBrands as $cat => $brands) {
        $categoryBrands[$cat] = array_values(array_unique($brands));
    }
@endphp
<script>
    const categoryBrands = @json($categoryBrands);

    function updateBrandOptions() {
        const categorySelect = document.getElementById('category-filter');
        const brandSelect = document.getElementById('brand-filter');
        const selectedCategory = categorySelect.value;
        const currentSelectedBrand = brandSelect.value;
        
        brandSelect.innerHTML = '<option value="all">Semua Brand</option>';
        
        let brandsToShow = [];
        if (selectedCategory === 'all') {
            const allBrands = new Set();
            for (const cat in categoryBrands) {
                categoryBrands[cat].forEach(b => allBrands.add(b));
            }
            brandsToShow = Array.from(allBrands);
        } else if (categoryBrands[selectedCategory]) {
            brandsToShow = categoryBrands[selectedCategory];
        }
        
        brandsToShow.sort().forEach(brand => {
            const option = document.createElement('option');
            option.value = brand;
            option.innerText = brand;
            if (brand === currentSelectedBrand) {
                option.selected = true;
            }
            brandSelect.appendChild(option);
        });
        
        filterItems();
    }

    let cart = JSON.parse(localStorage.getItem('pos_cart')) || [];
    let currentPaymentMethod = 'cash';
    let currentPM = null;
    let currentStep = 1;
    let lastTransactionData = null;
    const paymentMethodsData = @json($paymentMethods);

    window.onload = function() {
        renderCart();
        filterItems();
    };

    function goToStep(step) {
        currentStep = step;
        document.getElementById('checkout-step-1').classList.toggle('hidden', step !== 1);
        document.getElementById('checkout-step-2').classList.toggle('hidden', step !== 2);
        document.getElementById('checkout-step-3').classList.toggle('hidden', step !== 3);
    }

    function openPaymentModal() {
        if (cart.length === 0) {
            Swal.fire({ icon: 'error', title: 'Oops...', text: 'Keranjang masih kosong!', customClass: { popup: 'rounded-[2rem]' } });
            return;
        }
        
        const subtotal = cart.reduce((sum, item) => sum + (item.qty * item.price), 0);
        const discountInput = document.getElementById('discount-modal') || document.getElementById('discount');
        const discount = parseFloat(discountInput ? discountInput.value : 0) || 0;
        const total = Math.max(0, (subtotal - discount) * 1.11);
        
        document.querySelectorAll('.modal-total-display').forEach(el => {
            el.innerText = 'Rp ' + Math.round(total).toLocaleString('id-ID');
        });
        
        document.getElementById('payment-modal').classList.remove('hidden');
        closeCartModal();
        goToStep(1);
    }

    function closePaymentModal() {
        if (currentStep === 3) return;
        document.getElementById('payment-modal').classList.add('hidden');
    }

    function selectPaymentMethodByIndex(index) {
        const pm = paymentMethodsData[index];
        if (!pm) return;
        
        currentPM = pm;
        currentPaymentMethod = pm.type;
        
        const nameEl = document.getElementById('selected-pm-name');
        if (nameEl) nameEl.innerText = pm.name.toUpperCase();
        
        const cashDiv = document.getElementById('step-2-cash');
        const nonCashDiv = document.getElementById('step-2-non-cash');
        const qrisDiv = document.getElementById('step-2-qris');
        
        if (cashDiv) cashDiv.classList.toggle('hidden', pm.type !== 'cash');
        if (nonCashDiv) nonCashDiv.classList.toggle('hidden', pm.type === 'cash');
        
        if (pm.type !== 'cash') {
            const hasQRIS = pm.image_path || pm.type === 'qris';
            if (qrisDiv) qrisDiv.classList.toggle('hidden', !hasQRIS);
            if (hasQRIS) {
                const qrisImg = document.getElementById('step-2-qris-img');
                if (qrisImg) qrisImg.src = pm.image_path ? `/storage/${pm.image_path}` : `https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=PAYMENT_${pm.id}`;
            }
            const bName = document.getElementById('step-2-bank-name'); if (bName) bName.innerText = pm.provider || pm.name;
            const bAcc = document.getElementById('step-2-bank-account'); if (bAcc) bAcc.innerText = pm.account_number || '-';
            const bOwn = document.getElementById('step-2-bank-owner'); if (bOwn) bOwn.innerText = pm.account_name || '-';
        } else {
            const recInput = document.getElementById('amount-received-input');
            if (recInput) recInput.value = '';
            updateChange();
        }
        
        if (typeof lucide !== 'undefined') lucide.createIcons();
        goToStep(2);
    }

    function updateChange() {
        const subtotal = cart.reduce((sum, item) => sum + (item.qty * item.price), 0);
        const discInp = document.getElementById('discount-modal') || document.getElementById('discount');
        const discount = parseFloat(discInp ? discInp.value : 0) || 0;
        const total = Math.max(0, (subtotal - discount) * 1.11);
        const received = parseFloat(document.getElementById('amount-received-input').value) || 0;
        const change = received - total;
        document.getElementById('modal-change-display').innerText = 'Kembali: Rp ' + (change > 0 ? Math.round(change).toLocaleString('id-ID') : 0);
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
            if (newQty <= 0) removeFromCart(id);
            else if (newQty > cart[index].stock) Swal.fire({ icon: 'warning', title: 'Stok Terbatas', text: 'Stok tidak mencukupi!', customClass: { popup: 'rounded-[2rem]' } });
            else { cart[index].qty = newQty; renderCart(); }
        }
    }

    function filterItems() {
        const query = document.getElementById('pos-search').value.toLowerCase();
        const category = document.getElementById('category-filter').value;
        const brand = document.getElementById('brand-filter').value;
        
        document.querySelectorAll('.pos-item-card').forEach(item => {
            const matchQuery = item.getAttribute('data-name').includes(query) || item.getAttribute('data-sku').includes(query);
            const matchCategory = category === 'all' || item.getAttribute('data-category') === category;
            const matchBrand = brand === 'all' || item.getAttribute('data-brand') === brand;
            
            item.classList.toggle('hidden', !(matchQuery && matchCategory && matchBrand));
        });
    }

    // Category filtering is now handled directly in filterItems via dropdown

    function renderCart() {
        const containerModal = document.getElementById('cart-items-modal');
        const floatingCart = document.getElementById('floating-cart');
        const badge = document.getElementById('cart-count-badge');
        
        localStorage.setItem('pos_cart', JSON.stringify(cart));

        let subtotal = 0;
        let totalItems = 0;
        
        if (containerModal) containerModal.innerHTML = '';
        
        if (cart.length === 0) {
            if (containerModal) {
                containerModal.innerHTML = `
                    <div class="flex flex-col items-center justify-center py-20 opacity-30">
                        <i data-lucide="shopping-basket" class="w-16 h-16 mb-4"></i>
                        <p class="font-black text-sm uppercase tracking-widest">Keranjang Kosong</p>
                    </div>
                `;
            }
            if (floatingCart) floatingCart.classList.add('translate-y-32');
        } else {
            if (floatingCart) floatingCart.classList.remove('translate-y-32');
            cart.forEach(item => {
                const itemTotal = item.qty * item.price;
                subtotal += itemTotal;
                totalItems += item.qty;
                
                if (containerModal) {
                    const div = document.createElement('div');
                    div.className = 'flex items-center gap-4 bg-white p-4 rounded-2xl border border-slate-100 shadow-sm group';
                    div.innerHTML = `
                        <div class="flex-1">
                            <h5 class="text-sm font-black text-slate-800">${item.name}</h5>
                            <p class="text-[10px] text-blue-600 font-bold">Rp ${item.price.toLocaleString('id-ID')} x ${item.qty}</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="flex items-center bg-slate-50 rounded-xl p-1">
                                <button onclick="updateQty(${item.id}, -1)" class="w-7 h-7 flex items-center justify-center hover:bg-white rounded-lg transition-all"><i data-lucide="minus" class="w-3 h-3 text-slate-400"></i></button>
                                <span class="w-8 text-center text-xs font-black">${item.qty}</span>
                                <button onclick="updateQty(${item.id}, 1)" class="w-7 h-7 flex items-center justify-center hover:bg-white rounded-lg transition-all"><i data-lucide="plus" class="w-3 h-3 text-slate-400"></i></button>
                            </div>
                            <button onclick="removeFromCart(${item.id})" class="text-rose-300 hover:text-rose-500 transition-colors"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
                        </div>
                    `;
                    containerModal.appendChild(div);
                }
            });
        }

        if (badge) badge.innerText = totalItems;
        
        const discInputModal = document.getElementById('discount-modal');
        const discount = parseFloat(discInputModal ? discInputModal.value : 0) || 0;
        const tax = Math.max(0, (subtotal - discount) * 0.11);
        const total = Math.max(0, (subtotal - discount) + tax);

        // Update modal values
        const sm = document.getElementById('subtotal-modal'); if (sm) sm.innerText = formatRupiah(subtotal);
        const tm = document.getElementById('tax-modal'); if (tm) tm.innerText = formatRupiah(tax);
        const tom = document.getElementById('total-modal'); if (tom) tom.innerText = formatRupiah(total);
        
        // Update floating total
        const ft = document.getElementById('floating-total'); if (ft) ft.innerText = formatRupiah(total);

        // Sync old elements for compatibility with processCheckout
        const oldTotal = document.getElementById('total'); if (oldTotal) oldTotal.innerText = Math.round(total);
        const oldSubtotal = document.getElementById('subtotal'); if (oldSubtotal) oldSubtotal.innerText = subtotal;
        const oldTax = document.getElementById('tax'); if (oldTax) oldTax.innerText = Math.round(tax);
        const oldDiscount = document.getElementById('discount'); if (oldDiscount) oldDiscount.value = discount;

        lucide.createIcons();
    }

    function openCartModal() {
        const modal = document.getElementById('cart-modal');
        const content = document.getElementById('cart-modal-content');
        if (modal) modal.classList.remove('hidden');
        if (content) setTimeout(() => content.classList.remove('translate-x-full'), 10);
    }

    function closeCartModal() {
        const modal = document.getElementById('cart-modal');
        const content = document.getElementById('cart-modal-content');
        if (content) content.classList.add('translate-x-full');
        setTimeout(() => { if (modal) modal.classList.add('hidden'); }, 400);
    }

    function syncDiscount(val) {
        renderCart();
    }

    function clearCartAndClose() {
        cart = [];
        renderCart();
        closeCartModal();
    }

    function processCheckout() {
        const subtotal = cart.reduce((sum, item) => sum + (item.qty * item.price), 0);
        const discountInput = document.getElementById('discount-modal') || document.getElementById('discount');
        const discount = parseFloat(discountInput ? discountInput.value : 0) || 0;
        const total = Math.max(0, (subtotal - discount) * 1.11);
        const received = parseFloat(document.getElementById('amount-received-input').value) || 0;

        if (currentPaymentMethod === 'cash' && received < total) {
            Swal.fire({ icon: 'error', title: 'Uang Kurang', text: 'Jumlah uang yang diterima kurang!', customClass: { popup: 'rounded-[2rem]' } });
            return;
        }

        const btn = document.getElementById('confirm-payment-btn');
        btn.disabled = true;
        btn.innerHTML = '<i data-lucide="loader-2" class="w-5 h-5 animate-spin"></i> MEMPROSES...';
        lucide.createIcons();

        fetch("{{ route('pos.store') }}", {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify({
                items: cart,
                customer_id: null,
                total_price: total,
                payment_method: currentPM.name,
                amount_received: currentPaymentMethod === 'cash' ? received : total,
                discount: discount,
                mode: '{{ $mode }}'
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.message && data.message.includes('berhasil')) {
                // Simpan data transaksi untuk cetak struk
                lastTransactionData = {
                    transaction_id: data.transaction_id || 'POS-' + Date.now().toString().slice(-6),
                    cashier: '{{ $cashierName ?? 'FINA A' }}',
                    date: new Date(),
                    subtotal: subtotal,
                    discount: discount,
                    tax: (subtotal - discount) * 0.11,
                    total: total,
                    received: received,
                    change: received - total,
                    items: [...cart],
                    member: 'MUSHO ******',
                    points: 2361
                };
                
                localStorage.removeItem('pos_cart');
                cart = [];
                
                document.getElementById('final-total').innerText = 'Rp ' + Math.round(total).toLocaleString('id-ID');
                document.getElementById('final-change').innerText = 'Rp ' + (received > total ? Math.round(received - total).toLocaleString('id-ID') : '0');
                goToStep(3);
            } else {
                Swal.fire({ icon: 'error', title: 'Gagal', text: data.message || 'Terjadi kesalahan', customClass: { popup: 'rounded-[2rem]' } });
                btn.disabled = false;
                btn.innerHTML = 'KONFIRMASI BAYAR <i data-lucide="check-circle" class="w-5 h-5"></i>';
                lucide.createIcons();
            }
        })
        .catch(err => {
            Swal.fire({ icon: 'error', title: 'Error', text: 'Gagal terhubung ke server', customClass: { popup: 'rounded-[2rem]' } });
            btn.disabled = false;
            btn.innerHTML = 'KONFIRMASI BAYAR <i data-lucide="check-circle" class="w-5 h-5"></i>';
            lucide.createIcons();
        });
    }

    function formatRupiah(angka) {
        return 'Rp ' + Math.round(angka).toLocaleString('id-ID');
    }

    function formatDateFull(date) {
        const d = new Date(date);
        const day = String(d.getDate()).padStart(2, '0');
        const month = String(d.getMonth() + 1).padStart(2, '0');
        const year = d.getFullYear();
        const hours = String(d.getHours()).padStart(2, '0');
        const minutes = String(d.getMinutes()).padStart(2, '0');
        const seconds = String(d.getSeconds()).padStart(2, '0');
        return `${day}-${month}-${year} ${hours}:${minutes}:${seconds}`;
    }

    function printReceipt() {
        if (!lastTransactionData) {
            // Fallback jika tidak ada data
            const subtotal = parseFloat(document.getElementById('subtotal').innerText.replace(/[^0-9]/g, '')) || 0;
            const discount = parseFloat(document.getElementById('discount').value) || 0;
            const total = Math.max(0, (subtotal - discount) * 1.11);
            const received = parseFloat(document.getElementById('amount-received-input').value) || total;
            
            lastTransactionData = {
                transaction_id: 'POS-' + Date.now().toString().slice(-6),
                cashier: '{{ $cashierName ?? 'FINA A' }}',
                date: new Date(),
                subtotal: subtotal,
                discount: discount,
                tax: (subtotal - discount) * 0.11,
                total: total,
                received: received,
                change: received - total,
                items: lastTransactionData?.items || [],
                member: 'MUSHO ******',
                points: 2361
            };
        }
        
        const data = lastTransactionData;
        const totalQty = data.items.reduce((sum, item) => sum + item.qty, 0);
        const dpp = data.subtotal - data.discount;
        
        // Isi data ke elemen struk
        document.querySelectorAll('.r-ref-short').forEach(el => el.innerText = data.transaction_id.slice(-11) || '127-02099272');
        document.querySelectorAll('.r-cashier').forEach(el => el.innerText = data.cashier);
        document.querySelectorAll('.r-date').forEach(el => el.innerText = formatDateFull(data.date));
        document.querySelectorAll('.r-total-qty').forEach(el => el.innerText = totalQty);
        document.querySelectorAll('.r-subtotal').forEach(el => el.innerText = formatRupiah(data.subtotal));
        document.querySelectorAll('.r-discount').forEach(el => el.innerText = formatRupiah(data.discount));
        document.querySelectorAll('.r-tax').forEach(el => el.innerText = formatRupiah(data.tax));
        document.querySelectorAll('.r-total').forEach(el => el.innerText = formatRupiah(data.total));
        document.querySelectorAll('.r-received').forEach(el => el.innerText = formatRupiah(data.received));
        document.querySelectorAll('.r-change').forEach(el => el.innerText = formatRupiah(data.change > 0 ? data.change : 0));
        document.querySelectorAll('.r-dpp').forEach(el => el.innerText = formatRupiah(dpp));
        document.querySelectorAll('.r-tax-amount').forEach(el => el.innerText = formatRupiah(data.tax));
        document.querySelectorAll('.r-member').forEach(el => el.innerText = data.member);
        document.querySelectorAll('.r-points').forEach(el => el.innerText = data.points);
        
        // Isi daftar item
        document.querySelectorAll('.r-items-container').forEach(container => {
            container.innerHTML = '';
            data.items.forEach(item => {
                const itemHtml = `
                    <div style="margin-bottom: 3px;">
                        <div style="font-weight: 600; font-size: 9px; text-transform: uppercase;">${item.name}</div>
                        <div style="display: flex; justify-content: space-between; font-size: 8px;">
                            <span>${item.qty} Pcs X ${item.price.toLocaleString('id-ID')}</span>
                            <span style="font-weight: bold;">${(item.qty * item.price).toLocaleString('id-ID')}</span>
                        </div>
                    </div>
                `;
                container.innerHTML += itemHtml;
            });
        });
        
        // Cetak struk dengan ukuran 58mm
        const printContent = document.getElementById('receipt-print-area').innerHTML;
        const printWindow = window.open('', '_blank', 'width=400,height=600');
        printWindow.document.write(`
            <html>
                <head>
                    <title>Cetak Struk</title>
                    <style>
                        body { 
                            margin: 0; 
                            padding: 0; 
                            background: white;
                            display: flex;
                            justify-content: center;
                        }
                        @page { 
                            margin: 0; 
                            size: 58mm auto; 
                        }
                        * { 
                            box-sizing: border-box;
                            -webkit-print-color-adjust: exact !important; 
                            print-color-adjust: exact !important; 
                        }
                        .receipt-copy {
                            width: 58mm;
                            margin: 0 auto;
                            padding: 2mm 1.5mm;
                            font-family: 'Courier New', Courier, monospace;
                        }
                    </style>
                </head>
                <body>
                    ${printContent}
                </body>
            </html>
        `);
        printWindow.document.close();
        printWindow.focus();
        
        // Tunggu sebentar agar konten termuat
        setTimeout(() => {
            printWindow.print();
            printWindow.onafterprint = function() {
                printWindow.close();
            };
        }, 300);
    }

    function removeFromCart(id) {
        cart = cart.filter(item => item.id !== id);
        renderCart();
    }

    function clearCart() {
        if (cart.length === 0) return;
        Swal.fire({
            title: 'Hapus Keranjang?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Hapus!',
            confirmButtonColor: '#ef4444',
            customClass: { popup: 'rounded-[2rem]' }
        }).then((result) => {
            if (result.isConfirmed) { cart = []; renderCart(); }
        });
    }
</script>
@endpush