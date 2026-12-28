(function () {
	var ac = document.querySelector('.menu-ac'), nav = document.getElementById('ana-menu');
	if (ac && nav) ac.addEventListener('click', function () {
		ac.setAttribute('aria-expanded', nav.classList.toggle('acik'));
	});
	var buyuk = document.getElementById('buyuk-foto');
	var kucuk = document.querySelectorAll('.kucukler button');
	kucuk.forEach(function (b) {
		b.addEventListener('click', function () {
			buyuk.removeAttribute('srcset');
			buyuk.src = b.dataset.buyuk;
			kucuk.forEach(function (x) { x.setAttribute('aria-current', x === b); });
		});
	});
})();
