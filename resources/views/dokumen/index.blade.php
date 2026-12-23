<x-admin.layout title="Dokumen">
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
            padding: 0.45rem 2.1rem 0.45rem 0.75rem;
            font-size: 0.92rem;
            line-height: 1.45;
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
            right: 0.8rem;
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
            z-index: 1085;
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 0.5rem;
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.14);
            max-height: 175px;
            overflow-y: auto;
            padding: 0.25rem 0;
            margin: 0;
            list-style: none;
        }

        .sc-select-wrap.is-open .sc-select-list {
            display: block;
        }

        .sc-select-option {
            padding: 0.45rem 0.75rem;
            font-size: 0.9rem;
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

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h1 class="h3 fw-bold text-primary mb-1">Dokumen</h1>
            <p class="text-muted mb-0">Cari, ubah, dan kelola seluruh dokumen arsip.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('dokumen.export', request()->only(['cari', 'bagian_id', 'status'])) }}" class="btn btn-outline-success rounded-3 px-3 py-2 d-flex align-items-center gap-2 fw-semibold">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                    <polyline points="7 10 12 15 17 10"></polyline>
                    <line x1="12" y1="15" x2="12" y2="3"></line>
                </svg>
                Export Excel
            </a>
            <form id="form-ajukan" method="POST" action="{{ route('pemusnahan.ajukan') }}">
                @csrf
                <input type="hidden" name="tipe" value="dokumen">
                <button type="submit" id="btn-ajukan" class="btn btn-outline-danger rounded-3 px-3 py-2 fw-semibold" disabled>
                    Pemusnahan (<span id="jumlah-pilih">0</span>)
                </button>
            </form>

            <button type="button" class="btn btn-primary rounded-3 px-3 py-2 d-flex align-items-center gap-2 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalUnggah">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
                <span class="fw-semibold">Unggah Dokumen</span>
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 small mb-4 shadow-sm border-0 d-flex align-items-center justify-content-between" style="background-color: #e8f5e9; color: #1e4620;" role="alert">
            <div class="d-flex align-items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="flex-shrink-0">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                </svg>
                <div>
                    <strong>Sukses!</strong> {{ session('success') }}
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-3 small mb-4 shadow-sm border-0 d-flex align-items-center justify-content-between" style="background-color: #fde8e8; color: #9b1c1c;" role="alert">
            <div class="d-flex align-items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="flex-shrink-0">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
                <div>
                    <strong>Gagal!</strong> {{ session('error') }}
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show rounded-3 small mb-4 shadow-sm border-0" style="background-color: #fde8e8; color: #9b1c1c;" role="alert">
            <div class="d-flex align-items-center gap-2 mb-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="flex-shrink-0">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
                <strong>Gagal Memproses Dokumen:</strong>
            </div>
            <ul class="mb-0 ps-4">
                @foreach($errors->all() as $pesanError)
                    <li>{{ $pesanError }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow-sm rounded-4 mb-4" style="border: 1.5px solid #cfdedb;">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('dokumen.index') }}" class="row g-2 align-items-center">
                <div class="col-12 col-md-5">
                    <label class="form-label small text-muted fw-semibold mb-1">Cari</label>
                    <div class="position-relative">
                        <span class="position-absolute top-50 start-0 translate-middle-y ps-3 text-muted">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="8"></circle>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                            </svg>
                        </span>
                        <input type="text" name="cari" value="{{ request('cari') }}" class="form-control ps-5 rounded-3" placeholder="Nomor atau judul dokumen">
                    </div>
                </div>

                <div class="col-12 col-md-3">
                    <label class="form-label small text-muted fw-semibold mb-1">Bagian</label>
                    <select name="bagian_id" class="form-select rounded-3" onchange="this.form.submit()">
                        <option value="">Semua Bagian</option>
                        @foreach($bagianList as $bag)
                            <option value="{{ $bag->id }}" {{ request('bagian_id') == $bag->id ? 'selected' : '' }}>{{ $bag->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-3">
                    <label class="form-label small text-muted fw-semibold mb-1">Status</label>
                    <select name="status" class="form-select rounded-3" onchange="this.form.submit()">
                        <option value="">Semua Status</option>
                        <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="inaktif" {{ request('status') === 'inaktif' ? 'selected' : '' }}>Inaktif</option>
                        <option value="pemusnahan" {{ request('status') === 'pemusnahan' ? 'selected' : '' }}>Pemusnahan</option>
                    </select>
                </div>

                <div class="col-12 col-md-1 d-flex align-items-end">
                    <div class="w-100">
                        <label class="form-label small text-white d-none d-md-block mb-1">&nbsp;</label>
                        <a href="{{ route('dokumen.index') }}" class="btn btn-outline-secondary rounded-3 w-100" title="Reset Filter">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"></path>
                                <path d="M3 3v5h5"></path>
                            </svg>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="row g-4 align-items-start">
        <div id="kolomTabel" class="col-12 transition-all">
            <div class="card shadow-sm rounded-4" style="border: 1.5px solid #cfdedb;">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 text-nowrap" style="min-width: 1000px;">
                        <thead style="--bs-table-bg: #e3f1ee; --bs-table-color: #1f5f55; --bs-table-border-color: #a3cfbb;">
                            <tr class="small fw-semibold">
                                <th class="ps-4 py-3" style="width: 44px;">
                                    <input type="checkbox" id="cek-semua" class="form-check-input" title="Pilih semua untuk pemusnahan">
                                </th>
                                <th class="py-3" style="min-width: 170px;">Nomor</th>
                                <th class="py-3" style="min-width: 240px; white-space: normal;">Judul Dokumen</th>
                                <th class="py-3" style="min-width: 160px;">Bagian</th>
                                <th class="py-3 text-center" style="min-width: 110px;">Status</th>
                                <th class="py-3" style="min-width: 140px;">Tanggal / Retensi</th>
                                <th class="py-3" style="min-width: 180px;">Lokasi Fisik</th>
                                <th class="text-center pe-4 py-3" style="min-width: 140px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($dokumen as $item)
                                @php
                                    $ekstensi = strtolower(pathinfo($item->file_path, PATHINFO_EXTENSION));
                                    $warnaStatus = [
                                        'aktif' => 'bg-success-subtle text-success',
                                        'inaktif' => 'bg-secondary-subtle text-secondary',
                                        'pemusnahan' => 'bg-danger-subtle text-danger',
                                    ][$item->status] ?? 'bg-light text-dark';
                                @endphp
                                <tr class="baris-dokumen" id="baris-{{ $item->id }}">
                                    <td class="ps-4">
                                        <input type="checkbox" class="form-check-input cek-item" name="ids[]" value="{{ $item->id }}" form="form-ajukan" @disabled($item->status === 'pemusnahan')>
                                    </td>

                                    <td class="fw-semibold text-primary font-monospace" style="font-size: 0.88rem;">
                                        {{ $item->nomor ?? '-' }}
                                    </td>

                                    <td style="min-width: 240px; white-space: normal;">
                                        <a href="javascript:void(0)"
                                           class="fw-semibold text-decoration-none text-dark d-block btn-buka-preview"
                                           data-id="{{ $item->id }}"
                                           data-nomor="{{ $item->nomor }}"
                                           data-judul="{{ $item->judul }}"
                                           data-ekstensi="{{ $ekstensi }}"
                                           data-download="{{ route('dokumen.download', $item) }}"
                                           data-preview="{{ route('dokumen.preview', $item) }}">
                                            {{ $item->judul }}
                                        </a>
                                        @if($item->unit)
                                            <span class="badge bg-light text-secondary border mt-1" style="font-size: 0.72rem;">Unit: {{ $item->unit }}</span>
                                        @endif
                                    </td>

                                    <td>
                                        @if($item->bagian)
                                            <div class="fw-semibold text-dark" style="font-size: 0.88rem;">{{ $item->bagian->nama }}</div>
                                            <small class="text-muted">Kode: {{ $item->bagian->kode }}</small>
                                        @else
                                            <div class="fw-semibold text-dark" style="font-size: 0.88rem;">{{ $item->layanan->nama ?? '-' }}</div>
                                            <small class="text-muted">{{ $item->jenisDokumen->nama ?? '-' }}</small>
                                        @endif
                                    </td>

                                    <td class="text-center">
                                        <span class="badge {{ $warnaStatus }}">{{ ucfirst($item->status) }}</span>
                                    </td>

                                    <td>
                                        <div class="small text-dark">{{ $item->tanggal_dokumen ? $item->tanggal_dokumen->format('d/m/Y') : '-' }}</div>
                                        @if($item->retensi_sampai)
                                            <small class="text-muted">Retensi: {{ $item->retensi_sampai->format('d/m/Y') }}</small>
                                        @endif
                                    </td>

                                    <td>
                                        @if($item->lokasi_arsip_fisik)
                                            <span class="badge bg-light text-dark border fw-medium" style="font-size: 0.78rem;">
                                                {{ $item->lokasi_arsip_fisik }}
                                            </span>
                                        @else
                                            <span class="text-muted small">-</span>
                                        @endif
                                    </td>

                                    <td class="text-center pe-4">
                                        <div class="d-inline-flex gap-1">
                                            <button type="button"
                                                    class="btn btn-sm btn-outline-secondary border-0 btn-buka-preview"
                                                    data-id="{{ $item->id }}"
                                                    data-nomor="{{ $item->nomor }}"
                                                    data-judul="{{ $item->judul }}"
                                                    data-ekstensi="{{ $ekstensi }}"
                                                    data-download="{{ route('dokumen.download', $item) }}"
                                                    data-preview="{{ route('dokumen.preview', $item) }}"
                                                    title="Pratinjau Dokumen">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                                    <circle cx="12" cy="12" r="3"></circle>
                                                </svg>
                                            </button>

                                            <a href="{{ route('dokumen.download', $item) }}" class="btn btn-sm btn-outline-secondary border-0" title="Unduh Berkas">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                                    <polyline points="7 10 12 15 17 10"></polyline>
                                                    <line x1="12" y1="15" x2="12" y2="3"></line>
                                                </svg>
                                            </a>

                                            <button type="button" class="btn btn-sm btn-outline-secondary border-0 btn-edit"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalUbah"
                                                data-id="{{ $item->id }}"
                                                data-nomor="{{ $item->nomor }}"
                                                data-judul="{{ $item->judul }}"
                                                data-tanggal="{{ $item->tanggal_dokumen ? $item->tanggal_dokumen->format('Y-m-d') : '' }}"
                                                data-unit="{{ $item->unit }}"
                                                data-lokasi-teks="{{ $item->lokasi_arsip_fisik }}"
                                                data-nomor-rak="{{ $item->nomor_rak }}"
                                                data-no-tingkat="{{ $item->no_tingkat }}"
                                                data-no-box="{{ $item->no_box_file }}"
                                                data-deskripsi="{{ $item->deskripsi }}"
                                                data-file="{{ $item->file_nama_asli ?: basename($item->file_path) }}"
                                                title="Ubah Metadata">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                                </svg>
                                            </button>

                                            <button type="button" class="btn btn-sm btn-outline-danger border-0 btn-delete"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalHapus"
                                                    data-id="{{ $item->id }}"
                                                    data-nomor="{{ $item->nomor }}"
                                                    title="Hapus Dokumen">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <polyline points="3 6 5 6 21 6"></polyline>
                                                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                                </svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-5 text-muted">
                                        <p class="mb-0">Belum ada dokumen yang terdaftar.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($dokumen->hasPages())
                    <div class="card-footer bg-white border-0 py-3 px-4 d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
                        <div class="small text-muted">
                            Menampilkan {{ $dokumen->firstItem() }}–{{ $dokumen->lastItem() }} dari {{ $dokumen->total() }} dokumen
                        </div>
                        <div>
                            {{ $dokumen->withQueryString()->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <div id="panelDetail" class="col-12 col-lg-5 d-none">
            <div class="card shadow-sm rounded-4 position-sticky" style="top: 1rem; border: 1.5px solid #a3cfbb; background-color: #f7fcfa;">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div>
                            <div id="previewNomor" class="fw-bold text-primary font-monospace" style="font-size: 0.95rem;"></div>
                            <div id="previewJudul" class="fw-semibold text-dark text-truncate" style="max-width: 250px; font-size: 0.9rem;"></div>
                        </div>
                        <a href="javascript:void(0)" id="btnTutupDetail" class="small text-primary text-decoration-none fw-semibold">
                            Tutup
                        </a>
                    </div>

                    <div class="mb-3 position-relative" style="height: 520px; background-color: #e9ecef; border-radius: 0.5rem; overflow: hidden; border: 1px solid #d1d5db;">
                        <iframe id="framePreview" src="" class="w-100 h-100 border-0" style="background-color: #fff; display: none;"></iframe>

                        <div id="noticeNonPreview" class="w-100 h-100 flex-column align-items-center justify-content-center p-4 text-center bg-white" style="display: none;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#2a7f72" stroke-width="1.5" class="mb-3">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                <polyline points="14 2 14 8 20 8"></polyline>
                                <line x1="16" y1="13" x2="8" y2="13"></line>
                                <line x1="16" y1="17" x2="8" y2="17"></line>
                            </svg>
                            <h6 id="noticeJudulEkstensi" class="fw-bold text-dark mb-1"></h6>
                            <p class="text-muted small mb-3">Format ini tidak mendukung pratinjau langsung di dalam peramban web. Silakan unduh berkas untuk melihat isinya.</p>
                            <a id="btnNoticeDownload" href="#" class="btn btn-sm btn-primary rounded-3 px-3 py-2 fw-semibold">
                                Unduh Berkas Sekarang
                            </a>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <a id="btnDetailDownload" href="#" class="btn btn-primary rounded-3 px-3 py-2 flex-grow-1 text-center fw-semibold">
                            Unduh
                        </a>
                        <button type="button" id="btnDetailUbah" class="btn btn-outline-secondary rounded-3 px-3 py-2">
                            Ubah
                        </button>
                        <button type="button" id="btnDetailHapus" class="btn btn-outline-danger rounded-3 px-3 py-2">
                            Hapus
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalUnggah" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header border-0 pb-0 pt-4 px-4">
                    <h5 class="modal-title fw-bold text-primary">Unggah Dokumen Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form id="formUnggah" action="{{ route('dokumen.store') }}" method="POST" enctype="multipart/form-data" autocomplete="off">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="alert alert-light border rounded-3 p-3 small mb-3 text-secondary d-flex gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#2a7f72" stroke-width="2" class="flex-shrink-0 mt-1">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="16" x2="12" y2="12"></line>
                                <line x1="12" y1="8" x2="12.01" y2="8"></line>
                            </svg>
                            <span><strong>Nomor Dokumen</strong> dan <strong>Masa Retensi</strong> akan dihasilkan secara otomatis oleh sistem berdasarkan bagian dan tanggal dokumen yang dipilih.</span>
                        </div>

                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label small fw-semibold text-secondary">Judul Dokumen <span class="text-danger">*</span></label>
                                <input type="text" name="judul" value="{{ old('judul') }}" class="form-control rounded-3" placeholder="Contoh: Laporan Hasil Uji Batubara Lot 2610-C" required>
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label small fw-semibold text-secondary">Bagian <span class="text-danger">*</span></label>
                                <select name="bagian_id" id="modalBagian" class="form-select rounded-3" required>
                                    <option value="" disabled selected>Pilih Bagian</option>
                                    @foreach($bagianList as $bag)
                                        <option value="{{ $bag->id }}" {{ old('bagian_id') == $bag->id ? 'selected' : '' }}>{{ $bag->nama }} ({{ $bag->kode }})</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label small fw-semibold text-secondary">Klasifikasi Kode Surat</label>
                                <select name="kode_surat_id" id="modalKodeSurat" class="form-select rounded-3">
                                    <option value="" selected>Pilih Kode Surat</option>
                                    @foreach($kodeSuratList as $ks)
                                        <option value="{{ $ks->id }}" data-bagian="{{ $ks->bagian_id }}" data-kode="{{ $ks->kode }}" data-retensi="{{ $ks->retensi_aktif }}" {{ old('kode_surat_id') == $ks->id ? 'selected' : '' }}>
                                            {{ $ks->kode }} - {{ $ks->nama }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label small fw-semibold text-secondary">Tanggal Dokumen <span class="text-danger">*</span></label>
                                <input type="date" name="tanggal_dokumen" value="{{ old('tanggal_dokumen', date('Y-m-d')) }}" class="form-control rounded-3" required>
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label small fw-semibold text-secondary">Unit Kerja</label>
                                <input type="text" name="unit" value="{{ old('unit') }}" class="form-control rounded-3" placeholder="Contoh: Cilacap">
                            </div>

                            <div class="col-12">
                                <label class="form-label small fw-semibold text-secondary">Berkas File <span class="text-danger">*</span></label>
                                <input type="file" name="file_dokumen" id="inputBerkasUnggah" class="form-control rounded-3" accept=".pdf,.doc,.docx,.xls,.xlsx,.png,.jpg" required>
                                <div id="errorBerkasUnggah" class="text-danger small mt-1 fw-semibold" style="display: none;"></div>
                                <small id="hintBerkasUnggah" class="text-muted" style="font-size: 0.72rem;">Format: PDF, DOCX, XLSX (Maks. 20MB)</small>
                            </div>

                            <div class="col-12">
                                <x-pilih-lokasi :rak="old('nomor_rak')" :tingkat="old('no_tingkat')" :box="old('no_box')" />
                            </div>

                            <div class="col-12">
                                <label class="form-label small fw-semibold text-secondary">Deskripsi / Isi Dokumen</label>
                                <textarea name="deskripsi" class="form-control rounded-3" rows="2" placeholder="Contoh: - Kontrak Pengadaan">{{ old('deskripsi') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer border-0 pt-0 pb-4 px-4">
                        <button type="button" class="btn btn-light rounded-3 px-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" id="btnSubmitUnggah" class="btn btn-primary rounded-3 px-4">Unggah & Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalUbah" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header border-0 pb-0 pt-4 px-4">
                    <div>
                        <h5 class="modal-title fw-bold text-primary mb-1">Ubah Metadata Dokumen</h5>
                        <span id="editNomorDokumen" class="badge bg-light text-primary border font-monospace" style="font-size: 0.8rem;"></span>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                {{-- <form id="formUbah" method="POST" enctype="multipart/form-data"> --}}
                    <form id="formUbah" method="POST" enctype="multipart/form-data" data-url="{{ route('dokumen.update', '__ID__') }}"></form>

                    @csrf
                    @method('PUT')
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-secondary">Judul Dokumen <span class="text-danger">*</span></label>
                            <input type="text" name="judul" id="editJudul" class="form-control rounded-3" required>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-12 col-md-6">
                                <label class="form-label small fw-semibold text-secondary">Tanggal Dokumen</label>
                                <input type="date" name="tanggal_dokumen" id="editTanggal" class="form-control rounded-3">
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label small fw-semibold text-secondary">Unit Kerja</label>
                                <input type="text" name="unit" id="editUnit" class="form-control rounded-3">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-secondary mb-1">Lokasi Arsip Fisik</label>
                            <x-pilih-lokasi />
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-secondary mb-1">Berkas Dokumen</label>

                            <div id="boxFileSaatIni" class="p-3 mb-2 bg-light border rounded-3 align-items-center justify-content-between" style="display: none;">
                                <div class="text-truncate me-2">
                                    <div class="text-muted" style="font-size: 0.72rem;">Berkas saat ini:</div>
                                    <div id="editNamaFile" class="fw-bold text-dark text-truncate" style="font-size: 0.85rem;"></div>
                                </div>
                                <span class="badge bg-white text-secondary border px-2 py-1" style="font-size: 0.72rem;">Tersimpan</span>
                            </div>

                            <label class="form-label text-muted mb-1" style="font-size: 0.75rem;">Ganti Berkas Dokumen (Opsional)</label>
                            <input type="file" id="editFileInput" name="file_dokumen" class="form-control rounded-3" accept=".pdf,.doc,.docx,.xls,.xlsx,.png,.jpg,.jpeg">
                            <div id="errorBerkasUbah" class="text-danger small mt-1 fw-semibold" style="display: none;"></div>
                            <small id="hintBerkasUbah" class="text-muted" style="font-size: 0.72rem;">Format: PDF, DOCX, XLSX (Maks. 20MB). Kosongkan jika tidak ingin mengganti berkas.</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-secondary">Deskripsi / Isi Dokumen</label>
                            <textarea name="deskripsi" id="editDeskripsi" class="form-control rounded-3" rows="2"></textarea>
                        </div>
                    </div>

                    <div class="modal-footer border-0 pt-0 pb-4 px-4">
                        <button type="button" class="btn btn-light rounded-3 px-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary rounded-3 px-4">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalHapus" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content rounded-4 border-0 shadow">
                {{-- <form id="formHapus" method="POST"> --}}
                    <form id="formHapus" method="POST" data-url="{{ route('dokumen.destroy', '__ID__') }}">
                    @csrf
                    @method('DELETE')
                    <div class="modal-body p-4 text-center">
                        <h6 class="fw-bold text-dark mb-1">Hapus Dokumen?</h6>
                        <p class="text-muted small mb-3">Dokumen <strong id="hapusNomorDokumen"></strong> akan dihapus permanen.</p>
                        <div class="d-flex justify-content-center gap-2">
                            <button type="button" class="btn btn-light btn-sm rounded-3 px-3" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-danger btn-sm rounded-3 px-3 fw-semibold">Ya, Hapus</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div id="popupPeringatanUkuran" class="position-fixed top-0 start-0 w-100 h-100 d-none justify-content-center align-items-center" style="background-color: rgba(0, 0, 0, 0.55); z-index: 9999;">
        <div class="card border-0 shadow-lg rounded-4 p-4 text-center mx-3" style="max-width: 420px; width: 100%; background: #ffffff;">
            <h5 class="fw-bold text-dark mb-2">Ukuran Berkas Terlalu Besar</h5>
            <p class="text-muted small mb-3">Berkas <strong id="namaBerkasPopup" class="text-dark"></strong> melebihi batas maksimal yang diizinkan sistem.</p>
            <div class="p-2 mb-3 rounded-3 bg-light border small text-secondary">
                <div>Ukuran berkas Anda: <strong id="ukuranBerkasPopup" class="text-danger"></strong></div>
                <div>Batas maksimal berkas: <strong>20 MB</strong></div>
            </div>
            <button type="button" id="btnTutupPopupUkuran" class="btn btn-primary rounded-3 w-100 py-2 fw-semibold">Saya Mengerti</button>
        </div>
    </div>

    <script src="{{ asset('js/admin/pemusnahan-pilih.js') }}"></script>

    <script>
    (function () {
        const selectApis = new Map();

        function pasangScrollDropdown(selectEl) {
            if (!selectEl) return null;
            if (selectApis.has(selectEl)) {
                const api = selectApis.get(selectEl);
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

            const obs = new MutationObserver(sinkron);
            obs.observe(selectEl, { childList: true, subtree: true, attributes: true });

            const api = { sinkron };
            selectApis.set(selectEl, api);
            sinkron();
            return api;
        }

        function initSemuaSelect() {
            document.querySelectorAll('select').forEach(pasangScrollDropdown);
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initSemuaSelect);
        } else {
            initSemuaSelect();
        }

        document.addEventListener('shown.bs.modal', function () {
            initSemuaSelect();
        });

        document.addEventListener('click', function () {
            document.querySelectorAll('.sc-select-wrap.is-open').forEach(el => {
                el.classList.remove('is-open');
            });
        });

        const modalBagian = document.getElementById('modalBagian');
        const modalKodeSurat = document.getElementById('modalKodeSurat');
        if (modalBagian && modalKodeSurat) {
            const opsiAsli = Array.from(modalKodeSurat.options).map(o => o.cloneNode(true));

            function saringKodeSurat() {
                const bagianId = modalBagian.value;
                const nilaiSaatIni = modalKodeSurat.value;

                modalKodeSurat.innerHTML = '';
                opsiAsli.forEach(opt => {
                    if (!opt.value || !bagianId || opt.dataset.bagian === bagianId) {
                        modalKodeSurat.appendChild(opt.cloneNode(true));
                    }
                });

                const masihAda = Array.from(modalKodeSurat.options).some(o => o.value === nilaiSaatIni);
                modalKodeSurat.value = masihAda ? nilaiSaatIni : '';
                pasangScrollDropdown(modalKodeSurat);
            }

            modalBagian.addEventListener('change', function () {
                pasangScrollDropdown(modalBagian);
                saringKodeSurat();
            });
        }
    })();
    </script>

    <script>
    (function () {
        const kolomTabel = document.getElementById('kolomTabel');
        const panelDetail = document.getElementById('panelDetail');
        const framePreview = document.getElementById('framePreview');
        const noticeNonPreview = document.getElementById('noticeNonPreview');
        const noticeJudulEkstensi = document.getElementById('noticeJudulEkstensi');
        const btnNoticeDownload = document.getElementById('btnNoticeDownload');
        const previewNomor = document.getElementById('previewNomor');
        const previewJudul = document.getElementById('previewJudul');
        const btnDetailDownload = document.getElementById('btnDetailDownload');
        const btnDetailUbah = document.getElementById('btnDetailUbah');
        const btnDetailHapus = document.getElementById('btnDetailHapus');

        function tandaiBaris(id) {
            document.querySelectorAll('.baris-dokumen').forEach(function (row) {
                row.classList.remove('table-success');
            });

            const baris = id ? document.getElementById('baris-' + id) : null;

            if (baris) {
                baris.classList.add('table-success');
            }
        }

        document.querySelectorAll('.btn-buka-preview').forEach(function (elem) {
            elem.addEventListener('click', function () {
                const id = this.dataset.id;
                const ekstensi = (this.dataset.ekstensi || '').toLowerCase();

                kolomTabel.classList.remove('col-12');
                kolomTabel.classList.add('col-12', 'col-lg-7');
                panelDetail.classList.remove('d-none');

                previewNomor.textContent = this.dataset.nomor || '-';
                previewJudul.textContent = this.dataset.judul || '';
                btnDetailDownload.href = this.dataset.download;

                if (ekstensi === 'pdf' || ['png', 'jpg', 'jpeg'].includes(ekstensi)) {
                    noticeNonPreview.style.display = 'none';
                    framePreview.style.display = 'block';
                    framePreview.src = this.dataset.preview;
                } else {
                    framePreview.src = '';
                    framePreview.style.display = 'none';
                    noticeNonPreview.style.display = 'flex';
                    noticeJudulEkstensi.textContent = 'Berkas .' + ekstensi.toUpperCase();
                    btnNoticeDownload.href = this.dataset.download;
                }

                btnDetailUbah.onclick = function () {
                    const tombol = document.querySelector('.btn-edit[data-id="' + id + '"]');
                    if (tombol) tombol.click();
                };

                btnDetailHapus.onclick = function () {
                    const tombol = document.querySelector('.btn-delete[data-id="' + id + '"]');
                    if (tombol) tombol.click();
                };

                tandaiBaris(id);
            });
        });

        document.getElementById('btnTutupDetail').addEventListener('click', function () {
            framePreview.src = '';
            framePreview.style.display = 'none';
            noticeNonPreview.style.display = 'none';
            panelDetail.classList.add('d-none');
            kolomTabel.classList.remove('col-lg-7');
            kolomTabel.classList.add('col-12');
            tandaiBaris(null);
        });

        document.querySelectorAll('.btn-edit').forEach(function (button) {
            button.addEventListener('click', function () {
                const lokasi = this.dataset.lokasiTeks || '';
                const cocokRak = lokasi.match(/Rak\s*([^/]+)/i);
                const cocokTingkat = lokasi.match(/Tingkat\s*([^/]+)/i);
                const cocokBox = lokasi.match(/Box\s*([^/]+)/i);

                // document.getElementById('formUbah').action = '/dokumen/' + this.dataset.id;
                const formUbah = document.getElementById('formUbah');
                formUbah.action = formUbah.dataset.url.replace('__ID__', this.dataset.id);
                document.getElementById('editNomorDokumen').textContent = this.dataset.nomor || '';
                document.getElementById('editJudul').value = this.dataset.judul || '';
                document.getElementById('editTanggal').value = this.dataset.tanggal || '';
                document.getElementById('editUnit').value = this.dataset.unit || '';
                document.getElementById('editDeskripsi').value = this.dataset.deskripsi || '';

                window.isiLokasi(
                    document.querySelector('#formUbah [data-lokasi]'),
                    this.dataset.nomorRak || (cocokRak ? cocokRak[1].trim() : ''),
                    this.dataset.noTingkat || (cocokTingkat ? cocokTingkat[1].trim() : ''),
                    this.dataset.noBox || (cocokBox ? cocokBox[1].trim() : '')
                );

                const inputFile = document.getElementById('editFileInput');
                inputFile.value = '';
                inputFile.classList.remove('is-invalid');
                document.getElementById('errorBerkasUbah').style.display = 'none';
                document.getElementById('hintBerkasUbah').style.display = 'block';

                const kotakFile = document.getElementById('boxFileSaatIni');

                if (this.dataset.file) {
                    document.getElementById('editNamaFile').textContent = this.dataset.file;
                    kotakFile.style.display = 'flex';
                } else {
                    kotakFile.style.display = 'none';
                }
            });
        });

        document.querySelectorAll('.btn-delete').forEach(function (button) {
            button.addEventListener('click', function () {
                // document.getElementById('formHapus').action = '/dokumen/' + this.dataset.id;
                const formHapus = document.getElementById('formHapus');
                formHapus.action = formHapus.dataset.url.replace('__ID__', this.dataset.id);
                document.getElementById('hapusNomorDokumen').textContent = this.dataset.nomor || 'ini';
            });
        });

        const formUnggah = document.getElementById('formUnggah');
        const btnSubmitUnggah = document.getElementById('btnSubmitUnggah');
        const modalUnggah = document.getElementById('modalUnggah');

        formUnggah.addEventListener('submit', function () {
            btnSubmitUnggah.disabled = true;
            btnSubmitUnggah.textContent = 'Mengunggah...';
        });

        modalUnggah.addEventListener('hidden.bs.modal', function () {
            formUnggah.reset();
            formUnggah.querySelector('input[name="tanggal_dokumen"]').value = new Date().toISOString().split('T')[0];
            btnSubmitUnggah.disabled = false;
            btnSubmitUnggah.textContent = 'Unggah & Simpan';
            document.getElementById('errorBerkasUnggah').style.display = 'none';
            document.getElementById('hintBerkasUnggah').style.display = 'block';
            document.getElementById('inputBerkasUnggah').classList.remove('is-invalid');
        });

        const popupUkuran = document.getElementById('popupPeringatanUkuran');

        function tutupPopup() {
            popupUkuran.classList.remove('d-flex');
            popupUkuran.classList.add('d-none');
        }

        document.getElementById('btnTutupPopupUkuran').addEventListener('click', tutupPopup);

        popupUkuran.addEventListener('click', function (e) {
            if (e.target === popupUkuran) tutupPopup();
        });

        function cekUkuranBerkas(input, pesan, petunjuk) {
            input.addEventListener('change', function () {
                const berkas = this.files && this.files[0];

                if (!berkas) return;

                const ukuranMB = (berkas.size / (1024 * 1024)).toFixed(2);

                if (berkas.size > 20 * 1024 * 1024) {
                    this.value = '';
                    this.classList.add('is-invalid');
                    pesan.textContent = 'Ukuran berkas terlalu besar (' + ukuranMB + ' MB). Maksimal 20 MB.';
                    pesan.style.display = 'block';
                    petunjuk.style.display = 'none';
                    document.getElementById('namaBerkasPopup').textContent = '"' + berkas.name + '"';
                    document.getElementById('ukuranBerkasPopup').textContent = ukuranMB + ' MB';
                    popupUkuran.classList.remove('d-none');
                    popupUkuran.classList.add('d-flex');
                } else {
                    this.classList.remove('is-invalid');
                    pesan.style.display = 'none';
                    petunjuk.style.display = 'block';
                }
            });
        }

        cekUkuranBerkas(
            document.getElementById('inputBerkasUnggah'),
            document.getElementById('errorBerkasUnggah'),
            document.getElementById('hintBerkasUnggah')
        );

        cekUkuranBerkas(
            document.getElementById('editFileInput'),
            document.getElementById('errorBerkasUbah'),
            document.getElementById('hintBerkasUbah')
        );
    })();
    </script>
</x-admin.layout>