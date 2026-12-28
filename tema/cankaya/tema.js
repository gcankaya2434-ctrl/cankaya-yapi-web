(function () {
	var ac = document.querySelector('.menu-ac'), nav = document.getElementById('ana-menu');
	if (ac && nav) ac.addEventListener('click', function () {
		ac.setAttribute('aria-expanded', nav.classList.toggle('acik'));
	});
	// Sohbet kutusu Esc ile veya dışına tıklayınca kapanır.
	var sohbet = document.querySelector('.sohbet');
	if (sohbet) {
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && sohbet.open) {
				sohbet.open = false;
				sohbet.querySelector('summary').focus();
			}
		});
		document.addEventListener('click', function (e) {
			if (sohbet.open && !sohbet.contains(e.target)) sohbet.open = false;
		});
	}
	// İletişim formu: ad ve konu mesaja eklenir. JavaScript kapalıysa yalnız mesaj gider.
	var form = document.getElementById('iletisim-formu');
	if (form) form.addEventListener('submit', function (e) {
		e.preventDefault();
		var ad = document.getElementById('f-ad').value.trim();
		var satirlar = ['Konu: ' + document.getElementById('f-konu').value, document.getElementById('f-mesaj').value.trim()];
		if (ad) satirlar.unshift('Ad: ' + ad);
		location.href = form.action + '?text=' + encodeURIComponent(satirlar.join('\n'));
	});
	var buyuk = document.getElementById('buyuk-foto');
	var kucuk = document.querySelectorAll('.kucukler button');
	kucuk.forEach(function (b) {
		b.addEventListener('click', function () {
			buyuk.removeAttribute('srcset');
			buyuk.src = b.dataset.buyuk;
			document.getElementById('buyuk-bag').href = b.dataset.buyuk;
			kucuk.forEach(function (x) { x.setAttribute('aria-current', x === b); });
		});
	});
	// Galeri süzgeci.
	var suzgec = document.querySelector('.suzgec');
	if (suzgec) {
		var durum = '';
		var proje = document.getElementById('proje-sec');
		var kareler = document.querySelectorAll('#galeri-tum .kare');
		var suz = function () {
			var n = 0;
			kareler.forEach(function (k) {
				var gorunur = (!durum || k.dataset.durum === durum) && (!proje.value || k.dataset.proje === proje.value);
				k.hidden = !gorunur;
				if (gorunur) n++;
			});
			suzgec.querySelector('.sayi').textContent = n + ' fotoğraf';
		};
		suzgec.querySelectorAll('button').forEach(function (b) {
			b.addEventListener('click', function () {
				durum = b.dataset.durum;
				suzgec.querySelectorAll('button').forEach(function (x) { x.setAttribute('aria-pressed', x === b); });
				suz();
			});
		});
		proje.addEventListener('change', suz);
		suzgec.hidden = false;
		suz();
	}

	// Fotoğraf büyütme: ok tuşları, parmakla kaydırma, Esc ile kapatma.
	if (window.HTMLDialogElement && document.querySelector('.kare, #buyuk-bag')) {
		var kutu = document.createElement('dialog');
		kutu.className = 'isik';
		kutu.setAttribute('aria-label', 'Fotoğraf görüntüleyici');
		kutu.innerHTML = '<button type="button" class="isik-kapat" aria-label="Kapat">×</button>' +
			'<button type="button" class="isik-once" aria-label="Önceki fotoğraf">‹</button>' +
			'<figure><img alt=""><figcaption aria-live="polite"></figcaption></figure>' +
			'<button type="button" class="isik-sonra" aria-label="Sonraki fotoğraf">›</button>';
		document.body.appendChild(kutu);
		var resim = kutu.querySelector('img');
		var altyazi = kutu.querySelector('figcaption');
		var liste = [];
		var sira = 0;
		var goster = function (i) {
			sira = (i + liste.length) % liste.length;
			resim.src = liste[sira].adres;
			resim.alt = liste[sira].baslik + ', fotoğraf ' + (sira + 1);
			altyazi.textContent = liste[sira].baslik + ' (' + (sira + 1) + ' / ' + liste.length + ')';
		};
		var ac = function (yeni, i) {
			liste = yeni;
			kutu.querySelector('.isik-once').hidden = kutu.querySelector('.isik-sonra').hidden = liste.length < 2;
			goster(i);
			kutu.showModal();
		};
		document.addEventListener('click', function (e) {
			var kare = e.target.closest('.kare');
			var bag = e.target.closest('#buyuk-bag');
			if (e.ctrlKey || e.metaKey || e.shiftKey || (!kare && !bag)) return;
			e.preventDefault();
			if (kare) {
				var hepsi = Array.prototype.filter.call(kare.parentNode.querySelectorAll('.kare'), function (k) { return !k.hidden; });
				ac(hepsi.map(function (k) { return { adres: k.href, baslik: k.dataset.baslik }; }), hepsi.indexOf(kare));
			} else {
				var kucukler = Array.prototype.slice.call(document.querySelectorAll('.kucukler button'));
				var adresler = kucukler.length ? kucukler.map(function (b) { return b.dataset.buyuk; }) : [bag.href];
				var secili = kucukler.findIndex(function (b) { return b.getAttribute('aria-current') === 'true'; });
				ac(adresler.map(function (a) { return { adres: a, baslik: bag.dataset.baslik }; }), Math.max(secili, 0));
			}
		});
		kutu.querySelector('.isik-kapat').addEventListener('click', function () { kutu.close(); });
		kutu.querySelector('.isik-once').addEventListener('click', function () { goster(sira - 1); });
		kutu.querySelector('.isik-sonra').addEventListener('click', function () { goster(sira + 1); });
		kutu.addEventListener('click', function (e) { if (e.target === kutu) kutu.close(); });
		kutu.addEventListener('keydown', function (e) {
			if (e.key === 'ArrowLeft') goster(sira - 1);
			if (e.key === 'ArrowRight') goster(sira + 1);
		});
		var basX = null;
		kutu.addEventListener('touchstart', function (e) { basX = e.touches[0].clientX; }, { passive: true });
		kutu.addEventListener('touchend', function (e) {
			if (basX === null) return;
			var fark = e.changedTouches[0].clientX - basX;
			if (Math.abs(fark) > 50) goster(sira + (fark < 0 ? 1 : -1));
			basX = null;
		});
	}
})();
