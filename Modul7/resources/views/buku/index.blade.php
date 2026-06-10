@extends('layouts.app')

@section('content')
<div class="bg-white rounded-2xl shadow p-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold">Data Buku</h1>
            <p class="text-slate-500">Kelola data buku yang tersimpan di database.</p>
        </div>

        <a href="{{ route('buku.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
            Tambah Buku
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full border border-slate-200">
            <thead class="bg-slate-100">
                <tr>
                    <th class="border px-4 py-2 text-left">No</th>
                    <th class="border px-4 py-2 text-left">Judul</th>
                    <th class="border px-4 py-2 text-left">Penulis</th>
                    <th class="border px-4 py-2 text-left">Penerbit</th>
                    <th class="border px-4 py-2 text-left">Tahun</th>
                    <th class="border px-4 py-2 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bukus as $buku)
                    <tr>
                        <td class="border px-4 py-2">{{ $loop->iteration }}</td>
                        <td class="border px-4 py-2">{{ $buku->judul }}</td>
                        <td class="border px-4 py-2">{{ $buku->penulis }}</td>
                        <td class="border px-4 py-2">{{ $buku->penerbit }}</td>
                        <td class="border px-4 py-2">{{ $buku->tahun_terbit }}</td>
                        <td class="border px-4 py-2">
                            <div class="flex justify-center gap-2">
                                <a href="{{ route('buku.edit', $buku) }}"
                                   class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600">
                                    Edit
                                </a>

                                <form action="{{ route('buku.destroy', $buku) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="border px-4 py-6 text-center text-slate-500">
                            Belum ada data buku.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection