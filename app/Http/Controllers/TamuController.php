<?php

namespace App\Http\Controllers;
use App\Models\Tamu;
use Illuminate\Http\Request;

class TamuController extends Controller
{
    // Tampilkan form input
    public function formTamu()
    {
        return view('formTamu');
    }

    // Simpan data dari form
    public function simpanTamu(Request $request)
    {
        Tamu::create([
            'nama' => $request->nama,
            'nomorKamar' => $request->nomorKamar,
            'tanggalin' => $request->tanggalin,
            'tanggalout' => $request->tanggalout,
            'statusPembayaran' => $request->statusPembayaran,
        ]);

        return "Data Tamu berhasil disimpan!";
    }

    // Tampilkan daftar mahasiswa
    public function daftarTamu()
    {
        $data = Tamu::all();
        return view('tamu', ['tamu' => $data]);
    }
}