@extends('layouts.app')

@section('content')
<section class="hero-section">
    <div class="container hero-grid">
        <div class="hero-content">
            <h1>Website Profil Praktikan Berbasis Laravel</h1>
            <p>
                Website ini dibuat untuk memenuhi tugas praktikum 6 dengan menerapkan konsep MVC melalui Model, Controller, dan Blade View
            </p>

            <div class="identity-box">
                <div>
                    <span>Nama Praktikan</span>
                    <strong>{{ $praktikan['nama'] }}</strong>
                </div>
                <div>
                    <span>NIM</span>
                    <strong>{{ $praktikan['nim'] }}</strong>
                </div>
            </div>

            <div class="hero-actions">
                <a href="{{ route('profil') }}" class="btn btn-primary">Lihat Profil</a>
            </div>
        </div>

        <div class="hero-card">
            <img src="{{ asset($praktikan['gambar']) }}" alt="Gambar profil {{ $praktikan['nama'] }}">
            <h2>{{ $praktikan['nama'] }}</h2>
            <p>{{ $praktikan['prodi'] }}</p>
        </div>
    </div>
</section>
@endsection
