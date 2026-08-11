<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DummyController extends BaseController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $x = [
            'OBJECTID_1',
            'OBJECTID',
            'Join_Count',
            'TARGET_FID',
            'X',
            'Y',
            'Nomor_Urut',
            'Nama_Lengk',
            'Jenis_kela',
            'Nomor_KTP',
            'Nomor_KK',
            'Jumlah_KK',
            'Alamat',
            'Umur',
            'Pendidikan',
            'Sektor_Pek',
            'Besar_peng',
            'Status_kep',
            'Aset_rumah',
            'Status_k_1',
            'Aset_tanah',
            'Sumber_pen',
            'Bantuan_pe',
            'Jenis_kawa',
            'Fungsi__RT',
            'Fondasi',
            'Sloof',
            'Kolom',
            'Ring_balok',
            'Rangka_ata',
            'Jendela',
            'Ventilasi',
            'Plafon',
            'Material_l',
            'Kondisi_la',
            'Material_D',
            'Kondisi_Di',
            'Material_p',
            'Kondisi_pe',
            'Sumber_air',
            'Jarak_ke_p',
            'Fasilitas',
            'Jenis_jamb',
            'TPA_tinja',
            'Luas_rumah',
            'Jumlah_pen',
            'Rasio_luas',
            'RT',
            'RW',
            'Shape_Length',
            'Shape_Area',
            'Kecamatan',
        ];

        $xx = [];
        foreach ($x as $key => $value) {
            $xx[] = strtolower($value);
        }
        dd($xx);
        return $this->sendResponse([], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        return $this->sendResponse([], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return $this->sendResponse([], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        return $this->sendResponse([], 202);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        return $this->sendResponse(null, 203);
    }
}
