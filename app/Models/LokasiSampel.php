<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

class LokasiSampel extends Model
{
    protected $table = 'lokasi_sampel';

    protected $fillable = ['parent_id', 'jenis', 'nomor'];

    public function induk()
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public static function daftarRuang()
    {
        $semua = self::all()->sortBy('nomor', SORT_NATURAL)->groupBy(fn ($l) => $l->parent_id ?? 0);

        $susun = function ($indukId) use (&$susun, $semua) {
            return $semua->get($indukId, collect())
                ->map(fn ($l) => $l->setRelation('anak', $susun($l->id)))
                ->values();
        };

        return $susun(0);
    }

    public static function pohon(): array
    {
        return self::daftarRuang()->map(fn ($ruang) => [
            'nomor' => $ruang->nomor,
            'rak' => $ruang->anak->map(fn ($rak) => [
                'nomor' => $rak->nomor,
                'tingkat' => $rak->anak->pluck('nomor')->all(),
            ])->all(),
        ])->all();
    }

    public function jalur(): array
    {
        return $this->induk ? [...$this->induk->jalur(), $this->nomor] : [$this->nomor];
    }

    public static function pastikanValid(array $data, ?Sampel $lama = null): void
    {
        $ruang = trim((string) ($data['nama_ruang_arsip'] ?? ''));
        $rak = trim((string) ($data['nomor_ruang_arsip'] ?? ''));
        $tingkat = trim((string) ($data['nomor_tingkat_arsip'] ?? ''));

        if (
            $lama
            && trim((string) $lama->nama_ruang_arsip) === $ruang
            && trim((string) $lama->nomor_ruang_arsip) === $rak
            && trim((string) $lama->nomor_tingkat_arsip) === $tingkat
        ) {
            return;
        }

        $nodeRuang = collect(self::pohon())->first(fn ($n) => $n['nomor'] === $ruang);

        if (! $nodeRuang) {
            throw ValidationException::withMessages([
                'nama_ruang_arsip' => 'Nama ruang tidak terdaftar di Lokasi Sampel.',
            ]);
        }

        $nodeRak = collect($nodeRuang['rak'])->first(fn ($n) => $n['nomor'] === $rak);

        if (! $nodeRak) {
            throw ValidationException::withMessages([
                'nomor_ruang_arsip' => 'Nomor rak tidak terdaftar pada ruang yang dipilih.',
            ]);
        }

        if ($tingkat === '') {
            if ($nodeRak['tingkat'] !== []) {
                throw ValidationException::withMessages([
                    'nomor_tingkat_arsip' => 'Nomor tingkat wajib dipilih.',
                ]);
            }

            return;
        }

        if (! in_array($tingkat, $nodeRak['tingkat'], true)) {
            throw ValidationException::withMessages([
                'nomor_tingkat_arsip' => 'Nomor tingkat tidak terdaftar pada rak yang dipilih.',
            ]);
        }
    }
}