<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WebController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function katalog()
    {
        $sepatu = [
            ['id' => 1, 'nama' => 'NB 574 Unisex', 'harga' => 'Rp1.800.000', 'gambar' => 'nb574.jpg'],
            ['id' => 2, 'nama' => 'NB 990', 'harga' => 'Rp4.500.000', 'gambar' => 'nb990.jpg'],
            ['id' => 3, 'nama' => 'NB Fresh Foam', 'harga' => 'Rp1.300.000', 'gambar' => 'nbfresh.jpg'],
        ];
        return view('katalog', compact('sepatu'));
    }

    public function detail($id)
    {
        $sepatu = [
            1 => ['nama' => 'NB 574 Unisex', 'harga' => 'Rp1.800.000', 'deskripsi' => 'Sepatu klasik dengan desain timeless.', 'gambar' => 'nb574.jpg'],
            2 => ['nama' => 'NB 990', 'harga' => 'Rp4.500.000', 'deskripsi' => 'Sepatu premium dengan kenyamanan maksimal.', 'gambar' => 'nb990.jpg'],
            3 => ['nama' => 'NB Fresh Foam', 'harga' => 'Rp1.300.000', 'deskripsi' => 'Sepatu lari dengan bantalan empuk.', 'gambar' => 'nbfresh.jpg'],
        ];

        return view('detail', ['sepatu' => $sepatu[$id]]);
    }
}
