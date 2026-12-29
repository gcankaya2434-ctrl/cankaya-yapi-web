<?php
/**
 * Günlük blog yazıları: paket bir kez eklenir; ilk yazı hemen, kalanlar her gün 09.00'da yayınlanır.
 * Satır biçimi: "## " ara başlık, "- " madde, diğerleri paragraf.
 */
defined( 'ABSPATH' ) || exit;

function cy_blog_blok( $metin ) {
	$metin = preg_replace( '/\[([^\]]+)\]\(([^)]+)\)/u', '<a href="$2">$1</a>', $metin );
	$cikti = '';
	$liste = array();
	foreach ( explode( "\n", trim( $metin ) . "\n\n" ) as $s ) {
		if ( 0 === strpos( $s, '- ' ) ) {
			$liste[] = substr( $s, 2 );
			continue;
		}
		if ( $liste ) {
			$cikti .= cy_blok_liste( $liste );
			$liste  = array();
		}
		if ( 0 === strpos( $s, '## ' ) ) {
			$cikti .= cy_blok_h( substr( $s, 3 ) );
		} elseif ( '' !== $s ) {
			$cikti .= cy_blok_p( $s );
		}
	}
	return $cikti;
}

function cy_blog_yazilari() {
	$son = "\n## Bize Uğrayın\nAklınıza takılan bir şey olursa [ilanlarımıza](/ilanlar/) göz atın ya da 0555 677 40 30’u arayın. Ofisimiz Alakova Mah. Çamlıca Cd. No:34/c adresinde, her gün 09.00-19.00 açık.";
	$y   = array(
		array(
			'alakovada-kiralik-daire-ararken',
			'Alakova’da kiralık daire ararken nelere bakılır?',
			'Kira dışındaki giderler, daireyi gezerken bakılacaklar, depozito ve sözleşme öncesi kontroller.',
			"Alakova’da kiralık daire ararken ilk bakılan şey kira olur. Oysa ay sonunda cebinizden çıkan para yalnız kira değildir. Aidatı ve ısınmayı da hesaba katın, sonra evi gündüz gözüyle görün.\n## Ayda Ne Kadar Ödeyeceksiniz?\n- Kira ne kadar, ayın kaçında, hangi hesaba yatacak?\n- Aidat var mı, neleri karşılıyor?\n- Ev nasıl ısınıyor? Geçen kışın faturasını sorabilirsiniz.\n## Evi Gezerken\n- Köşelerde ve pencere kenarlarında rutubet izi var mı?\n- Kapılar, pencereler ve musluklar düzgün çalışıyor mu?\n- Ev güneş alıyor mu?\n- İhtiyacınız varsa asansör ve otoparkı sorun.\n## Mahalle\nİşinize, okulunuza nasıl gideceğinizi önceden düşünün. Otobüs, okul, sağlık merkezi ve market adresleri [Alakova Mahallesi rehberimizde](/2026/12/29/alakova-mahallesi-rehberi/) var.\n## İmzadan Önce\n- Depozito en fazla üç aylık kira kadar olabilir (Türk Borçlar Kanunu, madde 342). Nakit depozito, siz onay vermeden çekilemeyen vadeli bir banka hesabına yatırılır.\n- Emlakçının kiralama hizmet bedeli, KDV hariç bir aylık kirayı geçemez (Taşınmaz Ticareti Hakkında Yönetmelik, madde 20).\n- Elektrik ve su aboneliğinde zorunlu deprem sigortasına (DASK) bakılır. Poliçeyi ev sahibinden isteyin.\n- Teslim alırken sayaçları ve eşyaları yazın, fotoğrafını çekin.",
		),
		array(
			'daire-gezerken-nem-kuf-tesisat',
			'Daire gezerken nem, küf ve tesisat nasıl kontrol edilir?',
			'On dakikalık bir kontrolle rutubet, su ve elektrik sorunlarını fark etmenin yolu.',
			"Meram’da kiralık ya da satılık daire gezerken bir evi beğenmek kolaydır, sorununu görmek biraz dikkat ister. On dakikanızı ayırın; sonradan çok uğraşmaktan kurtulursunuz.\n## Rutubet ve Küf\n- Dolap arkalarına, köşelere ve tavana bakın.\n- Kabarmış boya ya da siyah leke var mı?\n- Yalnız bir duvar yeni boyanmışsa nedenini sorun.\n- Kapıdan girince rutubet kokusu alıyor musunuz?\n## Su\n- Muslukları açın, basınca ve sıcak suya bakın.\n- Suyun giderden rahat akıp akmadığını görün.\n- Lavabonun altında ve klozetin çevresinde sızıntı arayın.\n## Elektrik ve Isınma\n- Yanınıza telefon şarjınızı alın, prizleri deneyin.\n- Sigorta kutusuna bir göz atın.\n- Kombi ya da peteklerin çalıştığını görün, son bakım tarihini sorun.\nMümkünse evi gündüz gezin. Akşam ışığında çoğu leke görünmez.",
		),
		array(
			'kiraya-vermeden-once-yapilacaklar',
			'Eviniz veya dükkanınız kiraya verilmeden önce yapılacaklar',
			'Kiraya çıkmadan önce onarım, belge, kira bedeli ve teslim hazırlığı.',
			"Bakımlı bir yer daha çabuk kiracı bulur, kiracıyla sorun da daha az çıkar. Alakova’da kiralık daire ya da dükkan ilanı vermeden önce şunlara bakın.\n## Küçük İşleri Bitirin\n- Damlayan musluk, bozuk priz, tutmayan kilit kalmasın.\n- Gerekiyorsa boya yaptırın, temizletin.\n- Aidat ve fatura borcu var mı, kontrol edin.\n## Belgeleri Hazırlayın\n- Tapu bilgileri.\n- Zorunlu deprem sigortası (DASK) poliçesi.\n## Kirayı Gerçekçi Belirleyin\nÇevredeki benzer yerlere bakın. Çok yüksek bir bedel yerin boş kalmasına yol açar; boş geçen her ay da kayıptır.\n## Teslim Günü\nSayaçları, anahtar sayısını ve içeride bırakılan eşyaları yazıp iki taraf imzalayın. Birkaç fotoğraf çekmeyi unutmayın.",
		),
		array(
			'alakovada-satilik-daire-kontrol-listesi',
			'Alakova’da satılık daire alırken kontrol listesi',
			'Kapora vermeden önce tapu, iskan ve bina durumunda bakılacaklar.',
			"Alakova’da satılık daire bakıyorsanız acele etmeyin. Kapora vermeden önce üç şeyi netleştirin: tapu, iskan ve binanın hali.\n## Tapu\n- Tapudaki bağımsız bölüm numarası gezdiğiniz daireyle aynı mı?\n- Üzerinde ipotek ya da şerh var mı?\n- Satan kişi gerçekten tapu sahibi mi, yetkisi var mı?\n## İskan\nİskan, yani yapı kullanma izni, binanın projesine uygun bittiğini gösterir. Alınıp alınmadığını mutlaka sorun.\n## Bina ve Daire\n- Bina kaç yaşında, dış cephe ve çatı ne durumda?\n- Aidat borcu var mı?\n- Nem, tesisat ve pencereleri tek tek kontrol edin.\n- İlandaki metrekare brüt mü net mi?",
		),
		array(
			'alakovada-dukkan-kiralarken',
			'Alakova’da dükkan kiralarken dikkat edilecekler',
			'Ruhsat, elektrik gücü, konum ve toplam gider hesabı.',
			"Alakova’da kiralık dükkan bakarken yalnız kiraya değil, o yerde işinizi yapıp yapamayacağınıza bakın.\n## Önce İzin\nYapacağınız iş için o adreste işyeri açma ruhsatı alınabiliyor mu? Sözleşme imzalamadan belediyeden öğrenin.\n## Teknik Durum\n- Elektrik gücü makinelerinize yeter mi?\n- Su, gider ve havalandırma işinize uygun mu?\n## Konum\n- Sabah, öğle ve akşam uğrayıp gelen geçene bakın.\n- Vitrin yoldan görülüyor mu?\n- Müşteriniz aracını nereye bırakacak?\n## Toplam Gider\nKiranın yanına aidatı, tadilatı ve tabelayı da yazın. İlk ayların masrafı çoğu zaman beklenenden fazla olur.",
		),
		array(
			'arsa-alirken-nelere-dikkat',
			'Arsa alırken nelere dikkat edilmeli?',
			'İmar durumu, tapu kaydı ve arazide yerinde bakılacaklar.',
			"Meram’da satılık arsa bakarken görünen ile kayıtta yazan her zaman aynı olmayabilir. Karar vermeden önce hem kâğıda hem yerine bakın.\n## Kayıtlardan Öğrenin\n- Ada ve parsel numarasını isteyin.\n- Belediyeden imar durumunu sorun: ne yapılabilir, kaç kat çıkılabilir?\n- Tapu hisseli mi?\n- İpotek ya da şerh var mı?\n## Yerine Gidin\n- Arsanın yola cephesi var mı?\n- Elektrik, su ve kanalizasyon yakında mı?\n- Gösterilen yer, parselin gerçek yeri mi? Emin değilseniz ölçüm yaptırın.\nArsanızı satmayı ya da kat karşılığı değerlendirmeyi düşünüyorsanız [kat karşılığı inşaat sayfamıza](/kat-karsiligi-insaat/) bakabilirsiniz.",
		),
		array(
			'satisa-hazirlik-ev-dukkan',
			'Eviniz veya dükkanınız satışa nasıl hazırlanır?',
			'Belgeler, küçük onarımlar, fotoğraf ve doğru fiyat.',
			"Meram’da bir emlakçıyla çalışın ya da kendiniz satın, iyi hazırlanmış bir ilan daha çok aranır. Birkaç basit işle fark yaratabilirsiniz.\n## Belgeler Elinizin Altında Olsun\n- Tapu bilgileri, ada ve parsel.\n- Aidat ve fatura borcu durumu.\n- Varsa ipotek bilgisi.\n## Yeri Toparlayın\n- Fazla eşyayı kaldırın.\n- Camları silin, perdeleri açın.\n- Küçük arızaları giderin.\n## Fotoğraf\nGündüz çekin, telefonu yatay tutun. Odanın köşesinden çekerseniz daha geniş görünür. Fotoğraflar gerçeği göstersin.\n## Fiyat\nÇevredeki benzer yerlere bakın. Gerçekçi fiyat, satışı hızlandırır.",
		),
	);
	foreach ( $y as &$r ) {
		$r[3] .= $son;
	}
	return $y;
}

