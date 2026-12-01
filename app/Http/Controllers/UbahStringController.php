<?php

namespace App\Http\Controllers;

use App\Models\UbahString;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class UbahStringController extends Controller
{
  public function soal1(Request $request)
  {
    $teks = $request->query('teks');

    $teks1 = Str::upper($teks);
    $teks2 = Str::lower($teks);
    $teks3 = strrev($teks);
    $teks4 = Str::replaceMatches('/./u', '$0$0', $teks);
    $teks5 = Str::ucfirst($teks);
    $teks6 = str_split($teks);

    return response()->json([
      'huruf kecil ke besar: ' => $teks1,
      'huruf besar ke kecil: ' => $teks2,
      'membalikkan kalimat: ' => $teks3,
      'duplikat huruf: ' => $teks4,
      'awal huruf jadi kapital: ' => $teks5,
      'kalimat jadi perhuruf: ' => $teks6,
    ]);
  }

 public function soal2(Request $request)
{
    $teks = strtolower(trim($request->query('teks', '')));

    $kamus = [
        'aku', 'kamu', 'dia', 'kami', 'kita', 'mereka', 'anak', 'orang', 'guru', 'murid', 'ibu', 'ayah', 'makan', 'minum', 'tidur', 'belajar', 'bermain', 'bekerja', 'membaca', 'menulis', 'sekolah', 'rumah', 'kantor', 'pasar', 'taman', 'bola', 'buku', 'meja', 'kursi', 'mobil', 'motor', 'pagi', 'siang', 'sore', 'malam', 'pergi', 'datang', 'pulang', 'di'
    ];

    $hasil = [];

    while ($teks !== '') {
        $ketemu = false;

        for ($i = 7; $i >= 1; $i--) {
            $potongan = substr($teks, 0, $i);

            if (in_array($potongan, $kamus)) {
                $hasil[] = $potongan;
                $teks = substr($teks, $i);
                $ketemu = true;
                break;
            }
        }

        if (!$ketemu) {
            $hasil[] = $teks[0];
            $teks = substr($teks, 1);
        }
    }

    return response()->json([
        'teks_asli' => $request->query('teks', ''),
        'hasil'     => $hasil
    ]);
}
}
