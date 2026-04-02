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
        --danger: #c0392b;
        --danger-bg: #fdf2f2;
    }

    body {
        font-family: 'DM Sans', sans-serif;
        background-color: var(--surface);
        color: var(--text);
    }

    .form-page {
        min-height: 100vh;
        padding: 2.5rem 0 4rem;
    }

    /* ── Back link ── */
    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        font-size: 0.82rem;
        font-weight: 500;
        color: var(--text-muted);
        text-decoration: none;
        margin-bottom: 1.5rem;
        transition: color 0.15s;
    }

    .back-link:hover { color: var(--navy); }

    .back-link svg {
        width: 14px;
        height: 14px;
    }

    /* ── Page heading ── */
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
        font-size: clamp(1.5rem, 3vw, 2rem);
        font-weight: 700;
        color: var(--navy);
        margin: 0 0 0.3rem;
        line-height: 1.2;
    }

    .page-subtitle {
        font-size: 0.88rem;
        color: var(--text-muted);
        margin: 0 0 2rem;
        font-weight: 300;
    }

    /* ── Form card ── */
    .form-card {
        background: var(--white);
        border-radius: var(--radius);
        border: 1px solid var(--border);
        box-shadow: 0 2px 24px rgba(13, 33, 55, 0.07);
        overflow: hidden;
    }

    /* ── Section header inside card ── */
    .section-label {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: var(--blue);
        margin-bottom: 1.25rem;
    }

    .section-label::after {
        content: '';
        flex: 1;
        height: 1px;
        background: var(--border);
    }

    /* ── Form fields ── */
    .field-group {
        margin-bottom: 1.25rem;
    }

    .field-label {
        display: block;
        font-size: 0.8rem;
        font-weight: 600;
        color: var(--navy-mid);
        margin-bottom: 0.4rem;
        letter-spacing: 0.01em;
    }

    .field-label .optional {
        font-weight: 400;
        color: var(--text-muted);
        font-size: 0.75rem;
        margin-left: 0.3rem;
    }

    .field-input {
        width: 100%;
        border: 1.5px solid var(--border);
        border-radius: 10px;
        padding: 0.65rem 0.9rem;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.88rem;
        color: var(--text);
        background: var(--white);
        transition: border-color 0.15s, box-shadow 0.15s;
        outline: none;
        appearance: none;
        -webkit-appearance: none;
    }

    .field-input::placeholder {
        color: #b0c2d4;
        font-weight: 300;
    }

    .field-input:focus {
        border-color: var(--blue);
        box-shadow: 0 0 0 3px rgba(26, 107, 191, 0.1);
    }

    select.field-input {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%237b92a7' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 0.9rem center;
        padding-right: 2.2rem;
        cursor: pointer;
    }

    textarea.field-input {
        resize: vertical;
        min-height: 90px;
    }

    /* ── Nominal prefix ── */
    .input-prefix-wrap {
        position: relative;
    }

    .input-prefix {
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        display: flex;
        align-items: center;
        padding: 0 0.85rem;
        font-size: 0.8rem;
        font-weight: 600;
        color: var(--text-muted);
        background: var(--blue-pale);
        border-right: 1.5px solid var(--border);
        border-radius: 10px 0 0 10px;
        pointer-events: none;
        letter-spacing: 0.02em;
    }

    .input-prefix-wrap .field-input {
        padding-left: 3rem;
        border-radius: 0 10px 10px 0;
    }

    /* ── Error alert ── */
    .error-box {
        background: var(--danger-bg);
        border-left: 3px solid var(--danger);
        border-radius: 10px;
        padding: 0.85rem 1.1rem;
        margin-bottom: 1.5rem;
    }

    .error-box ul {
        margin: 0;
        padding-left: 1.1rem;
        font-size: 0.83rem;
        color: var(--danger);
        font-weight: 500;
    }

    /* ── Divider ── */
    .form-divider {
        border: none;
        border-top: 1px solid var(--border);
        margin: 1.75rem 0;
    }

    /* ── Buttons ── */
    .btn-submit {
        width: 100%;
        background: var(--navy);
        color: var(--white);
        border: none;
        border-radius: 10px;
        padding: 0.8rem;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.9rem;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.2s, transform 0.15s, box-shadow 0.2s;
        box-shadow: 0 4px 18px rgba(13, 33, 55, 0.18);
        letter-spacing: 0.02em;
        margin-bottom: 0.65rem;
    }

    .btn-submit:hover {
        background: var(--blue);
        transform: translateY(-1px);
        box-shadow: 0 6px 22px rgba(26, 107, 191, 0.25);
    }

    .btn-cancel {
        display: block;
        width: 100%;
        text-align: center;
        background: transparent;
        color: var(--text-muted);
        border: 1.5px solid var(--border);
        border-radius: 10px;
        padding: 0.7rem;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.88rem;
        font-weight: 500;
        text-decoration: none;
        transition: border-color 0.15s, color 0.15s, background 0.15s;
    }

    .btn-cancel:hover {
        border-color: var(--navy);
        color: var(--navy);
        background: var(--blue-pale);
    }

    /* ── Footer note ── */
    .form-footer-note {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.4rem;
        margin-top: 1.75rem;
        font-size: 0.78rem;
        color: var(--text-muted);
        font-weight: 300;
    }

    .form-footer-note svg {
        width: 13px;
        height: 13px;
        color: var(--blue);
    }

    /* ── Two-col grid ── */
    .field-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
    }

    @media (max-width: 540px) {
        .field-row { grid-template-columns: 1fr; }
    }
