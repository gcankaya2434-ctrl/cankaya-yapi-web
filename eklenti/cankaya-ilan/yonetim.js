(function () {
	var alan = document.getElementById('cy_galeri');
	var liste = document.getElementById('cy-foto-liste');
	var sec = document.getElementById('cy-foto-sec');
	if (!alan || !liste || !sec) return;

	function yaz() {
		alan.value = Array.prototype.map.call(liste.children, function (li) { return li.dataset.id; }).join(',');
	}
	function dugme(yazi, islem) {
		var b = document.createElement('button');
		b.type = 'button';
		b.className = 'button-link';
		b.style.margin = '0 4px';
		b.textContent = yazi;
		b.addEventListener('click', function () { islem(); yaz(); });
		return b;
	}
	function donat(li) {
		var alt = document.createElement('div');
		alt.appendChild(dugme('Öne al', function () {
			if (li.previousElementSibling) liste.insertBefore(li, li.previousElementSibling);
		}));
		alt.appendChild(dugme('Kaldır', function () { li.remove(); }));
		li.appendChild(alt);
	}
	Array.prototype.forEach.call(liste.children, donat);

	var pencere;
	sec.addEventListener('click', function () {
		if (!pencere) {
			pencere = wp.media({ title: 'Fotoğraf seç', library: { type: 'image' }, multiple: 'add', button: { text: 'Galeriye ekle' } });
			pencere.on('select', function () {
				pencere.state().get('selection').toJSON().forEach(function (f) {
					if (liste.querySelector('[data-id="' + f.id + '"]')) return;
					var li = document.createElement('li');
					var img = document.createElement('img');
					li.dataset.id = f.id;
					li.style.textAlign = 'center';
					img.src = (f.sizes && f.sizes.thumbnail ? f.sizes.thumbnail : f).url;
					img.width = img.height = 100;
					img.alt = f.alt || '';
					li.appendChild(img);
					donat(li);
					liste.appendChild(li);
				});
				yaz();
			});
		}
		pencere.open();
	});
})();
