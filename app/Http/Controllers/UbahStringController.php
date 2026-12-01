<?php

namespace App\Http\Controllers;

use App\Models\UbahString;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class UbahStringController extends Controller
{
  /**
   * Display a listing of the resource.
   */
  public function index()
  {
    // return response()->json([
    //   'String jadi huruf besar: ' => 'sdf'
    // ]);
  }

  public function store(Request $request)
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

  public function show(UbahString $ubahString)
  {
    //
  }

  /**
   * Show the form for editing the specified resource.
   */
  public function edit(UbahString $ubahString)
  {
    //
  }

  /**
   * Update the specified resource in storage.
   */
  public function update(Request $request, UbahString $ubahString)
  {
    //
  }

  /**
   * Remove the specified resource from storage.
   */
  public function destroy(UbahString $ubahString)
  {
    //
  }
}
