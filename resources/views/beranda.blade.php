@extends('layout.app')

@section('content')

<div class="container text-center">

    {{-- Hero Section dengan warna biru langit cerah --}}
    <div class="hero-section rounded-3 shadow-sm mb-5 p-5" style="background: linear-gradient(135deg, #e3f2fd 0%, #bbdef5 100%);">
        <h1 class="display-4 fw-bold" style="color: #0a4b7a;">Bantu Sesama, Ubah Dunia</h1>

        <p class="lead" style="color: #1e5a88;">
            Platform donasi digital yang aman, transparan, dan terpercaya
            untuk menyalurkan kebaikan Anda.
        </p>

        <a href="{{ route('create') }}"
           class="btn btn-primary btn-lg px-5 mt-3 fw-bold shadow-sm"
           style="background-color: #1976d2; border-color: #1976d2;">
           Donasi Sekarang
        </a>
    </div>

    {{-- Cards fitur dengan aksen biru lembut --}}
    <div class="row text-start mt-5 g-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3 h-100" style="border-top: 4px solid #42a5f5;">
                <h3 style="color: #0d47a1;">Mudah</h3>
                <p class="text-secondary">
                    Isi data singkat, pilih kategori, dan kirim donasi Anda
                    dalam hitungan menit.
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3 h-100" style="border-top: 4px solid #42a5f5;">
                <h3 style="color: #0d47a1;">Transparan</h3>
                <p class="text-secondary">
                    Semua donasi yang masuk tercatat secara sistematis
                    dalam laporan riwayat donasi.
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3 h-100" style="border-top: 4px solid #42a5f5;">
                <h3 style="color: #0d47a1;">Bermanfaat</h3>
                <p class="text-secondary">
                    Pilih kategori yang tepat untuk memastikan donasi
                    Anda sampai ke pihak yang membutuhkan.
                </p>
            </div>
        </div>

    </div>

</div>

@endsection