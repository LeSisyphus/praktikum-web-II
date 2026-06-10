@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto bg-white rounded-2xl shadow p-6">
    <h1 class="text-2xl font-bold mb-6">Edit Buku</h1>

    <form action="{{ route('buku.update', $buku) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block mb-1 font-medium">Judul</label>
            <input type="text" name="judul" value="{{ old('judul', $buku->judul) }}"
                   class="w-full border rounded-lg px-3 py-2">
            @error('judul')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block mb-1 font-medium">Penulis</label>
            <input type="text" name="penulis" value="{{ old('penulis', $buku->penulis) }}"
                   class="w-full border rounded-lg px-3 py-2">
            @error('penulis')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block mb-1 font-medium">Penerbit</label>
            <input type="text" name="penerbit" value="{{ old('penerbit', $buku->penerbit) }}"
                   class="w-full border rounded-lg px-3 py-2">
            @error('penerbit')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block mb-1 font-medium">Tahun Terbit</label>
            <input type="number" name="tahun_terbit" value="{{ old('tahun_terbit', $buku->tahun_terbit) }}"
                   class="w-full border rounded-lg px-3 py-2">
            @error('tahun_terbit')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex gap-2">
            <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                Update
            </button>

            <a href="{{ route('buku.index') }}"
               class="bg-slate-200 text-slate-700 px-4 py-2 rounded-lg hover:bg-slate-300">
                Kembali
            </a>
        </div>
    </form>
</div>
@endsection