@extends('layouts.app')

@section('title', 'Dashboard')
@section('header_title', 'Dashboard Bisnis & Operasional')

@section('content')
<div class="space-y-6 sm:space-y-8">

    @if($overdueCount > 0)
    <!-- Notifikasi Jatuh Tempo Aktif (Mobile & Desktop) -->
    <a href="{{ route('invoices.reminders') }}"
       class="flex items-center justify-between gap-3 p-3.5 sm:p-4 rounded-2xl bg-gradient-to-r from-rose-50 via-amber-50 to-rose-50 border border-rose-200/90 shadow-xs hover:shadow-md transition group">
        <div class="flex items-center gap-3 min-w-0">
            <div class="w-10 h-10 rounded-xl bg-rose-500 text-white flex items-center justify-center shrink-0 shadow-sm shadow-rose-500/30 animate-pulse">
                <i data-lucide="bell-ring" class="w-5 h-5"></i>
            </div>
            <div class="min-w-0">
                <div class="text-xs sm:text-sm font-extrabold text-rose-900 flex items-center gap-1.5 flex-wrap">
                    <span>Ada {{ $overdueCount }} Tagihan Jatuh Tempo!</span>
                    @if($dueTodayCount > 0)
                        <span class="px-2 py-0.5 rounded-full bg-amber-200 text-amber-900 text-[10px] font-bold">{{ $dueTodayCount }} Hari Ini</span>
                    @endif
                    @if($lateOverdueCount > 0)
                        <span class="px-2 py-0.5 rounded-full bg-rose-200 text-rose-900 text-[10px] font-bold">{{ $lateOverdueCount }} Terlambat</span>
                    @endif
                </div>
                <p class="text-[11px] text-rose-700 font-medium truncate">
                    Klik di sini untuk melihat daftar pelanggan & kirim pengingat WhatsApp.
                </p>
            </div>
        </div>
        <span class="px-3 py-1.5 rounded-xl bg-rose-600 group-hover:bg-rose-700 text-white text-[11px] font-bold shrink-0 transition flex items-center gap-1 shadow-xs">
            <span class="hidden sm:inline">Buka Tagihan</span>
            <i data-lucide="chevron-right" class="w-4 h-4"></i>
        </span>
    </a>
    @endif

    <!-- ======================================================== -->
    <!-- 1. MOBILE ONLY DASHBOARD (ALA BRIMO / FINTECH MOBILE APP) -->
    <!-- ======================================================== -->
    <div class="block lg:hidden space-y-4 -mt-1">
        
        <!-- 1.1. BRImo Header: Profile & Notification -->
        <div class="flex items-center justify-between px-1">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-11 h-11 rounded-2xl bg-gradient-to-tr from-brand-blue to-indigo-600 text-white flex items-center justify-center font-extrabold text-base shadow-md shadow-blue-500/20 overflow-hidden border-2 border-white shrink-0">
                    @if(auth()->user()->avatar)
                        <img src="{{ auth()->user()->avatar }}" alt="{{ auth()->user()->name }}" class="w-full h-full object-cover">
                    @else
                        {{ substr(auth()->user()->name, 0, 1) }}
                    @endif
                </div>
                <div class="min-w-0">
                    <div class="text-[11px] text-slate-500 font-medium">Selamat Datang 👋</div>
                    <div class="text-base font-extrabold text-slate-900 tracking-tight leading-tight flex items-center gap-1.5 truncate">
                        <span class="truncate">{{ auth()->user()->name }}</span>
                        <span class="text-[9px] font-bold uppercase px-1.5 py-0.5 rounded-full bg-blue-50 text-brand-blue border border-blue-200 shrink-0">
                            {{ auth()->user()->role }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Quick WhatsApp Reminder Badge -->
            <a href="{{ route('invoices.reminders') }}" class="relative p-2.5 rounded-2xl bg-white border border-slate-200 text-slate-700 shadow-xs active:scale-95 transition shrink-0" title="Jatuh Tempo">
                <i data-lucide="bell" class="w-5 h-5 text-slate-600"></i>
                @if($overdueCount > 0)
                    <span class="absolute -top-1 -right-1 px-1.5 py-0.5 rounded-full bg-rose-500 text-white text-[9px] font-black animate-pulse">
                        {{ $overdueCount }}
                    </span>
                @endif
            </a>
        </div>

        <!-- 1.2. BRImo Wallet / Rekening Card (ATM / Fintech style) -->
        <div class="relative bg-gradient-to-br from-blue-700 via-indigo-800 to-slate-950 rounded-3xl p-5 text-white shadow-xl shadow-blue-900/25 overflow-hidden">
            <!-- Decorative Card Background Circles -->
            <div class="absolute -right-8 -bottom-8 w-44 h-44 bg-white/10 rounded-full blur-xl pointer-events-none"></div>
            <div class="absolute -left-6 -top-6 w-32 h-32 bg-blue-400/20 rounded-full blur-lg pointer-events-none"></div>

            <div class="relative z-10 space-y-3">
                <div class="flex items-center justify-between text-xs text-blue-200">
                    <span class="flex items-center gap-1.5 font-bold tracking-wide uppercase text-[10px]">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                        Hokigo Saldo &bull; {{ $periodDate->translatedFormat('F Y') }}
                    </span>
                    <span class="px-2 py-0.5 rounded-full bg-white/15 backdrop-blur-md text-[10px] font-semibold text-white truncate max-w-[120px]">
                        {{ $selectedVillage ? $selectedVillage->name : 'Semua Desa' }}
                    </span>
                </div>

                <div>
                    <div class="text-[11px] text-blue-200 font-medium">Total Omzet Bulan Ini</div>
                    <div class="text-2xl sm:text-3xl font-black tracking-tight text-white mt-0.5">
                        Rp {{ number_format($omzetBulanIni, 0, ',', '.') }}
                    </div>
                </div>

                <!-- Sub-stats Inside Card (Laba Bersih & Belum Bayar) -->
                <div class="grid grid-cols-2 gap-2 pt-3 border-t border-white/15 text-xs">
                    <div class="bg-white/10 backdrop-blur-md rounded-xl p-2.5 border border-white/10">
                        <div class="text-[10px] text-blue-200 font-medium">Laba Bersih</div>
                        <div class="font-extrabold text-sm text-emerald-300 truncate">
                            Rp {{ number_format($labaBersihBulanIni, 0, ',', '.') }}
                        </div>
                    </div>
                    <div class="bg-white/10 backdrop-blur-md rounded-xl p-2.5 border border-white/10">
                        <div class="text-[10px] text-blue-200 font-medium">Piutang / Belum Bayar</div>
                        <div class="font-extrabold text-sm text-amber-300 truncate">
                            Rp {{ number_format($tagihanBelumBayarNominal, 0, ',', '.') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 1.3. Signature BRImo 8-Icon Grid (Menu Utama Cepat Mobile) -->
        <div class="bg-white rounded-3xl p-4 sm:p-5 border border-slate-200/80 shadow-xs space-y-3">
            <div class="flex items-center justify-between px-1">
                <span class="text-xs font-extrabold text-slate-800 uppercase tracking-wider">Menu Layanan Cepat</span>
                <span class="text-[10px] text-slate-400 font-semibold">Sekali klik</span>
            </div>

            <div class="grid grid-cols-4 gap-y-4 gap-x-2 text-center">
                <!-- 1. Pelanggan -->
                <a href="{{ route('customers.index') }}" class="group flex flex-col items-center gap-1.5 active:scale-95 transition">
                    <div class="w-13 h-13 rounded-2xl bg-blue-50 text-brand-blue flex items-center justify-center border border-blue-100 shadow-xs group-hover:bg-blue-600 group-hover:text-white transition">
                        <i data-lucide="users" class="w-6 h-6"></i>
                    </div>
                    <span class="text-[11px] font-bold text-slate-700 leading-tight truncate w-full">Pelanggan</span>
                </a>

                <!-- 2. Pasang Baru -->
                <a href="{{ route('customers.create') }}" class="group flex flex-col items-center gap-1.5 active:scale-95 transition">
                    <div class="w-13 h-13 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center border border-emerald-100 shadow-xs group-hover:bg-emerald-600 group-hover:text-white transition">
                        <i data-lucide="user-plus" class="w-6 h-6"></i>
                    </div>
                    <span class="text-[11px] font-bold text-slate-700 leading-tight truncate w-full">Pasang Baru</span>
                </a>

                <!-- 3. Tagihan WiFi -->
                <a href="{{ route('invoices.index') }}" class="group flex flex-col items-center gap-1.5 active:scale-95 transition">
                    <div class="w-13 h-13 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center border border-amber-100 shadow-xs group-hover:bg-amber-600 group-hover:text-white transition">
                        <i data-lucide="receipt" class="w-6 h-6"></i>
                    </div>
                    <span class="text-[11px] font-bold text-slate-700 leading-tight truncate w-full">Tagihan</span>
                </a>

                <!-- 4. Peta FO & ODP -->
                <a href="{{ route('maps.index') }}" class="group flex flex-col items-center gap-1.5 active:scale-95 transition">
                    <div class="w-13 h-13 rounded-2xl bg-cyan-50 text-cyan-600 flex items-center justify-center border border-cyan-100 shadow-xs group-hover:bg-cyan-600 group-hover:text-white transition">
                        <i data-lucide="map-pinned" class="w-6 h-6"></i>
                    </div>
                    <span class="text-[11px] font-bold text-slate-700 leading-tight truncate w-full">Peta FO</span>
                </a>

                <!-- 5. WA Jatuh Tempo -->
                <a href="{{ route('invoices.reminders') }}" class="group flex flex-col items-center gap-1.5 active:scale-95 transition relative">
                    <div class="w-13 h-13 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center border border-rose-100 shadow-xs group-hover:bg-rose-600 group-hover:text-white transition relative">
                        <i data-lucide="message-circle" class="w-6 h-6"></i>
                        @if($overdueCount > 0)
                            <span class="absolute -top-1 -right-1 px-1.5 py-0.2 rounded-full bg-rose-500 text-white text-[9px] font-black">
                                {{ $overdueCount }}
                            </span>
                        @endif
                    </div>
                    <span class="text-[11px] font-bold text-slate-700 leading-tight truncate w-full">WA Tagihan</span>
                </a>

                <!-- 6. Akun PPPoE -->
                <a href="{{ route('pppoe.index') }}" class="group flex flex-col items-center gap-1.5 active:scale-95 transition">
                    <div class="w-13 h-13 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center border border-indigo-100 shadow-xs group-hover:bg-indigo-600 group-hover:text-white transition">
                        <i data-lucide="key-round" class="w-6 h-6"></i>
                    </div>
                    <span class="text-[11px] font-bold text-slate-700 leading-tight truncate w-full">Akun PPPoE</span>
                </a>

                <!-- 7. Voucher Hotspot -->
                <a href="{{ route('vouchers.index') }}" class="group flex flex-col items-center gap-1.5 active:scale-95 transition">
                    <div class="w-13 h-13 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center border border-purple-100 shadow-xs group-hover:bg-purple-600 group-hover:text-white transition">
                        <i data-lucide="ticket" class="w-6 h-6"></i>
                    </div>
                    <span class="text-[11px] font-bold text-slate-700 leading-tight truncate w-full">Voucher</span>
                </a>

                <!-- 8. Keuangan & Omzet -->
                <a href="{{ route('finance.index') }}" class="group flex flex-col items-center gap-1.5 active:scale-95 transition">
                    <div class="w-13 h-13 rounded-2xl bg-teal-50 text-teal-600 flex items-center justify-center border border-teal-100 shadow-xs group-hover:bg-teal-600 group-hover:text-white transition">
                        <i data-lucide="wallet" class="w-6 h-6"></i>
                    </div>
                    <span class="text-[11px] font-bold text-slate-700 leading-tight truncate w-full">Keuangan</span>
                </a>
            </div>
        </div>

        <!-- 1.4. Filter Ringkas Mobile (Bulan & Wilayah) -->
        <div class="bg-white rounded-2xl p-3 border border-slate-200/80 shadow-xs">
            <form method="GET" action="{{ route('dashboard') }}" class="flex items-center gap-2">
                <div class="flex-1 min-w-0">
                    <input type="month" name="period" value="{{ $currentPeriod }}" onchange="this.form.submit()" 
                           class="w-full bg-slate-50 border border-slate-200 rounded-xl px-2.5 py-2 text-xs font-bold text-slate-800">
                </div>
                <div class="flex-1 min-w-0">
                    <select name="village_id" onchange="this.form.submit()" 
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-2.5 py-2 text-xs font-bold text-slate-800 truncate">
                        <option value="">Semua Desa</option>
                        @foreach($villages as $v)
                            <option value="{{ $v->id }}" {{ $villageId == $v->id ? 'selected' : '' }}>
                                {{ $v->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @if(request()->filled('period') || request()->filled('village_id'))
                    <a href="{{ route('dashboard') }}" class="p-2 rounded-xl bg-rose-50 text-rose-600 border border-rose-200 shrink-0" title="Reset">
                        <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                    </a>
                @endif
            </form>
        </div>

    </div>

    <!-- ======================================================== -->
    <!-- 2. DESKTOP VIEW BANNER & FILTER (TETAP SESUAI ASLINYA)  -->
    <!-- ======================================================== -->
    <div class="hidden lg:block bg-gradient-to-r from-brand-dark via-slate-900 to-brand-blue rounded-3xl p-6 sm:p-8 text-white shadow-xl relative overflow-hidden">
        <div class="absolute -right-10 -bottom-10 w-64 h-64 bg-white/5 rounded-full blur-2xl pointer-events-none"></div>
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 text-blue-200 text-xs font-semibold uppercase tracking-wider backdrop-blur-md mb-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span> 
                    Periode: {{ $periodDate->translatedFormat('F Y') }}
                    @if($selectedVillage)
                        &bull; 📍 Wilayah {{ $selectedVillage->name }}
                    @else
                        &bull; 🌐 Semua Wilayah Desa
                    @endif
                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Hokigo WiFi Control Center</h2>
                <p class="text-slate-300 text-sm mt-1 max-w-xl">
                    Pantau omzet harian, konfirmasi pembayaran pelanggan, kirim reminder jatuh tempo via WhatsApp, dan kelola jaringan desa secara real-time.
                </p>
            </div>
            
            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('customers.create') }}" class="px-4 py-2.5 rounded-xl bg-brand-blue hover:bg-blue-600 font-bold text-xs flex items-center gap-2 shadow-lg shadow-blue-500/25 transition">
                    <i data-lucide="user-plus" class="w-4 h-4"></i>
                    <span>Tambah Pelanggan</span>
                </a>
                <a href="{{ route('invoices.reminders') }}" class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 font-bold text-xs flex items-center gap-2 shadow-lg shadow-emerald-600/25 transition">
                    <i data-lucide="message-circle" class="w-4 h-4"></i>
                    <span>WA Jatuh Tempo ({{ $overdueCount }})</span>
                </a>
                <a href="{{ route('finance.index') }}" class="px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 font-bold text-xs flex items-center gap-2 backdrop-blur-sm transition">
                    <i data-lucide="plus-circle" class="w-4 h-4"></i>
                    <span>Catat Keuangan</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Filter Bar: Periode Bulan & Wilayah/Desa (DESKTOP VIEW) -->
    <div class="hidden lg:flex bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/80 shadow-xs flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-center gap-2.5">
            <div class="w-9 h-9 rounded-xl bg-blue-50 text-brand-blue flex items-center justify-center shrink-0">
                <i data-lucide="filter" class="w-4 h-4"></i>
            </div>
            <div>
                <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider">Filter Data Dashboard</h3>
                <p class="text-[11px] text-slate-500">Sesuaikan periode bulan atau pantau performa khusus per desa</p>
            </div>
        </div>

        <form method="GET" action="{{ route('dashboard') }}" class="flex flex-wrap items-center gap-2.5">
            <!-- 1. Filter Periode Bulan -->
            <div class="flex items-center gap-1.5 bg-slate-50 border border-slate-200 hover:border-slate-300 rounded-xl px-3 py-1.5 transition">
                <i data-lucide="calendar" class="w-4 h-4 text-slate-400"></i>
                <label for="period" class="text-[11px] font-bold text-slate-500">Bulan:</label>
                <input type="month" id="period" name="period" value="{{ $currentPeriod }}" onchange="this.form.submit()" 
                       class="bg-transparent text-xs font-bold text-slate-800 focus:outline-none cursor-pointer">
            </div>

            <!-- 2. Filter Wilayah / Desa -->
            <div class="flex items-center gap-1.5 bg-slate-50 border border-slate-200 hover:border-slate-300 rounded-xl px-3 py-1.5 transition">
                <i data-lucide="map-pin" class="w-4 h-4 text-slate-400"></i>
                <label for="village_id" class="text-[11px] font-bold text-slate-500">Wilayah:</label>
                <select id="village_id" name="village_id" onchange="this.form.submit()" 
                        class="bg-transparent text-xs font-bold text-slate-800 focus:outline-none cursor-pointer pr-2">
                    <option value="">Semua Wilayah / Desa</option>
                    @foreach($villages as $v)
                        <option value="{{ $v->id }}" {{ $villageId == $v->id ? 'selected' : '' }}>
                            {{ $v->name }} ({{ $v->customers_count }} Pelanggan)
                        </option>
                    @endforeach
                </select>
            </div>

            @if(request()->filled('period') || request()->filled('village_id'))
                <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-100 border border-rose-200 text-xs font-bold transition" title="Kembali ke Bulan Sekarang & Semua Desa">
                    <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                    <span>Reset</span>
                </a>
            @endif
        </form>
    </div>

    <!-- 2. Financial & Core Metrics Cards (Requirements 3, 4, 5) -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-5">
        
        <!-- Omzet Bulan Ini -->
        <div class="bg-white rounded-2xl p-4 sm:p-6 border border-slate-200/80 shadow-xs hover:shadow-md transition flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-2 sm:mb-3">
                    <span class="text-[11px] sm:text-xs font-bold text-slate-500 uppercase tracking-wider flex items-center gap-1.5 truncate">
                        <span>Total Omzet</span>
                        @if($selectedVillage)
                            <span class="text-[9px] sm:text-[10px] text-blue-700 font-bold bg-blue-50 px-1.5 py-0.5 rounded border border-blue-100 normal-case truncate">{{ $selectedVillage->name }}</span>
                        @endif
                    </span>
                    <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl bg-blue-50 text-brand-blue flex items-center justify-center shrink-0">
                        <i data-lucide="trending-up" class="w-4 h-4 sm:w-5 sm:h-5"></i>
                    </div>
                </div>
                <div class="text-lg sm:text-2xl font-extrabold text-slate-900 tracking-tight truncate">
                    Rp {{ number_format($omzetBulanIni, 0, ',', '.') }}
                </div>
                <div class="flex items-center gap-1.5 mt-1 sm:mt-2 text-[10px] sm:text-xs">
                    @if($growthOmzet >= 0)
                        <span class="text-emerald-600 font-bold flex items-center">
                            <i data-lucide="arrow-up-right" class="w-3.5 h-3.5 inline"></i> +{{ $growthOmzet }}%
                        </span>
                    @else
                        <span class="text-rose-600 font-bold flex items-center">
                            <i data-lucide="arrow-down-right" class="w-3.5 h-3.5 inline"></i> {{ $growthOmzet }}%
                        </span>
                    @endif
                    <span class="text-slate-400">vs bln lalu</span>
                </div>
            </div>

            <!-- Pemisah Khusus: Langganan vs Voucher -->
            <div class="mt-3 sm:mt-4 pt-2.5 sm:pt-3 border-t border-slate-100 space-y-1 text-[11px] sm:text-xs">
                <div class="flex items-center justify-between text-slate-600">
                    <span class="flex items-center gap-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span> Pelanggan:
                    </span>
                    <span class="font-bold text-slate-800 truncate">Rp {{ number_format($omzetLanggananBulanIni, 0, ',', '.') }}</span>
                </div>
                <div class="flex items-center justify-between text-slate-600">
                    <span class="flex items-center gap-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Voucher:
                    </span>
                    <span class="font-bold text-amber-700 truncate">Rp {{ number_format($omzetVoucherBulanIni, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <!-- Pengeluaran Bulan Ini -->
        <div class="bg-white rounded-2xl p-4 sm:p-6 border border-slate-200/80 shadow-xs hover:shadow-md transition flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-2 sm:mb-3">
                    <span class="text-[11px] sm:text-xs font-bold text-slate-500 uppercase tracking-wider truncate">Pengeluaran</span>
                    <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                        <i data-lucide="receipt" class="w-4 h-4 sm:w-5 sm:h-5"></i>
                    </div>
                </div>
                <div class="text-lg sm:text-2xl font-extrabold text-slate-900 tracking-tight truncate">
                    Rp {{ number_format($pengeluaranBulanIni, 0, ',', '.') }}
                </div>
                <p class="text-[10px] sm:text-xs text-slate-400 mt-1 sm:mt-2 truncate">Biaya bandwidth & ODP</p>
            </div>
        </div>

        <!-- Laba Bersih Bulan Ini -->
        <div class="bg-white rounded-2xl p-4 sm:p-6 border border-slate-200/80 shadow-xs hover:shadow-md transition flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-2 sm:mb-3">
                    <span class="text-[11px] sm:text-xs font-bold text-slate-500 uppercase tracking-wider truncate">Laba Bersih</span>
                    <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl {{ $labaBersihBulanIni >= 0 ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600' }} flex items-center justify-center shrink-0">
                        <i data-lucide="wallet" class="w-4 h-4 sm:w-5 sm:h-5"></i>
                    </div>
                </div>
                <div class="text-lg sm:text-2xl font-extrabold {{ $labaBersihBulanIni >= 0 ? 'text-emerald-600' : 'text-rose-600' }} tracking-tight truncate">
                    Rp {{ number_format($labaBersihBulanIni, 0, ',', '.') }}
                </div>
                <div class="flex items-center gap-1.5 mt-1 sm:mt-2 text-[10px] sm:text-xs">
                    <span class="px-1.5 py-0.5 rounded font-bold {{ $labaBersihBulanIni >= 0 ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                        {{ $labaBersihBulanIni >= 0 ? 'Surplus' : 'Defisit' }}
                    </span>
                    <span class="text-slate-400 hidden sm:inline">(Omzet - Biaya)</span>
                </div>
            </div>
        </div>

        <!-- Pelanggan Aktif -->
        <div class="bg-white rounded-2xl p-4 sm:p-6 border border-slate-200/80 shadow-xs hover:shadow-md transition flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-2 sm:mb-3">
                    <span class="text-[11px] sm:text-xs font-bold text-slate-500 uppercase tracking-wider truncate">Total Pelanggan</span>
                    <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                        <i data-lucide="users" class="w-4 h-4 sm:w-5 sm:h-5"></i>
                    </div>
                </div>
                <div class="text-lg sm:text-2xl font-extrabold text-slate-900 tracking-tight truncate">
                    {{ $activeCustomers }} <span class="text-xs sm:text-sm font-normal text-slate-500">/ {{ $totalCustomers }}</span>
                </div>
                <div class="flex items-center gap-1 sm:gap-2 mt-1 sm:mt-2 text-[10px] sm:text-xs font-medium truncate">
                    <span class="text-emerald-600 font-bold">{{ $activeCustomers }} Aktif</span> &bull; 
                    <span class="text-amber-600">{{ $isolatedCustomers }} Isolir</span>
                </div>
            </div>
        </div>

    </div>

    <!-- 3. Status Tagihan Langganan Bulanan Periode Ini -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-3 sm:gap-5">
        
        <!-- Total Tagihan Terbit -->
        <div class="bg-slate-900 text-white rounded-2xl p-5 flex items-center justify-between shadow-xs">
            <div>
                <span class="text-xs text-slate-400 uppercase font-bold tracking-wider">Tagihan Langganan Terbit</span>
                <div class="text-xl font-bold text-white mt-1">Rp {{ number_format($totalTagihanNominal, 0, ',', '.') }}</div>
                <div class="text-xs text-slate-400 mt-0.5">{{ $tagihanLunasCount + $tagihanBelumBayarCount }} Lembar Tagihan Pelanggan</div>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-white/10 flex items-center justify-center text-blue-400">
                <i data-lucide="layers" class="w-6 h-6"></i>
            </div>
        </div>

        <!-- Sudah Lunas -->
        <div class="bg-emerald-50 border border-emerald-200/80 rounded-2xl p-5 flex items-center justify-between shadow-xs">
            <div>
                <span class="text-xs text-emerald-700 uppercase font-bold tracking-wider flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Tagihan Sudah Lunas
                </span>
                <div class="text-xl font-bold text-emerald-900 mt-1">Rp {{ number_format($tagihanLunasNominal, 0, ',', '.') }}</div>
                <div class="text-xs text-emerald-700 font-semibold mt-0.5">{{ $tagihanLunasCount }} Pelanggan Sudah Bayar</div>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-500/20 text-emerald-600 flex items-center justify-center">
                <i data-lucide="check-circle-2" class="w-6 h-6"></i>
            </div>
        </div>

        <!-- Belum Bayar / Menunggak -->
        <div class="bg-amber-50 border border-amber-200/80 rounded-2xl p-5 flex items-center justify-between shadow-xs">
            <div>
                <span class="text-xs text-amber-800 uppercase font-bold tracking-wider flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-amber-500"></span> Belum Bayar (Piutang)
                </span>
                <div class="text-xl font-bold text-amber-950 mt-1">Rp {{ number_format($tagihanBelumBayarNominal, 0, ',', '.') }}</div>
                <div class="text-xs text-amber-800 font-semibold mt-0.5">{{ $tagihanBelumBayarCount }} Pelanggan Menunggu Bayar</div>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-amber-500/20 text-amber-700 flex items-center justify-center">
                <i data-lucide="clock" class="w-6 h-6"></i>
            </div>
        </div>

    </div>

    <!-- 3.1. Grand Total Finansial Khusus Voucher Hotspot -->
    <div class="bg-white rounded-3xl p-5 sm:p-6 border border-slate-200/80 shadow-xs relative overflow-hidden">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-100">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center border border-amber-100 shrink-0">
                    <i data-lucide="ticket" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 class="font-extrabold text-sm sm:text-base text-slate-900 flex items-center gap-2">
                        <span>Finansial Khusus Voucher Hotspot</span>
                        <span class="text-[10px] uppercase font-bold tracking-wider px-2 py-0.5 rounded-full bg-amber-100 text-amber-800">
                            {{ $periodDate->translatedFormat('F Y') }}
                            @if($selectedVillage)
                                &bull; {{ $selectedVillage->name }}
                            @endif
                        </span>
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">Grand total omzet kotor, pengeluaran bagi hasil reseller & laba bersih voucher</p>
                </div>
            </div>
            <a href="{{ route('vouchers.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-xs font-bold text-white transition self-start sm:self-auto shadow-xs">
                <i data-lucide="list" class="w-3.5 h-3.5 text-amber-400"></i>
                <span>Buka Rekap Penjualan Voucher</span>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-4">
            <!-- 1. Grand Total Omzet Kotor Voucher -->
            <div class="p-4 rounded-2xl bg-amber-50/60 border border-amber-200/70 space-y-1">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-amber-800 flex items-center gap-1.5">
                        <i data-lucide="coins" class="w-4 h-4 text-amber-600"></i>
                        <span>Grand Total Omzet Kotor</span>
                    </span>
                    <span class="text-[10px] font-semibold text-amber-700 bg-amber-100 px-2 py-0.5 rounded-full">Bruto</span>
                </div>
                <div class="text-2xl font-black text-amber-900 tracking-tight">
                    Rp {{ number_format($voucherOmzetKotor, 0, ',', '.') }}
                </div>
                <div class="pt-2 border-t border-amber-200/50 flex items-center justify-between text-[11px] text-amber-800 font-medium">
                    <span>Terjual: <strong>{{ number_format($voucherTotalSold, 0, ',', '.') }} lembar</strong></span>
                    <span class="text-slate-500">All-Time: Rp {{ number_format($voucherAllTimeGross, 0, ',', '.') }}</span>
                </div>
            </div>

            <!-- 2. Pengeluaran / Bagi Hasil Mitra Warung -->
            <div class="p-4 rounded-2xl bg-rose-50/60 border border-rose-200/70 space-y-1">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-rose-800 flex items-center gap-1.5">
                        <i data-lucide="handshake" class="w-4 h-4 text-rose-600"></i>
                        <span>Pengeluaran (Fee Reseller)</span>
                    </span>
                    <span class="text-[10px] font-semibold text-rose-700 bg-rose-100 px-2 py-0.5 rounded-full">Bagi Hasil</span>
                </div>
                <div class="text-2xl font-black text-rose-900 tracking-tight">
                    Rp {{ number_format($voucherPengeluaranFee, 0, ',', '.') }}
                </div>
                <div class="pt-2 border-t border-rose-200/50 flex items-center justify-between text-[11px] text-rose-800 font-medium">
                    <span>Komisi Mitra Warung</span>
                    <span class="text-slate-500">All-Time: Rp {{ number_format($voucherAllTimeFee, 0, ',', '.') }}</span>
                </div>
            </div>

            <!-- 3. Laba Bersih Voucher Hokigo -->
            <div class="p-4 rounded-2xl bg-emerald-50/70 border border-emerald-200/70 space-y-1">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-emerald-800 flex items-center gap-1.5">
                        <i data-lucide="trending-up" class="w-4 h-4 text-emerald-600"></i>
                        <span>Laba Bersih Voucher</span>
                    </span>
                    <span class="text-[10px] font-semibold text-emerald-700 bg-emerald-100 px-2 py-0.5 rounded-full">Kas Masuk</span>
                </div>
                <div class="text-2xl font-black text-emerald-900 tracking-tight">
                    Rp {{ number_format($voucherLabaBersih, 0, ',', '.') }}
                </div>
                <div class="pt-2 border-t border-emerald-200/50 flex items-center justify-between text-[11px] font-medium">
                    <span class="text-emerald-800">
                        Disetor: <strong>Rp {{ number_format($voucherDeposited, 0, ',', '.') }}</strong>
                        @if($voucherPending > 0)
                            &bull; <span class="text-amber-700 font-bold">Pending: Rp {{ number_format($voucherPending, 0, ',', '.') }}</span>
                        @endif
                    </span>
                    <span class="text-slate-500">All-Time: Rp {{ number_format($voucherAllTimeNet, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- 4. Interactive Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Chart 1: Trend Keuangan 6 Bulan Terakhir -->
        <div class="lg:col-span-2 bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
                <div>
                    <h3 class="font-bold text-slate-900 text-base flex items-center gap-2">
                        <i data-lucide="bar-chart-3" class="w-5 h-5 text-brand-blue"></i>
                        <span>Tren Omzet & Pengeluaran 6 Bulan Terakhir</span>
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">Perbandingan pendapatan, pengeluaran & laba bersih</p>
                </div>
                <span class="text-xs font-semibold px-3 py-1 rounded-full bg-slate-100 text-slate-600">
                    IDR (Rupiah)
                </span>
            </div>
            <div class="h-72 w-full">
                <canvas id="financeTrendChart"></canvas>
            </div>
        </div>

        <!-- Chart 2: Status Pembayaran Donut & Pelanggan per Desa -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-bold text-slate-900 text-base flex items-center gap-2">
                        <i data-lucide="pie-chart" class="w-5 h-5 text-brand-blue"></i>
                        <span>Rasio Pembayaran Tagihan</span>
                    </h3>
                    <span class="text-xs text-slate-400 font-medium">{{ now()->translatedFormat('F Y') }}</span>
                </div>
                <div class="h-56 w-full flex items-center justify-center">
                    <canvas id="paymentStatusChart"></canvas>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 space-y-2 text-xs">
                <div class="flex items-center justify-between text-slate-600 font-medium">
                    <span class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-emerald-500"></span> Lunas
                    </span>
                    <span class="font-bold text-slate-800">{{ $tagihanLunasCount }} Pelanggan</span>
                </div>
                <div class="flex items-center justify-between text-slate-600 font-medium">
                    <span class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-amber-500"></span> Belum Bayar
                    </span>
                    <span class="font-bold text-slate-800">{{ $tagihanBelumBayarCount }} Pelanggan</span>
                </div>
            </div>
        </div>

    </div>

    <!-- 5. Chart 3: Distribusi Pelanggan per Desa (Requirement 1) -->
    <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
            <div>
                <h3 class="font-bold text-slate-900 text-base flex items-center gap-2">
                    <i data-lucide="map-pin" class="w-5 h-5 text-brand-blue"></i>
                    <span>Sebaran Pelanggan Berdasarkan Desa</span>
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">Jumlah pelanggan aktif yang terdaftar di masing-masing desa</p>
            </div>
            <a href="{{ route('villages.index') }}" class="text-xs font-bold text-brand-blue hover:underline flex items-center gap-1">
                <span>Kelola Desa</span> &rarr;
            </a>
        </div>
        <div class="h-60 w-full">
            <canvas id="villageChart"></canvas>
        </div>
    </div>

    <!-- 6. Tagihan Jatuh Tempo Hari Ini & Overdue (Requirement 2: Chat otomatis WhatsApp) -->
    <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-rose-500 animate-ping"></span>
                    <h3 class="font-bold text-slate-900 text-base">Tagihan Jatuh Tempo & Perlu Dikirim WhatsApp</h3>
                </div>
                <p class="text-xs text-slate-500 mt-0.5">Daftar pelanggan yang jatuh tempo hari ini atau sudah lewat dan belum melunasi tagihan</p>
            </div>
            <a href="{{ route('invoices.reminders') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs transition">
                <i data-lucide="send" class="w-4 h-4"></i>
                <span>Buka Pusat Pengingat WA</span>
            </a>
        </div>

        @if($dueTodayInvoices->isEmpty())
            <div class="text-center py-10 bg-slate-50 rounded-2xl border border-dashed border-slate-200">
                <div class="w-12 h-12 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center mx-auto mb-3">
                    <i data-lucide="check" class="w-6 h-6"></i>
                </div>
                <h4 class="text-sm font-bold text-slate-800">Semua Tagihan Aman!</h4>
                <p class="text-xs text-slate-500 mt-1">Tidak ada tagihan yang menunggak atau jatuh tempo hari ini yang belum dibayar.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-slate-100 text-xs font-bold text-slate-400 uppercase tracking-wider">
                            <th class="pb-3 pl-2">Pelanggan</th>
                            <th class="pb-3">Desa</th>
                            <th class="pb-3">Paket</th>
                            <th class="pb-3">Jatuh Tempo</th>
                            <th class="pb-3">Nominal</th>
                            <th class="pb-3 text-right pr-2">Aksi Cepat</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($dueTodayInvoices as $inv)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="py-3.5 pl-2">
                                    <div class="font-bold text-slate-900">{{ $inv->customer->name }}</div>
                                    <div class="text-xs text-slate-400 font-mono">{{ $inv->customer->customer_code }} &bull; {{ $inv->customer->phone }}</div>
                                </td>
                                <td class="py-3.5 text-xs text-slate-600 font-medium">
                                    {{ $inv->customer->village?->name ?? '-' }}
                                </td>
                                <td class="py-3.5 text-xs text-slate-600">
                                    {{ $inv->customer->package?->name ?? 'Internet' }}
                                </td>
                                <td class="py-3.5 text-xs">
                                    <span class="font-bold text-rose-600">
                                        {{ $inv->due_date->isoFormat('D MMM Y') }}
                                    </span>
                                </td>
                                <td class="py-3.5 font-bold text-slate-900 text-xs">
                                    Rp {{ number_format($inv->amount, 0, ',', '.') }}
                                </td>
                                <td class="py-3.5 pr-2 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <!-- Direct Click to WhatsApp (Requirement 2) -->
                                        <a href="{{ $inv->whatsapp_url }}" target="_blank"
                                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white font-bold text-xs transition shadow-xs">
                                            <i data-lucide="message-circle" class="w-3.5 h-3.5"></i>
                                            <span>Chat WA</span>
                                        </a>

                                        <!-- Quick Mark Paid -->
                                        <form action="{{ route('invoices.mark-paid', $inv) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="payment_method" value="cash">
                                            <button type="submit" onclick="return confirm('Tandai tagihan {{ $inv->customer->name }} lunas tunai?')"
                                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-brand-blue hover:bg-brand-blueHover text-white font-bold text-xs transition shadow-xs">
                                                <i data-lucide="check" class="w-3.5 h-3.5"></i>
                                                <span>Lunas</span>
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

</div>
@endsection

@push('scripts')
<script src="{{ asset('js/chart.min.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // 1. Chart Tren Finansial 6 Bulan
        const ctxFinance = document.getElementById('financeTrendChart').getContext('2d');
        new Chart(ctxFinance, {
            type: 'bar',
            data: {
                labels: @json($chartMonths),
                datasets: [
                    {
                        label: 'Omzet / Pemasukan',
                        data: @json($chartIncome),
                        backgroundColor: '#1055CC',
                        borderRadius: 8,
                    },
                    {
                        label: 'Pengeluaran',
                        data: @json($chartExpense),
                        backgroundColor: '#f43f5e',
                        borderRadius: 8,
                    },
                    {
                        label: 'Laba Bersih',
                        data: @json($chartProfit),
                        type: 'line',
                        borderColor: '#10b981',
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        borderWidth: 3,
                        pointBackgroundColor: '#10b981',
                        pointRadius: 5,
                        tension: 0.3,
                        fill: false
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            font: { family: 'Plus Jakarta Sans', size: 12, weight: 600 },
                            usePointStyle: true,
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) label += ': ';
                                label += 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                                return label;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                if (value >= 1000000) return (value / 1000000) + ' Jt';
                                if (value >= 1000) return (value / 1000) + ' Rb';
                                return value;
                            }
                        },
                        grid: { color: '#f1f5f9' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });

        // 2. Chart Status Pembayaran Donut
        const ctxStatus = document.getElementById('paymentStatusChart').getContext('2d');
        new Chart(ctxStatus, {
            type: 'doughnut',
            data: {
                labels: ['Lunas', 'Belum Bayar'],
                datasets: [{
                    data: [{{ $tagihanLunasCount }}, {{ $tagihanBelumBayarCount }}],
                    backgroundColor: ['#10b981', '#f59e0b'],
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '72%',
                plugins: {
                    legend: { display: false }
                }
            }
        });

        // 3. Chart Desa
        const ctxVillage = document.getElementById('villageChart').getContext('2d');
        new Chart(ctxVillage, {
            type: 'bar',
            data: {
                labels: @json($villageLabels),
                datasets: [{
                    label: 'Jumlah Pelanggan',
                    data: @json($villageCounts),
                    backgroundColor: '#1055CC',
                    borderRadius: 8,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1 },
                        grid: { color: '#f1f5f9' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    });
</script>
@endpush
