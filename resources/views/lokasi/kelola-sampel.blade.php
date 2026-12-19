@php
    $jumlahRuang = $daftarRuang->count();
    $jumlahRak = $daftarRuang->sum(fn ($r) => $r->anak->count());
    $jumlahTingkat = $daftarRuang->sum(fn ($r) => $r->anak->sum(fn ($k) => $k->anak->count()));
@endphp

<x-admin.layout title="Lokasi Sampel">
    <style>
        .lk-stat { background: #fff; border: 1.5px solid #cfdedb; border-radius: 16px; padding: 14px 18px; display: flex; align-items: center; gap: 14px; }
        .lk-stat__ikon { width: 44px; height: 44px; border-radius: 12px; background: #e3f1ee; color: #1f5f55; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .lk-stat__angka { font-size: 1.5rem; font-weight: 700; color: #1f5f55; line-height: 1; }
        .lk-stat__nama { font-size: .8rem; color: #6b8c87; }
        .lk-card { background: #fff; border: 1.5px solid #cfdedb; border-radius: 18px; overflow: hidden; height: 100%; display: flex; flex-direction: column; }
        .lk-card__head { background: #e3f1ee; padding: 14px 18px; display: flex; align-items: center; justify-content: space-between; gap: 10px; border-bottom: 1.5px solid #cfdedb; }
        .lk-card__judul { display: flex; align-items: center; gap: 10px; font-weight: 700; color: #1f5f55; font-size: 1.05rem; }
        .lk-card__judul small { font-weight: 500; color: #6b8c87; font-size: .78rem; }
        .lk-card__body { padding: 16px 18px; flex: 1; }
        .lk-card__foot { padding: 12px 18px; border-top: 1px dashed #cfdedb; background: #f7fcfa; }
        .lk-tingkat { border: 1px solid #dcebe7; border-radius: 14px; padding: 12px 14px; margin-bottom: 12px; background: #fcfefd; }
        .lk-tingkat__head { display: flex; align-items: center; justify-content: space-between; gap: 8px; margin-bottom: 10px; }
        .lk-tingkat__nama { font-weight: 600; color: #287a72; display: flex; align-items: center; gap: 8px; }
        .lk-tingkat__nama span { background: #afefd7; color: #1f5f55; font-size: .7rem; padding: 2px 8px; border-radius: 999px; }
        .lk-chips { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 10px; }
        .lk-chip { display: inline-flex; align-items: center; gap: 2px; background: #afefd7; color: #1f5f55; border-radius: 10px; padding: 4px 4px 4px 12px; font-size: .85rem; font-weight: 600; }
        .lk-aksi { border: 0; background: transparent; color: inherit; width: 26px; height: 26px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; opacity: .75; cursor: pointer; }
        .lk-aksi:hover { background: rgba(31, 95, 85, .15); opacity: 1; }
        .lk-aksi--hapus:hover { background: #fde8e8; color: #9b1c1c; }
        .lk-kosong { color: #8aa6a1; font-size: .85rem; margin: 0 0 10px; }
        .lk-tambah { display: flex; gap: 8px; }
        .lk-tambah input { max-width: 190px; }
        .lk-kosong-besar { text-align: center; padding: 48px 16px; background: #fff; border: 1.5px dashed #a3cfbb; border-radius: 18px; color: #6b8c87; }
    </style>

    @include('lokasi._tab')

    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold text-primary mb-1">Lokasi Sampel</h1>
            <p class="text-muted mb-0">Kelola ruang, rak, dan tingkat tempat sampel disimpan.</p>
        </div>

        <form method="POST" action="{{ route('lokasi.sampel.store') }}" class="lk-tambah">
            @csrf
            <input type="text" name="nomor" maxlength="100" class="form-control rounded-3" placeholder="Nama ruang baru" required>
            <button type="submit" class="btn btn-primary rounded-3 px-3 text-nowrap">+ Tambah Ruang</button>
        </form>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 small border-0 shadow-sm" style="background-color: #e8f5e9; color: #1e4620;" role="alert">
            <strong>Sukses!</strong> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-3 small border-0 shadow-sm" style="background-color: #fde8e8; color: #9b1c1c;" role="alert">
            <strong>Gagal!</strong> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show rounded-3 small border-0 shadow-sm" style="background-color: #fde8e8; color: #9b1c1c;" role="alert">
            {{ $errors->first() }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    <div class="row g-3 mb-4">
        @foreach ([['Ruang', $jumlahRuang, '<path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>'], ['Rak', $jumlahRak, '<rect x="3" y="3" width="18" height="18" rx="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="3" y1="15" x2="21" y2="15"/>'], ['Tingkat', $jumlahTingkat, '<polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/>']] as [$nama, $angka, $svg])
            <div class="col-12 col-md-4">
                <div class="lk-stat">
                    <div class="lk-stat__ikon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $svg !!}</svg>
                    </div>
                    <div>
                        <div class="lk-stat__angka">{{ $angka }}</div>
                        <div class="lk-stat__nama">Total {{ $nama }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    @if ($daftarRuang->isEmpty())
        <div class="lk-kosong-besar">
            <div class="fw-semibold mb-1">Belum ada ruang</div>
            <div class="small">Mulai dengan menambahkan nama ruang di kanan atas.</div>
        </div>
    @else
        <div class="row g-4">
            @foreach ($daftarRuang as $ruang)
                <div class="col-12 col-xl-6">
                    <div class="lk-card">
                        <div class="lk-card__head">
                            <div class="lk-card__judul">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                                <div>
                                    {{ $ruang->nomor }}
                                    <small class="d-block">{{ $ruang->anak->count() }} rak &middot; {{ $ruang->anak->sum(fn ($k) => $k->anak->count()) }} tingkat</small>
                                </div>
                            </div>
                            <div class="d-flex gap-1">
                                <button type="button" class="lk-aksi" title="Ubah ruang" data-edit data-url="{{ route('lokasi.sampel.update', $ruang) }}" data-nama="Ruang" data-nomor="{{ $ruang->nomor }}">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                </button>
                                <button type="button" class="lk-aksi lk-aksi--hapus" title="Hapus ruang" data-hapus data-url="{{ route('lokasi.sampel.destroy', $ruang) }}" data-nama="Ruang" data-tampil="{{ $ruang->nomor }}" data-isi="seluruh rak dan tingkat di dalamnya">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                </button>
                            </div>
                        </div>

                        <div class="lk-card__body">
                            @forelse ($ruang->anak as $rak)
                                <div class="lk-tingkat">
                                    <div class="lk-tingkat__head">
                                        <div class="lk-tingkat__nama">
                                            Rak {{ $rak->nomor }}
                                            <span>{{ $rak->anak->count() }} tingkat</span>
                                        </div>
                                        <div class="d-flex gap-1">
                                            <button type="button" class="lk-aksi" style="color:#287a72" title="Ubah rak" data-edit data-url="{{ route('lokasi.sampel.update', $rak) }}" data-nama="Rak" data-nomor="{{ $rak->nomor }}">
                                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                            </button>
                                            <button type="button" class="lk-aksi lk-aksi--hapus" style="color:#287a72" title="Hapus rak" data-hapus data-url="{{ route('lokasi.sampel.destroy', $rak) }}" data-nama="Rak" data-tampil="Rak {{ $rak->nomor }}" data-isi="seluruh tingkat di dalamnya">
                                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                            </button>
                                        </div>
                                    </div>

                                    @if ($rak->anak->isEmpty())
                                        <p class="lk-kosong">Belum ada tingkat.</p>
                                    @else
                                        <div class="lk-chips">
                                            @foreach ($rak->anak as $tingkat)
                                                <span class="lk-chip">
                                                    Tingkat {{ $tingkat->nomor }}
                                                    <button type="button" class="lk-aksi" title="Ubah tingkat" data-edit data-url="{{ route('lokasi.sampel.update', $tingkat) }}" data-nama="Tingkat" data-nomor="{{ $tingkat->nomor }}">
                                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                                    </button>
                                                    <button type="button" class="lk-aksi lk-aksi--hapus" title="Hapus tingkat" data-hapus data-url="{{ route('lokasi.sampel.destroy', $tingkat) }}" data-nama="Tingkat" data-tampil="Tingkat {{ $tingkat->nomor }}" data-isi="">
                                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                                                    </button>
                                                </span>
                                            @endforeach
                                        </div>
                                    @endif

                                    <form method="POST" action="{{ route('lokasi.sampel.store') }}" class="lk-tambah">
                                        @csrf
                                        <input type="hidden" name="parent_id" value="{{ $rak->id }}">
                                        <input type="text" name="nomor" maxlength="50" class="form-control form-control-sm rounded-3" placeholder="Nomor tingkat" required>
                                        <button type="submit" class="btn btn-sm btn-outline-primary rounded-3 text-nowrap">+ Tingkat</button>
                                    </form>
                                </div>
                            @empty
                                <p class="lk-kosong">Belum ada rak di ruang ini.</p>
                            @endforelse
                        </div>

                        <div class="lk-card__foot">
                            <form method="POST" action="{{ route('lokasi.sampel.store') }}" class="lk-tambah">
                                @csrf
                                <input type="hidden" name="parent_id" value="{{ $ruang->id }}">
                                <input type="text" name="nomor" maxlength="50" class="form-control form-control-sm rounded-3" placeholder="Nomor rak" required>
                                <button type="submit" class="btn btn-sm btn-primary rounded-3 text-nowrap">+ Rak</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <div class="modal fade" id="modalEditLokasi" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content rounded-4 border-0 shadow">
                <form id="formEditLokasi" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body p-4">
                        <h5 class="fw-bold text-primary mb-3">Ubah <span id="editLokasiNama"></span></h5>
                        <label class="form-label small fw-semibold text-secondary">Nama / Nomor</label>
                        <input type="text" name="nomor" id="editLokasiNomor" maxlength="100" class="form-control rounded-3" required>
                        <div class="d-flex gap-2 mt-4">
                            <button type="button" class="btn btn-light rounded-3 w-50" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary rounded-3 w-50">Simpan</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalHapusLokasi" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-body p-4 text-center">
                    <div class="d-inline-flex align-items-center justify-content-center p-3 rounded-circle bg-danger-subtle text-danger mb-3">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 6h18m-2 0v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                    </div>
                    <h5 class="fw-bold mb-2">Hapus <span id="hapusLokasiNama"></span>?</h5>
                    <p class="text-muted small mb-3"><strong id="hapusLokasiNomor" class="text-dark"></strong> akan dihapus<span id="hapusLokasiIsi"></span>.</p>
                    <form id="formHapusLokasi" method="POST">
                        @csrf
                        @method('DELETE')
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-light rounded-3 w-50" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-danger rounded-3 w-50">Hapus</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('click', function (e) {
                var ubah = e.target.closest('[data-edit]');
                var hapus = e.target.closest('[data-hapus]');

                if (ubah) {
                    document.getElementById('formEditLokasi').action = ubah.dataset.url;
                    document.getElementById('editLokasiNama').textContent = ubah.dataset.nama;
                    document.getElementById('editLokasiNomor').value = ubah.dataset.nomor;
                    var modalUbah = bootstrap.Modal.getOrCreateInstance(document.getElementById('modalEditLokasi'));
                    modalUbah.show();
                    document.getElementById('modalEditLokasi').addEventListener('shown.bs.modal', function () {
                        document.getElementById('editLokasiNomor').focus();
                    }, { once: true });
                }

                if (hapus) {
                    document.getElementById('formHapusLokasi').action = hapus.dataset.url;
                    document.getElementById('hapusLokasiNama').textContent = hapus.dataset.nama;
                    document.getElementById('hapusLokasiNomor').textContent = hapus.dataset.tampil;
                    document.getElementById('hapusLokasiIsi').textContent = hapus.dataset.isi ? ' beserta ' + hapus.dataset.isi : '';
                    bootstrap.Modal.getOrCreateInstance(document.getElementById('modalHapusLokasi')).show();
                }
            });
        </script>
    @endpush
</x-admin.layout>