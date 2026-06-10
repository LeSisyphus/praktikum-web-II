<?php

namespace App\Http\Controllers;

use App\Models\Praktikan;

class PraktikumController extends Controller
{
    public function beranda()
    {
        return view('pages.beranda', [
            'title' => 'Beranda',
            'praktikan' => Praktikan::biodata(),
        ]);
    }

    public function profil()
    {
        return view('pages.profil', [
            'title' => 'Profil',
            'praktikan' => Praktikan::biodata(),
            'pengalaman' => Praktikan::pengalaman(),
        ]);
    }

    public function detailPengalaman(string $slug)
    {
        $pengalaman = Praktikan::findPengalaman($slug);

        if (! $pengalaman) {
            abort(404);
        }

        return view('pages.detail-pengalaman', [
            'title' => $pengalaman['judul'],
            'pengalaman' => $pengalaman,
        ]);
    }
}
