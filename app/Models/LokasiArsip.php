<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LokasiArsip extends Model
{
    protected $table = 'lokasi_arsip';

    protected $fillable = ['parent_id', 'jenis', 'nomor'];

    public function induk()
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public static function daftarRak()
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
        return self::daftarRak()->map(fn ($rak) => [
            'nomor' => $rak->nomor,
            'tingkat' => $rak->anak->map(fn ($tingkat) => [
                'nomor' => $tingkat->nomor,
                'box' => $tingkat->anak->pluck('nomor')->all(),
            ])->all(),
        ])->all();
    }

    public function jalur(): array
    {
        return $this->induk ? [...$this->induk->jalur(), $this->nomor] : [$this->nomor];
    }
}