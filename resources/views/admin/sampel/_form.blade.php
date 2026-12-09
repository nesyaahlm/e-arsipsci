@php
    $pohonLokasi = \App\Models\LokasiSampel::pohon();
@endphp

<style>
    .sc-select-wrap {
        position: relative;
        width: 100%;
    }

    .sc-select-btn {
        width: 100%;
        text-align: left;
        background-color: #ffffff;
        border: 1px solid #ced4da;
        border-radius: 0.5rem;
        padding: 0.375rem 2rem 0.375rem 0.65rem;
        font-size: 0.875rem;
        line-height: 1.5;
        color: #212529;
        cursor: pointer;
        position: relative;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .sc-select-btn:focus,
    .sc-select-wrap.is-open .sc-select-btn {
        border-color: #0f766e;
        box-shadow: 0 0 0 0.2rem rgba(15, 118, 110, 0.15);
        outline: none;
    }

    .sc-select-btn::after {
        content: "";
        position: absolute;
        right: 0.75rem;
        top: 50%;
        width: 6px;
        height: 6px;
        border-right: 1.8px solid #495057;
        border-bottom: 1.8px solid #495057;
        transform: translateY(-65%) rotate(45deg);
        transition: transform 0.15s ease;
    }

    .sc-select-wrap.is-open .sc-select-btn::after {
        transform: translateY(-35%) rotate(-135deg);
    }

    .sc-select-list {
        display: none;
        position: absolute;
        top: calc(100% + 4px);
        left: 0;
        right: 0;
        z-index: 1080;
        background-color: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 0.5rem;
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.14);
        /* Maksimal tampil ~4-5 item lalu scroll (ubah ke 105px jika ingin max 3 item) */
        max-height: 165px;
        overflow-y: auto;
        padding: 0.25rem 0;
        margin: 0;
        list-style: none;
    }

    .sc-select-wrap.is-open .sc-select-list {
        display: block;
    }

    .sc-select-option {
        padding: 0.4rem 0.7rem;
        font-size: 0.875rem;
        color: #1e293b;
        cursor: pointer;
    }

    .sc-select-option:hover {
        background-color: #f1f5f9;
    }

    .sc-select-option.is-selected {
        background-color: #0f766e;
        color: #ffffff;
        font-weight: 500;
    }

    .sc-select-option.is-disabled {
        color: #94a3b8;
        cursor: not-allowed;
        background-color: transparent;
    }
