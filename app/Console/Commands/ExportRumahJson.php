<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

#[Signature('app:export-rumah-json')]
#[Description('Command description')]
class ExportRumahJson extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $data = DB::table('master_table')->get();

        $res = [];
        foreach ($data as $key => $value) {
            $update = DB::table('master_table')->where('id', '=', $value->id)->update([
                "objectid_1" => trim($value->objectid_1),
                "objectid" => trim($value->objectid),
                "join_count" => trim($value->join_count),
                "target_fid" => trim($value->target_fid),
                "x" => (float) str_replace(',', '.', trim($value->x)),
                "y" => (float) str_replace(',', '.', trim($value->y)),
                "nomor_urut" => trim($value->nomor_urut),
                "nama_lengk" => trim($value->nama_lengk),
                "jenis_kela" => trim($value->jenis_kela),
                "nomor_ktp" => trim($value->nomor_ktp),
                "nomor_kk" => trim($value->nomor_kk),
                "jumlah_kk" => trim($value->jumlah_kk),
                "alamat" => trim($value->alamat),
                "umur" => trim($value->umur),
                "pendidikan" => trim($value->pendidikan),
                "sektor_pek" => trim($value->sektor_pek),
                "besar_peng" => trim($value->besar_peng),
                "status_kep" => trim($value->status_kep),
                "aset_rumah" => trim($value->aset_rumah),
                "status_k_1" => trim($value->status_k_1),
                "aset_tanah" => trim($value->aset_tanah),
                "sumber_pen" => trim($value->sumber_pen),
                "bantuan_pe" => trim($value->bantuan_pe),
                "jenis_kawa" => trim($value->jenis_kawa),
                "fungsi__rt" => trim($value->fungsi__rt),
                "fondasi" => trim($value->fondasi),
                "sloof" => trim($value->sloof),
                "kolom" => trim($value->kolom),
                "ring_balok" => trim($value->ring_balok),
                "rangka_ata" => trim($value->rangka_ata),
                "jendela" => trim($value->jendela),
                "ventilasi" => trim($value->ventilasi),
                "plafon" => trim($value->plafon),
                "material_l" => trim($value->material_l),
                "kondisi_la" => trim($value->kondisi_la),
                "material_d" => trim($value->material_d),
                "kondisi_di" => trim($value->kondisi_di),
                "material_p" => trim($value->material_p),
                "kondisi_pe" => trim($value->kondisi_pe),
                "sumber_air" => trim($value->sumber_air),
                "jarak_ke_p" => trim($value->jarak_ke_p),
                "fasilitas" => trim($value->fasilitas),
                "jenis_jamb" => trim($value->jenis_jamb),
                "tpa_tinja" => trim($value->tpa_tinja),
                "luas_rumah" => trim($value->luas_rumah),
                "jumlah_pen" => trim($value->jumlah_pen),
                "rasio_luas" => trim($value->rasio_luas),
                "rt" => trim($value->rt),
                "rw" => trim($value->rw),
                "shape_length" => trim($value->shape_length),
                "shape_area" => trim($value->shape_area),
                "kecamatan" => trim($value->kecamatan),
            ]);
        }

        $data = DB::table('master_table')->get();

        File::put(
            storage_path('app/public/rumah.json'),
            $data->toJson(
                JSON_PRETTY_PRINT
                    | JSON_UNESCAPED_UNICODE
                    | JSON_UNESCAPED_SLASHES
                    | JSON_THROW_ON_ERROR
            )
        );

        $this->info('Export success!');
    }
}
