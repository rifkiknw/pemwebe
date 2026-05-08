<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;

class MahasiswaController extends Controller
{
    // Menampilkan form input
    public function formmahasiswa()
    {
        return view('formmahasiswa');
    }

    // Menyimpan data
    public function simpanmahasiswa(Request $request)
    {
        Mahasiswa::create([
            'nama' => $request->nama,
            'nim' => $request->nim,
            'jurusan' => $request->jurusan
        ]);

        return redirect('/tampilmahasiswa');
    }

    // Menampilkan data
    public function tampilmahasiswa()
    {
        $data = Mahasiswa::get();

        return view('tampilmahasiswa', compact('data'));
    }
}
