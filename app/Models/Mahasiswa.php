<?php

namespace App\Models;

use Illuminate\Support\Facades\Session;

class Mahasiswa
{
       public static function simpan($nama, $nim)
    {
        Session::put('mahasiswa', [
            'nama' => $nama,
            'nim'  => $nim
        ]);
    }

      public static function ambil()
    {
        $data = Session::get('mahasiswa');

        return is_array($data) ? $data : null;
    }

    public static function hapus()
    {
        Session::forget('mahasiswa');
    }
}
