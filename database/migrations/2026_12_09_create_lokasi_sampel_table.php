<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lokasi_sampel', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->nullable()->constrained('lokasi_sampel')->cascadeOnDelete();
            $table->string('jenis', 20);
            $table->string('nomor', 100);
            $table->timestamps();
            $table->index(['parent_id', 'nomor']);
        });

        $this->isiDariSampel();
    }

    public function down(): void
    {
        Schema::dropIfExists('lokasi_sampel');
    }

    private function isiDariSampel(): void
    {
        $sekarang = now();
        $ruang = [];
        $rak = [];
        $tingkat = [];

        $buat = fn ($induk, $jenis, $nomor) => DB::table('lokasi_sampel')->insertGetId([
            'parent_id' => $induk,
            'jenis' => $jenis,
            'nomor' => $nomor,
            'created_at' => $sekarang,
            'updated_at' => $sekarang,
        ]);

        $baris = DB::table('sampel')
            ->select('nama_ruang_arsip', 'nomor_ruang_arsip', 'nomor_tingkat_arsip')
            ->whereNotNull('nama_ruang_arsip')
            ->where('nama_ruang_arsip', '!=', '')
            ->whereNotNull('nomor_ruang_arsip')
            ->where('nomor_ruang_arsip', '!=', '')
            ->groupBy('nama_ruang_arsip', 'nomor_ruang_arsip', 'nomor_tingkat_arsip')
            ->get();

        foreach ($baris as $item) {
            $namaRuang = trim($item->nama_ruang_arsip);
            $nomorRak = trim($item->nomor_ruang_arsip);
            $nomorTingkat = trim((string) $item->nomor_tingkat_arsip);

            $ruang[$namaRuang] ??= $buat(null, 'ruang', $namaRuang);

            $kunciRak = $namaRuang."\n".$nomorRak;
            $rak[$kunciRak] ??= $buat($ruang[$namaRuang], 'rak', $nomorRak);

            if ($nomorTingkat !== '') {
                $kunciTingkat = $kunciRak."\n".$nomorTingkat;
                $tingkat[$kunciTingkat] ??= $buat($rak[$kunciRak], 'tingkat', $nomorTingkat);
            }
        }
    }
};