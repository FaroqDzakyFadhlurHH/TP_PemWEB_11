<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;

class MahasiswaController extends Controller
{
    public function index()
    {
        return view('mahasiswa.form');
    }

    public function simpan(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'nim'  => 'required|string|max:20',
        ]);

        Mahasiswa::simpan(
            $validated['nama'],
            $validated['nim']
        );

        return redirect()
            ->route('mahasiswa.hasil')
            ->with('success', 'Data berhasil disimpan!');
    }

    public function hasil()
    {
        $mahasiswa = Mahasiswa::ambil();

        if (!$mahasiswa) {
            return redirect()
                ->route('mahasiswa.form')
                ->with('error', 'Silakan masukkan data terlebih dahulu.');
        }

        return view('mahasiswa.hasil', compact('mahasiswa'));
    }
    public function reset()
    {
        Mahasiswa::hapus();

        return redirect()
            ->route('mahasiswa.form')
            ->with('success', 'Data session berhasil dihapus.');
    }
}