function cy_blog_ekle() {
	if ( get_option( 'cy_blog_hafta1' ) || ! current_user_can( 'publish_posts' ) ) {
		return;
	}
	update_option( 'cy_blog_hafta1', 1, false );
	$etiket = array(
		array( 'Alakova kiralık daire', 'Meram kiralık daire', 'depozito' ),
		array( 'Meram kiralık daire', 'Alakova satılık daire', 'daire gezerken' ),
		array( 'Alakova kiralık daire', 'Alakova kiralık dükkan', 'kiraya verme' ),
		array( 'Alakova satılık daire', 'Meram satılık daire', 'tapu ve iskan' ),
		array( 'Alakova kiralık dükkan', 'Meram kiralık dükkan', 'işyeri ruhsatı' ),
		array( 'Meram satılık arsa', 'Alakova satılık arsa', 'kat karşılığı arsa' ),
		array( 'Konya Meram emlakçı', 'Alakova satılık daire', 'satışa hazırlık' ),
	);
	$bugun = current_datetime();
	foreach ( cy_blog_yazilari() as $i => $r ) {
		$gun = $i ? $bugun->modify( "+$i day" )->setTime( 9, 0 ) : $bugun;
		cy_hazir_kayit(
			array(
				'post_type'     => 'post',
				'post_status'   => $i ? 'future' : 'publish',
				'post_date'     => $gun->format( 'Y-m-d H:i:s' ),
				'post_title'    => $r[1],
				'post_name'     => $r[0],
				'post_excerpt'  => $r[2],
				'post_content'  => cy_blog_blok( $r[3] ),
				'post_category' => cy_kategori( 'Emlak haberleri', 'emlak-haberleri' ),
				'tags_input'    => $etiket[ $i ],
			),
			array(),
			array( 'blog-' . ( $i + 1 ) => $r[1] )
		);
	}
}
add_action( 'admin_init', 'cy_blog_ekle', 23 );

// Etiket sayfaları birkaç yazılık listedir; aramaya kapatılır ve site haritasına girmez.
add_filter( 'wp_robots', function ( $r ) {
	if ( is_tag() ) {
		$r['noindex'] = true;
		$r['follow']  = true;
	}
	return $r;
} );
add_filter( 'wp_sitemaps_taxonomies', function ( $t ) {
	unset( $t['post_tag'] );
	return $t;
} );
