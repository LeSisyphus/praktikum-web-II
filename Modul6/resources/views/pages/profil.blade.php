@extends('layouts.app')

@section('content')
<section class="page-header">
    <div class="container">
        <h1>{{ $praktikan['nama'] }}</h1>
        <p>{{ $praktikan['deskripsi'] }}</p>
    </div>
</section>

<section class="section profile-section">
    <div class="container profile-grid">
        <aside class="profile-card">
            <img src="{{ asset($praktikan['gambar']) }}" alt="Gambar profil {{ $praktikan['nama'] }}">
            <h2>{{ $praktikan['nama'] }}</h2>
            <p>{{ $praktikan['email'] }}</p>
        </aside>

        <div class="profile-detail">
            <div class="detail-card">
                <h2>Biodata</h2>
                <div class="biodata-list">
                    <div>
                        <span>Nama Lengkap</span>
                        <strong>{{ $praktikan['nama'] }}</strong>
                    </div>
                    <div>
                        <span>NIM</span>
                        <strong>{{ $praktikan['nim'] }}</strong>
                    </div>
                    <div>
                        <span>Asal Prodi</span>
                        <strong>{{ $praktikan['prodi'] }}</strong>
                    </div>
                </div>
            </div>

            <div class="detail-card two-column-card">
                <div>
                    <h2>Hobi</h2>
                    <div class="tag-list">
                        @foreach ($praktikan['hobi'] as $hobi)
                            <span>{{ $hobi }}</span>
                        @endforeach
                    </div>
                </div>
                <div>
                    <h2>Skill</h2>
                    <div class="tag-list">
                        @foreach ($praktikan['skill'] as $skill)
                            <span>{{ $skill }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section experience-section">
    <div class="container">
        <div class="section-heading left">
            <span class="badge">Pengalaman Kuliah</span>
            <h2>4 Kegiatan Paling Berkesan</h2>
            <p>Setiap card dapat dikik untuk membuka halaman detail pengalaman</p>
        </div>

        <div class="experience-grid">
            @foreach ($pengalaman as $item)
                <article class="experience-card">
                    <img src="{{ asset($item['gambar']) }}" alt="Dokumentasi {{ $item['judul'] }}">
                    <div class="experience-body">
                        <span>{{ $item['waktu'] }}</span>
                        <h3>{{ $item['judul'] }}</h3>
                        <p>{{ $item['ringkasan'] }}</p>
                        <a href="{{ route('pengalaman.detail', $item['slug']) }}">Baca Detail</a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endsection
