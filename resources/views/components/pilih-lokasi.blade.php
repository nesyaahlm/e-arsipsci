@props(['rak' => null, 'tingkat' => null, 'box' => null, 'namaBox' => 'no_box'])

<div class="row g-2" data-lokasi data-pohon="{{ json_encode(\App\Models\LokasiArsip::pohon()) }}" data-awal="{{ json_encode([$rak, $tingkat, $box]) }}">
    <div class="col-md-4">
        <label class="form-label">Nomor Rak</label>
        <select name="nomor_rak" class="form-select" data-rak></select>
    </div>
    <div class="col-md-4" data-wadah-tingkat hidden>
        <label class="form-label">Nomor Tingkat</label>
        <select name="no_tingkat" class="form-select" data-tingkat disabled></select>
    </div>
    <div class="col-md-4" data-wadah-box hidden>
        <label class="form-label">Nomor Box</label>
        <select name="{{ $namaBox }}" class="form-select" data-box disabled></select>
    </div>
</div>

@once
    <script>
        (function () {
            function isi(pilihan, nama, daftar, nilai) {
                pilihan.innerHTML = '';
                pilihan.add(new Option('Pilih ' + nama.toLowerCase(), ''));

                if (nilai && daftar.indexOf(nilai) === -1) {
                    daftar = daftar.concat(nilai);
                }

                daftar.forEach(function (n) {
                    pilihan.add(new Option(nama + ' ' + n, n));
                });

                pilihan.value = nilai;
            }

            window.isiLokasi = function (grup, rak, tingkat, box) {
                var pohon = JSON.parse(grup.dataset.pohon);
                var r = String(rak || '');
                var t = r ? String(tingkat || '') : '';
                var b = t ? String(box || '') : '';
                var dataRak = pohon.find(function (x) { return x.nomor === r; });
                var daftarTingkat = dataRak ? dataRak.tingkat : [];
                var dataTingkat = daftarTingkat.find(function (x) { return x.nomor === t; });
                var pilihRak = grup.querySelector('[data-rak]');
                var pilihTingkat = grup.querySelector('[data-tingkat]');
                var pilihBox = grup.querySelector('[data-box]');

                isi(pilihRak, 'Rak', pohon.map(function (x) { return x.nomor; }), r);
                isi(pilihTingkat, 'Tingkat', daftarTingkat.map(function (x) { return x.nomor; }), t);
                isi(pilihBox, 'Box', dataTingkat ? dataTingkat.box : [], b);

                pilihTingkat.disabled = !r;
                grup.querySelector('[data-wadah-tingkat]').hidden = !r;
                pilihBox.disabled = !t;
                grup.querySelector('[data-wadah-box]').hidden = !t;
            };

            function awal(grup) {
                var nilai = JSON.parse(grup.dataset.awal);
                window.isiLokasi(grup, nilai[0], nilai[1], nilai[2]);
            }

            document.addEventListener('change', function (e) {
                var grup = e.target.closest('[data-lokasi]');

                if (!grup) {
                    return;
                }

                var rak = grup.querySelector('[data-rak]').value;
                var tingkat = e.target.matches('[data-rak]') ? '' : grup.querySelector('[data-tingkat]').value;
                var box = e.target.matches('[data-box]') ? e.target.value : '';

                window.isiLokasi(grup, rak, tingkat, box);
            });

            document.addEventListener('reset', function (e) {
                setTimeout(function () {
                    e.target.querySelectorAll('[data-lokasi]').forEach(awal);
                });
            });

            document.addEventListener('DOMContentLoaded', function () {
                document.querySelectorAll('[data-lokasi]').forEach(awal);
            });
        })();
    </script>
@endonce