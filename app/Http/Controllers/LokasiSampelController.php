<?php

namespace App\Http\Controllers;

use App\Models\LokasiSampel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LokasiSampelController extends Controller
{
    private const KOLOM = ['nama_ruang_arsip', 'nomor_ruang_arsip', 'nomor_tingkat_arsip'];

    public function index()
    {
        return view('lokasi.kelola-sampel', ['daftarRuang' => LokasiSampel::daftarRuang()]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'parent_id' => ['nullable', 'integer', 'exists:lokasi_sampel,id'],
        ]);

        $induk = $request->filled('parent_id')
            ? LokasiSampel::findOrFail($request->input('parent_id'))
            : null;

        abort_if($induk?->jenis === 'tingkat', 422);

        $data = $request->validate(
            ['nomor' => ['required', 'string', 'max:'.($induk ? 50 : 100)]],
            [
                'nomor.required' => 'Nomor wajib diisi.',
                'nomor.max' => 'Teks terlalu panjang.',
            ]
        );

        $nomor = trim($data['nomor']);
        $this->pastikanUnik($induk?->id, $nomor);

        LokasiSampel::create([
            'parent_id' => $induk?->id,
            'jenis' => match ($induk?->jenis) {
                null => 'ruang',
                'ruang' => 'rak',
                default => 'tingkat',
            },
            'nomor' => $nomor,
        ]);

        return back()->with('success', 'Lokasi sampel berhasil ditambahkan.');
    }

    public function update(Request $request, LokasiSampel $lokasiSampel)
    {
        $data = $request->validate(
            ['nomor' => ['required', 'string', 'max:'.($lokasiSampel->jenis === 'ruang' ? 100 : 50)]],
            [
                'nomor.required' => 'Nomor wajib diisi.',
                'nomor.max' => 'Teks terlalu panjang.',
            ]
        );

        $nomor = trim($data['nomor']);
        $this->pastikanUnik($lokasiSampel->parent_id, $nomor, $lokasiSampel->id);

        DB::transaction(function () use ($lokasiSampel, $nomor) {
            $jalur = $lokasiSampel->jalur();
            $kolom = self::KOLOM[count($jalur) - 1];

            $this->sampelDi($jalur)->update([$kolom => $nomor]);
            $lokasiSampel->update(['nomor' => $nomor]);
        });

        return back()->with('success', 'Lokasi sampel berhasil diubah.');
    }

    public function destroy(LokasiSampel $lokasiSampel)
    {
        $jumlah = $this->sampelDi($lokasiSampel->jalur())
            ->where('status', '!=', 'pemusnahan')
            ->count();

        if ($jumlah > 0) {
            return back()->with('error', "Tidak bisa dihapus, masih ada {$jumlah} sampel di lokasi ini. Pindahkan dulu sampelnya.");
        }

        $lokasiSampel->delete();

        return back()->with('success', 'Lokasi sampel berhasil dihapus.');
    }

    private function sampelDi(array $jalur)
    {
        $query = DB::table('sampel');

        foreach ($jalur as $urutan => $nomor) {
            $query->where(self::KOLOM[$urutan], $nomor);
        }

        return $query;
    }

    private function pastikanUnik(?int $indukId, string $nomor, ?int $kecuali = null): void
    {
        $ada = LokasiSampel::where('parent_id', $indukId)
            ->where('nomor', $nomor)
            ->when($kecuali, fn ($q) => $q->where('id', '!=', $kecuali))
            ->exists();

        if ($ada) {
            throw ValidationException::withMessages(['nomor' => "{$nomor} sudah ada."]);
        }
    }
}