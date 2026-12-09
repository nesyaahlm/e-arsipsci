<div class="d-flex flex-wrap gap-2 align-items-center">
    <form method="POST" action="{{ route('lokasi.update', $item) }}" class="d-flex gap-2 align-items-center">
        @csrf
        @method('PUT')
        <span class="fw-semibold" style="min-width: 60px;">{{ $nama }}</span>
        <input type="text" name="nomor" value="{{ $item->nomor }}" maxlength="30" class="form-control form-control-sm" style="width: 90px;" required>
        <button type="submit" class="btn btn-sm btn-outline-secondary">Simpan</button>
    </form>
    <form method="POST" action="{{ route('lokasi.destroy', $item) }}" onsubmit="return confirm('Hapus {{ $nama }} ini beserta isinya?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
    </form>
</div>