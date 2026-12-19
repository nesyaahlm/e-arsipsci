<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lokasi_arsip', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->nullable()->constrained('lokasi_arsip')->cascadeOnDelete();
            $table->string('jenis', 10);
            $table->string('nomor', 30);
            $table->timestamps();
        });

        $lama = DB::table('dokumen')->select('nomor_rak', 'no_tingkat', 'no_box_file')->distinct()->get();

        foreach ($lama as $baris) {
            $induk = null;

            foreach (['rak' => $baris->nomor_rak, 'tingkat' => $baris->no_tingkat, 'box' => $baris->no_box_file] as $jenis => $nomor) {
                if (blank($nomor) || $nomor === '-') {
                    break;
                }

                $kunci = ['parent_id' => $induk, 'jenis' => $jenis, 'nomor' => $nomor];
                $induk = DB::table('lokasi_arsip')->where($kunci)->value('id')
                    ?? DB::table('lokasi_arsip')->insertGetId($kunci + ['created_at' => now(), 'updated_at' => now()]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('lokasi_arsip');
    }
};