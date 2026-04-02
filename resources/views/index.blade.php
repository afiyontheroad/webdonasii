@extends('layout.app')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap');

    :root {
        --navy: #0d2137;
        --navy-mid: #163352;
        --blue: #1a6bbf;
        --blue-light: #e8f2fc;
        --blue-pale: #f3f8fe;
        --gold: #c8932a;
        --gold-light: #fdf4e3;
        --text: #1c2e3f;
        --text-muted: #7b92a7;
        --border: #dce8f3;
        --white: #ffffff;
        --surface: #f7fbff;
        --radius: 16px;
    }

    body {
        font-family: 'DM Sans', sans-serif;
        background-color: var(--surface);
        color: var(--text);
    }

    /* ── Page wrapper ── */
    .donasi-page {
        min-height: 100vh;
        padding: 2.5rem 0 4rem;
    }

    /* ── Top bar ── */
    .page-topbar {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 1.25rem;
        margin-bottom: 2.5rem;
    }

    .page-eyebrow {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.75rem;
        font-weight: 600;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: var(--gold);
        margin-bottom: 0.4rem;
    }

    .page-eyebrow span {
        display: inline-block;
        width: 24px;
        height: 1.5px;
        background: var(--gold);
    }

    .page-title {
        font-family: 'Playfair Display', serif;
        font-size: clamp(1.6rem, 3vw, 2.2rem);
        font-weight: 700;
        color: var(--navy);
        margin: 0 0 0.3rem;
        line-height: 1.2;
    }

    .page-subtitle {
        font-size: 0.9rem;
        color: var(--text-muted);
        margin: 0;
        font-weight: 300;
    }

    /* ── CTA button ── */
    .btn-donate {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: var(--navy);
        color: var(--white);
        border: none;
        border-radius: 50px;
        padding: 0.65rem 1.6rem;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.88rem;
        font-weight: 600;
        letter-spacing: 0.02em;
        text-decoration: none;
        cursor: pointer;
        transition: background 0.2s, transform 0.15s, box-shadow 0.2s;
        box-shadow: 0 4px 18px rgba(13, 33, 55, 0.18);
        white-space: nowrap;
    }

    .btn-donate:hover {
        background: var(--blue);
        transform: translateY(-1px);
        box-shadow: 0 6px 22px rgba(26, 107, 191, 0.28);
        color: var(--white);
    }

    .btn-donate svg {
        width: 16px;
        height: 16px;
    }

    /* ── Alert ── */
    .alert-success-custom {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        background: var(--gold-light);
        border-left: 3px solid var(--gold);
        border-radius: var(--radius);
        padding: 0.85rem 1.25rem;
        margin-bottom: 1.75rem;
        font-size: 0.9rem;
        color: #7a5515;
        font-weight: 500;
    }

    .alert-success-custom svg {
        flex-shrink: 0;
        color: var(--gold);
        width: 18px;
        height: 18px;
    }

    /* ── Card ── */
    .table-card {
        background: var(--white);
        border-radius: var(--radius);
        border: 1px solid var(--border);
        overflow: hidden;
        box-shadow: 0 2px 24px rgba(13, 33, 55, 0.07);
    }

    /* ── Table ── */
    .donasi-table {
        width: 100%;
        border-collapse: collapse;
    }

    .donasi-table thead tr {
        background: var(--navy);
    }

    .donasi-table thead th {
        padding: 1rem 1.1rem;
        font-size: 0.72rem;
        font-weight: 600;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: rgba(255,255,255,0.7);
        white-space: nowrap;
    }

    .donasi-table thead th:first-child { padding-left: 1.75rem; }
    .donasi-table thead th:last-child  { padding-right: 1.75rem; }

    .donasi-table tbody tr {
        border-bottom: 1px solid var(--blue-pale);
        transition: background 0.15s;
    }

    .donasi-table tbody tr:last-child {
        border-bottom: none;
    }

    .donasi-table tbody tr:hover {
        background: var(--blue-pale);
    }

    .donasi-table tbody td {
        padding: 1rem 1.1rem;
        vertical-align: middle;
        font-size: 0.88rem;
    }

    .donasi-table tbody td:first-child { padding-left: 1.75rem; }
    .donasi-table tbody td:last-child  { padding-right: 1.75rem; }

    /* ── Row number ── */
    .row-num {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: var(--blue-light);
        color: var(--blue);
        font-size: 0.78rem;
        font-weight: 700;
    }

    /* ── Donatur cell ── */
    .donatur-name {
        font-weight: 600;
        color: var(--navy-mid);
        font-size: 0.9rem;
        margin-bottom: 0.1rem;
    }

    .donatur-email {
        font-size: 0.78rem;
        color: var(--text-muted);
        font-weight: 300;
    }

    /* ── Category badge ── */
    .badge-kategori {
        display: inline-block;
        background: var(--blue-light);
        color: var(--blue);
        border-radius: 50px;
        padding: 0.3rem 0.85rem;
        font-size: 0.75rem;
        font-weight: 600;
        letter-spacing: 0.02em;
    }

    /* ── Nominal ── */
    .nominal-value {
        font-family: 'Playfair Display', serif;
        font-size: 0.98rem;
        font-weight: 600;
        color: var(--navy);
    }

    .nominal-currency {
        font-family: 'DM Sans', sans-serif;
        font-size: 0.75rem;
        font-weight: 500;
        color: var(--text-muted);
        margin-right: 0.15rem;
    }

    /* ── Date ── */
    .date-text {
        display: flex;
        align-items: center;
        gap: 0.4rem;
        color: var(--text-muted);
        font-size: 0.83rem;
    }

    .date-text svg {
        width: 13px;
        height: 13px;
        flex-shrink: 0;
        color: var(--blue);
    }

    /* ── Pesan ── */
    .pesan-text {
        font-size: 0.82rem;
        color: var(--text-muted);
        font-style: italic;
        font-weight: 300;
        max-width: 220px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    /* ── Empty state ── */
    .empty-state {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 4rem 2rem;
        gap: 0.75rem;
        color: var(--text-muted);
    }

    .empty-state svg {
        width: 48px;
        height: 48px;
        color: var(--border);
        margin-bottom: 0.5rem;
    }

    .empty-state p {
        font-size: 0.9rem;
        margin: 0;
        font-weight: 300;
    }

    .btn-outline-donate {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        border: 1.5px solid var(--navy);
        color: var(--navy);
        border-radius: 50px;
        padding: 0.45rem 1.2rem;
        font-size: 0.8rem;
        font-weight: 600;
        text-decoration: none;
        margin-top: 0.5rem;
        transition: background 0.15s, color 0.15s;
    }

    .btn-outline-donate:hover {
        background: var(--navy);
        color: var(--white);
    }

    /* ── Footer note ── */
    .page-footer-note {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.4rem;
        margin-top: 1.75rem;
        font-size: 0.78rem;
        color: var(--text-muted);
        font-weight: 300;
    }

    .page-footer-note svg {
        width: 13px;
        height: 13px;
        color: var(--blue);
    }

    /* ── Responsive ── */
    @media (max-width: 640px) {
        .page-topbar { flex-direction: column; align-items: flex-start; }
        .donasi-table { font-size: 0.82rem; }
        .donasi-table thead th,
        .donasi-table tbody td { padding: 0.8rem 0.75rem; }
        .donasi-table thead th:first-child,
        .donasi-table tbody td:first-child { padding-left: 1rem; }
        .donasi-table thead th:last-child,
        .donasi-table tbody td:last-child { padding-right: 1rem; }
        .pesan-text { max-width: 130px; }
    }
</style>

<div class="donasi-page">
<div class="container">

    {{-- Top Bar --}}
    <div class="page-topbar">
        <div>
            <div class="page-eyebrow">
                <span></span> Transparansi Donasi
            </div>
            <h2 class="page-title">Riwayat Donasi</h2>
            <p class="page-subtitle">Daftar lengkap donasi yang telah masuk dari para donatur</p>
        </div>
        <a href="{{ route('create') }}" class="btn-donate">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/>
            </svg>
            Donasi Sekarang
        </a>
    </div>

    {{-- Alert Success --}}
    @if(session('success'))
    <div class="alert-success-custom">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>
        </svg>
        {{ session('success') }}
    </div>
    @endif

    {{-- Table Card --}}
    <div class="table-card">
        <div style="overflow-x: auto;">
            <table class="donasi-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Donatur</th>
                        <th>Kategori</th>
                        <th>Nominal</th>
                        <th>Tanggal</th>
                        <th>Pesan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($daftarDonasi as $key => $item)
                    <tr>
                        <td><span class="row-num">{{ $key + 1 }}</span></td>
                        <td>
                            <div class="donatur-name">{{ $item->donatur->nama_donatur }}</div>
                            <div class="donatur-email">{{ $item->donatur->email }}</div>
                        </td>
                        <td>
                            <span class="badge-kategori">{{ $item->kategori->nama_kategori }}</span>
                        </td>
                        <td>
                            <span class="nominal-value">
                                <span class="nominal-currency">Rp</span>{{ number_format($item->nominal, 0, ',', '.') }}
                            </span>
                        </td>
                        <td>
                            <div class="date-text">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                                </svg>
                                {{ \Carbon\Carbon::parse($item->tanggal_donasi)->translatedFormat('d F Y') }}
                            </div>
                        </td>
                        <td>
                            <div class="pesan-text" title="{{ $item->pesan ?? 'Tidak ada pesan' }}">
                                "{{ $item->pesan ?? 'Tidak ada pesan' }}"
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
                                </svg>
                                <p>Belum ada data donasi yang masuk</p>
                                <a href="{{ route('create') }}" class="btn-outline-donate">Mulai Donasi Sekarang</a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Footer Note --}}
    <div class="page-footer-note">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
        </svg>
        Data terekam secara transparan dan aman
    </div>

</div>
</div>

@endsection