</style>

<div class="form-page">
<div class="container">
<div class="row justify-content-center">
<div class="col-lg-7 col-md-9">

    {{-- Back link --}}
    <a href="{{ route('home') }}" class="back-link">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="15 18 9 12 15 6"/>
        </svg>
        Kembali ke Riwayat Donasi
    </a>

    {{-- Heading --}}
    <div class="page-eyebrow"><span></span> Form Donasi</div>
    <h2 class="page-title">Lengkapi Data Donasi</h2>
    <p class="page-subtitle">Isi form berikut dengan data yang benar untuk memproses donasi Anda</p>

    {{-- Form card --}}
    <div class="form-card">
        <div style="padding: 2rem 2rem 2.25rem;">

            {{-- Error --}}
            @if ($errors->any())
            <div class="error-box">
                <ul>
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form action="{{ route('store') }}" method="POST">
                @csrf

                {{-- Section: Donatur --}}
                <div class="section-label">Informasi Donatur</div>

                <div class="field-group">
                    <label class="field-label">Nama Lengkap</label>
                    <input type="text" name="nama_donatur" class="field-input"
                           placeholder="Contoh: Budi Sudarsono"
                           value="{{ old('nama_donatur') }}" required>
                </div>

                <div class="field-row">
                    <div class="field-group">
                        <label class="field-label">Email</label>
                        <input type="email" name="email" class="field-input"
                               placeholder="nama@email.com"
                               value="{{ old('email') }}" required>
                    </div>
                    <div class="field-group">
                        <label class="field-label">Nomor WhatsApp</label>
                        <input type="text" name="no_hp" class="field-input"
                               placeholder="0812xxxxxx"
                               value="{{ old('no_hp') }}" required>
                    </div>
                </div>

                <hr class="form-divider">

                {{-- Section: Donasi --}}
                <div class="section-label">Detail Donasi</div>

                <div class="field-group">
                    <label class="field-label">Kategori Donasi</label>
                    <select name="kategori_id" class="field-input" required>
                        <option value="">Pilih kategori donasi...</option>
                        @foreach($categories as $item)
                        <option value="{{ $item->id }}" {{ old('kategori_id') == $item->id ? 'selected' : '' }}>
                            {{ $item->nama_kategori }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="field-group">
                    <label class="field-label">Nominal Donasi</label>
                    <div class="input-prefix-wrap">
                        <span class="input-prefix">Rp</span>
                        <input type="number" name="nominal" class="field-input"
                               placeholder="50.000" min="1"
                               value="{{ old('nominal') }}" required>
                    </div>
                </div>

                <div class="field-group">
                    <label class="field-label">
                        Pesan / Doa
                        <span class="optional">(opsional)</span>
                    </label>
                    <textarea name="pesan" class="field-input"
                              rows="3"
                              placeholder="Tuliskan pesan atau doa untuk penerima donasi...">{{ old('pesan') }}</textarea>
                </div>

                {{-- Actions --}}
                <div style="margin-top: 1.75rem;">
                    <button type="submit" class="btn-submit">Kirim Donasi</button>
                    <a href="{{ route('home') }}" class="btn-cancel">Batal</a>
                </div>

            </form>
        </div>
    </div>

    {{-- Footer note --}}
    <div class="form-footer-note">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
        </svg>
        Data Anda diproses secara aman dan transparan
    </div>

</div>
</div>
</div>
</div>

@endsection