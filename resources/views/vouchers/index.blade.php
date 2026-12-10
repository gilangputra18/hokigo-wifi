@extends('layouts.app')

@section('title', 'Manajemen Voucher Hotspot & Stok Desa')
@section('header_title', 'Manajemen Voucher Hotspot')

@section('content')
<div class="space-y-6" x-data="vouchersPage()">

    <!-- Header & Action Buttons -->
    <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200/80 shadow-xs flex flex-col lg:flex-row lg:items-center justify-between gap-5">
        <div class="space-y-1">
            <div class="flex items-center gap-2.5 flex-wrap">
                <span class="p-2.5 rounded-2xl bg-amber-50 text-amber-600 border border-amber-100 shadow-xs">
                    <i data-lucide="ticket" class="w-6 h-6"></i>
                </span>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Voucher Hotspot & Stok Desa</h1>
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200">
                    Voucheran & Hybrid
                </span>
            </div>
            <p class="text-xs sm:text-sm text-slate-500 max-w-2xl leading-relaxed">
                Kelola stok sentral per desa (misal: drop 500 pcs ke Desa Hampul), pembagian jatah ke masing-masing penjual (Si A, Si B, Si C), dan pemotongan stok otomatis saat laporan penjualan disetor.
            </p>
        </div>

        <!-- Action Buttons Group -->
        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <!-- 1. Drop Stok Sentral -->
            <button type="button" @click="openStockModal()"
                    class="px-3.5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs flex items-center gap-2 shadow-sm transition">
                <i data-lucide="package-plus" class="w-4 h-4 text-amber-400"></i>
                <span>Drop Stok Sentral</span>
            </button>

            <!-- 2. Bagi ke Penjual -->
            <button type="button" @click="openAllocModal()"
                    class="px-3.5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs flex items-center gap-2 shadow-sm shadow-indigo-600/30 transition">
                <i data-lucide="share-2" class="w-4 h-4"></i>
                <span>Bagi ke Penjual</span>
            </button>

            <!-- 3. Catat Penjualan -->
            <button type="button" @click="openSaleModal()"
                    class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs flex items-center gap-2 shadow-lg shadow-emerald-600/30 transition">
                <i data-lucide="coins" class="w-4 h-4"></i>
                <span>Catat Penjualan & Setoran</span>
            </button>
        </div>
    </div>

    <!-- Alert Success / Errors -->
    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 flex items-start gap-3 shadow-xs">
            <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5"></i>
            <div class="text-sm font-medium leading-relaxed">
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 flex items-start gap-3 shadow-xs">
            <i data-lucide="alert-circle" class="w-5 h-5 text-rose-600 shrink-0 mt-0.5"></i>
            <div class="text-sm font-medium space-y-1">
                <div class="font-bold">Terjadi kesalahan:</div>
                <ul class="list-disc list-inside text-xs space-y-0.5 text-rose-700">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <!-- Period & Village Filter Bar -->
    <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/80 shadow-xs flex flex-wrap items-center justify-between gap-4">
        <form action="{{ route('vouchers.index') }}" method="GET" class="flex flex-wrap items-center gap-3 w-full sm:w-auto">
            <!-- Periode Bulan -->
            <div class="flex items-center gap-2">
                <label class="text-xs font-bold text-slate-600">Periode:</label>
                <input type="month" name="period" value="{{ $currentPeriod }}" onchange="this.form.submit()"
                       class="px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold focus:ring-2 focus:ring-amber-500/30 focus:border-amber-500">
            </div>

            <!-- Filter Desa -->
            <div class="flex items-center gap-2">
                <label class="text-xs font-bold text-slate-600">Desa:</label>
                <select name="village_id" onchange="this.form.submit()" 
                        class="px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold focus:ring-2 focus:ring-amber-500/30 focus:border-amber-500">
                    <option value="">Semua Wilayah Voucher</option>
                    @foreach($voucherVillages as $v)
                        <option value="{{ $v->id }}" {{ $villageId == $v->id ? 'selected' : '' }}>
                            {{ $v->name }} ({{ $v->system_type === 'voucher' ? 'Voucheran' : 'Hybrid' }})
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Filter Status Setoran -->
            <div class="flex items-center gap-2">
                <label class="text-xs font-bold text-slate-600">Setoran:</label>
                <select name="status" onchange="this.form.submit()" 
                        class="px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold focus:ring-2 focus:ring-amber-500/30 focus:border-amber-500">
                    <option value="">Semua Status</option>
                    <option value="deposited" {{ $status === 'deposited' ? 'selected' : '' }}>Sudah Disetor</option>
                    <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Belum Disetor (Pending)</option>
                </select>
            </div>
        </form>

        <span class="text-xs text-slate-400 font-medium">
            Periode: <strong class="text-slate-800">{{ \Carbon\Carbon::createFromFormat('Y-m', $currentPeriod)->isoFormat('MMMM Y') }}</strong>
        </span>
    </div>

    <!-- Summary Statistics Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- 1. Drop Sentral Desa -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs space-y-1">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 flex items-center gap-1.5">
                <i data-lucide="package" class="w-4 h-4 text-slate-700"></i>
                <span>Drop Stok Sentral</span>
            </span>
            <p class="text-xl sm:text-2xl font-black text-slate-900">
                {{ number_format($periodStockTotals->total_drop ?? 0, 0, ',', '.') }} <span class="text-xs text-slate-400 font-normal">pcs</span>
            </p>
            <p class="text-[11px] text-slate-500">
                Terbagi ke penjual: <strong class="text-indigo-600">{{ number_format($periodStockTotals->total_allocated ?? 0, 0, ',', '.') }} pcs</strong>
            </p>
        </div>

        <!-- 2. Terjual & Habis -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs space-y-1">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 flex items-center gap-1.5">
                <i data-lucide="ticket" class="w-4 h-4 text-emerald-600"></i>
                <span>Total Terjual</span>
            </span>
            <p class="text-xl sm:text-2xl font-black text-emerald-600">
                {{ number_format($stats->total_sold ?? 0, 0, ',', '.') }} <span class="text-xs text-slate-400 font-normal">pcs</span>
            </p>
            <p class="text-[11px] text-slate-500">Laku terjual bulan ini</p>
        </div>

        <!-- 3. Omset Kotor -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs space-y-1">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 flex items-center gap-1.5">
                <i data-lucide="coins" class="w-4 h-4 text-amber-500"></i>
                <span>Omset Kotor</span>
            </span>
            <p class="text-xl sm:text-2xl font-black text-amber-600">
                Rp {{ number_format($stats->total_gross ?? 0, 0, ',', '.') }}
            </p>
            <p class="text-[11px] text-slate-500">
                Fee mitra: <span class="text-rose-500 font-semibold">- Rp {{ number_format($stats->total_fee ?? 0, 0, ',', '.') }}</span>
            </p>
        </div>

        <!-- 4. Laba Bersih Hokigo -->
        <div class="bg-gradient-to-br from-slate-900 to-indigo-950 p-5 rounded-2xl text-white shadow-md space-y-1 border border-indigo-900/60">
            <span class="text-[11px] font-bold uppercase tracking-wider text-indigo-300 flex items-center gap-1.5">
                <i data-lucide="trending-up" class="w-4 h-4 text-emerald-400"></i>
                <span>Bersih Hokigo</span>
            </span>
            <p class="text-xl sm:text-2xl font-black text-emerald-400">
                Rp {{ number_format($stats->total_net ?? 0, 0, ',', '.') }}
            </p>
            <p class="text-[11px] text-indigo-200/70">
                Masuk kas &bull; <span class="text-emerald-300 font-semibold">All-Time: Rp {{ number_format($allTimeStats->total_net ?? 0, 0, ',', '.') }}</span>
            </p>
        </div>
    </div>

    <!-- SECTION 1: MONITORING STOK DESA & MITRA PENJUAL -->
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2">
                <span class="w-7 h-7 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold text-xs">
                    <i data-lucide="store" class="w-4 h-4"></i>
                </span>
                <h2 class="text-lg font-extrabold text-slate-900 tracking-tight">Monitoring Stok Sentral & Penjual Desa</h2>
            </div>
            <span class="text-xs text-slate-400 font-medium">Periode: {{ $currentPeriod }}</span>
        </div>

        @if(empty($villageMonitoring))
            <div class="bg-white rounded-3xl p-8 border border-slate-200/80 text-center text-slate-400">
                Belum ada desa yang diatur sebagai tipe Voucheran atau Hybrid. Silakan ubah tipe desa di menu Kelompok Desa.
            </div>
        @else
            <div class="space-y-5">
                @foreach($villageMonitoring as $item)
                    @php
                        $v = $item['village'];
                        $sellers = $item['sellers'];
                    @endphp
                    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden transition-all">
                        
                        <!-- Header Kartu Desa -->
                        <div class="p-5 sm:p-6 bg-slate-50/80 border-b border-slate-200/70 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="flex items-center gap-3">
                                <span class="w-10 h-10 rounded-2xl bg-amber-500/10 text-amber-700 flex items-center justify-center font-black text-base shrink-0 border border-amber-200/60">
                                    <i data-lucide="map-pin" class="w-5 h-5"></i>
                                </span>
                                <div>
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <h3 class="text-base sm:text-lg font-extrabold text-slate-900">{{ $v->name }}</h3>
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $v->system_type === 'voucher' ? 'bg-amber-100 text-amber-800' : 'bg-indigo-100 text-indigo-800' }}">
                                            {{ $v->system_type === 'voucher' ? 'Voucheran' : 'Hybrid' }}
                                        </span>
                                    </div>
                                    <div class="text-xs text-slate-500 mt-0.5 flex items-center gap-2 flex-wrap">
                                        <span>Drop Sentral: <strong class="text-slate-800 font-bold">{{ number_format($item['total_central']) }} pcs</strong></span>
                                        <span class="text-slate-300">&bull;</span>
                                        <span>Terbagi: <strong class="text-indigo-600 font-bold">{{ number_format($item['total_given']) }} pcs</strong></span>
                                        <span class="text-slate-300">&bull;</span>
                                        <span>Terjual: <strong class="text-emerald-600 font-bold">{{ number_format($item['total_sold']) }} pcs</strong></span>
                                        <span class="text-slate-300">&bull;</span>
                                        <span>Sisa Beredar: <strong class="text-amber-700 font-extrabold">{{ number_format($item['remaining_field']) }} pcs</strong></span>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Buttons for this Village -->
                            <div class="flex items-center gap-2 flex-wrap">
                                <button type="button" @click="openStockModal({{ $v->id }})" 
                                        class="px-3 py-1.5 rounded-xl bg-white hover:bg-slate-100 text-slate-700 font-bold text-xs border border-slate-200 shadow-2xs transition flex items-center gap-1.5">
                                    <i data-lucide="plus-circle" class="w-3.5 h-3.5 text-amber-500"></i>
                                    <span>Drop Sentral</span>
                                </button>
                                <button type="button" @click="openAllocModal({{ $v->id }})" 
                                        class="px-3 py-1.5 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-bold text-xs border border-indigo-200 transition flex items-center gap-1.5">
                                    <i data-lucide="share-2" class="w-3.5 h-3.5"></i>
                                    <span>Bagi ke Penjual</span>
                                </button>
                                <button type="button" @click="openSellerModal({{ $v->id }})" 
                                        class="px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold text-xs transition flex items-center gap-1">
                                    <i data-lucide="user-plus" class="w-3.5 h-3.5"></i>
                                    <span>+ Mitra</span>
                                </button>
                            </div>
                        </div>

                        <!-- Central Stocks Bar if present -->
                        @if($item['stocks']->isNotEmpty())
                            <div class="px-5 py-2.5 bg-amber-50/50 border-b border-amber-100/80 text-xs flex items-center justify-between gap-3 flex-wrap">
                                <div class="flex items-center gap-2 text-amber-900">
                                    <i data-lucide="box" class="w-4 h-4 text-amber-600 shrink-0"></i>
                                    <span><strong>Drop Sentral Periode Ini:</strong></span>
                                    @foreach($item['stocks'] as $stk)
                                        <span class="inline-flex items-center gap-1.5 bg-white px-2.5 py-1 rounded-lg border border-amber-200 font-mono text-[11px] text-slate-800">
                                            <span>{{ $stk->voucher_type }}: <strong>{{ $stk->initial_stock }} pcs</strong></span>
                                            <span class="text-slate-400">(@ Rp {{ number_format($stk->price_per_unit) }})</span>
                                            <span class="text-indigo-600 font-bold">Terbagi {{ $stk->allocated_stock }}</span>
                                            @if($stk->remaining_stock > 0)
                                                <span class="text-amber-700 font-extrabold">(Sisa {{ $stk->remaining_stock }} di sentral)</span>
                                            @endif
                                            <button type="button"
                                                    @click="openEditStockModal({{ \Illuminate\Support\Js::from([
                                                        'id' => $stk->id,
                                                        'village_id' => $stk->village_id,
                                                        'period' => $stk->period,
                                                        'voucher_type' => $stk->voucher_type,
                                                        'price_per_unit' => (float) $stk->price_per_unit,
                                                        'initial_stock' => (int) $stk->initial_stock,
                                                        'allocated_stock' => (int) $stk->allocated_stock,
                                                        'notes' => $stk->notes ?? '',
                                                    ]) }})"
                                                    class="text-amber-600 hover:text-amber-800 ml-0.5 p-0.5 rounded hover:bg-amber-50 transition"
                                                    title="Edit Drop Stok Sentral">
                                                <i data-lucide="pencil" class="w-3 h-3"></i>
                                            </button>
                                            <form action="{{ route('vouchers.stocks.destroy', $stk) }}" method="POST" onsubmit="return confirm('Hapus drop stok sentral ini?')" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-slate-300 hover:text-rose-600 px-0.5" title="Hapus Drop Stok">&times;</button>
                                            </form>
                                        </span>
                                    @endforeach
                                </div>
                                <span class="text-[11px] text-amber-800 font-semibold">
                                    Sisa di Sentral Belum Dibagi: <strong>{{ number_format($item['remaining_central']) }} pcs</strong>
                                </span>
                            </div>
                        @endif

                        <!-- Sellers Breakdown Table inside this Village -->
                        @if(empty($sellers))
                            <div class="p-6 text-center text-slate-400 space-y-2">
                                <i data-lucide="users" class="w-8 h-8 mx-auto text-slate-300"></i>
                                <div class="text-xs font-semibold text-slate-500">Belum ada mitra penjual terdaftar di {{ $v->name }}.</div>
                                <button type="button" @click="openSellerModal({{ $v->id }})" class="text-xs font-bold text-indigo-600 hover:underline">
                                    + Tambah Penjual Pertama di {{ $v->name }}
                                </button>
                            </div>
                        @else
                            <!-- MOBILE CARD VIEW (Agar di HP tidak kepotong dan semua tombol Edit/Setor/Hapus langsung terlihat) -->
                            <div class="block md:hidden divide-y divide-slate-100">
                                @foreach($sellers as $sData)
                                    @php
                                        $s = $sData['seller'];
                                        $sellerPayload = [
                                            'id' => $s->id,
                                            'village_id' => $s->village_id,
                                            'name' => $s->name,
                                            'phone' => $s->phone ?? '',
                                            'address' => $s->address ?? '',
                                            'default_fee_per_unit' => (float) $s->default_fee_per_unit,
                                        ];
                                        $allocPayload = $sData['allocations']->map(fn($a) => [
                                            'id' => $a->id,
                                            'allocation_type' => $a->allocation_type ?? 'initial',
                                            'voucher_type' => $a->voucher_type,
                                            'price_per_unit' => (float) $a->price_per_unit,
                                            'quantity_given' => (int) $a->quantity_given,
                                            'quantity_sold' => (int) $a->quantity_sold,
                                            'allocation_date' => $a->allocation_date ? $a->allocation_date->format('Y-m-d') : date('Y-m-d'),
                                            'notes' => $a->notes ?? '',
                                        ])->values();
                                        $salesPayload = $sData['sales']->map(fn($sl) => [
                                            'id' => $sl->id,
                                            'village_id' => $sl->village_id ?? $v->id,
                                            'voucher_seller_id' => $sl->voucher_seller_id ?? $s->id,
                                            'seller_name' => $sl->seller_name,
                                            'seller_phone' => $sl->seller_phone ?? '',
                                            'period' => $sl->period,
                                            'voucher_type' => $sl->voucher_type,
                                            'price_per_unit' => (float) $sl->price_per_unit,
                                            'quantity_sold' => (int) $sl->quantity_sold,
                                            'fee_per_unit' => (float) $sl->fee_per_unit,
                                            'status' => $sl->status,
                                            'sale_date' => $sl->sale_date ? $sl->sale_date->format('Y-m-d') : date('Y-m-d'),
                                            'notes' => $sl->notes ?? '',
                                        ])->values();
                                    @endphp
                                    <div class="p-4 space-y-3 bg-white">
                                        <!-- Header: Nama + Laba Bersih -->
                                        <div class="flex items-start justify-between gap-2">
                                            <div class="min-w-0">
                                                <div class="font-extrabold text-slate-900 text-sm flex items-center gap-1.5">
                                                    <span class="truncate">{{ $s->name }}</span>
                                                    @if($s->phone)
                                                        <a href="https://api.whatsapp.com/send?phone={{ $s->clean_phone }}" target="_blank"
                                                           class="text-emerald-600 hover:text-emerald-700 shrink-0" title="Chat WhatsApp">
                                                            <i data-lucide="message-circle" class="w-3.5 h-3.5"></i>
                                                        </a>
                                                    @endif
                                                </div>
                                                <div class="text-[11px] text-slate-400 mt-0.5">
                                                    {{ $s->address ? $s->address . ' • ' : '' }}Fee: Rp {{ number_format($s->default_fee_per_unit, 0, ',', '.') }}/pcs
                                                </div>
                                            </div>
                                            <div class="text-right shrink-0">
                                                <div class="text-[10px] text-slate-400 font-semibold uppercase">Bersih Hokigo</div>
                                                <div class="font-extrabold text-emerald-600 text-sm">Rp {{ number_format($sData['net']) }}</div>
                                            </div>
                                        </div>

                                        <!-- 3 Metric Boxes: Diberikan | Terjual | Sisa -->
                                        <div class="grid grid-cols-3 gap-2 text-center">
                                            <div class="p-2 rounded-xl bg-slate-50 border border-slate-200/70">
                                                <div class="text-[10px] font-bold text-slate-400 uppercase">Diberikan</div>
                                                <div class="text-xs font-black text-slate-800 mt-0.5">{{ number_format($sData['given']) }} pcs</div>
                                                @if($sData['given'] > 0)
                                                    <div class="text-[9px] text-slate-500 mt-0.5">L:{{ $sData['given_initial'] }} T:{{ $sData['given_additional'] }}</div>
                                                @endif
                                            </div>
                                            <div class="p-2 rounded-xl bg-emerald-50 border border-emerald-200/70">
                                                <div class="text-[10px] font-bold text-emerald-700 uppercase">Terjual</div>
                                                <div class="text-xs font-black text-emerald-700 mt-0.5">{{ number_format($sData['sold']) }} pcs</div>
                                            </div>
                                            <div class="p-2 rounded-xl {{ $sData['remaining'] > 0 ? 'bg-amber-50 border-amber-200/80' : 'bg-slate-50 border-slate-200/70' }} border">
                                                <div class="text-[10px] font-bold {{ $sData['remaining'] > 0 ? 'text-amber-700' : 'text-slate-400' }} uppercase">Sisa</div>
                                                <div class="text-xs font-black {{ $sData['remaining'] > 0 ? 'text-amber-800' : 'text-slate-500' }} mt-0.5">{{ number_format($sData['remaining']) }} pcs</div>
                                            </div>
                                        </div>

                                        <!-- Type Breakdown Pills -->
                                        @if(!empty($sData['types_breakdown']))
                                            <div class="flex flex-wrap gap-1.5">
                                                @foreach($sData['types_breakdown'] as $t)
                                                    <span class="px-2 py-1 rounded-lg bg-slate-50 border border-slate-200 text-[10px] font-mono text-slate-700">
                                                        <strong class="text-slate-900">{{ $t['display_name'] ?? $t['voucher_type'] }}</strong>:
                                                        @if($t['given'] > 0) D:{{ $t['given'] }} @endif
                                                        <span class="text-emerald-700 font-bold">J:{{ $t['sold'] }}</span>
                                                        @if($t['remaining'] > 0) <span class="text-amber-700 font-bold">S:{{ $t['remaining'] }}</span> @endif
                                                    </span>
                                                @endforeach
                                            </div>
                                        @endif

                                        <!-- Progress Bar -->
                                        <div class="space-y-1">
                                            <div class="flex items-center justify-between text-[10px] font-mono">
                                                <span class="font-bold {{ $sData['percentage'] >= 100 ? 'text-emerald-700' : 'text-indigo-700' }}">
                                                    Progress: {{ $sData['percentage'] }}%
                                                    @if($sData['percentage'] >= 100 && $sData['remaining'] == 0 && ($sData['given'] > 0 || $sData['sold'] > 0))
                                                        <span class="text-emerald-600 font-extrabold">(Habis)</span>
                                                    @endif
                                                </span>
                                                @if($sData['remaining'] > 0)
                                                    <span class="text-amber-700 font-bold">Sisa {{ number_format($sData['remaining']) }} pcs</span>
                                                @endif
                                            </div>
                                            <div class="w-full bg-slate-100 rounded-full h-1.5 overflow-hidden">
                                                <div class="{{ $sData['percentage'] >= 100 ? 'bg-emerald-500' : 'bg-indigo-600' }} h-1.5 rounded-full" style="width: {{ $sData['percentage'] }}%"></div>
                                            </div>
                                        </div>

                                        <!-- Action Buttons (Lengkap & Mudah Dipencet di HP) -->
                                        <div class="flex items-center flex-wrap gap-1.5 pt-1">
                                            <button type="button"
                                                    @click="openAllocModal({{ $v->id }}, {{ $s->id }}, '{{ addslashes($s->name) }}')"
                                                    class="px-2.5 py-1.5 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-bold text-[11px] flex items-center gap-1 border border-indigo-200/70 transition">
                                                <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                                                <span>Stok</span>
                                            </button>

                                            <button type="button"
                                                    @click="openSaleModal({{ $v->id }}, {{ $s->id }}, '{{ addslashes($s->name) }}', {{ $s->default_fee_per_unit }})"
                                                    class="px-2.5 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[11px] flex items-center gap-1 shadow-xs transition">
                                                <i data-lucide="receipt" class="w-3.5 h-3.5"></i>
                                                <span>Setor</span>
                                            </button>

                                            <button type="button"
                                                    @click="openEditSellerModal({{ \Illuminate\Support\Js::from($sellerPayload) }}, {{ \Illuminate\Support\Js::from($salesPayload) }}, {{ \Illuminate\Support\Js::from($allocPayload) }})"
                                                    class="px-2.5 py-1.5 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-800 font-bold text-[11px] flex items-center gap-1 border border-amber-200 transition">
                                                <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                                <span>Edit</span>
                                            </button>

                                            <form action="{{ route('vouchers.sellers.destroy', $s) }}" method="POST" onsubmit="return confirm('Hapus seluruh data a/n {{ addslashes($s->name) }} (profil, alokasi stok, dan semua catatan penjualannya)?')" class="ml-auto">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-2.5 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200/70 font-bold text-[11px] flex items-center gap-1 transition" title="Hapus Semua Data Penjual">
                                                    <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                                    <span>Hapus</span>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <!-- DESKTOP TABLE VIEW -->
                            <div class="hidden md:block overflow-x-auto">
                                <table class="w-full text-left text-xs">
                                    <thead class="bg-white border-b border-slate-100 text-slate-400 uppercase tracking-wider font-bold">
                                        <tr>
                                            <th class="py-3 px-5">Nama Mitra / Penjual</th>
                                            <th class="py-3 px-4 text-center">Diberikan (Pcs)</th>
                                            <th class="py-3 px-4 text-center">Terjual / Habis</th>
                                            <th class="py-3 px-4 text-center">Sisa di Tangan</th>
                                            <th class="py-3 px-4">Progress Habis</th>
                                            <th class="py-3 px-4 text-right">Laba Bersih Hokigo</th>
                                            <th class="py-3 px-5 text-right">Aksi Cepat</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100 text-slate-700">
                                        @foreach($sellers as $sData)
                                            @php
                                                $s = $sData['seller'];
                                            @endphp
                                            <tr class="hover:bg-slate-50/70 transition">
                                                <!-- Nama Penjual -->
                                                <td class="py-3.5 px-5">
                                                    <div class="font-extrabold text-slate-900 text-sm flex items-center gap-1.5">
                                                        <span>{{ $s->name }}</span>
                                                        @if($s->phone)
                                                            <a href="https://api.whatsapp.com/send?phone={{ $s->clean_phone }}" target="_blank"
                                                               class="text-emerald-600 hover:text-emerald-700" title="Chat WhatsApp">
                                                                <i data-lucide="message-circle" class="w-3.5 h-3.5 inline"></i>
                                                            </a>
                                                        @endif
                                                    </div>
                                                    <div class="text-[11px] text-slate-400 mt-0.5">
                                                        {{ $s->address ? $s->address . ' &bull; ' : '' }} Fee: Rp {{ number_format($s->default_fee_per_unit, 0, ',', '.') }}/pcs
                                                    </div>
                                                </td>

                                                <!-- Diberikan (Pcs) -->
                                                <td class="py-3.5 px-4 text-center align-top min-w-[155px]">
                                                    <div class="inline-flex flex-col items-center mb-1.5">
                                                        <span class="inline-block font-black text-slate-800 text-xs bg-slate-100 px-3 py-1 rounded-xl shadow-2xs">
                                                            Total: {{ number_format($sData['given']) }} pcs
                                                        </span>
                                                        @if($sData['given'] > 0)
                                                            <div class="flex items-center justify-center gap-1 mt-1 text-[10px] font-mono">
                                                                <span class="px-1.5 py-0.5 rounded bg-slate-200/90 text-slate-700 font-bold" title="Stok Awal / Stok Lama yang sudah ada">
                                                                    Lama: {{ number_format($sData['given_initial']) }}
                                                                </span>
                                                                <span class="px-1.5 py-0.5 rounded bg-blue-100 text-blue-800 font-bold" title="Voucher Tambahan">
                                                                    +Tambahan: {{ number_format($sData['given_additional']) }}
                                                                </span>
                                                            </div>
                                                        @endif
                                                    </div>

                                                    @if(!empty($sData['types_breakdown']) && $sData['given'] > 0)
                                                        <div class="flex flex-col gap-1 items-stretch max-w-[220px] mx-auto text-[11px]">
                                                            @foreach($sData['types_breakdown'] as $t)
                                                                @if($t['given'] > 0)
                                                                    <div class="px-2 py-1 rounded-lg bg-slate-100/90 border border-slate-200 text-slate-800 font-mono text-[10px] space-y-0.5">
                                                                        <div class="flex items-center justify-between">
                                                                            <span class="font-bold truncate mr-1.5 text-slate-600">{{ $t['display_name'] ?? $t['voucher_type'] }}:</span>
                                                                            <strong class="font-bold text-slate-900 shrink-0">{{ number_format($t['given']) }} pcs</strong>
                                                                        </div>
                                                                        @if($t['given_additional'] > 0 || $t['given_initial'] > 0)
                                                                            <div class="flex items-center justify-end gap-1.5 text-[9px] text-slate-500">
                                                                                <span>Lama: {{ number_format($t['given_initial']) }}</span>
                                                                                <span>&bull;</span>
                                                                                <span class="text-blue-700 font-bold">+Tambahan: {{ number_format($t['given_additional']) }}</span>
                                                                            </div>
                                                                        @endif
                                                                    </div>
                                                                @endif
                                                            @endforeach
                                                        </div>
                                                    @endif
                                                </td>

                                                <!-- Terjual / Habis (Pcs) -->
                                                <td class="py-3.5 px-4 text-center align-top min-w-[150px]">
                                                    <span class="inline-block font-extrabold text-emerald-700 text-xs bg-emerald-50 px-2.5 py-1 rounded-xl border border-emerald-100 shadow-2xs mb-1.5">
                                                        {{ number_format($sData['sold']) }} pcs
                                                    </span>

                                                    @if(!empty($sData['types_breakdown']))
                                                        <div class="flex flex-col gap-1 items-stretch max-w-[210px] mx-auto text-[11px]">
                                                            @foreach($sData['types_breakdown'] as $t)
                                                                @if($t['sold'] > 0)
                                                                    <div class="inline-flex items-center justify-between px-2 py-0.5 rounded-lg bg-emerald-50/90 border border-emerald-200/70 text-emerald-950 font-mono text-[10px] shadow-2xs">
                                                                        <span class="font-bold truncate mr-1.5 text-slate-700">{{ $t['display_name'] ?? $t['voucher_type'] }}:</span>
                                                                        <strong class="font-extrabold text-emerald-700 shrink-0">{{ number_format($t['sold']) }} pcs</strong>
                                                                    </div>
                                                                @endif
                                                            @endforeach
                                                        </div>
                                                    @endif
                                                </td>

                                                <!-- Sisa di Tangan (Pcs) -->
                                                <td class="py-3.5 px-4 text-center align-top min-w-[155px]">
                                                    <div class="inline-flex flex-col items-center mb-1.5">
                                                        <span class="inline-block font-black text-xs px-3 py-1 rounded-xl {{ $sData['remaining'] > 0 ? 'bg-amber-100 text-amber-800 border border-amber-200' : 'bg-slate-100 text-slate-400' }}">
                                                            Total: {{ number_format($sData['remaining']) }} pcs
                                                        </span>
                                                        @if($sData['remaining'] > 0)
                                                            <div class="flex items-center justify-center gap-1 mt-1 text-[10px] font-mono">
                                                                <span class="px-1.5 py-0.5 rounded bg-amber-50 border border-amber-200/80 text-amber-900 font-bold" title="Sisa Stok Lama">
                                                                    Lama: {{ number_format($sData['remaining_initial']) }}
                                                                </span>
                                                                <span class="px-1.5 py-0.5 rounded bg-blue-50 border border-blue-200/80 text-blue-900 font-bold" title="Sisa Voucher Tambahan">
                                                                    Tambahan: {{ number_format($sData['remaining_additional']) }}
                                                                </span>
                                                            </div>
                                                        @endif
                                                    </div>

                                                    @if(!empty($sData['types_breakdown']) && $sData['given'] > 0)
                                                        <div class="flex flex-col gap-1 items-stretch max-w-[220px] mx-auto text-[11px]">
                                                            @foreach($sData['types_breakdown'] as $t)
                                                                @if($t['remaining'] > 0)
                                                                    <div class="px-2 py-1 rounded-lg bg-amber-50/90 border border-amber-200/80 text-amber-950 font-mono text-[10px] space-y-0.5">
                                                                        <div class="flex items-center justify-between">
                                                                            <span class="font-bold truncate mr-1.5 text-amber-900">{{ $t['display_name'] ?? $t['voucher_type'] }}:</span>
                                                                            <strong class="font-extrabold text-amber-800 shrink-0">{{ number_format($t['remaining']) }} pcs</strong>
                                                                        </div>
                                                                        @if($t['remaining_additional'] > 0 || $t['remaining_initial'] > 0)
                                                                            <div class="flex items-center justify-end gap-1.5 text-[9px] text-amber-800">
                                                                                <span>Lama: {{ number_format($t['remaining_initial']) }}</span>
                                                                                <span>&bull;</span>
                                                                                <span class="text-blue-700 font-bold">Tambahan: {{ number_format($t['remaining_additional']) }}</span>
                                                                            </div>
                                                                        @endif
                                                                    </div>
                                                                @endif
                                                            @endforeach
                                                        </div>
                                                    @endif
                                                </td>

                                                <!-- Progress Bar -->
                                                <td class="py-3.5 px-4 min-w-[140px]">
                                                    <div class="space-y-1">
                                                        <div class="flex items-center justify-between text-[10px] font-mono">
                                                            <span class="font-bold {{ $sData['percentage'] >= 100 ? 'text-emerald-700' : 'text-indigo-700' }}">
                                                                {{ $sData['percentage'] }}%
                                                                @if($sData['percentage'] >= 100 && $sData['remaining'] == 0 && ($sData['given'] > 0 || $sData['sold'] > 0))
                                                                    <span class="text-emerald-600 font-extrabold">(Habis)</span>
                                                                @endif
                                                            </span>
                                                            @if($sData['remaining'] > 0)
                                                                <span class="text-amber-700 font-bold text-[9px]">Sisa {{ number_format($sData['remaining']) }} pcs</span>
                                                            @endif
                                                        </div>
                                                        <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                                                            <div class="{{ $sData['percentage'] >= 100 ? 'bg-emerald-500' : 'bg-indigo-600' }} h-2 rounded-full transition-all duration-300" style="width: {{ $sData['percentage'] }}%"></div>
                                                        </div>
                                                    </div>
                                                </td>

                                                <!-- Laba Bersih Disetor -->
                                                <td class="py-3.5 px-4 text-right whitespace-nowrap font-extrabold text-emerald-600">
                                                    Rp {{ number_format($sData['net']) }}
                                                </td>

                                                <!-- Action Buttons per Seller -->
                                                <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                                    @php
                                                        $sellerPayload = [
                                                            'id' => $s->id,
                                                            'village_id' => $s->village_id,
                                                            'name' => $s->name,
                                                            'phone' => $s->phone ?? '',
                                                            'address' => $s->address ?? '',
                                                            'default_fee_per_unit' => (float) $s->default_fee_per_unit,
                                                        ];
                                                        $allocPayload = $sData['allocations']->map(fn($a) => [
                                                            'id' => $a->id,
                                                            'allocation_type' => $a->allocation_type ?? 'initial',
                                                            'voucher_type' => $a->voucher_type,
                                                            'price_per_unit' => (float) $a->price_per_unit,
                                                            'quantity_given' => (int) $a->quantity_given,
                                                            'quantity_sold' => (int) $a->quantity_sold,
                                                            'allocation_date' => $a->allocation_date ? $a->allocation_date->format('Y-m-d') : date('Y-m-d'),
                                                            'notes' => $a->notes ?? '',
                                                        ])->values();
                                                        $salesPayload = $sData['sales']->map(fn($sl) => [
                                                            'id' => $sl->id,
                                                            'village_id' => $sl->village_id ?? $v->id,
                                                            'voucher_seller_id' => $sl->voucher_seller_id ?? $s->id,
                                                            'seller_name' => $sl->seller_name,
                                                            'seller_phone' => $sl->seller_phone ?? '',
                                                            'period' => $sl->period,
                                                            'voucher_type' => $sl->voucher_type,
                                                            'price_per_unit' => (float) $sl->price_per_unit,
                                                            'quantity_sold' => (int) $sl->quantity_sold,
                                                            'fee_per_unit' => (float) $sl->fee_per_unit,
                                                            'status' => $sl->status,
                                                            'sale_date' => $sl->sale_date ? $sl->sale_date->format('Y-m-d') : date('Y-m-d'),
                                                            'notes' => $sl->notes ?? '',
                                                        ])->values();
                                                    @endphp
                                                    <div class="flex items-center justify-end gap-1.5">
                                                        <!-- Tambah Stok / Jatah -->
                                                        <button type="button" 
                                                                @click="openAllocModal({{ $v->id }}, {{ $s->id }}, '{{ addslashes($s->name) }}')"
                                                                title="Bagi / Tambah Stok ke {{ $s->name }}"
                                                                class="p-1.5 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 transition">
                                                            <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                                                        </button>

                                                        <!-- Catat Penjualan & Potong Stok -->
                                                        <button type="button" 
                                                                @click="openSaleModal({{ $v->id }}, {{ $s->id }}, '{{ addslashes($s->name) }}', {{ $s->default_fee_per_unit }})"
                                                                title="Catat Penjualan / Setoran dari {{ $s->name }}"
                                                                class="px-2.5 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs flex items-center gap-1 shadow-xs transition">
                                                            <i data-lucide="receipt" class="w-3.5 h-3.5"></i>
                                                            <span>Setor</span>
                                                        </button>

                                                        <!-- Edit Penjual & Jumlah Terjual -->
                                                        <button type="button"
                                                                @click="openEditSellerModal({{ \Illuminate\Support\Js::from($sellerPayload) }}, {{ \Illuminate\Support\Js::from($salesPayload) }}, {{ \Illuminate\Support\Js::from($allocPayload) }})"
                                                                title="Edit Jumlah Terjual, Stok & Profil {{ $s->name }}"
                                                                class="px-2 py-1.5 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200/70 font-bold text-xs flex items-center gap-1 transition">
                                                            <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                                            <span>Edit</span>
                                                        </button>

                                                        <!-- Hapus Penjual -->
                                                        <form action="{{ route('vouchers.sellers.destroy', $s) }}" method="POST" onsubmit="return confirm('Hapus seluruh data a/n {{ addslashes($s->name) }} (profil, alokasi stok, dan semua catatan penjualannya)?')" class="inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" title="Hapus Semua Data {{ $s->name }}" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition">
                                                                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif

                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- SECTION 2: TABEL DETAIL RIWAYAT PENJUALAN VOUCHER -->
    <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        
        <div class="p-5 border-b border-slate-100 flex items-center justify-between flex-wrap gap-2">
            <h3 class="font-extrabold text-sm sm:text-base text-slate-900 flex items-center gap-2">
                <i data-lucide="list" class="w-4 h-4 text-amber-500"></i>
                <span>Riwayat Laporan & Setoran Penjualan Voucher</span>
            </h3>
            <span class="text-xs text-slate-400">{{ $sales->total() }} catatan penjualan</span>
        </div>

        @if($sales->isEmpty())
            <div class="py-14 text-center">
                <div class="w-14 h-14 rounded-2xl bg-slate-50 text-slate-300 flex items-center justify-center mx-auto mb-3">
                    <i data-lucide="ticket" class="w-7 h-7"></i>
                </div>
                <h4 class="text-sm font-bold text-slate-700">Belum Ada Rekap Penjualan Voucher pada Periode Ini</h4>
                <p class="text-xs text-slate-400 mt-1 max-w-sm mx-auto">
                    Klik tombol "Catat Penjualan & Setoran" di atas untuk memasukkan rekap penjualan voucher dari mitra desa.
                </p>
            </div>
        @else
            <!-- MOBILE CARD VIEW: Riwayat Penjualan -->
            <div class="block md:hidden divide-y divide-slate-100">
                @foreach($sales as $s)
                    @php
                        $saleEditPayload = [
                            'id' => $s->id,
                            'village_id' => $s->village_id ?? '',
                            'voucher_seller_id' => $s->voucher_seller_id ?? '',
                            'seller_name' => $s->seller_name,
                            'seller_phone' => $s->seller_phone ?? '',
                            'period' => $s->period,
                            'voucher_type' => $s->voucher_type,
                            'price_per_unit' => (float) $s->price_per_unit,
                            'quantity_sold' => (int) $s->quantity_sold,
                            'fee_per_unit' => (float) $s->fee_per_unit,
                            'status' => $s->status,
                            'sale_date' => $s->sale_date ? $s->sale_date->format('Y-m-d') : date('Y-m-d'),
                            'notes' => $s->notes ?? '',
                        ];
                    @endphp
                    <div class="p-4 space-y-2.5 bg-white">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <div class="font-bold text-slate-900 text-sm truncate">{{ $s->seller_name }}</div>
                                <div class="text-[11px] text-slate-500">
                                    {{ $s->village?->name ?? 'Luar Wilayah' }} &bull; {{ $s->sale_date ? $s->sale_date->isoFormat('D MMM Y') : '-' }}
                                </div>
                            </div>
                            @if($s->status === 'deposited')
                                <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-extrabold shrink-0">Sudah Disetor</span>
                            @else
                                <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-extrabold shrink-0">Belum Setor</span>
                            @endif
                        </div>

                        <div class="flex items-center justify-between text-xs bg-slate-50 p-2.5 rounded-xl border border-slate-100">
                            <div>
                                <span class="font-bold text-blue-800">{{ $s->voucher_type }}</span>
                                <span class="text-slate-500 font-mono"> &times; {{ number_format($s->quantity_sold) }} pcs</span>
                            </div>
                            <div class="text-right">
                                <div class="font-extrabold text-emerald-600">Rp {{ number_format($s->net_amount, 0, ',', '.') }}</div>
                                <div class="text-[10px] text-slate-400">Omset: Rp {{ number_format($s->total_gross_amount, 0, ',', '.') }}</div>
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-1.5">
                            @if($s->status === 'pending')
                                <form action="{{ route('vouchers.mark-deposited', $s) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-2.5 py-1.5 rounded-xl bg-emerald-600 text-white font-bold text-[11px] flex items-center gap-1">
                                        <i data-lucide="check-check" class="w-3.5 h-3.5"></i>
                                        <span>Sudah Setor</span>
                                    </button>
                                </form>
                            @endif

                            <button type="button"
                                    @click="openEditSaleModal({{ \Illuminate\Support\Js::from($saleEditPayload) }})"
                                    class="px-2.5 py-1.5 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 font-bold text-[11px] flex items-center gap-1">
                                <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                <span>Edit</span>
                            </button>

                            <form action="{{ route('vouchers.destroy', $s) }}" method="POST" onsubmit="return confirm('Hapus catatan voucher ini? Stok penjual akan dikembalikan.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-2.5 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200/70 font-bold text-[11px] flex items-center gap-1">
                                    <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                    <span>Hapus</span>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- DESKTOP TABLE VIEW: Riwayat Penjualan -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 border-b border-slate-100 text-slate-400 font-bold uppercase tracking-wider">
                        <tr>
                            <th class="py-3 px-4">Tgl / Periode</th>
                            <th class="py-3 px-4">Desa / Lokasi</th>
                            <th class="py-3 px-4">Penjual (Mitra)</th>
                            <th class="py-3 px-4">Paket Voucher</th>
                            <th class="py-3 px-4 text-center">Qty Terjual</th>
                            <th class="py-3 px-4 text-right">Omset Kotor</th>
                            <th class="py-3 px-4 text-right">Fee Mitra</th>
                            <th class="py-3 px-4 text-right">Bersih Hokigo</th>
                            <th class="py-3 px-4 text-center">Status</th>
                            <th class="py-3 px-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($sales as $s)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <div class="font-bold text-slate-800">{{ $s->sale_date ? $s->sale_date->isoFormat('D MMM Y') : '-' }}</div>
                                    <div class="text-[10px] text-slate-400">{{ $s->period }}</div>
                                </td>

                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="font-semibold text-slate-800">{{ $s->village?->name ?? 'Luar Wilayah' }}</span>
                                </td>

                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <div class="font-bold text-slate-900">{{ $s->seller_name }}</div>
                                    @if($s->seller_phone)
                                        <a href="https://api.whatsapp.com/send?phone={{ $s->clean_phone }}" target="_blank"
                                           class="text-[11px] text-emerald-600 hover:text-emerald-700 flex items-center gap-1 font-medium mt-0.5">
                                            <i data-lucide="message-circle" class="w-3 h-3"></i>
                                            <span>{{ $s->seller_phone }}</span>
                                        </a>
                                    @endif
                                </td>

                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="px-2 py-0.5 rounded-lg bg-blue-50 text-blue-800 font-bold border border-blue-100">
                                        {{ $s->voucher_type }}
                                    </span>
                                    <div class="text-[10px] text-slate-400 mt-1">@ Rp {{ number_format($s->price_per_unit, 0, ',', '.') }}</div>
                                </td>

                                <td class="py-3.5 px-4 text-center font-bold text-slate-900 whitespace-nowrap">
                                    {{ number_format($s->quantity_sold, 0, ',', '.') }} pcs
                                </td>

                                <td class="py-3.5 px-4 text-right font-bold text-slate-800 whitespace-nowrap">
                                    Rp {{ number_format($s->total_gross_amount, 0, ',', '.') }}
                                </td>

                                <td class="py-3.5 px-4 text-right font-semibold text-rose-600 whitespace-nowrap">
                                    - Rp {{ number_format($s->total_seller_fee, 0, ',', '.') }}
                                </td>

                                <td class="py-3.5 px-4 text-right font-extrabold text-emerald-600 whitespace-nowrap">
                                    Rp {{ number_format($s->net_amount, 0, ',', '.') }}
                                </td>

                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    @if($s->status === 'deposited')
                                        <span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-extrabold flex items-center justify-center gap-1 mx-auto w-max">
                                            <i data-lucide="check" class="w-3 h-3"></i> Sudah Disetor
                                        </span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-full bg-amber-100 text-amber-800 text-[10px] font-extrabold flex items-center justify-center gap-1 mx-auto w-max">
                                            <i data-lucide="clock" class="w-3 h-3"></i> Belum Setor
                                        </span>
                                    @endif
                                </td>

                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    @php
                                        $saleEditPayload = [
                                            'id' => $s->id,
                                            'village_id' => $s->village_id ?? '',
                                            'voucher_seller_id' => $s->voucher_seller_id ?? '',
                                            'seller_name' => $s->seller_name,
                                            'seller_phone' => $s->seller_phone ?? '',
                                            'period' => $s->period,
                                            'voucher_type' => $s->voucher_type,
                                            'price_per_unit' => (float) $s->price_per_unit,
                                            'quantity_sold' => (int) $s->quantity_sold,
                                            'fee_per_unit' => (float) $s->fee_per_unit,
                                            'status' => $s->status,
                                            'sale_date' => $s->sale_date ? $s->sale_date->format('Y-m-d') : date('Y-m-d'),
                                            'notes' => $s->notes ?? '',
                                        ];
                                    @endphp
                                    <div class="flex items-center justify-center gap-1.5">
                                        @if($s->status === 'pending')
                                            <form action="{{ route('vouchers.mark-deposited', $s) }}" method="POST">
                                                @csrf
                                                <button type="submit" title="Tandai Sudah Disetor (Masuk ke Kas)"
                                                        class="p-1.5 rounded-lg bg-emerald-500 hover:bg-emerald-600 text-white transition shadow-xs">
                                                    <i data-lucide="check-check" class="w-3.5 h-3.5"></i>
                                                </button>
                                            </form>
                                        @endif

                                        <button type="button"
                                                @click="openEditSaleModal({{ \Illuminate\Support\Js::from($saleEditPayload) }})"
                                                title="Edit Catatan Penjualan"
                                                class="p-1.5 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200/70 transition">
                                            <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                        </button>

                                        <form action="{{ route('vouchers.destroy', $s) }}" method="POST" onsubmit="return confirm('Hapus catatan voucher ini? Stok penjual akan dikembalikan.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Hapus Data"
                                                    class="p-1.5 rounded-lg bg-slate-100 hover:bg-rose-100 text-slate-500 hover:text-rose-600 transition">
                                                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-slate-100">
                {{ $sales->links() }}
            </div>
        @endif

    </div>

    <!-- ==================== MODALS ==================== -->

    <!-- MODAL 1: DROP STOK SENTRAL DESA -->
    <div x-show="modalStockOpen" x-cloak
         class="fixed inset-0 z-[9999] overflow-y-auto bg-slate-950/80 backdrop-blur-md flex items-center justify-center p-3 sm:p-6">
        <div class="bg-white rounded-3xl max-w-lg w-full shadow-2xl border border-slate-100 my-auto max-h-[88dvh] flex flex-col overflow-hidden" @click.away="modalStockOpen = false">
            <div class="flex items-center justify-between p-5 border-b border-slate-100 shrink-0">
                <h3 class="font-extrabold text-base text-slate-900 flex items-center gap-2">
                    <i data-lucide="package-plus" class="w-5 h-5 text-amber-500"></i>
                    <span>Drop Stok Sentral ke Desa</span>
                </h3>
                <button type="button" @click="modalStockOpen = false" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-xl hover:bg-slate-100">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form action="{{ route('vouchers.stocks.store') }}" method="POST" class="overflow-y-auto p-5 sm:p-6 space-y-4 flex-1">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Desa Tujuan Sentral *</label>
                        <select name="village_id" x-model="stockForm.village_id" required 
                                class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-amber-500/30 focus:border-amber-500">
                            <option value="">-- Pilih Wilayah Desa --</option>
                            @foreach($voucherVillages as $v)
                                <option value="{{ $v->id }}">{{ $v->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Periode Bulan *</label>
                        <input type="month" name="period" value="{{ $currentPeriod }}" required 
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold focus:ring-2 focus:ring-amber-500/30 focus:border-amber-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tipe / Masa Aktif Voucher *</label>
                        <input type="text" name="voucher_type" x-model="stockForm.voucher_type" required 
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-amber-500/30 focus:border-amber-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Harga Jual per Pcs (Rp) *</label>
                        <input type="number" name="price_per_unit" x-model.number="stockForm.price_per_unit" required min="0" 
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold focus:ring-2 focus:ring-amber-500/30 focus:border-amber-500">
                    </div>
                </div>

                <!-- Pilihan Cepat Paket Voucher -->
                <div class="bg-amber-50/60 p-2.5 rounded-xl border border-amber-200/70">
                    <label class="block text-[11px] font-bold text-amber-900 mb-1.5">Pilihan Cepat Paket Voucher:</label>
                    <div class="flex items-center gap-1.5 flex-wrap">
                        <template x-for="p in presets" :key="p.type">
                            <button type="button" @click="applyStockPreset(p)"
                                    :class="stockForm.voucher_type === p.type ? 'bg-amber-600 text-white font-bold border-amber-600 shadow-xs' : 'bg-white hover:bg-amber-100 text-slate-700 border-amber-200'"
                                    class="px-2 py-1 rounded-lg border text-[11px] transition">
                                <span x-text="p.label"></span>
                            </button>
                        </template>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Jumlah Voucher yang Di-Drop (Pcs) *</label>
                    <input type="number" name="initial_stock" placeholder="Misal: 500" required min="1" 
                           class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-sm font-black text-slate-900 focus:ring-2 focus:ring-amber-500/30 focus:border-amber-500">
                    <p class="text-[11px] text-slate-400 mt-1">Stok ini akan masuk ke sentral utama desa dan siap dibagi ke penjual.</p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Catatan (Opsional)</label>
                    <input type="text" name="notes" placeholder="Contoh: Pasokan awal bulan batch 1" 
                           class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-amber-500/30 focus:border-amber-500">
                </div>

                <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                    <button type="button" @click="modalStockOpen = false" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-600 font-bold text-xs">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs shadow-sm">Simpan Drop Sentral</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 2: BAGI STOK KE PENJUAL -->
    <div x-show="modalAllocOpen" x-cloak
         class="fixed inset-0 z-[9999] overflow-y-auto bg-slate-950/80 backdrop-blur-md flex items-center justify-center p-3 sm:p-6">
        <div class="bg-white rounded-3xl max-w-lg w-full shadow-2xl border border-slate-100 my-auto max-h-[88dvh] flex flex-col overflow-hidden" @click.away="modalAllocOpen = false">
            <div class="flex items-center justify-between p-5 border-b border-slate-100 shrink-0">
                <h3 class="font-extrabold text-base text-slate-900 flex items-center gap-2">
                    <i data-lucide="share-2" class="w-5 h-5 text-indigo-600"></i>
                    <span>Bagi Stok Sentral ke Penjual</span>
                </h3>
                <button type="button" @click="modalAllocOpen = false" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-xl hover:bg-slate-100">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form action="{{ route('vouchers.allocations.store') }}" method="POST" class="overflow-y-auto p-5 sm:p-6 space-y-4 flex-1">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Desa *</label>
                        <select name="village_id" x-model="allocForm.village_id" required 
                                class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500">
                            <option value="">-- Pilih Desa --</option>
                            @foreach($voucherVillages as $v)
                                <option value="{{ $v->id }}">{{ $v->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Periode Bulan *</label>
                        <input type="month" name="period" value="{{ $currentPeriod }}" required 
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500">
                    </div>
                </div>

                <!-- Pilih Mitra Penjual -->
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label class="text-xs font-bold text-slate-700">Mitra / Penjual Penerima *</label>
                        <span class="text-[11px] text-indigo-600 font-semibold cursor-pointer hover:underline" @click="allocForm.new_seller = !allocForm.new_seller">
                            <span x-text="allocForm.new_seller ? 'Pilih Dari Daftar Penjual' : '+ Ketik Nama Penjual Baru'"></span>
                        </span>
                    </div>

                    <div x-show="!allocForm.new_seller">
                        <select name="voucher_seller_id" x-model="allocForm.seller_id" :required="!allocForm.new_seller"
                                class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500">
                            <option value="">-- Pilih Penjual di Desa Ini --</option>
                            @foreach($voucherVillages as $v)
                                <optgroup label="Desa {{ $v->name }}">
                                    @foreach($v->voucherSellers as $sel)
                                        <option value="{{ $sel->id }}">{{ $sel->name }} ({{ $v->name }})</option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                    </div>

                    <div x-show="allocForm.new_seller" x-cloak>
                        <input type="text" name="new_seller_name" x-model="allocForm.new_seller_name" placeholder="Ketik nama penjual baru (misal: Si A / Warung Siti)"
                               class="w-full px-3 py-2 rounded-xl border border-indigo-300 text-xs focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500">
                    </div>
                </div>

                <!-- Jenis Pembagian: Stok Awal / Lama vs Voucher Tambahan -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Kategori / Jenis Jatah *</label>
                    <div class="grid grid-cols-2 gap-2">
                        <label class="flex items-start gap-2 p-2.5 rounded-xl border cursor-pointer text-xs transition"
                               :class="allocForm.allocation_type === 'initial' ? 'border-indigo-600 bg-indigo-50/80 text-indigo-900 font-bold shadow-2xs' : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50'">
                            <input type="radio" name="allocation_type" value="initial" x-model="allocForm.allocation_type" class="mt-0.5 text-indigo-600 focus:ring-indigo-500">
                            <div>
                                <span class="block font-bold">Stok Awal / Lama</span>
                                <span class="block text-[10px] text-slate-400 font-normal">Sudah terlanjur diberikan / stok awal</span>
                            </div>
                        </label>
                        <label class="flex items-start gap-2 p-2.5 rounded-xl border cursor-pointer text-xs transition"
                               :class="allocForm.allocation_type === 'additional' ? 'border-blue-600 bg-blue-50/80 text-blue-900 font-bold shadow-2xs' : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50'">
                            <input type="radio" name="allocation_type" value="additional" x-model="allocForm.allocation_type" class="mt-0.5 text-blue-600 focus:ring-blue-500">
                            <div>
                                <span class="block font-bold">Voucher Tambahan</span>
                                <span class="block text-[10px] text-slate-400 font-normal">Drop tambahan berjalan</span>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tipe Voucher *</label>
                        <input type="text" name="voucher_type" x-model="allocForm.voucher_type" required 
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Harga Jual (Rp) *</label>
                        <input type="number" name="price_per_unit" x-model.number="allocForm.price_per_unit" required min="0" 
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500">
                    </div>
                </div>

                <!-- Pilihan Cepat Paket Voucher -->
                <div class="bg-indigo-50/60 p-2.5 rounded-xl border border-indigo-200/70">
                    <label class="block text-[11px] font-bold text-indigo-900 mb-1.5">Pilihan Cepat Paket Voucher:</label>
                    <div class="flex items-center gap-1.5 flex-wrap">
                        <template x-for="p in presets" :key="p.type">
                            <button type="button" @click="applyAllocPreset(p)"
                                    :class="allocForm.voucher_type === p.type ? 'bg-indigo-600 text-white font-bold border-indigo-600 shadow-xs' : 'bg-white hover:bg-indigo-100 text-slate-700 border-indigo-200'"
                                    class="px-2 py-1 rounded-lg border text-[11px] transition">
                                <span x-text="p.label"></span>
                            </button>
                        </template>
                    </div>
                </div>

                <!-- Qty yang Diberikan -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Jumlah Voucher Diberikan (Pcs) *</label>
                    <input type="number" name="quantity_given" placeholder="Misal: 150" required min="1" 
                           class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-sm font-black text-indigo-700 focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500">
                    <p class="text-[11px] text-slate-400 mt-1">Stok ini akan dicatat dipegang oleh penjual tersebut dan berkurang saat ia menyetor penjualan.</p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Distribusi</label>
                    <input type="date" name="allocation_date" value="{{ date('Y-m-d') }}" 
                           class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500">
                </div>

                <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                    <button type="button" @click="modalAllocOpen = false" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-600 font-bold text-xs">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs shadow-sm">Bagi ke Penjual</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 3: TAMBAH MITRA PENJUAL BARU -->
    <div x-show="modalSellerOpen" x-cloak
         class="fixed inset-0 z-[9999] overflow-y-auto bg-slate-950/80 backdrop-blur-md flex items-center justify-center p-3 sm:p-6">
        <div class="bg-white rounded-3xl max-w-md w-full shadow-2xl border border-slate-100 my-auto max-h-[88dvh] flex flex-col overflow-hidden" @click.away="modalSellerOpen = false">
            <div class="flex items-center justify-between p-5 border-b border-slate-100 shrink-0">
                <h3 class="font-extrabold text-base text-slate-900 flex items-center gap-2">
                    <i data-lucide="user-plus" class="w-5 h-5 text-indigo-600"></i>
                    <span>Tambah Mitra Penjual Desa</span>
                </h3>
                <button type="button" @click="modalSellerOpen = false" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-xl hover:bg-slate-100">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form action="{{ route('vouchers.sellers.store') }}" method="POST" class="overflow-y-auto p-5 sm:p-6 space-y-4 flex-1">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Desa Wilayah *</label>
                    <select name="village_id" x-model="sellerForm.village_id" required 
                            class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500">
                        <option value="">-- Pilih Wilayah Desa --</option>
                        @foreach($voucherVillages as $v)
                            <option value="{{ $v->id }}">{{ $v->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Penjual / Mitra / Warung *</label>
                    <input type="text" name="name" placeholder="Contoh: Si A / Warung Bu Siti / Konter Agus" required 
                           class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nomor WhatsApp (Opsional)</label>
                    <input type="text" name="phone" placeholder="0812xxxxxxxx" 
                           class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-mono focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Alamat / Lokasi Warung (Opsional)</label>
                    <input type="text" name="address" placeholder="Contoh: Depan Gapura Dusun 2" 
                           class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Default Fee Penjual per Lembar (Rp)</label>
                    <input type="number" name="default_fee_per_unit" value="1000" min="0" 
                           class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500">
                </div>

                <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                    <button type="button" @click="modalSellerOpen = false" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-600 font-bold text-xs">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs shadow-sm">Simpan Mitra</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 4: CATAT LAPORAN PENJUALAN VOUCHER (POTONG STOK) -->
    <div x-show="modalSaleOpen" x-cloak 
         class="fixed inset-0 z-[9999] overflow-y-auto bg-slate-950/90 backdrop-blur-md flex items-center justify-center p-3 sm:p-6"
         style="padding-top: max(16px, calc(env(safe-area-inset-top, 0px) + 12px)); padding-bottom: max(16px, calc(env(safe-area-inset-bottom, 0px) + 12px));">
        
        <div class="bg-white rounded-3xl max-w-lg w-full shadow-2xl border border-slate-100 relative my-auto flex flex-col max-h-[88dvh] sm:max-h-[85vh] overflow-hidden"
             @click.away="modalSaleOpen = false" x-data="saleCalculator()">
            
            <!-- Sticky Modal Header -->
            <div class="flex items-center justify-between p-5 sm:p-6 pb-4 border-b border-slate-100 shrink-0 bg-white">
                <div>
                    <h3 class="font-extrabold text-base text-slate-900 flex items-center gap-2">
                        <i data-lucide="ticket" class="w-5 h-5 text-emerald-600"></i>
                        <span>Catat Rekap Penjualan Voucher</span>
                    </h3>
                    <p class="text-xs text-slate-400 mt-0.5">Stok voucher di tangan penjual akan otomatis terpotong saat disimpan</p>
                </div>
                <button type="button" @click="modalSaleOpen = false" class="text-slate-400 hover:text-slate-600 p-2 rounded-xl hover:bg-slate-100 transition">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <!-- Scrollable Modal Body Form -->
            <form id="voucherSaleForm" action="{{ route('vouchers.store') }}" method="POST" class="overflow-y-auto p-5 sm:p-6 space-y-4 flex-1">
                @csrf

                <!-- Pilih Desa & Periode -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Desa / Titik Lokasi *</label>
                        <select name="village_id" x-model="saleForm.village_id" required 
                                class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500">
                            <option value="">-- Pilih Wilayah Desa --</option>
                            @foreach($villages as $v)
                                <option value="{{ $v->id }}">{{ $v->name }} ({{ $v->system_type === 'voucher' ? 'Voucher' : ($v->system_type === 'hybrid' ? 'Hybrid' : 'PPPoE') }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Periode Bulan *</label>
                        <input type="month" name="period" value="{{ $currentPeriod }}" required
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500">
                    </div>
                </div>

                <!-- Penjual & No WA -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Penjual / Mitra Warung *</label>
                        <input type="text" name="seller_name" x-model="saleForm.seller_name" placeholder="Contoh: Si A / Wiranto" required
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500">
                        <input type="hidden" name="voucher_seller_id" :value="saleForm.seller_id">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">No. WhatsApp Penjual (Opsional)</label>
                        <input type="text" name="seller_phone" placeholder="0812xxxxxxxx"
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-mono focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500">
                    </div>
                </div>

                <!-- Tipe Voucher & Harga Jual Satuan -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tipe / Masa Aktif Voucher *</label>
                        <input type="text" name="voucher_type" x-model="saleForm.voucher_type" placeholder="Contoh: 3 jam / 24 jam" required
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Harga Jual per Pcs (Rp) *</label>
                        <input type="number" name="price_per_unit" x-model.number="price" required min="0" placeholder="5000"
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500">
                    </div>
                </div>

                <!-- Pilihan Cepat Paket Voucher -->
                <div class="bg-emerald-50/60 p-2.5 rounded-xl border border-emerald-200/70">
                    <label class="block text-[11px] font-bold text-emerald-900 mb-1.5">Pilihan Cepat Paket Voucher:</label>
                    <div class="flex items-center gap-1.5 flex-wrap">
                        <template x-for="p in presets" :key="p.type">
                            <button type="button" @click="applySalePreset(p)"
                                    :class="saleForm.voucher_type === p.type ? 'bg-emerald-600 text-white font-bold border-emerald-600 shadow-xs' : 'bg-white hover:bg-emerald-100 text-slate-700 border-emerald-200'"
                                    class="px-2 py-1 rounded-lg border text-[11px] transition">
                                <span x-text="p.label"></span>
                            </button>
                        </template>
                    </div>
                </div>

                <!-- Qty Terjual & Fee Penjual -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Jumlah Terjual (Pcs) *</label>
                        <input type="number" name="quantity_sold" x-model.number="qty" required min="1" placeholder="100"
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-black text-slate-900 focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Fee Penjual per Pcs (Rp) *</label>
                        <input type="number" name="fee_per_unit" x-model.number="feePerUnit" required min="0" placeholder="1000"
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500">
                    </div>
                </div>

                <!-- Real-time Automatic Calculation Box -->
                <div class="p-4 rounded-2xl bg-gradient-to-br from-emerald-50 to-teal-50 border border-emerald-100 space-y-2">
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-slate-500 font-medium">Total Omset Kotor:</span>
                        <strong class="text-slate-800 font-mono text-sm" x-text="formatRupiah(grossAmount)">Rp 0</strong>
                    </div>
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-slate-500 font-medium">Total Fee Mitra Warung:</span>
                        <strong class="text-rose-600 font-mono text-sm" x-text="'- ' + formatRupiah(totalFee)">- Rp 0</strong>
                    </div>
                    <div class="pt-2 border-t border-emerald-200/60 flex items-center justify-between text-xs">
                        <span class="font-extrabold text-emerald-950">Pendapatan Bersih Hokigo:</span>
                        <strong class="text-emerald-700 font-mono text-base font-black" x-text="formatRupiah(netAmount)">Rp 0</strong>
                    </div>
                </div>

                <!-- Status Setoran & Tanggal -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Status Setoran Uang *</label>
                        <select name="status" required
                                class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500">
                            <option value="deposited">✅ Sudah Disetor (Masuk Kas)</option>
                            <option value="pending">⏳ Belum Disetor (Tertunda)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Rekap</label>
                        <input type="date" name="sale_date" value="{{ date('Y-m-d') }}"
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500">
                    </div>
                </div>

                <!-- Catatan -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Catatan Tambahan (Opsional)</label>
                    <input type="text" name="notes" placeholder="Contoh: Setoran uang tunai / no seri 001-100"
                           class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500">
                </div>

            </form>

            <!-- Sticky Modal Footer -->
            <div class="p-4 sm:px-6 border-t border-slate-100 bg-slate-50/90 shrink-0 flex items-center justify-end gap-2">
                <button type="button" @click="modalSaleOpen = false" class="px-4 py-2.5 rounded-xl bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold text-xs transition">
                    Batal
                </button>
                <button type="button" @click="document.getElementById('voucherSaleForm').requestSubmit()" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-md shadow-emerald-600/30 transition flex items-center gap-1.5">
                    <i data-lucide="check" class="w-4 h-4"></i>
                    <span>Simpan Penjualan & Potong Stok</span>
                </button>
            </div>

        </div>

    </div>

    <!-- MODAL 5: EDIT DROP STOK SENTRAL -->
    <div x-show="modalEditStockOpen" x-cloak
         class="fixed inset-0 z-[9999] overflow-y-auto bg-slate-950/85 backdrop-blur-md flex items-center justify-center p-3 sm:p-6">
        <div class="bg-white rounded-3xl max-w-lg w-full shadow-2xl border border-slate-100 my-auto max-h-[88dvh] flex flex-col overflow-hidden" @click.away="modalEditStockOpen = false">
            <div class="flex items-center justify-between p-5 border-b border-slate-100 shrink-0">
                <h3 class="font-extrabold text-base text-slate-900 flex items-center gap-2">
                    <i data-lucide="pencil" class="w-5 h-5 text-amber-500"></i>
                    <span>Edit Drop Stok Sentral</span>
                </h3>
                <button type="button" @click="modalEditStockOpen = false" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-xl hover:bg-slate-100">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form :action="'{{ url('vouchers/stocks') }}/' + editStockForm.id" method="POST" class="overflow-y-auto p-5 sm:p-6 space-y-4 flex-1">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Desa *</label>
                        <select name="village_id" x-model="editStockForm.village_id" required
                                class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                            @foreach($voucherVillages as $v)
                                <option value="{{ $v->id }}">{{ $v->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Periode Bulan *</label>
                        <input type="month" name="period" x-model="editStockForm.period" required
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tipe Voucher *</label>
                        <input type="text" name="voucher_type" x-model="editStockForm.voucher_type" required
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Harga Jual per Pcs (Rp) *</label>
                        <input type="number" name="price_per_unit" x-model.number="editStockForm.price_per_unit" required min="0"
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Jumlah Drop Sentral (Pcs) *</label>
                    <input type="number" name="initial_stock" x-model.number="editStockForm.initial_stock" required :min="Math.max(1, editStockForm.allocated_stock)"
                           class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-sm font-black text-slate-900">
                    <p class="text-[11px] text-slate-500 mt-1" x-show="editStockForm.allocated_stock > 0">
                        Sudah terbagi ke penjual: <strong class="text-indigo-600" x-text="editStockForm.allocated_stock + ' pcs'"></strong>
                    </p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Catatan (Opsional)</label>
                    <input type="text" name="notes" x-model="editStockForm.notes"
                           class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                </div>

                <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                    <button type="button" @click="modalEditStockOpen = false" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-600 font-bold text-xs">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs shadow-sm">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 6: EDIT MITRA PENJUAL, JUMLAH TERJUAL & ALOKASI STOK -->
    <div x-show="modalEditSellerOpen" x-cloak
         class="fixed inset-0 z-[9999] overflow-y-auto bg-slate-950/85 backdrop-blur-md flex items-center justify-center p-3 sm:p-6">
        <div class="bg-white rounded-3xl max-w-xl w-full shadow-2xl border border-slate-100 my-auto max-h-[88dvh] flex flex-col overflow-hidden" @click.away="modalEditSellerOpen = false">
            <div class="flex items-center justify-between p-5 border-b border-slate-100 shrink-0">
                <div>
                    <h3 class="font-extrabold text-base text-slate-900 flex items-center gap-2">
                        <i data-lucide="pencil" class="w-5 h-5 text-amber-600"></i>
                        <span>Edit Data: <span class="text-brand-blue" x-text="editSellerForm.name"></span></span>
                    </h3>
                    <p class="text-[11px] text-slate-400 mt-0.5">Ubah jumlah voucher terjual, profil mitra, atau stok yang diberikan</p>
                </div>
                <button type="button" @click="modalEditSellerOpen = false" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-xl hover:bg-slate-100">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <!-- Tabs inside Edit Seller Modal -->
            <div class="px-4 pt-3 pb-2 bg-slate-50 border-b border-slate-100 flex items-center gap-1.5 shrink-0 overflow-x-auto">
                <button type="button" @click="editSellerTab = 'sales'"
                        :class="editSellerTab === 'sales' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200'"
                        class="px-3 py-1.5 rounded-xl text-xs font-bold transition shrink-0 flex items-center gap-1.5">
                    <span>🎟️ Voucher Terjual</span>
                    <span class="px-1.5 py-0.2 rounded-full text-[10px]" :class="editSellerTab === 'sales' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-700'" x-text="editSellerSalesList.length"></span>
                </button>
                <button type="button" @click="editSellerTab = 'profile'"
                        :class="editSellerTab === 'profile' ? 'bg-amber-600 text-white shadow-xs' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200'"
                        class="px-3 py-1.5 rounded-xl text-xs font-bold transition shrink-0">
                    👤 Profil Mitra
                </button>
                <button type="button" @click="editSellerTab = 'allocs'"
                        :class="editSellerTab === 'allocs' ? 'bg-indigo-600 text-white shadow-xs' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200'"
                        class="px-3 py-1.5 rounded-xl text-xs font-bold transition shrink-0 flex items-center gap-1.5">
                    <span>📦 Stok Diberikan</span>
                    <span class="px-1.5 py-0.2 rounded-full text-[10px]" :class="editSellerTab === 'allocs' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-700'" x-text="editSellerAllocList.length"></span>
                </button>
            </div>

            <div class="overflow-y-auto p-4 sm:p-5 space-y-4 flex-1">
                
                <!-- TAB 1: EDIT JUMLAH VOUCHER TERJUAL -->
                <div x-show="editSellerTab === 'sales'" class="space-y-3">
                    <template x-if="editSellerSalesList.length === 0">
                        <div class="p-6 text-center bg-slate-50 rounded-2xl border border-dashed border-slate-200 space-y-2">
                            <p class="text-xs font-bold text-slate-600">Belum ada catatan voucher terjual untuk mitra ini pada periode ini.</p>
                            <button type="button"
                                    @click="modalEditSellerOpen = false; openSaleModal(editSellerForm.village_id, editSellerForm.id, editSellerForm.name, editSellerForm.default_fee_per_unit)"
                                    class="px-4 py-2 rounded-xl bg-emerald-600 text-white text-xs font-bold shadow-xs">
                                + Catat Penjualan Baru
                            </button>
                        </div>
                    </template>

                    <template x-for="sl in editSellerSalesList" :key="sl.id">
                        <div class="p-4 rounded-2xl bg-emerald-50/40 border border-emerald-200/80 space-y-3">
                            <form :action="'{{ url('vouchers') }}/' + sl.id" method="POST" class="space-y-3">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="village_id" :value="sl.village_id">
                                <input type="hidden" name="voucher_seller_id" :value="sl.voucher_seller_id">
                                <input type="hidden" name="seller_name" :value="sl.seller_name">
                                <input type="hidden" name="seller_phone" :value="sl.seller_phone">
                                <input type="hidden" name="period" :value="sl.period">

                                <div class="flex items-center justify-between gap-2 pb-1 border-b border-emerald-200/50">
                                    <span class="text-xs font-extrabold text-slate-900" x-text="sl.voucher_type"></span>
                                    <span class="text-[11px] font-mono text-slate-500" x-text="sl.sale_date"></span>
                                </div>

                                <div class="grid grid-cols-3 gap-2">
                                    <div>
                                        <label class="block text-[10px] font-bold text-slate-600 uppercase mb-1">Jml Terjual *</label>
                                        <input type="number" name="quantity_sold" x-model.number="sl.quantity_sold" min="1" required
                                               class="w-full px-2.5 py-2 rounded-xl border border-emerald-300 bg-white text-sm font-black text-emerald-700 focus:ring-2 focus:ring-emerald-500/30">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold text-slate-600 uppercase mb-1">Harga/Pcs</label>
                                        <input type="number" name="price_per_unit" x-model.number="sl.price_per_unit" min="0" required
                                               class="w-full px-2.5 py-2 rounded-xl border border-slate-200 bg-white text-xs font-bold">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold text-slate-600 uppercase mb-1">Fee/Pcs</label>
                                        <input type="number" name="fee_per_unit" x-model.number="sl.fee_per_unit" min="0" required
                                               class="w-full px-2.5 py-2 rounded-xl border border-slate-200 bg-white text-xs font-bold">
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-2">
                                    <div>
                                        <label class="block text-[10px] font-bold text-slate-600 uppercase mb-1">Tipe Voucher</label>
                                        <input type="text" name="voucher_type" x-model="sl.voucher_type" required
                                               class="w-full px-2.5 py-1.5 rounded-xl border border-slate-200 bg-white text-xs">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold text-slate-600 uppercase mb-1">Status Setoran</label>
                                        <select name="status" x-model="sl.status" class="w-full px-2.5 py-1.5 rounded-xl border border-slate-200 bg-white text-xs font-bold">
                                            <option value="deposited">✅ Sudah Disetor</option>
                                            <option value="pending">⏳ Belum Disetor</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-2">
                                    <div>
                                        <label class="block text-[10px] font-bold text-slate-600 uppercase mb-1">Tanggal</label>
                                        <input type="date" name="sale_date" x-model="sl.sale_date" class="w-full px-2.5 py-1.5 rounded-xl border border-slate-200 bg-white text-xs">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold text-slate-600 uppercase mb-1">Catatan</label>
                                        <input type="text" name="notes" x-model="sl.notes" placeholder="Opsional" class="w-full px-2.5 py-1.5 rounded-xl border border-slate-200 bg-white text-xs">
                                    </div>
                                </div>

                                <div class="flex items-center justify-between pt-2 border-t border-emerald-200/60">
                                    <div class="text-xs">
                                        <span class="text-slate-500">Bersih:</span>
                                        <strong class="text-emerald-700 font-black"
                                                x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(Math.max(0, ((sl.price_per_unit || 0) - (sl.fee_per_unit || 0)) * (sl.quantity_sold || 0)))"></strong>
                                    </div>
                                    <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-xs transition">
                                        Simpan
                                    </button>
                                </div>
                            </form>

                            <form :action="'{{ url('vouchers') }}/' + sl.id" method="POST" onsubmit="return confirm('Hapus catatan penjualan voucher ini?')" class="pt-1 border-t border-emerald-200/50 flex justify-end">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-[11px] font-bold text-rose-600 hover:text-rose-700 flex items-center gap-1">
                                    <i data-lucide="trash-2" class="w-3 h-3"></i>
                                    <span>Hapus Catatan Ini</span>
                                </button>
                            </form>
                        </div>
                    </template>
                </div>

                <!-- TAB 2: EDIT PROFIL MITRA -->
                <form x-show="editSellerTab === 'profile'" :action="'{{ url('vouchers/sellers') }}/' + editSellerForm.id" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Desa Wilayah *</label>
                        <select name="village_id" x-model="editSellerForm.village_id" required
                                class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                            @foreach($voucherVillages as $v)
                                <option value="{{ $v->id }}">{{ $v->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Penjual / Mitra / Warung *</label>
                        <input type="text" name="name" x-model="editSellerForm.name" required
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nomor WhatsApp (Opsional)</label>
                        <input type="text" name="phone" x-model="editSellerForm.phone" placeholder="0812xxxxxxxx"
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-mono">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Alamat / Lokasi Warung (Opsional)</label>
                        <input type="text" name="address" x-model="editSellerForm.address"
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Default Fee Penjual per Lembar (Rp)</label>
                        <input type="number" name="default_fee_per_unit" x-model.number="editSellerForm.default_fee_per_unit" min="0"
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold">
                    </div>

                    <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                        <button type="button" @click="modalEditSellerOpen = false" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-600 font-bold text-xs">Batal</button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs shadow-sm">Simpan Profil Mitra</button>
                    </div>
                </form>

                <!-- TAB 3: EDIT ALOKASI STOK DIBERIKAN -->
                <div x-show="editSellerTab === 'allocs'" class="space-y-3">
                    <template x-if="editSellerAllocList.length === 0">
                        <div class="p-6 text-center bg-slate-50 rounded-2xl border border-dashed border-slate-200 space-y-2">
                            <p class="text-xs font-bold text-slate-600">Belum ada pembagian stok diberikan untuk mitra ini pada periode ini.</p>
                            <button type="button"
                                    @click="modalEditSellerOpen = false; openAllocModal(editSellerForm.village_id, editSellerForm.id, editSellerForm.name)"
                                    class="px-4 py-2 rounded-xl bg-indigo-600 text-white text-xs font-bold shadow-xs">
                                + Bagi Stok ke Penjual
                            </button>
                        </div>
                    </template>

                    <template x-for="alloc in editSellerAllocList" :key="alloc.id">
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-3">
                            <form :action="'{{ url('vouchers/allocations') }}/' + alloc.id" method="POST" class="space-y-3">
                                @csrf
                                @method('PUT')
                                <div class="grid grid-cols-2 gap-2.5">
                                    <div>
                                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Jenis Jatah</label>
                                        <select name="allocation_type" x-model="alloc.allocation_type" class="w-full px-2.5 py-1.5 rounded-xl border border-slate-200 bg-white text-xs font-bold">
                                            <option value="initial">Stok Awal / Lama</option>
                                            <option value="additional">Voucher Tambahan</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Tipe Voucher</label>
                                        <input type="text" name="voucher_type" x-model="alloc.voucher_type" required class="w-full px-2.5 py-1.5 rounded-xl border border-slate-200 bg-white text-xs font-bold">
                                    </div>
                                </div>

                                <div class="grid grid-cols-3 gap-2">
                                    <div>
                                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Harga (Rp)</label>
                                        <input type="number" name="price_per_unit" x-model.number="alloc.price_per_unit" min="0" required class="w-full px-2.5 py-1.5 rounded-xl border border-slate-200 bg-white text-xs font-bold">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Diberikan</label>
                                        <input type="number" name="quantity_given" x-model.number="alloc.quantity_given" min="1" required class="w-full px-2.5 py-1.5 rounded-xl border border-slate-200 bg-white text-xs font-black text-indigo-700">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Terjual</label>
                                        <input type="number" name="quantity_sold" x-model.number="alloc.quantity_sold" min="0" required class="w-full px-2.5 py-1.5 rounded-xl border border-slate-200 bg-white text-xs font-black text-emerald-700">
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                    <div>
                                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Tanggal</label>
                                        <input type="date" name="allocation_date" x-model="alloc.allocation_date" class="w-full px-2.5 py-1.5 rounded-xl border border-slate-200 bg-white text-xs">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Catatan</label>
                                        <input type="text" name="notes" x-model="alloc.notes" placeholder="Opsional" class="w-full px-2.5 py-1.5 rounded-xl border border-slate-200 bg-white text-xs">
                                    </div>
                                </div>

                                <div class="flex items-center justify-between pt-1">
                                    <span class="text-[11px] font-bold text-amber-700">
                                        Sisa: <span x-text="Math.max(0, (alloc.quantity_given || 0) - (alloc.quantity_sold || 0))"></span> pcs
                                    </span>
                                    <button type="submit" class="px-3 py-1.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold shadow-xs transition">
                                        Simpan
                                    </button>
                                </div>
                            </form>

                            <template x-if="alloc.quantity_sold == 0">
                                <form :action="'{{ url('vouchers/allocations') }}/' + alloc.id" method="POST" onsubmit="return confirm('Batalkan & kembalikan alokasi stok ini ke sentral?')" class="pt-1 border-t border-slate-200/70 flex justify-end">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-[11px] font-bold text-rose-600 hover:text-rose-700 flex items-center gap-1">
                                        <i data-lucide="trash-2" class="w-3 h-3"></i>
                                        <span>Hapus & Kembalikan ke Sentral</span>
                                    </button>
                                </form>
                            </template>
                        </div>
                    </template>
                </div>

            </div>
        </div>
    </div>

    <!-- MODAL 7: KELOLA & EDIT ALOKASI STOK PENJUAL -->
    <div x-show="modalManageAllocOpen" x-cloak
         class="fixed inset-0 z-[9999] overflow-y-auto bg-slate-950/85 backdrop-blur-md flex items-center justify-center p-3 sm:p-6">
        <div class="bg-white rounded-3xl max-w-xl w-full shadow-2xl border border-slate-100 my-auto max-h-[88dvh] flex flex-col overflow-hidden" @click.away="modalManageAllocOpen = false">
            <div class="flex items-center justify-between p-5 border-b border-slate-100 shrink-0">
                <div>
                    <h3 class="font-extrabold text-base text-slate-900 flex items-center gap-2">
                        <i data-lucide="sliders-horizontal" class="w-5 h-5 text-indigo-600"></i>
                        <span>Edit Alokasi Stok: <span class="text-indigo-700" x-text="manageAllocSellerName"></span></span>
                    </h3>
                    <p class="text-[11px] text-slate-400 mt-0.5">Ubah jumlah diberikan, terjual, tipe voucher, atau hapus pembagian stok</p>
                </div>
                <button type="button" @click="modalManageAllocOpen = false" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-xl hover:bg-slate-100">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <div class="overflow-y-auto p-4 sm:p-5 space-y-4 flex-1">
                <template x-for="alloc in manageAllocList" :key="alloc.id">
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-3">
                        <form :action="'{{ url('vouchers/allocations') }}/' + alloc.id" method="POST" class="space-y-3">
                            @csrf
                            @method('PUT')
                            <div class="grid grid-cols-2 gap-2.5">
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Jenis Jatah</label>
                                    <select name="allocation_type" x-model="alloc.allocation_type" class="w-full px-2.5 py-1.5 rounded-xl border border-slate-200 bg-white text-xs font-bold">
                                        <option value="initial">Stok Awal / Lama</option>
                                        <option value="additional">Voucher Tambahan</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Tipe Voucher</label>
                                    <input type="text" name="voucher_type" x-model="alloc.voucher_type" required class="w-full px-2.5 py-1.5 rounded-xl border border-slate-200 bg-white text-xs font-bold">
                                </div>
                            </div>

                            <div class="grid grid-cols-3 gap-2">
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Harga (Rp)</label>
                                    <input type="number" name="price_per_unit" x-model.number="alloc.price_per_unit" min="0" required class="w-full px-2.5 py-1.5 rounded-xl border border-slate-200 bg-white text-xs font-bold">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Diberikan</label>
                                    <input type="number" name="quantity_given" x-model.number="alloc.quantity_given" min="1" required class="w-full px-2.5 py-1.5 rounded-xl border border-slate-200 bg-white text-xs font-black text-indigo-700">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Terjual</label>
                                    <input type="number" name="quantity_sold" x-model.number="alloc.quantity_sold" min="0" required class="w-full px-2.5 py-1.5 rounded-xl border border-slate-200 bg-white text-xs font-black text-emerald-700">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Tanggal</label>
                                    <input type="date" name="allocation_date" x-model="alloc.allocation_date" class="w-full px-2.5 py-1.5 rounded-xl border border-slate-200 bg-white text-xs">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Catatan</label>
                                    <input type="text" name="notes" x-model="alloc.notes" placeholder="Opsional" class="w-full px-2.5 py-1.5 rounded-xl border border-slate-200 bg-white text-xs">
                                </div>
                            </div>

                            <div class="flex items-center justify-between pt-1">
                                <span class="text-[11px] font-bold text-amber-700">
                                    Sisa: <span x-text="Math.max(0, (alloc.quantity_given || 0) - (alloc.quantity_sold || 0))"></span> pcs
                                </span>
                                <div class="flex items-center gap-1.5">
                                    <button type="submit" class="px-3 py-1.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold shadow-xs transition">
                                        Simpan
                                    </button>
                                </div>
                            </div>
                        </form>

                        <template x-if="alloc.quantity_sold == 0">
                            <form :action="'{{ url('vouchers/allocations') }}/' + alloc.id" method="POST" onsubmit="return confirm('Batalkan & kembalikan alokasi stok ini ke sentral?')" class="pt-1 border-t border-slate-200/70 flex justify-end">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-[11px] font-bold text-rose-600 hover:text-rose-700 flex items-center gap-1">
                                    <i data-lucide="trash-2" class="w-3 h-3"></i>
                                    <span>Hapus & Kembalikan ke Sentral</span>
                                </button>
                            </form>
                        </template>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <!-- MODAL 8: EDIT LAPORAN PENJUALAN VOUCHER -->
    <div x-show="modalEditSaleOpen" x-cloak
         class="fixed inset-0 z-[9999] overflow-y-auto bg-slate-950/90 backdrop-blur-md flex items-center justify-center p-3 sm:p-6"
         style="padding-top: max(16px, calc(env(safe-area-inset-top, 0px) + 12px)); padding-bottom: max(16px, calc(env(safe-area-inset-bottom, 0px) + 12px));">
        <div class="bg-white rounded-3xl max-w-lg w-full shadow-2xl border border-slate-100 relative my-auto flex flex-col max-h-[88dvh] sm:max-h-[85vh] overflow-hidden" @click.away="modalEditSaleOpen = false">
            <div class="flex items-center justify-between p-5 border-b border-slate-100 shrink-0 bg-white">
                <div>
                    <h3 class="font-extrabold text-base text-slate-900 flex items-center gap-2">
                        <i data-lucide="pencil" class="w-5 h-5 text-amber-600"></i>
                        <span>Edit Catatan Penjualan Voucher</span>
                    </h3>
                    <p class="text-xs text-slate-400 mt-0.5">Perubahan jumlah atau setoran akan otomatis disesuaikan dengan stok & buku kas</p>
                </div>
                <button type="button" @click="modalEditSaleOpen = false" class="text-slate-400 hover:text-slate-600 p-2 rounded-xl hover:bg-slate-100 transition">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form id="voucherEditSaleForm" :action="'{{ url('vouchers') }}/' + editSaleForm.id" method="POST" class="overflow-y-auto p-5 sm:p-6 space-y-4 flex-1">
                @csrf
                @method('PUT')
                <input type="hidden" name="voucher_seller_id" :value="editSaleForm.voucher_seller_id">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Desa / Titik Lokasi</label>
                        <select name="village_id" x-model="editSaleForm.village_id" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                            <option value="">-- Pilih Wilayah Desa --</option>
                            @foreach($villages as $v)
                                <option value="{{ $v->id }}">{{ $v->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Periode Bulan *</label>
                        <input type="month" name="period" x-model="editSaleForm.period" required class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Penjual / Mitra *</label>
                        <input type="text" name="seller_name" x-model="editSaleForm.seller_name" required class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">No. WhatsApp Penjual</label>
                        <input type="text" name="seller_phone" x-model="editSaleForm.seller_phone" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-mono">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tipe Voucher *</label>
                        <input type="text" name="voucher_type" x-model="editSaleForm.voucher_type" required class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Harga Jual per Pcs (Rp) *</label>
                        <input type="number" name="price_per_unit" x-model.number="editSaleForm.price_per_unit" required min="0" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Jumlah Terjual (Pcs) *</label>
                        <input type="number" name="quantity_sold" x-model.number="editSaleForm.quantity_sold" required min="1" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-black text-slate-900">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Fee Penjual per Pcs (Rp) *</label>
                        <input type="number" name="fee_per_unit" x-model.number="editSaleForm.fee_per_unit" required min="0" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold">
                    </div>
                </div>

                <div class="p-3.5 rounded-2xl bg-amber-50/70 border border-amber-200/70 space-y-1.5 text-xs">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-600">Total Omset Kotor:</span>
                        <strong class="font-mono text-slate-900" x-text="'Rp ' + new Intl.NumberFormat('id-ID').format((editSaleForm.price_per_unit || 0) * (editSaleForm.quantity_sold || 0))"></strong>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-600">Total Fee Mitra:</span>
                        <strong class="font-mono text-rose-600" x-text="'- Rp ' + new Intl.NumberFormat('id-ID').format((editSaleForm.fee_per_unit || 0) * (editSaleForm.quantity_sold || 0))"></strong>
                    </div>
                    <div class="pt-1.5 border-t border-amber-200/70 flex items-center justify-between">
                        <span class="font-extrabold text-amber-950">Pendapatan Bersih Hokigo:</span>
                        <strong class="font-mono text-sm font-black text-emerald-700" x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(Math.max(0, ((editSaleForm.price_per_unit || 0) - (editSaleForm.fee_per_unit || 0)) * (editSaleForm.quantity_sold || 0)))"></strong>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Status Setoran *</label>
                        <select name="status" x-model="editSaleForm.status" required class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold">
                            <option value="deposited">✅ Sudah Disetor (Masuk Kas)</option>
                            <option value="pending">⏳ Belum Disetor (Tertunda)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Rekap</label>
                        <input type="date" name="sale_date" x-model="editSaleForm.sale_date" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Catatan (Opsional)</label>
                    <input type="text" name="notes" x-model="editSaleForm.notes" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                </div>
            </form>

            <div class="p-4 sm:px-6 border-t border-slate-100 bg-slate-50/90 shrink-0 flex items-center justify-end gap-2">
                <button type="button" @click="modalEditSaleOpen = false" class="px-4 py-2.5 rounded-xl bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold text-xs transition">Batal</button>
                <button type="button" @click="document.getElementById('voucherEditSaleForm').requestSubmit()" class="px-5 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs shadow-md transition flex items-center gap-1.5">
                    <i data-lucide="check" class="w-4 h-4"></i>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </div>
    </div>

</div>

@push('scripts')
<script>
function vouchersPage() {
    return {
        modalSaleOpen: false,
        modalStockOpen: false,
        modalAllocOpen: false,
        modalSellerOpen: false,
        modalEditStockOpen: false,
        modalEditSellerOpen: false,
        modalManageAllocOpen: false,
        modalEditSaleOpen: false,

        presets: [
            { type: '3 jam', price: 5000, label: '3 Jam (Rp 5rb)' },
            { type: '12 jam', price: 10000, label: '12 Jam (Rp 10rb)' },
            { type: '24 jam', price: 15000, label: '24 Jam (Rp 15rb)' },
            { type: '1 minggu', price: 50000, label: '1 Minggu (Rp 50rb)' },
            { type: '1 bulan', price: 200000, label: '1 Bulan (Rp 200rb)' },
            { type: 'Akun 2 Hp', price: 300000, label: 'Akun 2 Hp (Rp 300rb)' },
        ],

        stockForm: {
            village_id: '',
            voucher_type: '3 jam',
            price_per_unit: 5000,
        },

        allocForm: {
            village_id: '',
            seller_id: '',
            seller_name: '',
            voucher_type: '3 jam',
            allocation_type: 'initial',
            price_per_unit: 5000,
            new_seller: false,
            new_seller_name: '',
        },

        sellerForm: {
            village_id: '',
        },

        saleForm: {
            village_id: '',
            seller_id: '',
            seller_name: '',
            voucher_type: '3 jam',
        },

        editStockForm: {
            id: '',
            village_id: '',
            period: '',
            voucher_type: '',
            price_per_unit: 5000,
            initial_stock: 0,
            allocated_stock: 0,
            notes: '',
        },

        editSellerTab: 'sales',
        editSellerForm: {
            id: '',
            village_id: '',
            name: '',
            phone: '',
            address: '',
            default_fee_per_unit: 1000,
        },
        editSellerSalesList: [],
        editSellerAllocList: [],

        manageAllocSellerName: '',
        manageAllocList: [],

        editSaleForm: {
            id: '',
            village_id: '',
            voucher_seller_id: '',
            seller_name: '',
            seller_phone: '',
            period: '',
            voucher_type: '',
            price_per_unit: 5000,
            quantity_sold: 1,
            fee_per_unit: 1000,
            status: 'deposited',
            sale_date: '',
            notes: '',
        },

        applyStockPreset(p) {
            this.stockForm.voucher_type = p.type;
            this.stockForm.price_per_unit = p.price;
        },

        applyAllocPreset(p) {
            this.allocForm.voucher_type = p.type;
            this.allocForm.price_per_unit = p.price;
        },

        openStockModal(villageId = '') {
            this.stockForm.village_id = villageId || '';
            this.stockForm.voucher_type = '3 jam';
            this.stockForm.price_per_unit = 5000;
            this.modalStockOpen = true;
        },

        openAllocModal(villageId = '', sellerId = '', sellerName = '', defaultType = 'initial') {
            this.allocForm.village_id = villageId || '';
            this.allocForm.seller_id = sellerId || '';
            this.allocForm.seller_name = sellerName || '';
            this.allocForm.voucher_type = '3 jam';
            this.allocForm.allocation_type = defaultType || 'initial';
            this.allocForm.price_per_unit = 5000;
            this.allocForm.new_seller = false;
            this.modalAllocOpen = true;
        },

        openSellerModal(villageId = '') {
            this.sellerForm.village_id = villageId || '';
            this.modalSellerOpen = true;
        },

        openSaleModal(villageId = '', sellerId = '', sellerName = '', feePerUnit = 1000) {
            this.saleForm.village_id = villageId || '';
            this.saleForm.seller_id = sellerId || '';
            this.saleForm.seller_name = sellerName || '';
            this.saleForm.voucher_type = '3 jam';
            this.modalSaleOpen = true;
        },

        openEditStockModal(stk) {
            this.editStockForm = { ...stk };
            this.modalEditStockOpen = true;
            if (window.lucide) setTimeout(() => window.lucide.createIcons(), 50);
        },

        openEditSellerModal(seller, sales = [], allocs = []) {
            this.editSellerForm = { ...seller };
            this.editSellerSalesList = (sales || []).map(sl => ({ ...sl }));
            this.editSellerAllocList = (allocs || []).map(a => ({ ...a }));
            this.editSellerTab = this.editSellerSalesList.length > 0 ? 'sales' : 'profile';
            this.modalEditSellerOpen = true;
            if (window.lucide) setTimeout(() => window.lucide.createIcons(), 50);
        },

        openManageAllocModal(sellerName, allocs) {
            this.manageAllocSellerName = sellerName;
            this.manageAllocList = (allocs || []).map(a => ({ ...a }));
            this.modalManageAllocOpen = true;
            if (window.lucide) setTimeout(() => window.lucide.createIcons(), 50);
        },

        openEditSaleModal(sale) {
            this.editSaleForm = { ...sale };
            this.modalEditSaleOpen = true;
            if (window.lucide) setTimeout(() => window.lucide.createIcons(), 50);
        }
    };
}

function saleCalculator() {
    return {
        price: 5000,
        qty: 100,
        feePerUnit: 1000,

        applySalePreset(p) {
            this.price = p.price;
            this.saleForm.voucher_type = p.type;
        },

        get grossAmount() {
            return (this.price || 0) * (this.qty || 0);
        },

        get totalFee() {
            return (this.feePerUnit || 0) * (this.qty || 0);
        },

        get netAmount() {
            return Math.max(0, this.grossAmount - this.totalFee);
        },

        formatRupiah(num) {
            return 'Rp ' + new Intl.NumberFormat('id-ID').format(num || 0);
        }
    };
}
</script>
@endpush
@endsection
