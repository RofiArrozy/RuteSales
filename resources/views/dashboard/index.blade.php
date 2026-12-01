@push('styles')
<style>
    .rs-dashboard {
        --rs-navy: #102344;
        --rs-blue: #315f9f;
        color: #172b4d;
    }
    /* Hero dashboard */
    .rs-dashboard-hero {
        position: relative;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
        padding: 2rem;
        margin-bottom: 1.75rem;
        border: 1px solid #1c3a65;
        border-radius: 1.5rem;
        background: linear-gradient(
            125deg,
            #102344 0%,
            #183963 58%,
            #254f82 100%
        );
        box-shadow: 0 18px 40px rgba(16, 35, 68, .16);
    }
    .rs-dashboard-hero:after {
        content: "";
        position: absolute;
        width: 260px;
        height: 260px;
        right: -75px;
        top: -115px;
        border: 1px solid rgba(255,255,255,.12);
        border-radius: 50%;
        box-shadow:
            0 0 0 35px rgba(255,255,255,.035),
            0 0 0 70px rgba(255,255,255,.025);
        pointer-events: none;
    }
    .rs-dashboard-hero h1 {
        color: #fff !important;
        font-size: clamp(1.5rem, 2.5vw, 2.15rem);
        line-height: 1.2;
        letter-spacing: -.04em;
    }
    .rs-dashboard-hero p {
        color: #c4d4e9 !important;
        max-width: 650px;
        line-height: 1.75;
    }
    .rs-dashboard-hero > div:last-child {
        position: relative;
        z-index: 1;
        display: flex;
        flex-wrap: wrap;
        gap: .65rem;
    }
    .rs-dashboard-hero a {
        border-radius: .85rem !important;
        padding: .75rem 1rem !important;
        box-shadow: none !important;
        transition: transform .2s, background .2s;
    }
    .rs-dashboard-hero a:hover {
        transform: translateY(-2px);
    }
    .rs-dashboard-hero a:first-child {
        background: #fff !important;
        color: #102344 !important;
    }
    .rs-dashboard-hero a:nth-child(2) {
        background: rgba(255,255,255,.1) !important;
        color: #fff !important;
        border: 1px solid rgba(255,255,255,.25) !important;
    }
    .rs-dashboard-hero a:nth-child(3) {
        background: #6e9bd2 !important;
        color: #fff !important;
    }
    /* Kartu statistik */
    .rs-dashboard-kpis {
        gap: 1.1rem !important;
        margin-bottom: 1.5rem !important;
    }
    .rs-dashboard-kpis > * {
        border: 1px solid #e2eaf3 !important;
        border-radius: 1.25rem !important;
        box-shadow: 0 8px 24px rgba(25,48,82,.055) !important;
        transition: transform .2s, box-shadow .2s;
    }
    .rs-dashboard-kpis > *:hover {
        transform: translateY(-3px);
        box-shadow: 0 14px 30px rgba(25,48,82,.1) !important;
    }
    /* Ringkasan status */
    .rs-dashboard-status {
        gap: .85rem !important;
        margin-bottom: 1.75rem !important;
    }
    .rs-dashboard-status > div {
        padding: 1.1rem !important;
        border-radius: 1.1rem !important;
        border: 1px solid #e4ebf4 !important;
        box-shadow: 0 5px 16px rgba(25,48,82,.035) !important;
    }
    .rs-dashboard-status > div > div:last-child {
        width: 2.6rem !important;
        height: 2.6rem !important;
        border-radius: .85rem !important;
        font-size: 1rem !important;
    }
    /* Area konten */
    .rs-dashboard-content {
        gap: 1.25rem !important;
        align-items: start;
    }
    .rs-dashboard-activity,
    .rs-dashboard-panel {
        border: 1px solid #e1e9f2 !important;
        border-radius: 1.35rem !important;
        box-shadow: 0 9px 28px rgba(25,48,82,.055) !important;
        background: #fff;
    }
    /* Header tabel */
    .rs-dashboard-activity > div:first-child {
        padding: 1.35rem 1.5rem !important;
        background: #f8fafd;
        border-bottom: 1px solid #e5edf5 !important;
    }
    .rs-dashboard-activity h3,
    .rs-dashboard-panel h3 {
        color: #142b4d !important;
        letter-spacing: -.02em;
    }
    .rs-dashboard-activity table {
    width: 100%;
    min-width: 760px;
    table-layout: auto;
    }
    .rs-dashboard-activity thead {
        background: #edf3fa !important;
        color: #536984 !important;
    }

    .rs-dashboard-activity th {
        padding: 1rem 1.15rem !important;
        white-space: nowrap;
    }

    .rs-dashboard-activity td {
        padding: 1rem 1.15rem !important;
    }

    .rs-dashboard-activity tbody tr:hover {
        background: #f5f8fc !important;
    }

    .rs-dashboard-activity tbody tr:last-child td {
        border-bottom: 0;
    }

    /* Panel samping */
    .rs-dashboard-side {
        gap: 1.25rem !important;
    }

    .rs-dashboard-panel {
        padding: 1.35rem !important;
    }

    .rs-dashboard-panel h3 {
        margin-bottom: 1rem !important;
    }

    .rs-dashboard-panel .space-y-3\.5 > div {
        background: #f7f9fc !important;
        border-color: #e7edf5 !important;
        border-radius: .9rem !important;
    }

    .rs-dashboard-panel .space-y-3 > div {
        border-color: #e7edf5 !important;
        border-radius: .9rem !important;
        padding: 1rem !important;
    }

    /* Tampilan desktop */
    @media (min-width: 640px) {
        .rs-dashboard-hero {
            flex-direction: row;
            align-items: center;
            justify-content: space-between;
        }
        .rs-dashboard-hero > div:first-child {
            max-width: 58%;
        }
        .rs-dashboard-hero > div:last-child {
            justify-content: flex-end;
        }
    }

    /* Tampilan mobile */
    @media (max-width: 639px) {
        .rs-dashboard-hero {
            padding: 1.4rem;
            border-radius: 1.15rem;
        }
        .rs-dashboard-hero > div:last-child a {
            flex: 1;
            justify-content: center;
        }
        .rs-dashboard-status {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
</style>
@endpush

<x-layout title="Dashboard Admin">
    <div class="rs-dashboard">

        <!-- Header Dashboard -->
        <div class="rs-dashboard-hero flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">
                    Dashboard Pemantauan Kunjungan
                </h1>

                <p class="text-sm text-slate-500 mt-1">
                    Kelola dan pantau aktivitas kunjungan serta performa sales dengan lebih mudah.
                </p>
            </div>

            <div class="flex items-center gap-2.5">
                <a href="{{ route('rute.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-sm font-semibold shadow-sm transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Buat Rute Baru
                </a>

                <a href="{{ route('stores.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 rounded-xl text-sm font-semibold shadow-xs transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/>
                    </svg>
                    Tambah Toko
                </a>

                <a href="{{ route('reports.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-slate-800 hover:bg-slate-900 text-white rounded-xl text-sm font-semibold shadow-xs transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Laporan Rekap
                </a>
            </div>
        </div>

        <!-- Statistik Utama -->
        <div class="rs-dashboard-kpis grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 mb-8">

            <x-stat-card
                title="Total Kunjungan Selesai"
                value="{{ number_format($totalCompletedVisits) }} Kunjungan"
                subtitle="Dari {{ $totalCompletedVisits + $totalPlannedVisits }} total titik kunjungan"
                color="indigo"
                icon="check"
            />

            <x-stat-card
                title="Tingkat Keberhasilan"
                value="{{ $successPercentage }}%"
                subtitle="{{ $totalSuccessVisits }} kunjungan berstatus transaksi berhasil"
                color="emerald"
                icon="percent"
            />

            <x-stat-card
                title="Total Nilai Pesanan"
                value="Rp {{ number_format($totalOrderValue, 0, ',', '.') }}"
                subtitle="Akumulasi omzet tercatat dari pesanan toko"
                color="blue"
                icon="currency"
            />
        </div>

        <!-- Ringkasan Status Kunjungan -->
        <div class="rs-dashboard-status grid grid-cols-2 sm:grid-cols-4 gap-4 mb-8">

            <div class="bg-white p-4 rounded-xl border border-slate-100 shadow-xs flex items-center justify-between">
                <div>
                    <p class="text-xs text-slate-400 font-medium">Berhasil</p>
                    <p class="text-xl font-bold text-emerald-600 mt-0.5">{{ $totalSuccessVisits }}</p>
                </div>
                <div class="w-9 h-9 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold text-xs">
                    ✓
                </div>
            </div>

            <div class="bg-white p-4 rounded-xl border border-slate-100 shadow-xs flex items-center justify-between">
                <div>
                    <p class="text-xs text-slate-400 font-medium">Toko Tutup</p>
                    <p class="text-xl font-bold text-amber-600 mt-0.5">{{ $totalClosedVisits }}</p>
                </div>
                <div class="w-9 h-9 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center font-bold text-xs">
                    !
                </div>
            </div>

            <div class="bg-white p-4 rounded-xl border border-slate-100 shadow-xs flex items-center justify-between">
                <div>
                    <p class="text-xs text-slate-400 font-medium">Ditolak / Gagal</p>
                    <p class="text-xl font-bold text-rose-600 mt-0.5">{{ $totalRejectedVisits }}</p>
                </div>
                <div class="w-9 h-9 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center font-bold text-xs">
                    ✕
                </div>
            </div>

            <div class="bg-white p-4 rounded-xl border border-slate-100 shadow-xs flex items-center justify-between">
                <div>
                    <p class="text-xs text-slate-400 font-medium">Belum Check-in</p>
                    <p class="text-xl font-bold text-blue-600 mt-0.5">{{ $totalPlannedVisits }}</p>
                </div>
                <div class="w-9 h-9 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-xs">
                    ⏱
                </div>
            </div>
        </div>

        <!-- Konten Dashboard -->
        <div class="rs-dashboard-content grid grid-cols-1 gap-6">

            <!-- Tabel Kunjungan Terbaru -->
            <div class="rs-dashboard-activity bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
                <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="font-bold text-slate-900 text-base">Aktivitas Kunjungan Terbaru</h3>
                        <p class="text-xs text-slate-400 mt-0.5">
                            Pemantauan riwayat dan rute terkini sales lapangan
                        </p>
                    </div>

                    <a href="{{ route('rute.index') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-800 flex items-center gap-1">
                        Lihat Semua
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-slate-500 text-xs font-semibold uppercase tracking-wider border-b border-slate-100">
                            <tr>
                                <th class="px-5 py-3.5">Toko / Warung</th>
                                <th class="px-5 py-3.5">Sales</th>
                                <th class="px-5 py-3.5">Waktu Check-in</th>
                                <th class="px-5 py-3.5">Status / Hasil</th>
                                <th class="px-5 py-3.5">Nilai Order</th>
                                <th class="px-5 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            @forelse($recentVisits as $visit)
                                <tr class="hover:bg-slate-50/80 transition-colors">
                                    <td class="px-5 py-3.5">
                                        <div class="font-semibold text-slate-900">{{ $visit->store->name ?? '-' }}</div>
                                        <div class="text-xs text-slate-400">{{ $visit->store->area ?? 'Area belum diatur' }}</div>
                                    </td>

                                    <td class="px-5 py-3.5">
                                        <span class="text-slate-700 font-medium">{{ $visit->salesRoute->sales->name ?? '-' }}</span>
                                    </td>

                                    <td class="px-5 py-3.5 text-slate-500 text-xs">
                                        @if($visit->checked_in_at)
                                            {{ $visit->checked_in_at->translatedFormat('d M Y, H:i') }}
                                        @else
                                            {{ $visit->salesRoute->route_date->translatedFormat('d M Y') }}
                                        @endif
                                    </td>

                                    <td class="px-5 py-3.5">
                                        @if($visit->result)
                                            <x-badge :status="$visit->result" />
                                        @else
                                            <x-badge status="planned" />
                                        @endif
                                    </td>

                                    <td class="px-5 py-3.5 font-semibold text-slate-800">
                                        @if($visit->result === 'successful' && $visit->order)
                                            <span class="text-emerald-600">
                                                Rp {{ number_format($visit->order->total_amount, 0, ',', '.') }}
                                            </span>
                                        @else
                                            <span class="text-slate-400">-</span>
                                        @endif
                                    </td>

                                    <td class="px-5 py-3.5 text-right">
                                        <a href="{{ route('rute.detail', $visit->sales_route_id) }}" class="inline-flex items-center px-2.5 py-1 text-xs font-semibold bg-slate-100 hover:bg-blue-50 text-slate-700 hover:text-blue-600 rounded-lg transition-colors">
                                            Detail Rute
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-5 py-8 text-center text-slate-400">
                                        Belum ada data kunjungan yang tercatat.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Panel Samping -->
            <div class="rs-dashboard-side grid grid-cols-1 md:grid-cols-2 gap-5">

                <!-- Informasi Operasional -->
                <div class="rs-dashboard-panel rs-dashboard-ops bg-white p-5 rounded-2xl border border-slate-100 shadow-sm">
                    <h3 class="font-bold text-slate-900 text-base mb-4">Informasi Operasional</h3>

                    <div class="space-y-3.5">
                        <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 border border-slate-100">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-xs">
                                    🏬
                                </div>
                                <span class="text-sm font-medium text-slate-700">Total Toko Terdaftar</span>
                            </div>
                            <span class="text-sm font-bold text-slate-900">{{ $totalStores }}</span>
                        </div>

                        <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 border border-slate-100">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-cyan-100 text-cyan-600 flex items-center justify-center font-bold text-xs">
                                    👥
                                </div>
                                <span class="text-sm font-medium text-slate-700">Sales Aktif</span>
                            </div>
                            <span class="text-sm font-bold text-slate-900">{{ $activeSalesCount }}</span>
                        </div>

                        <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 border border-slate-100">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-purple-100 text-purple-600 flex items-center justify-center font-bold text-xs">
                                    📅
                                </div>
                                <span class="text-sm font-medium text-slate-700">Rute Hari Ini</span>
                            </div>
                            <span class="text-sm font-bold text-slate-900">{{ $todayRoutesCount }}</span>
                        </div>

                        <a href="{{ route('reports.index', ['flagged' => 1]) }}" class="flex items-center justify-between p-3 rounded-xl bg-slate-50 border border-slate-100 hover:bg-amber-50 transition-colors">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-amber-100 text-amber-600 flex items-center justify-center font-bold text-xs">
                                    ⚠
                                </div>
                                <span class="text-sm font-medium text-slate-700">Perlu Ditinjau (bulan ini)</span>
                            </div>
                            <span class="text-sm font-bold {{ $flaggedCount > 0 ? 'text-amber-600' : 'text-slate-900' }}">{{ $flaggedCount }}</span>
                        </a>
                    </div>
                </div>

                <!-- Performa Sales -->
                <div class="rs-dashboard-panel rs-dashboard-sales bg-white p-5 rounded-2xl border border-slate-100 shadow-sm">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-bold text-slate-900 text-base">Performa Tim Sales</h3>
                        <a href="{{ route('sales.index') }}" class="text-xs text-blue-600 font-semibold hover:underline">
                            Kelola
                        </a>
                    </div>

                    <div class="space-y-3">
                        @foreach($salesPerformance as $sales)
                            <div class="p-3 rounded-xl border border-slate-100 hover:border-slate-200 transition-colors">
                                <div class="flex items-center justify-between mb-1.5">
                                    <span class="font-semibold text-slate-800 text-sm">{{ $sales->name }}</span>
                                    <span class="text-xs font-bold text-emerald-600">
                                        Rp {{ number_format($sales->total_revenue ?? 0, 0, ',', '.') }}
                                    </span>
                                </div>

                                <div class="flex items-center justify-between text-xs text-slate-400">
                                    <span>{{ $sales->completed_visits }} Selesai ({{ $sales->success_visits }} Closing)</span>
                                    <span>{{ $sales->total_visits }} Titik Rute</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-layout>