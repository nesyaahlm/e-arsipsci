<form method="POST" action="{{ route('lokasi.store') }}" class="d-flex gap-2">
    @csrf
    <input type="hidden" name="parent_id" value="{{ $indukId }}">
    <input type="text" name="nomor" maxlength="30" class="form-control form-control-sm" style="width: 150px;" placeholder="Nomor {{ strtolower($nama) }}" required>
    <button type="submit" class="btn btn-sm btn-primary">Tambah {{ $nama }}</button>
</form>