</style>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show rounded-3 small mb-3 shadow-sm border-0 d-flex align-items-center justify-content-between py-2 px-3" style="background-color: #e8f5e9; color: #1e4620;" role="alert">
        <div class="d-flex align-items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="flex-shrink-0">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                <polyline points="22 4 12 14.01 9 11.01"></polyline>
            </svg>
            <div>
                <strong>Sukses!</strong> {{ session('success') }}
            </div>
        </div>
        <button type="button" class="btn-close py-2" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show rounded-3 small mb-3 shadow-sm border-0 d-flex align-items-center justify-content-between py-2 px-3" style="background-color: #fde8e8; color: #9b1c1c;" role="alert">
        <div class="d-flex align-items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="flex-shrink-0">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="8" x2="12" y2="12"></line>
                <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>
            <div>
                <strong>Gagal!</strong> {{ session('error') }}
            </div>
        </div>
        <button type="button" class="btn-close py-2" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show rounded-3 small mb-3 shadow-sm border-0 py-2 px-3" role="alert">
        <div class="d-flex align-items-center gap-2 mb-1">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="8" x2="12" y2="12"></line>
                <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>
            <strong>Gagal Menyimpan Sampel:</strong>
        </div>
        <ul class="mb-0 ps-3">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close py-2" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<form action="{{ $aksi }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if ($metode === 'PUT')
        @method('PUT')
    @endif

    <div class="card shadow-sm rounded-4 border-0 mb-3">
        <div class="card-body p-3">
            <h6 class="fw-bold text-primary mb-2" style="font-size: 0.95rem;">1. Identitas Utama Sampel</h6>
            <div class="row g-2">
                <div class="col-12 col-md-6">
                    <label class="form-label small fw-semibold text-secondary mb-1">Kode Sampel <span class="text-danger">*</span></label>
                    <div class="input-group input-group-sm">
                        <input type="text" name="kode_sampel" id="inputKodeSampel" class="form-control rounded-start-3 @error('kode_sampel') is-invalid @enderror"
                               value="{{ old('kode_sampel', $sampel->kode_sampel ?? '') }}"
                               placeholder="Contoh: 0001/SMP-MNR/CLC/XI/2026" required>
                        <button type="button" class="btn btn-outline-secondary rounded-end-3" id="btnBuatKodeOtomatis" title="Buat Ulang Kode Otomatis">
                            Otomatis
                        </button>
                    </div>
                    @error('kode_sampel')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                    <small class="text-muted" style="font-size: 0.72rem;">Otomatis dibuat saat memilih Portofolio, namun tetap bisa diedit manual.</small>
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label small fw-semibold text-secondary mb-1">Nama Sampel / Komoditas <span class="text-danger">*</span></label>
                    <input type="text" name="nama_sampel" class="form-control form-control-sm rounded-3 @error('nama_sampel') is-invalid @enderror"
                           value="{{ old('nama_sampel', $sampel->nama_sampel ?? '') }}"
                           placeholder="Contoh: Batubara Lot 2610-C" required>
                    @error('nama_sampel')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label small fw-semibold text-secondary mb-1">Portofolio <span class="text-danger">*</span></label>
                    <select name="portofolio_id" id="selectPortofolio" class="form-select form-select-sm rounded-3 @error('portofolio_id') is-invalid @enderror" required>
                        <option value="" disabled {{ old('portofolio_id', $sampel->portofolio_id ?? '') == '' ? 'selected' : '' }}>Pilih Portofolio</option>
                        @foreach ($portofolioList as $portofolio)
                            <option value="{{ $portofolio->id }}" data-kode="{{ $portofolio->kode }}" {{ old('portofolio_id', $sampel->portofolio_id ?? '') == $portofolio->id ? 'selected' : '' }}>
                                {{ $portofolio->nama }} ({{ $portofolio->kode }})
                            </option>
                        @endforeach
                    </select>
                    @error('portofolio_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label small fw-semibold text-secondary mb-1">Klasifikasi Sampel</label>
                    <select name="kode_surat_id" id="selectKodeSurat" class="form-select form-select-sm rounded-3 @error('kode_surat_id') is-invalid @enderror">
                        <option value="">Pilih Klasifikasi Sampel</option>
                        @if(isset($kodeSuratList))
                            @foreach ($kodeSuratList as $ks)
                                <option value="{{ $ks->id }}" data-portofolio="{{ $ks->portofolio_id }}" data-kode="{{ $ks->kode }}" {{ old('kode_surat_id', $sampel->kode_surat_id ?? '') == $ks->id ? 'selected' : '' }}>
                                    {{ $ks->kode }} - {{ $ks->nama }}
                                </option>
                            @endforeach
                        @endif
                    </select>
                    @error('kode_surat_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted" style="font-size: 0.72rem;">Otomatis terfilter berdasarkan Portofolio yang dipilih.</small>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm rounded-4 border-0 mb-3">
        <div class="card-body p-3">
            <h6 class="fw-bold text-primary mb-1" style="font-size: 0.95rem;">2. Informasi Sampel / Keterangan</h6>
            <p class="text-muted small mb-2" style="font-size: 0.78rem;">Kolom Shipper, Vessel, dan Keterangan 1 sampai 3 bersifat opsional.</p>
            <div class="row g-2">
                <div class="col-12 col-md-6">
                    <label class="form-label small fw-semibold text-secondary mb-1">Shipper (Klien)</label>
                    <input type="text" name="shipper" class="form-control form-control-sm rounded-3"
                           value="{{ old('shipper', $sampel->shipper ?? '') }}"
                           placeholder="Contoh: PT. Berau Coal">
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label small fw-semibold text-secondary mb-1">Vessel (Nama Kapal / Tongkang)</label>
                    <input type="text" name="vessel" class="form-control form-control-sm rounded-3"
                           value="{{ old('vessel', $sampel->vessel ?? '') }}"
                           placeholder="Contoh: SPB. DIONYSOS">
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label small fw-semibold text-secondary mb-1">Tempat Pengambilan Sampel <span class="text-danger">*</span></label>
                    <input type="text" name="tempat_pengambilan" class="form-control form-control-sm rounded-3 @error('tempat_pengambilan') is-invalid @enderror"
                           value="{{ old('tempat_pengambilan', $sampel->tempat_pengambilan ?? '') }}"
                           placeholder="Contoh: Jetty 2 TUKS PLTU" required>
                    @error('tempat_pengambilan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label small fw-semibold text-secondary mb-1">Tanggal Pengambilan Sampel <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_pengambilan" class="form-control form-control-sm rounded-3 @error('tanggal_pengambilan') is-invalid @enderror"
                           value="{{ old('tanggal_pengambilan', isset($sampel->tanggal_pengambilan) ? $sampel->tanggal_pengambilan->format('Y-m-d') : '') }}" required>
                    @error('tanggal_pengambilan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-4">
                    <label class="form-label small fw-semibold text-secondary mb-1">Keterangan 1</label>
                    <input type="text" name="keterangan_1" class="form-control form-control-sm rounded-3 @error('keterangan_1') is-invalid @enderror"
                           value="{{ old('keterangan_1', $sampel->keterangan_1 ?? '') }}"
                           maxlength="255" placeholder="Isi keterangan 1">
                    @error('keterangan_1')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-4">
                    <label class="form-label small fw-semibold text-secondary mb-1">Keterangan 2</label>
                    <input type="text" name="keterangan_2" class="form-control form-control-sm rounded-3 @error('keterangan_2') is-invalid @enderror"
                           value="{{ old('keterangan_2', $sampel->keterangan_2 ?? '') }}"
                           maxlength="255" placeholder="Isi keterangan 2">
                    @error('keterangan_2')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-4">
                    <label class="form-label small fw-semibold text-secondary mb-1">Keterangan 3</label>
                    <input type="text" name="keterangan_3" class="form-control form-control-sm rounded-3 @error('keterangan_3') is-invalid @enderror"
                           value="{{ old('keterangan_3', $sampel->keterangan_3 ?? '') }}"
                           maxlength="255" placeholder="Isi keterangan 3">
                    @error('keterangan_3')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm rounded-4 border-0 mb-3">
        <div class="card-body p-3">
            <h6 class="fw-bold text-primary mb-2" style="font-size: 0.95rem;">3. Lokasi Penyimpanan Fisik &amp; Tanggal Arsip</h6>
            <div class="row g-2">
                <div class="col-12 col-md-4">
                    <label class="form-label small fw-semibold text-secondary mb-1">Nama Ruang Arsip Sampel <span class="text-danger">*</span></label>
                    <select name="nama_ruang_arsip" id="selectRuangArsip" class="form-select form-select-sm rounded-3 @error('nama_ruang_arsip') is-invalid @enderror"
                            data-nilai="{{ old('nama_ruang_arsip', $sampel->nama_ruang_arsip ?? '') }}" required></select>
                    @error('nama_ruang_arsip')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                    @if (empty($pohonLokasi))
                        <small class="text-danger d-block" style="font-size: 0.72rem;">Belum ada lokasi sampel. Minta admin menambahkannya di menu Lokasi, tab Lokasi Sampel.</small>
                    @endif
                </div>

                <div class="col-12 col-md-4 d-none" id="kolomRakArsip">
                    <label class="form-label small fw-semibold text-secondary mb-1">No. Rak <span class="text-danger">*</span></label>
                    <select name="nomor_ruang_arsip" id="selectRakArsip" class="form-select form-select-sm rounded-3 @error('nomor_ruang_arsip') is-invalid @enderror"
                            data-nilai="{{ old('nomor_ruang_arsip', $sampel->nomor_ruang_arsip ?? '') }}" disabled></select>
                    @error('nomor_ruang_arsip')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-4 d-none" id="kolomTingkatArsip">
                    <label class="form-label small fw-semibold text-secondary mb-1">No. Tingkat</label>
                    <select name="nomor_tingkat_arsip" id="selectTingkatArsip" class="form-select form-select-sm rounded-3 @error('nomor_tingkat_arsip') is-invalid @enderror"
                            data-nilai="{{ old('nomor_tingkat_arsip', $sampel->nomor_tingkat_arsip ?? '') }}" disabled></select>
                    @error('nomor_tingkat_arsip')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <small class="text-muted" style="font-size: 0.72rem;">Pilih nama ruang terlebih dahulu, lalu nomor rak, kemudian nomor tingkat. Satu rak dapat menyimpan banyak sampel.</small>
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label small fw-semibold text-secondary mb-1">Tahun di Label</label>
                    <input type="text" name="tahun_arsip" class="form-control form-control-sm rounded-3 @error('tahun_arsip') is-invalid @enderror"
                           value="{{ old('tahun_arsip', $sampel->tahun_arsip ?? '') }}"
                           maxlength="50" inputmode="numeric" placeholder="Contoh: 2026, 2027 dan 2028">
                    @error('tahun_arsip')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted" style="font-size: 0.72rem;">Boleh lebih dari satu tahun. Kosong = tahun tanggal pengambilan.</small>
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label small fw-semibold text-secondary mb-1">Tanggal Masuk Arsip <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_masuk_arsip" id="inputTanggalMasukArsip" class="form-control form-control-sm rounded-3 @error('tanggal_masuk_arsip') is-invalid @enderror"
                           value="{{ old('tanggal_masuk_arsip', isset($sampel->tanggal_masuk_arsip) ? $sampel->tanggal_masuk_arsip->format('Y-m-d') : date('Y-m-d')) }}" required>
                    @error('tanggal_masuk_arsip')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm rounded-4 border-0 mb-3">
        <div class="card-body p-3">
            <h6 class="fw-bold text-primary mb-2" style="font-size: 0.95rem;">4. Foto Sampel &amp; Catatan Tambahan</h6>
            <div class="row g-2">
                <div class="col-12 col-md-6">
                    <label class="form-label small fw-semibold text-secondary mb-1">Foto Sampel Fisik (Opsional)</label>

                    @if(isset($sampel) && $sampel->foto_path)
                        <div class="p-2 mb-2 bg-light border rounded-3 d-flex align-items-center gap-2">
                            <img src="{{ asset('storage/' . $sampel->foto_path) }}" alt="Foto Sampel" class="rounded-2 border object-fit-cover" style="width: 50px; height: 50px;">
                            <div>
                                <div class="small fw-semibold text-dark" style="font-size: 0.78rem;">Foto saat ini tersimpan</div>
                                <div class="text-muted" style="font-size: 0.7rem;">Pilih foto baru di bawah jika ingin mengganti.</div>
                            </div>
                        </div>
                    @endif

                    <input type="file" name="foto" id="inputFotoSampel" class="form-control form-control-sm rounded-3 @error('foto') is-invalid @enderror" accept=".jpg,.jpeg,.png">
                    <small class="text-muted d-block mt-1" style="font-size: 0.7rem;">Format: JPG, JPEG, PNG (Maks. 5 MB).</small>
                    @error('foto')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror

                    <div id="boxPreviewFoto" class="mt-2 d-none">
                        <span class="small text-muted d-block mb-1" style="font-size: 0.75rem;">Pratinjau Foto Baru:</span>
                        <img id="imgPreview" src="" alt="Pratinjau" class="rounded-3 border shadow-sm object-fit-cover" style="max-height: 120px; max-width: 100%;">
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label small fw-semibold text-secondary mb-1">Deskripsi / Catatan Fisik Sampel</label>
                    <textarea name="deskripsi" class="form-control form-control-sm rounded-3" rows="3"
                              placeholder="Contoh: Segel kantong utuh">{{ old('deskripsi', $sampel->deskripsi ?? '') }}</textarea>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-end gap-2 mb-4">
        <a href="{{ $kembali }}" class="btn btn-light btn-sm rounded-3 px-3 py-2 border">Batal</a>
        <button type="submit" class="btn btn-primary btn-sm rounded-3 px-3 py-2 fw-semibold">
            {{ isset($sampel) ? 'Simpan Perubahan' : 'Simpan Data Sampel' }}
        </button>
    </div>
</form>

<script>
(function () {
    const dropdownApis = new Map();

    function pasangScrollDropdown(selectEl) {
        if (!selectEl) return null;
        if (dropdownApis.has(selectEl)) {
            const api = dropdownApis.get(selectEl);
            api.sinkron();
            return api;
        }

        selectEl.style.display = 'none';

        const wrap = document.createElement('div');
        wrap.className = 'sc-select-wrap';

        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'sc-select-btn';

        const list = document.createElement('ul');
        list.className = 'sc-select-list';

        wrap.appendChild(btn);
        wrap.appendChild(list);
        selectEl.parentNode.insertBefore(wrap, selectEl.nextSibling);

        function sinkron() {
            list.innerHTML = '';
            const selectedOption = selectEl.options[selectEl.selectedIndex];
            btn.textContent = selectedOption ? selectedOption.text : 'Pilih...';

            Array.from(selectEl.options).forEach((opt, idx) => {
                const li = document.createElement('li');
                li.className = 'sc-select-option';
                li.textContent = opt.text;

                if (opt.disabled) {
                    li.classList.add('is-disabled');
                }
                if (idx === selectEl.selectedIndex) {
                    li.classList.add('is-selected');
                }

                li.addEventListener('click', function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    if (opt.disabled) return;

                    selectEl.selectedIndex = idx;
                    btn.textContent = opt.text;
                    wrap.classList.remove('is-open');
                    selectEl.dispatchEvent(new Event('change', { bubbles: true }));
                    sinkron();
                });

                list.appendChild(li);
            });
        }

        btn.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            const sedangBuka = wrap.classList.contains('is-open');
            document.querySelectorAll('.sc-select-wrap.is-open').forEach(el => {
                el.classList.remove('is-open');
            });
            if (!sedangBuka) {
                wrap.classList.add('is-open');
            }
        });

        const api = { sinkron };
        dropdownApis.set(selectEl, api);
        sinkron();
        return api;
    }

    document.addEventListener('click', function () {
        document.querySelectorAll('.sc-select-wrap.is-open').forEach(el => {
            el.classList.remove('is-open');
        });
    });

    const inputFoto = document.getElementById('inputFotoSampel');
    const boxPreview = document.getElementById('boxPreviewFoto');
    const imgPreview = document.getElementById('imgPreview');

    if (inputFoto) {
        inputFoto.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    imgPreview.src = e.target.result;
                    boxPreview.classList.remove('d-none');
                };
                reader.readAsDataURL(this.files[0]);
            } else {
                boxPreview.classList.add('d-none');
                imgPreview.src = '';
            }
        });
    }

    const selectPortofolio = document.getElementById('selectPortofolio');
    const selectKodeSurat = document.getElementById('selectKodeSurat');
    const inputTanggalMasuk = document.getElementById('inputTanggalMasukArsip');
    const inputKodeSampel = document.getElementById('inputKodeSampel');
    const btnBuatKodeOtomatis = document.getElementById('btnBuatKodeOtomatis');

    function ambilKodeOtomatis(paksa = false) {
        if (!selectPortofolio || !inputKodeSampel) return;
        const portofolioId = selectPortofolio.value;
        if (!portofolioId) return;

        if (!paksa && inputKodeSampel.value.trim() !== '') {
            return;
        }

        const kodeSuratId = selectKodeSurat ? selectKodeSurat.value : '';
        const tgl = inputTanggalMasuk ? inputTanggalMasuk.value : '';
        const url = '{{ route('sampel.generate-kode') }}?portofolio_id=' + encodeURIComponent(portofolioId) + '&kode_surat_id=' + encodeURIComponent(kodeSuratId) + '&tanggal=' + encodeURIComponent(tgl);

        fetch(url)
            .then(response => response.json())
            .then(data => {
                if (data && data.kode_sampel) {
                    inputKodeSampel.value = data.kode_sampel;
                }
            })
            .catch(() => {});
    }

    if (selectPortofolio && selectKodeSurat) {
        const daftarOpsiKlasifikasi = Array.from(selectKodeSurat.options).map(o => o.cloneNode(true));

        function saringKlasifikasiSampel() {
            const portoId = selectPortofolio.value;
            const nilaiTerpilih = selectKodeSurat.value;

            selectKodeSurat.innerHTML = '';
            daftarOpsiKlasifikasi.forEach(opsi => {
                if (!opsi.value || opsi.dataset.portofolio === portoId) {
                    selectKodeSurat.appendChild(opsi.cloneNode(true));
                }
            });

            const opsiMasihAda = Array.from(selectKodeSurat.options).some(o => o.value === nilaiTerpilih);
            selectKodeSurat.value = opsiMasihAda ? nilaiTerpilih : '';
            pasangScrollDropdown(selectKodeSurat);
        }

        pasangScrollDropdown(selectPortofolio);
        pasangScrollDropdown(selectKodeSurat);

        selectPortofolio.addEventListener('change', function () {
            pasangScrollDropdown(selectPortofolio);
            saringKlasifikasiSampel();
            ambilKodeOtomatis(true);
        });

        selectKodeSurat.addEventListener('change', function () {
            pasangScrollDropdown(selectKodeSurat);
            ambilKodeOtomatis(true);
        });

        saringKlasifikasiSampel();
    }

    if (inputTanggalMasuk) {
        inputTanggalMasuk.addEventListener('change', function () {
            if (inputKodeSampel && inputKodeSampel.value.trim().includes('/SMP-')) {
                ambilKodeOtomatis(true);
            }
        });
    }

    if (btnBuatKodeOtomatis) {
        btnBuatKodeOtomatis.addEventListener('click', function () {
            ambilKodeOtomatis(true);
        });
    }

    const pohon = @json($pohonLokasi);
    const ruang = document.getElementById('selectRuangArsip');
    const rak = document.getElementById('selectRakArsip');
    const tingkat = document.getElementById('selectTingkatArsip');
    const kolomRak = document.getElementById('kolomRakArsip');
    const kolomTingkat = document.getElementById('kolomTingkatArsip');

    if (ruang && rak && tingkat) {
        function isi(select, daftar, placeholder, nilai) {
            const opsi = daftar.slice();

            if (nilai && !opsi.includes(nilai)) {
                opsi.push(nilai);
            }

            select.innerHTML = '';

            const kosong = document.createElement('option');
            kosong.value = '';
            kosong.textContent = placeholder;
            select.appendChild(kosong);

            opsi.forEach(function (teks) {
                const el = document.createElement('option');
                el.value = teks;
                el.textContent = teks;
                select.appendChild(el);
            });

            select.value = nilai && opsi.includes(nilai) ? nilai : '';
            pasangScrollDropdown(select);
        }

        function cariRuang(nama) {
            return pohon.find(function (item) { return item.nomor === nama; }) || null;
        }

        function cariRak(nodeRuang, nomor) {
            if (!nodeRuang) {
                return null;
            }

            return nodeRuang.rak.find(function (item) { return item.nomor === nomor; }) || null;
        }

        function tampilkanRak(nilai) {
            const nodeRuang = cariRuang(ruang.value);
            const aktif = ruang.value !== '';

            kolomRak.classList.toggle('d-none', !aktif);
            rak.disabled = !aktif;
            rak.required = aktif;

            isi(rak, nodeRuang ? nodeRuang.rak.map(function (item) { return item.nomor; }) : [], 'Pilih rak', nilai);
        }

        function tampilkanTingkat(nilai) {
            const nodeRak = cariRak(cariRuang(ruang.value), rak.value);
            const daftar = nodeRak ? nodeRak.tingkat : [];
            const aktif = rak.value !== '' && (daftar.length > 0 || !!nilai);

            kolomTingkat.classList.toggle('d-none', !aktif);
            tingkat.disabled = !aktif;
            tingkat.required = aktif && daftar.length > 0;

            isi(tingkat, daftar, 'Pilih tingkat', nilai);
        }

        ruang.addEventListener('change', function () {
            pasangScrollDropdown(ruang);
            tampilkanRak('');
            tampilkanTingkat('');
        });

        rak.addEventListener('change', function () {
            pasangScrollDropdown(rak);
            tampilkanTingkat('');
        });

        tingkat.addEventListener('change', function () {
            pasangScrollDropdown(tingkat);
        });

        isi(ruang, pohon.map(function (item) { return item.nomor; }), 'Pilih ruang', ruang.dataset.nilai || '');
        tampilkanRak(rak.dataset.nilai || '');
        tampilkanTingkat(tingkat.dataset.nilai || '');
    }
})();
</script>