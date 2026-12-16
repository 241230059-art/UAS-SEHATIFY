// Hasil: panel penjelasan CF dan animasi muncul kartu.
document.addEventListener('DOMContentLoaded', function () {
    var tombol = document.getElementById('tombolCf');
    var isi = document.getElementById('isiCf');

    if (tombol && isi) {
        tombol.addEventListener('click', function () {
            var buka = tombol.getAttribute('aria-expanded') === 'true';
            tombol.setAttribute('aria-expanded', String(!buka));
            isi.hidden = buka;
        });
    }

    var kartu = document.querySelectorAll('.hasil .kartu-hasil, .hasil .rekomendasi');
    kartu.forEach(function (el) { el.classList.add('muncul'); });
    kartu.forEach(function (el, i) {
        setTimeout(function () { el.classList.add('tampil'); }, 70 * i);
    });
});
