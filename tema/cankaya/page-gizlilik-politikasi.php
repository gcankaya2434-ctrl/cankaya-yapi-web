<?php
/**
 * Gizlilik, çerez ve KVKK aydınlatma metni (kişi onayladı, 30.12.2026).
 * Sitede veri toplama biçimi değişirse (form, ölçüm, harita, yeni hizmet) bu metni de güncelle.
 */
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	cyt_sayfa_basligi( 'Gizlilik, Çerez ve KVKK Aydınlatma Metni' );
	$posta = antispambot( CYT_EPOSTA );
	?>
	<article class="bolum"><div class="kap yazi">
		<h2>Veri sorumlusu</h2>
		<p>ÇANKAYA OTOMOTİV İNŞAAT SAN. TİC. LTD. ŞTİ. (“Çankaya Gayrimenkul İnşaat”)<br>
		Adres: <?php echo esc_html( CYT_ADRES ); ?><br>
		Telefon: <?php echo esc_html( CYT_TEL_YAZI ); ?><br>
		E-posta: <?php echo esc_html( $posta ); ?></p>

		<h2>Hangi bilgiler, nasıl toplanıyor</h2>
		<p><strong>Formlar.</strong> Sitedeki formlar bilgilerinizi bu siteye kaydetmez. Gönder düğmesine bastığınızda yazdıklarınız WhatsApp veya e-posta uygulamanızda hazır mesaj olarak açılır. Mesajı siz gönderirseniz bize ulaşır. Forma göre ad, soyad, telefon, mesajınız ve mülk bilgileri (ilçe, mahalle, ada, parsel, alan, oda sayısı, bina yaşı, tapu durumu, mülkle ilişkiniz, bize nereden ulaştığınız gibi) yer alabilir. Başkasına ait bilgi paylaşıyorsanız buna yetkili olmanız gerekir.</p>
		<p><strong>Telefon, WhatsApp ve e-posta.</strong> Bizi aradığınızda veya yazdığınızda numaranız, adınız ve paylaştığınız bilgiler bize ulaşır.</p>
		<p><strong>Sunucu kayıtları.</strong> Siteyi açtığınızda IP adresiniz, tarayıcı bilginiz, ziyaret ettiğiniz sayfa ve zaman, barındırma sunucusunun teknik kayıtlarına düşebilir.</p>
		<p><strong>Ziyaret ölçümü.</strong> Yalnız analiz çerezlerine onay verirseniz Google Analytics çalışır ve gezdiğiniz sayfalar, cihaz ve yaklaşık konum gibi bilgiler toplanır.</p>
		<p>Sitede üyelik, yorum, ödeme ve e-bülten yoktur.</p>

		<h2>İşleme amaçları ve hukuki sebepler</h2>
		<ul>
			<li><strong>Talebinizi yanıtlamak, mülk bulmak, satış, kiralama veya inşaat görüşmesi yapmak</strong> (iletişim ve mülk bilgileri): sözleşme kurulmasıyla doğrudan ilgili olması (KVKK m.5/2-c) ve meşru menfaat (m.5/2-f).</li>
			<li><strong>Yasal yükümlülükleri yerine getirmek</strong> (işleme dönüşen taleplerin bilgileri): hukuki yükümlülük (m.5/2-ç).</li>
			<li><strong>Sitenin güvenli ve çalışır kalması</strong> (sunucu kayıtları): meşru menfaat (m.5/2-f) ve kanunda öngörülmesi (m.5/2-a).</li>
			<li><strong>Ziyaretleri ölçmek ve siteyi geliştirmek</strong> (analiz çerezi verileri): açık rıza (m.5/1).</li>
		</ul>
		<p>Veriler elektronik ortamda, kısmen otomatik yollarla toplanır: site, çerezler, telefon, WhatsApp ve e-posta.</p>

		<h2>Kimlere aktarılır</h2>
		<ul>
			<li><strong>Barındırma firması (Turkticaret.net, sunucular İstanbul’da):</strong> sitenin yayınlanması ve güvenliği için.</li>
			<li><strong>WhatsApp (Meta):</strong> WhatsApp ile yazmayı seçerseniz mesajın iletilmesi için.</li>
			<li><strong>E-posta hizmet sağlayıcıları:</strong> e-posta ile yazarsanız mesajın iletilmesi için.</li>
			<li><strong>Google:</strong> onay verirseniz ziyaret ölçümü (Analytics) ve haritanın gösterilmesi için.</li>
			<li><strong>Yetkili kurum ve kuruluşlar:</strong> kanunen istenmesi halinde.</li>
		</ul>
		<p>Google ve WhatsApp’ın sunucuları yurt dışında olabilir; bu hizmetler kullanıldığında veriler yurt dışına aktarılabilir. İletişim için WhatsApp kullanmak istemezseniz bizi telefonla arayabilirsiniz.</p>

		<h2>Çerezler</h2>
		<ul>
			<li><strong>Zorunlu:</strong> çerez tercihinizi hatırlayan kayıt (cookieadmin_consent, 365 gün).</li>
			<li><strong>Fonksiyonel (isteğe bağlı):</strong> Google Haritalar. Onay vermezseniz harita yüklenmez.</li>
			<li><strong>Analiz (isteğe bağlı):</strong> Google Analytics çerezleri (_ga ile başlayanlar). Onay vermezseniz yerleştirilmez.</li>
		</ul>
		<p>İletişim sayfası ve ilan sayfalarındaki Google Haritalar kutusu yalnız fonksiyonel çerezlere onay verirseniz yüklenir; yüklendiğinde Google IP adresinizi alabilir ve kendi çerezlerini kullanabilir. Instagram, Facebook ve WhatsApp bağlantılarına tıkladığınızda o hizmetlerin kendi gizlilik kuralları geçerlidir.</p>
		<p>Çerez tercihinizi sitedeki çerez düğmesinden değiştirebilir, çerezleri tarayıcı ayarlarınızdan silebilirsiniz.</p>

		<h2>Saklama</h2>
		<p>Bilgileriniz, toplanma amacı için gerekli olduğu süre ve yasal saklama süreleri boyunca tutulur; sonrasında silinir, yok edilir veya anonim hale getirilir.</p>

		<h2>Haklarınız (KVKK m.11)</h2>
		<ul>
			<li>Verinizin işlenip işlenmediğini öğrenmek ve buna dair bilgi istemek</li>
			<li>İşlenme amacını ve amaca uygun kullanılıp kullanılmadığını öğrenmek</li>
			<li>Yurt içinde veya yurt dışında aktarıldığı üçüncü kişileri bilmek</li>
			<li>Eksik veya yanlış verinin düzeltilmesini istemek</li>
			<li>Şartları oluştuğunda silinmesini veya yok edilmesini istemek</li>
			<li>Düzeltme ve silme işlemlerinin aktarılan üçüncü kişilere bildirilmesini istemek</li>
			<li>Yalnız otomatik analiz sonucu aleyhinize çıkan bir sonuca itiraz etmek</li>
			<li>Kanuna aykırı işleme nedeniyle zarar görürseniz tazminat istemek</li>
		</ul>
		<p>Başvurunuzu Türkçe olarak, yazılı biçimde yukarıdaki adrese iletebilirsiniz. Güvenli elektronik imza, mobil imza veya daha önce bize bildirdiğiniz ve kayıtlarımızda bulunan e-posta adresinizle <?php echo esc_html( $posta ); ?> adresine de başvurabilirsiniz. Başvuruda adınız soyadınız (yazılıysa imzanız), T.C. kimlik numaranız (yabancılar için uyruk ve pasaport veya kimlik numarası), tebligat adresiniz, varsa e-posta, telefon ve faks numaranız ve talebiniz yer almalıdır. Başvurular en geç 30 gün içinde, kural olarak ücretsiz yanıtlanır. Yanıtı yeterli bulmazsanız Kişisel Verileri Koruma Kurulu’na şikâyet edebilirsiniz.</p>

		<h2>Güvenlik ve değişiklikler</h2>
		<p>Site şifreli (SSL) bağlantıyla yayınlanır. Sitedeki veri toplama biçimi değişirse bu metin güncellenir ve güncel hali bu sayfada yayınlanır.</p>
		<p>Son güncelleme: 30.12.2026</p>
	</div></article>
	<?php
endwhile;
get_footer();
