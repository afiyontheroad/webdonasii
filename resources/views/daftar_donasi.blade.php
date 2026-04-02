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

    .donasi-page { min-height: 100vh; padding: 2.5rem 0 4rem; }

    /* ── Topbar ── */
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

    .page-eyebrow span { display: inline-block; width: 24px; height: 1.5px; background: var(--gold); }

    .page-title {
        font-family: 'Playfair Display', serif;
        font-size: clamp(1.6rem, 3vw, 2.2rem);
        font-weight: 700;
        color: var(--navy);
        margin: 0 0 0.3rem;
        line-height: 1.2;
    }

    .page-subtitle { font-size: 0.9rem; color: var(--text-muted); margin: 0; font-weight: 300; }

    /* ── Summary cards ── */
    .summary-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
        gap: 12px;
        margin-bottom: 1.75rem;
    }

    .summary-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 1rem 1.25rem;
    }

    .summary-label {
        font-size: 0.72rem;
        font-weight: 600;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: var(--text-muted);
        margin-bottom: 0.35rem;
    }

    .summary-value {
        font-family: 'Playfair Display', serif;
        font-size: 1.4rem;
        font-weight: 700;
        color: var(--navy);
        line-height: 1;
    }

    .summary-value small {
        font-family: 'DM Sans', sans-serif;
        font-size: 0.75rem;
        font-weight: 500;
        color: var(--text-muted);
        margin-right: 0.15rem;
    }

    /* ── Search bar ── */
    .toolbar {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 1rem;
        flex-wrap: wrap;
    }

    .search-wrap {
        position: relative;
        flex: 1;
        min-width: 200px;
        max-width: 320px;
    }

    .search-wrap svg {
        position: absolute;
        left: 0.8rem;
        top: 50%;
        transform: translateY(-50%);
        width: 15px;
        height: 15px;
        color: var(--text-muted);
        pointer-events: none;
    }

    #searchInput {
        width: 100%;
        border: 1.5px solid var(--border);
        border-radius: 50px;
        padding: 0.55rem 0.9rem 0.55rem 2.3rem;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.85rem;
        color: var(--text);
        background: var(--white);
        outline: none;
        transition: border-color 0.15s, box-shadow 0.15s;
    }

    #searchInput::placeholder { color: #b0c2d4; }
    #searchInput:focus { border-color: var(--blue); box-shadow: 0 0 0 3px rgba(26,107,191,0.1); }

    .rows-count {
        font-size: 0.8rem;
        color: var(--text-muted);
        font-weight: 400;
        margin-left: auto;
    }

    /* ── Table card ── */
    .table-card {
        background: var(--white);
        border-radius: var(--radius);
        border: 1px solid var(--border);
        overflow: hidden;
        box-shadow: 0 2px 24px rgba(13, 33, 55, 0.07);
    }

    .donasi-table { width: 100%; border-collapse: collapse; }

    .donasi-table thead tr { background: var(--navy); }

    .donasi-table thead th {
        padding: 1rem 1.1rem;
        font-size: 0.7rem;
        font-weight: 600;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: rgba(255,255,255,0.65);
        white-space: nowrap;
        cursor: pointer;
        user-select: none;
    }

    .donasi-table thead th:first-child { padding-left: 1.75rem; }
    .donasi-table thead th:last-child  { padding-right: 1.75rem; }

    .donasi-table thead th .sort-icon {
        display: inline-flex;
        flex-direction: column;
        gap: 1px;
        margin-left: 5px;
        vertical-align: middle;
        opacity: 0.45;
    }

    .donasi-table thead th .sort-icon svg { width: 8px; height: 8px; }
    .donasi-table thead th:hover .sort-icon { opacity: 1; }

    .donasi-table tbody tr {
        border-bottom: 1px solid var(--blue-pale);
        transition: background 0.12s;
    }

    .donasi-table tbody tr:last-child { border-bottom: none; }
    .donasi-table tbody tr:hover { background: var(--blue-pale); }

    .donasi-table tbody td {
        padding: 0.9rem 1.1rem;
        vertical-align: middle;
        font-size: 0.87rem;
    }

    .donasi-table tbody td:first-child { padding-left: 1.75rem; }
    .donasi-table tbody td:last-child  { padding-right: 1.75rem; }

    /* ── Cells ── */
    .row-num {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 26px; height: 26px;
        border-radius: 50%;
        background: var(--blue-light);
        color: var(--blue);
        font-size: 0.75rem;
        font-weight: 700;
    }

    .donatur-name { font-weight: 600; color: var(--navy-mid); font-size: 0.88rem; }

    .badge-kategori {
        display: inline-block;
        background: var(--blue-light);
        color: var(--blue);
        border-radius: 50px;
        padding: 0.28rem 0.8rem;
        font-size: 0.73rem;
        font-weight: 600;
        letter-spacing: 0.02em;
    }

    .nominal-value {
        font-family: 'Playfair Display', serif;
        font-size: 0.95rem;
        font-weight: 600;
        color: var(--navy);
    }

    .nominal-value small {
        font-family: 'DM Sans', sans-serif;
        font-size: 0.72rem;
        font-weight: 500;
        color: var(--text-muted);
        margin-right: 0.1rem;
    }

    .date-text {
        display: flex;
        align-items: center;
        gap: 0.4rem;
        color: var(--text-muted);
        font-size: 0.82rem;
    }

    .date-text svg { width: 12px; height: 12px; color: var(--blue); flex-shrink: 0; }

    .pesan-text {
        font-size: 0.8rem;
        color: var(--text-muted);
        font-style: italic;
        font-weight: 300;
        max-width: 200px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    /* ── Empty ── */
    .empty-state {
        display: flex; flex-direction: column; align-items: center;
        padding: 4rem 2rem; gap: 0.75rem; color: var(--text-muted);
    }

    .empty-state svg { width: 44px; height: 44px; color: var(--border); margin-bottom: 0.5rem; }
    .empty-state p { font-size: 0.88rem; margin: 0; font-weight: 300; }

    /* ── Footer ── */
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

    .page-footer-note svg { width: 13px; height: 13px; color: var(--blue); }

    @media (max-width: 640px) {
        .page-topbar { flex-direction: column; align-items: flex-start; }
        .donasi-table thead th, .donasi-table tbody td { padding: 0.75rem 0.7rem; }
        .donasi-table thead th:first-child, .donasi-table tbody td:first-child { padding-left: 1rem; }
        .donasi-table thead th:last-child, .donasi-table tbody td:last-child { padding-right: 1rem; }
    }
</style>

<div class="donasi-page">
<div class="container">

    {{-- Topbar --}}
    <div class="page-topbar">
        <div>
            <div class="page-eyebrow"><span></span> Form Riwayat Donasi</div>
            <h2 class="page-title">Daftar Donasi</h2>
            <p class="page-subtitle">Seluruh data donasi yang masuk ke sistem</p>
        </div>
    </div>

    {{-- Summary cards --}}
    <div class="summary-grid">
        <div class="summary-card">
            <div class="summary-label">Total Donasi</div>
            <div class="summary-value" id="statTotal">—</div>
        </div>
        <div class="summary-card">
            <div class="summary-label">Total Nominal</div>
            <div class="summary-value" id="statNominal">—</div>
        </div>
        <div class="summary-card">
            <div class="summary-label">Rata-rata</div>
            <div class="summary-value" id="statAvg">—</div>
        </div>
    </div>

    {{-- Toolbar --}}
    <div class="toolbar">
        <div class="search-wrap">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
            </svg>
            <input type="text" id="searchInput" placeholder="Cari donatur atau kategori...">
        </div>
        <span class="rows-count" id="rowsCount"></span>
    </div>

    {{-- Table --}}
    <div class="table-card">
        <div style="overflow-x: auto;">
            <table class="donasi-table" id="donasiTable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Donatur</th>
                        <th>Kategori</th>
                        <th>Nominal</th>
                        <th>Tanggal</th>
                        <th>Pesan</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    @forelse($donations as $i => $item)
                    <tr data-search="{{ strtolower($item->donatur->nama_donatur . ' ' . $item->kategori->nama_kategori) }}">
                        <td><span class="row-num">{{ $i + 1 }}</span></td>
                        <td><div class="donatur-name">{{ $item->donatur->nama_donatur }}</div></td>
                        <td><span class="badge-kategori">{{ $item->kategori->nama_kategori }}</span></td>
                        <td>
                            <span class="nominal-value">
                                <small>Rp</small>{{ number_format($item->nominal, 0, ',', '.') }}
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
                    <tr id="emptyRow">
                        <td colspan="6">
                            <div class="empty-state">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/>
                                </svg>
                                <p>Belum ada data donasi</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Footer --}}
    <div class="page-footer-note">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
        </svg>
        Data terekam secara transparan dan aman
    </div>

