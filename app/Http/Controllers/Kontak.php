<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class Kontak extends Controller
{
    public function index(Request $request) {
        return view('kontak');
    }

    public function kirim(Request $request) {

        $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email',
            'no_hp' => 'required|numeric',
            'pesan' => 'required|string|max:255',
        ]);
        
        $nama = $request->nama;
        $email = $request->email;
        $no_hp = $request->no_hp;
        $pesan = $request->pesan;

        $text = "Nama: $nama\nEmail: $email\nNo. HP: $no_hp\nPesan: $pesan";
        $no_tujuan = "62895385026209";
        $url = "https://api.whatsapp.com/send?phone=$no_tujuan&text=" . urlencode($text);

        return redirect()->away($url);
    }
}

