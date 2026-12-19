<?php

namespace App\Http\Controllers;

use App\Models\LokasiArsip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LokasiArsipController extends Controller
{
    private const KOLOM = ['nomor_rak', 'no_tingkat', 'no_box_file'];

    public function index()
    {
        return view('lokasi.kelola', ['daftarRak' => LokasiArsip::daftarRak()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'parent_id' => ['nullable', 'integer', 'exists:lokasi_arsip,id'],
            'nomor' => ['required', 'string', 'max:30'],
        ], ['nomor.required' => 'Nomor wajib diisi.']);

        $induk = isset($data['parent_id']) ? LokasiArsip::findOrFail($data['parent_id']) : null;

        abort_if($induk?->jenis === 'box', 422);

        $nomor = trim($data['nomor']);
        $this->pastikanUnik($induk?->id, $nomor);

        LokasiArsip::create([
            'parent_id' => $induk?->id,
            'jenis' => match ($induk?->jenis) {
                null => 'rak',
                'rak' => 'tingkat',
                default => 'box',
            },
            'nomor' => $nomor,
        ]);

        return back()->with('success', 'Lokasi berhasil ditambahkan.');
    }

    public function update(Request $request, LokasiArsip $lokasi)
    {
        $data = $request->validate(
            ['nomor' => ['required', 'string', 'max:30']],
            ['nomor.required' => 'Nomor wajib diisi.']
        );

        $nomor = trim($data['nomor']);
        $this->pastikanUnik($lokasi->parent_id, $nomor, $lokasi->id);

        DB::transaction(function () use ($lokasi, $nomor) {
            $jalur = $lokasi->jalur();
            $kolom = self::KOLOM[count($jalur) - 1];
            $ids = $this->dokumenDi($jalur)->pluck('id');

            DB::table('dokumen')->whereIn('id', $ids)->update([$kolom => $nomor]);

            foreach (DB::table('dokumen')->whereIn('id', $ids)->get() as $d) {
                $teks = collect(['Rak' => $d->nomor_rak, 'Tingkat' => $d->no_tingkat, 'Box' => $d->no_box_file])
                    ->filter(fn ($nilai) => filled($nilai))
                    ->map(fn ($nilai, $nama) => $nama.' '.$nilai)
                    ->implode(' / ');

                DB::table('dokumen')->where('id', $d->id)->update(['lokasi_arsip_fisik' => $teks]);
            }

            $lokasi->update(['nomor' => $nomor]);
        });

        return back()->with('success', 'Lokasi berhasil diubah.');
    }

    public function destroy(LokasiArsip $lokasi)
    {
        $jumlah = $this->dokumenDi($lokasi->jalur())
            ->whereNull('deleted_at')
            ->where('status', '!=', 'pemusnahan')
            ->count();

        if ($jumlah > 0) {
            return back()->with('error', "Tidak bisa dihapus, masih ada {$jumlah} dokumen di lokasi ini. Pindahkan dulu dokumennya.");
        }

        $lokasi->delete();

        return back()->with('success', 'Lokasi berhasil dihapus.');
    }

    private function dokumenDi(array $jalur)
    {
        $query = DB::table('dokumen');

        foreach ($jalur as $urutan => $nomor) {
            $query->where(self::KOLOM[$urutan], $nomor);
        }

        return $query;
    }

    private function pastikanUnik(?int $indukId, string $nomor, ?int $kecuali = null): void
    {
        $ada = LokasiArsip::where('parent_id', $indukId)
            ->where('nomor', $nomor)
            ->when($kecuali, fn ($q) => $q->where('id', '!=', $kecuali))
            ->exists();

        if ($ada) {
            throw ValidationException::withMessages(['nomor' => "Nomor {$nomor} sudah ada."]);
        }
    }
}