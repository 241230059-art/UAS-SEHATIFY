// Riwayat: filter tanggal dan urutan tanpa memuat ulang halaman
// (data dari proses/ambil_riwayat.php; bila gagal, formulir tetap bekerja lewat submit biasa).
document.addEventListener('DOMContentLoaded', function () {
    var halaman = document.getElementById('halamanRiwayat');
    var form = document.getElementById('formFilter');
    if (!halaman || !form) { return; }

    var endpoint = halaman.dataset.endpoint;
    var urlDetail = halaman.dataset.detail;
    var tanggal = document.getElementById('filterTanggal');
    var urut = document.getElementById('filterUrut');
    var badan = document.getElementById('badanTabel');
    var total = document.getElementById('jumlahTotal');

    var kolom = [
        ['tidur', 'Pola Tidur'], ['aktivitas', 'Aktivitas Fisik'],
        ['makan', 'Pola Makan'], ['minum', 'Kebiasaan Minum']
    ];

    function kelas(kategori) {
        return { Baik: 'baik', Cukup: 'cukup', Kurang: 'kurang' }[kategori] || 'cukup';
    }

    function sel(label, isi) {
        var td = document.createElement('td');
        td.setAttribute('data-label', label);
        if (isi) { td.appendChild(isi); }
        return td;
    }

    function teks(nilai) { return document.createTextNode(nilai); }

    function gambar(data) {
        badan.textContent = '';

        if (!data.length) {
            var tr = document.createElement('tr');
            tr.className = 'baris-kosong';
            var td = document.createElement('td');
            td.colSpan = 7;
            td.textContent = tanggal.value
                ? 'Tidak ada penilaian pada tanggal tersebut.'
                : 'Belum ada riwayat penilaian. Mulai penilaian pertamamu!';
            tr.appendChild(td);
            badan.appendChild(tr);
            return;
        }

        data.forEach(function (r, i) {
            var tr = document.createElement('tr');
            tr.appendChild(sel('No', teks(String(i + 1))));
            tr.appendChild(sel('Tanggal', teks(r.tanggal)));

            kolom.forEach(function (k) {
                var badge = document.createElement('span');
                badge.className = 'badge ' + kelas(r[k[0]]);
                badge.textContent = r[k[0]];
                tr.appendChild(sel(k[1], badge));
            });

            var a = document.createElement('a');
            a.className = 'detail';
            a.href = urlDetail + '?id=' + encodeURIComponent(r.id);
            a.textContent = 'Lihat Detail';
            tr.appendChild(sel('Aksi', a));

            badan.appendChild(tr);
        });
    }

    function muat() {
        var params = new URLSearchParams({ tanggal: tanggal.value, urut: urut.value });

        fetch(endpoint + '?' + params.toString(), { credentials: 'same-origin' })
            .then(function (res) {
                if (!res.ok) { throw new Error('gagal'); }
                return res.json();
            })
            .then(function (json) {
                if (!json.sukses) { throw new Error('gagal'); }
                total.textContent = json.total;
                gambar(json.data);
            })
            .catch(function () { form.submit(); }); // cadangan: muat ulang halaman
    }

    tanggal.addEventListener('change', muat);
    urut.addEventListener('change', muat);

    form.addEventListener('submit', function (ev) {
        ev.preventDefault();
        muat();
    });

    document.getElementById('resetFilter').addEventListener('click', function (ev) {
        ev.preventDefault();
        tanggal.value = '';
        urut.value = 'terbaru';
        muat();
    });
});
