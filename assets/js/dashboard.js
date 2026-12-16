// Dashboard: animasi muncul bertahap untuk banner, kartu aspek, dan tips.
document.addEventListener('DOMContentLoaded', function () {
    var elemen = document.querySelectorAll('.dashboard .hero, .dashboard .aspect-card, .dashboard .daily-tip');

    elemen.forEach(function (el) { el.classList.add('muncul'); });

    elemen.forEach(function (el, i) {
        setTimeout(function () { el.classList.add('tampil'); }, 80 * i);
    });
});
