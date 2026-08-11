<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('master_table', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->default(DB::raw('gen_random_uuid()'))->unique();
            $table->string('objectid_1')->nullable();
            $table->string('objectid')->nullable();
            $table->string('join_count')->nullable();
            $table->string('target_fid')->nullable();
            $table->string('x')->nullable();
            $table->string('y')->nullable();
            $table->string('nomor_urut')->nullable();
            $table->string('nama_lengk')->nullable();
            $table->string('jenis_kela')->nullable();
            $table->string('nomor_ktp')->nullable();
            $table->string('nomor_kk')->nullable();
            $table->string('jumlah_kk')->nullable();
            $table->string('alamat')->nullable();
            $table->string('umur')->nullable();
            $table->string('pendidikan')->nullable();
            $table->string('sektor_pek')->nullable();
            $table->string('besar_peng')->nullable();
            $table->string('status_kep')->nullable();
            $table->string('aset_rumah')->nullable();
            $table->string('status_k_1')->nullable();
            $table->string('aset_tanah')->nullable();
            $table->string('sumber_pen')->nullable();
            $table->string('bantuan_pe')->nullable();
            $table->string('jenis_kawa')->nullable();
            $table->string('fungsi__rt')->nullable();
            $table->string('fondasi')->nullable();
            $table->string('sloof')->nullable();
            $table->string('kolom')->nullable();
            $table->string('ring_balok')->nullable();
            $table->string('rangka_ata')->nullable();
            $table->string('jendela')->nullable();
            $table->string('ventilasi')->nullable();
            $table->string('plafon')->nullable();
            $table->string('material_l')->nullable();
            $table->string('kondisi_la')->nullable();
            $table->string('material_d')->nullable();
            $table->string('kondisi_di')->nullable();
            $table->string('material_p')->nullable();
            $table->string('kondisi_pe')->nullable();
            $table->string('sumber_air')->nullable();
            $table->string('jarak_ke_p')->nullable();
            $table->string('fasilitas')->nullable();
            $table->string('jenis_jamb')->nullable();
            $table->string('tpa_tinja')->nullable();
            $table->string('luas_rumah')->nullable();
            $table->string('jumlah_pen')->nullable();
            $table->string('rasio_luas')->nullable();
            $table->string('rt')->nullable();
            $table->string('rw')->nullable();
            $table->string('shape_length')->nullable();
            $table->string('shape_area')->nullable();
            $table->string('kecamatan')->nullable();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('master_table');
    }
};
