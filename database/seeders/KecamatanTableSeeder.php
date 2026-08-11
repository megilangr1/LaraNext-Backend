<?php

namespace Database\Seeders;

use App\Models\Kecamatan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KecamatanTableSeeder extends Seeder
{

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'kode_kecamatan' => '010',
                'nama_kecamatan' => 'CITAMIANG',
                'keterangan' => null,
                'nama_creator' => 'Generated'
            ],
            [
                'kode_kecamatan' => '020',
                'nama_kecamatan' => 'WARUDOYONG',
                'keterangan' => null,
                'nama_creator' => 'Generated'
            ],
            [
                'kode_kecamatan' => '030',
                'nama_kecamatan' => 'GUNUNGPUYUH',
                'keterangan' => null,
                'nama_creator' => 'Generated'
            ],
            [
                'kode_kecamatan' => '040',
                'nama_kecamatan' => 'CIKOLE',
                'keterangan' => null,
                'nama_creator' => 'Generated'
            ],
            [
                'kode_kecamatan' => '050',
                'nama_kecamatan' => 'BAROS',
                'keterangan' => null,
                'nama_creator' => 'Generated'
            ],
            [
                'kode_kecamatan' => '060',
                'nama_kecamatan' => 'LEMBURSITU',
                'keterangan' => null,
                'nama_creator' => 'Generated'
            ],
            [
                'kode_kecamatan' => '070',
                'nama_kecamatan' => 'CIBEUREUM',
                'keterangan' => null,
                'nama_creator' => 'Generated'
            ],
        ];

        try {
            foreach ($data as $key => $value) {
                Kecamatan::firstOrCreate([
                    'kode_kecamatan' => $value['kode_kecamatan']
                ], [
                    'nama_kecamatan' => $value['nama_kecamatan'],
                    'keterangan' => $value['keterangan'],
                    'nama_creator' => $value['nama_creator'],
                ]);
            }
        } catch (\Throwable $th) {
            //throw $th;
        }
    }
}