</div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const rows = Array.from(document.querySelectorAll('#tableBody tr[data-search]'));

    // ── Summary stats ──
    const nominals = rows.map(r => {
        const txt = r.querySelector('.nominal-value')?.textContent.replace(/[^\d]/g, '') || '0';
        return parseInt(txt, 10);
    });

    const total = nominals.length;
    const sum   = nominals.reduce((a, b) => a + b, 0);
    const avg   = total ? Math.round(sum / total) : 0;

    const fmt = n => 'Rp\u00a0' + n.toLocaleString('id-ID');

    document.getElementById('statTotal').textContent   = total;
    document.getElementById('statNominal').innerHTML   = `<small>Rp</small>${sum.toLocaleString('id-ID')}`;
    document.getElementById('statAvg').innerHTML       = `<small>Rp</small>${avg.toLocaleString('id-ID')}`;

    // ── Count label ──
    const countEl = document.getElementById('rowsCount');
    const updateCount = (n) => { countEl.textContent = `${n} data`; };
    updateCount(total);

    // ── Search ──
    document.getElementById('searchInput').addEventListener('input', function () {
        const q = this.value.toLowerCase().trim();
        let visible = 0;
        rows.forEach(r => {
            const match = r.dataset.search.includes(q);
            r.style.display = match ? '' : 'none';
            if (match) visible++;
        });
        updateCount(visible);
    });
});
</script>

@endsection