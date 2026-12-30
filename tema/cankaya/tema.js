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
	// WhatsApp (iletişimde e-posta da) formları: dolu alanlar "Etiket: değer" satırları olarak mesaja eklenir.
	['iletisim-formu', 'mulk-formu', 'arsa-formu'].forEach(function (kimlik) {
		var form = document.getElementById(kimlik);
		if (!form) return;
		form.hidden = false;
		form.addEventListener('submit', function (e) {
			e.preventDefault();
			// Yalnız boşluk yazılan zorunlu alan da boş sayılır.
			var bos = Array.prototype.find.call(form.querySelectorAll('[required][data-etiket]'), function (a) { return !a.value.trim(); });
			if (bos) { bos.value = ''; bos.reportValidity(); return; }
			var satirlar = form.dataset.giris ? [form.dataset.giris] : [];
			form.querySelectorAll('[data-etiket]').forEach(function (a) {
				if (a.value.trim()) satirlar.push(a.dataset.etiket + ': ' + a.value.trim());
			});
			if (e.submitter && e.submitter.value === 'eposta') {
				location.href = 'mailto:iletisim@cankayayapi.com?subject=' + encodeURIComponent('Web sitesinden mesaj') + '&body=' + encodeURIComponent(satirlar.join('\r\n'));
				return;
			}
			location.href = 'https://wa.me/905556774030?text=' + encodeURIComponent(satirlar.join('\n'));
		});
	});

	// Haritalar yalnız fonksiyonel çerez onayı varsa yüklenir. Onay CookieAdmin'in çerezinden okunur.
	var onayVar = function () {
		var c = document.cookie.match(/(?:^|;\s*)cookieadmin_consent=([^;]*)/);
		try {
			var o = JSON.parse(decodeURIComponent(c[1]));
			return String(o.accept) === 'true' || String(o.functional) === 'true';
		} catch (e) { return false; }
	};
	var haritalar = function () {
		if (!onayVar()) return;
		document.querySelectorAll('iframe[data-onayli-src]:not([src])').forEach(function (h) {
			h.src = h.dataset.onayliSrc;
			if (h.nextElementSibling) h.nextElementSibling.hidden = true;
		});
	};
	haritalar();
	// CookieAdmin onay çerezini düğmeye basıldıktan bir süre sonra (sunucu yanıtıyla) yazar.
	document.addEventListener('click', function () { [300, 1200, 3000, 8000].forEach(function (ms) { setTimeout(haritalar, ms); }); }, true);

	var azHareket = matchMedia('(prefers-reduced-motion: reduce)').matches;
	// Yeni görünen öğe kısa bir belirmeyle gelir; hareket istemeyen ziyaretçide doğrudan görünür.
	var belirt = function (oge) {
		if (!azHareket && oge.animate) oge.animate([{ opacity: 0 }, { opacity: 1 }], { duration: 220, easing: 'ease-out' });
	};

	// Düğme, dokununca ortasından içeri çöker; kısa dokunuşta da hareket sonuna kadar oynar.
	if (!azHareket) {
		var cokenler = '.btn,.sekmeler a,.sekmeler button,a.page-numbers,.panel li a,.sosyal a,.kayar-dugme>button,.basa,.isik button,.menu-ac';
		var cok = function (e) {
			var d = e.target.closest && e.target.closest(cokenler);
			if (!d || (e.type === 'click' && e.detail)) return; // Tıklamayı pointerdown karşıladı; klavye ise buradan geçer.
			d.classList.remove('cok');
			void d.offsetWidth; // Art arda basınca baştan başlasın.
			d.classList.add('cok');
		};
		document.addEventListener('pointerdown', cok);
		document.addEventListener('click', cok);
		document.addEventListener('animationend', function (e) { if (e.animationName === 'cok') e.target.classList.remove('cok'); });
	}

	// Üst görsel: diğer açılar sayfa yüklendikten sonra iner, hepsi hazır olunca geçiş başlar.
	var sahne = document.querySelector('.sahne'), digerAci = sahne ? sahne.querySelectorAll('img[data-src]') : [];
	if (digerAci.length && !azHareket) {
		addEventListener('load', function () {
			Promise.all([].map.call(digerAci, function (g) {
				g.srcset = g.dataset.srcset;
				g.src = g.dataset.src;
				return g.decode();
			})).then(function () { sahne.classList.add('uclu'); }).catch(function () {});
		});
	}

	// Kayan şeritler: oklar ve sayfa noktaları.
	document.querySelectorAll('.kayar').forEach(function (k) {
		var ic = k.querySelector('.kayar-ic'), dugme = k.querySelector('.kayar-dugme'), noktalar = k.querySelector('.noktalar');
		var git = function (x) { ic.scrollTo({ left: x, behavior: azHareket ? 'auto' : 'smooth' }); };
		var oge = ic.children;
		var gorunen = function () { // aynı anda görünen öğe sayısı
			return oge.length < 2 ? 1 : Math.max(1, Math.round(ic.clientWidth / (oge[1].offsetLeft - oge[0].offsetLeft)));
		};
		var adim = function () { return oge.length < 2 ? ic.clientWidth : (oge[1].offsetLeft - oge[0].offsetLeft) * gorunen(); };
		var sayfa = function () { return Math.max(1, Math.ceil(oge.length / gorunen())); };
		var isaretle = function () {
			var son = ic.scrollLeft + ic.clientWidth >= ic.scrollWidth - 10;
			var i = son ? noktalar.children.length - 1 : Math.round(ic.scrollLeft / adim());
			Array.prototype.forEach.call(noktalar.children, function (n, j) {
				if (j === i) n.setAttribute('aria-current', 'true'); else n.removeAttribute('aria-current');
			});
		};
		var kur = function () {
			var n = sayfa();
			dugme.hidden = n < 2;
			if (noktalar.children.length !== n) {
				noktalar.textContent = '';
				for (var i = 0; i < n; i++) (function (i) {
					var b = document.createElement('button');
					b.type = 'button';
					b.setAttribute('aria-label', (i + 1) + '. bölüm');
					b.addEventListener('click', function () { git(i * adim()); });
					noktalar.appendChild(b);
				})(i);
			}
			isaretle();
		};
		k.querySelector('.geri').addEventListener('click', function () { git(ic.scrollLeft < 10 ? ic.scrollWidth : ic.scrollLeft - adim()); });
		k.querySelector('.ileri').addEventListener('click', function () { git(ic.scrollLeft + ic.clientWidth >= ic.scrollWidth - 10 ? 0 : ic.scrollLeft + adim()); });
		ic.addEventListener('scroll', function () { clearTimeout(ic.bekle); ic.bekle = setTimeout(isaretle, 80); }, { passive: true });
		addEventListener('resize', kur);
		kur();
	});

	// Güncel ilanlar: Tümü / Satılık / Kiralık ve "Daha fazla göster".
	var guncel = document.getElementById('guncel');
	if (guncel) {
		var bolum = guncel.closest('.bolum'), sekme = bolum.querySelector('.sekmeler'), daha = bolum.querySelector('.daha'), yok = bolum.querySelector('.yok');
		var tur = '', ilk = innerWidth < 600 ? 4 : 8, sinir = ilk;
		var ciz = function () {
			var n = 0;
			Array.prototype.forEach.call(guncel.children, function (k) {
				var uygun = !tur || k.dataset.islem === tur;
				if (uygun) n++;
				var gizli = !uygun || n > sinir;
				if (k.hidden && !gizli) belirt(k);
				k.hidden = gizli;
			});
			daha.hidden = n <= sinir;
			yok.hidden = n > 0;
		};
		sekme.querySelectorAll('button').forEach(function (b) {
			b.addEventListener('click', function () {
				tur = b.dataset.islem;
				sinir = ilk;
				sekme.querySelectorAll('button').forEach(function (x) { x.setAttribute('aria-pressed', x === b); });
				ciz();
			});
		});
		daha.addEventListener('click', function () { sinir += ilk; ciz(); });
		sekme.hidden = false;
		ciz();
	}

	// Kredi taksit hesabı (eşit taksit).
	var hesap = document.getElementById('hesap');
	if (hesap) {
		var al = function (k) { return document.getElementById(k); };
		var tl = function (n) { return Math.round(n).toLocaleString('tr-TR') + ' TL'; };
		var hesapla = function () {
			var p = +al('h-tutar').value, r = parseFloat(al('h-faiz').value) / 100, n = Math.round(+al('h-vade').value);
			var gecerli = p > 0 && r >= 0 && n >= 1;
			var taksit = gecerli ? (r ? p * r / (1 - Math.pow(1 + r, -n)) : p / n) : 0;
			al('h-taksit').textContent = gecerli ? tl(taksit) : 'Faiz oranını girin';
			al('h-toplam-faiz').textContent = gecerli ? tl(taksit * n - p) : '-';
			al('h-toplam').textContent = gecerli ? tl(taksit * n) : '-';
			al('h-pasta').style.setProperty('--oran', gecerli ? (p / (taksit * n) * 100) + '%' : '100%');
		};
		// Her kutunun altındaki kaydırma çubuğu aynı değeri değiştirir.
		[['h-tutar', 0, 10000000, 50000], ['h-faiz', 0, 10, 0.01], ['h-vade', 1, 240, 1]].forEach(function (a) {
			var kutu = al(a[0]), cubuk = document.createElement('input');
			cubuk.type = 'range';
			cubuk.min = a[1]; cubuk.max = a[2]; cubuk.step = a[3];
			cubuk.value = kutu.value || 0;
			cubuk.setAttribute('aria-label', kutu.previousElementSibling.textContent + ', kaydırarak seçin');
			kutu.after(cubuk);
			cubuk.addEventListener('input', function () { kutu.value = cubuk.value; hesapla(); });
			kutu.addEventListener('input', function () { cubuk.value = kutu.value || 0; hesapla(); });
		});
		hesap.addEventListener('submit', function (e) { e.preventDefault(); });
		hesap.hidden = false;
		hesapla();
	}

	// Sayfa başına dön.
	var basa = document.querySelector('.basa');
	if (basa) {
		addEventListener('scroll', function () { basa.hidden = scrollY < 700; }, { passive: true });
		basa.addEventListener('click', function () { scrollTo({ top: 0, behavior: azHareket ? 'auto' : 'smooth' }); });
	}

	// Bölümler ekrana girerken hafifçe belirir. İlk ekrandakilere dokunulmaz.
	if (!azHareket && 'IntersectionObserver' in window) {
		var goz = new IntersectionObserver(function (liste) {
			liste.forEach(function (g) {
				if (g.isIntersecting) { g.target.classList.add('gorundu'); goz.unobserve(g.target); }
			});
		}, { rootMargin: '0px 0px -8% 0px' });
		document.querySelectorAll('main .bolum > .kap').forEach(function (b) {
			if (b.getBoundingClientRect().top > innerHeight) { b.classList.add('belir'); goz.observe(b); }
		});
	}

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
				if (k.hidden && gorunur) belirt(k);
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
	if (window.HTMLDialogElement && document.querySelector('.kare')) {
		var kutu = document.createElement('dialog');
		kutu.className = 'isik';
		kutu.setAttribute('aria-label', 'Fotoğraf görüntüleyici');
		kutu.innerHTML = '<button type="button" class="isik-kapat" aria-label="Kapat">×</button>' +
			'<button type="button" class="isik-once" aria-label="Önceki fotoğraf">‹</button>' +
			'<figure><img alt=""><video controls playsinline hidden></video><figcaption aria-live="polite"></figcaption></figure>' +
			'<button type="button" class="isik-sonra" aria-label="Sonraki fotoğraf">›</button>';
		document.body.appendChild(kutu);
		var resim = kutu.querySelector('img');
		var film = kutu.querySelector('video');
		var altyazi = kutu.querySelector('figcaption');
		var liste = [];
		var sira = 0;
		var goster = function (i) {
			sira = (i + liste.length) % liste.length;
			film.pause();
			film.hidden = !liste[sira].video;
			resim.hidden = !film.hidden;
			if (!film.hidden) {
				film.src = liste[sira].adres;
				film.setAttribute('aria-label', liste[sira].baslik);
				altyazi.textContent = liste[sira].baslik;
				var oynat = film.play();
				if (oynat) oynat.catch(function () {}); // Tarayıcı izin vermezse ziyaretçi düğmeyle başlatır.
				return;
			}
			if (resim.getAttribute('src') !== liste[sira].adres) {
				resim.style.opacity = 0; // Yeni fotoğraf inince belirir, eskisi yanlış yazıyla kalmaz.
				resim.src = liste[sira].adres;
			}
			resim.alt = liste[sira].baslik + ', fotoğraf ' + (sira + 1);
			altyazi.textContent = liste[sira].baslik + ' (' + (sira + 1) + ' / ' + liste.length + ')';
		};
		resim.addEventListener('load', function () {
			resim.style.opacity = '';
			belirt(resim);
			if (liste.length > 1) new Image().src = liste[(sira + 1) % liste.length].adres; // Sıradaki hazır beklesin.
		});
		resim.addEventListener('error', function () { resim.style.opacity = ''; });
		var isikAc = function (yeni, i) {
			liste = yeni;
			kutu.querySelector('.isik-once').hidden = kutu.querySelector('.isik-sonra').hidden = liste.length < 2;
			goster(i);
			kutu.showModal();
		};
		document.addEventListener('click', function (e) {
			var ac = e.target.closest('.kare-ac');
			var kare = ac ? ac.closest('.kart').querySelector('.kare') : e.target.closest('.kare');
			if (e.ctrlKey || e.metaKey || e.shiftKey || !kare) return;
			e.preventDefault();
			var hepsi = Array.prototype.filter.call(kare.parentNode.querySelectorAll('.kare'), function (k) { return !k.hidden; });
			isikAc(hepsi.map(function (k) { return { adres: k.href, baslik: k.dataset.baslik, video: 'video' in k.dataset }; }), hepsi.indexOf(kare));
		});
		kutu.addEventListener('close', function () { film.pause(); });
		kutu.querySelector('.isik-kapat').addEventListener('click', function () { kutu.close(); });
		kutu.querySelector('.isik-once').addEventListener('click', function () { goster(sira - 1); });
		kutu.querySelector('.isik-sonra').addEventListener('click', function () { goster(sira + 1); });
		kutu.addEventListener('click', function (e) { if (e.target === kutu) kutu.close(); });
		kutu.addEventListener('keydown', function (e) {
			if (liste.length < 2) return; // Videoda ok tuşları ileri ve geri sarar.
			if (e.key === 'ArrowLeft') goster(sira - 1);
			if (e.key === 'ArrowRight') goster(sira + 1);
		});
		var basX = null;
		kutu.addEventListener('touchstart', function (e) { basX = e.touches[0].clientX; }, { passive: true });
		kutu.addEventListener('touchend', function (e) {
			if (basX === null || liste.length < 2) return;
			var fark = e.changedTouches[0].clientX - basX;
			if (Math.abs(fark) > 50) goster(sira + (fark < 0 ? 1 : -1));
			basX = null;
		});
	}
})();
