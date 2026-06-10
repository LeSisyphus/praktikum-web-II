@extends('layouts.app')

@section('content')
<section class="page-header detail-header">
    <div class="container">
        <a href="{{ route('profil') }}" class="back-link">← Kembali ke Profil</a>
        <h1>{{ $pengalaman['judul'] }}</h1>
        <p>{{ $pengalaman['waktu'] }}</p>
    </div>
</section>

<section class="section detail-section">
    <div class="container detail-grid">
        <div class="detail-image-card">
            <img src="{{ asset($pengalaman['gambar']) }}" alt="Dokumentasi {{ $pengalaman['judul'] }}">
        </div>

        <article class="detail-content-card">
            <h2>Deskripsi Kegiatan</h2>
            <p>{{ $pengalaman['deskripsi'] }}</p>

            <h2>Kesan yang Dirasakan</h2>
            <p>{{ $pengalaman['kesan'] }}</p>

            <div class="detail-meta">
                <span>Judul/Nama Kegiatan</span>
                <strong>{{ $pengalaman['judul'] }}</strong>
            </div>
            <div class="detail-meta">
                <span>Waktu</span>
                <strong>{{ $pengalaman['waktu'] }}</strong>
            </div>
        </article>
    </div>
</section>
@endsection
