<?php
/**
 * Instagram'da yayınlanmış ilk paylaşımları, iki kiralık ilan taslağını ve blog haberini bir kez ekler. Silinirse geri gelmez.
 */
defined( 'ABSPATH' ) || exit;

/** hazir/ klasöründeki dosyayı ortam kitaplığına koyar; iki boyu da hazır olduğundan sunucu görsel işlemez. */
function cy_hazir_dosya( $dosya, $alt, $ebeveyn ) {
	$film   = 'mp4' === substr( $dosya, -3 );
	$yollar = $film ? array( $dosya ) : array( $dosya . '.webp', $dosya . '-k.webp' );
	$konan  = array();
	foreach ( $yollar as $y ) {
		$k = wp_upload_bits( 'cankaya-' . $y, null, (string) file_get_contents( __DIR__ . '/hazir/' . $y ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions -- eklentinin kendi dosyası.
		if ( ! empty( $k['error'] ) ) {
			return 0;
		}
		$konan[] = $k['file'];
	}
	$id = wp_insert_attachment( array( 'post_mime_type' => $film ? 'video/mp4' : 'image/webp', 'post_title' => $alt, 'post_status' => 'inherit' ), $konan[0], $ebeveyn );
	if ( $id && ! $film ) {
		$b   = wp_getimagesize( $konan[0] );
		$k   = wp_getimagesize( $konan[1] );
		$boy = array( 'file' => wp_basename( $konan[1] ), 'width' => $k[0], 'height' => $k[1], 'mime-type' => 'image/webp' );
		wp_update_attachment_metadata( $id, array(
			'width'  => $b[0],
			'height' => $b[1],
			'file'   => _wp_relative_upload_path( $konan[0] ),
			'sizes'  => array( 'medium' => $boy, 'medium_large' => $boy ),
		) );
		update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	}
	return (int) $id;
}

/** Kaydı ve görsellerini ekler, ilk görsel kapak olur. */
function cy_hazir_kayit( $kayit, $meta, $fotolar, $video = '' ) {
	$id = wp_insert_post( $kayit );
	if ( ! $id ) {
		return 0;
	}
	foreach ( $meta as $k => $d ) {
		update_post_meta( $id, $k, $d );
	}
	$kimlik = array();
	foreach ( $fotolar as $dosya => $alt ) {
		$kimlik[] = cy_hazir_dosya( $dosya, $alt, $id );
	}
	$kimlik = array_values( array_filter( $kimlik ) );
	if ( $kimlik ) {
		set_post_thumbnail( $id, $kimlik[0] );
		update_post_meta( $id, 'cy_galeri', implode( ',', $kimlik ) );
	}
	$film = $video ? cy_hazir_dosya( $video, $kayit['post_title'], $id ) : 0;
	if ( $film ) {
		update_post_meta( $id, 'cy_video_dosya', wp_get_attachment_url( $film ) );
	}
	return $id;
}

function cy_hazir_ekle() {
	if ( get_option( 'cy_hazir' ) || ! current_user_can( 'publish_pages' ) ) {
		return;
	}
	update_option( 'cy_hazir', 1, false );

	$daire  = array(
		'daire-1' => 'Alakova’da kiralık 3+1 daire',
		'daire-2' => 'Alakova’da kiralık 3+1 daire',
		'daire-3' => 'Alakova’da kiralık 3+1 daire',
	);
	$dukkan = array(
		'dukkan-1' => 'Alakova’da kiralık dükkan',
		'dukkan-2' => 'Alakova’da kiralık dükkan',
	);
	$rehber = array( 'Kapak', 'Otobüs hatları', 'İlkokul ve ortaokul', 'Lise ve kurs merkezi', 'Sağlık', 'Marketler', 'Camiler', 'Muhtarlık ve devlet daireleri', 'Son sayfa' );
	$sayfa  = array();
	foreach ( $rehber as $i => $ad ) {
		$sayfa[ 'rehber-' . ( $i + 1 ) ] = 'Alakova rehberi: ' . $ad;
	}

	// Sıra Instagram'daki sırayla aynıdır, kiralık ilanlar öndedir.
	$paylasimlar = array(
		array( 'Alakova’da kiralık daireler ve dükkanlar', 'Reels', '3+1 ve 2+1 daireler ile dükkanlar. Ayrıca ev ve arsa alım satımı.', 'reel/DhbTgXNKIjk', array( 'kiralik' => 'Alakova’da kiralık daireler ve dükkanlar tanıtım görseli' ), 'kiralik-reels.mp4' ),
		array( 'Alakova’da kiralık 3+1 lüks daireler', 'Gönderi', 'Dairelerimizden fotoğraflar. Bilgi ve randevu için 0555 677 40 30.', 'p/Dha4pWWpYhV', $daire, '' ),
		array( 'Alakova’da her şey nerede?', 'Rehber', 'Otobüs, okul, aile sağlığı merkezi, eczane, market, cami ve muhtarlık adresleri tek yerde.', 'p/DhcjjJxpZmT', $sayfa, '' ),
		array( 'Konya’da Kasım ayında 3.423 konut satıldı', 'Haber', 'Kaynak: TÜİK, 17.12.2026.', 'p/DhbaQGaCzoG', array( 'haber' => 'TÜİK verisi: Konya’da Kasım ayında 3.423 konut satıldı' ), '' ),
	);
	foreach ( $paylasimlar as $i => $p ) {
		cy_hazir_kayit(
			array( 'post_type' => 'cy_paylasim', 'post_status' => 'publish', 'post_title' => $p[0], 'post_date' => wp_date( 'Y-m-d H:i:s', strtotime( '2026-12-28 20:00:00 UTC' ) - $i * HOUR_IN_SECONDS ) ),
			array( 'cy_etiket' => $p[1], 'cy_metin' => $p[2], 'cy_instagram' => 'https://www.instagram.com/' . $p[3] . '/' ),
			$p[4],
			$p[5]
		);
	}

	// Fiyat, ada, parsel, m², tapu, EİDS ve yetki no eksik: panelde taslak bekler.
	$ortak = array( 'cy_il' => 'Konya', 'cy_ilce' => 'Meram', 'cy_mahalle' => 'Alakova' );
	foreach ( array(
		array( 'Alakova’da kiralık 3+1 daireler', 'daire', $ortak + array( 'cy_oda' => '3+1' ), $daire ),
		array( 'Alakova’da kiralık dükkanlar', 'dukkan', $ortak, $dukkan ),
	) as $i ) {
		$id = cy_hazir_kayit( array( 'post_type' => 'ilan', 'post_status' => 'draft', 'post_title' => $i[0] ), $i[2], $i[3] );
		foreach ( array( 'islem' => 'kiralik', 'emlak_turu' => $i[1] ) as $tax => $slug ) {
			$t = get_term_by( 'slug', $slug, $tax );
			if ( $id && $t ) {
				wp_set_object_terms( $id, $t->term_id, $tax );
			}
		}
	}
}
add_action( 'admin_init', 'cy_hazir_ekle', 20 );

function cy_blok_p( $metin ) {
	return "<!-- wp:paragraph -->\n<p>$metin</p>\n<!-- /wp:paragraph -->\n\n";
}
function cy_blok_h( $metin ) {
	return "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">$metin</h2>\n<!-- /wp:heading -->\n\n";
}
function cy_blok_liste( $maddeler ) {
	$ic = '';
	foreach ( $maddeler as $m ) {
		$ic .= "<!-- wp:list-item -->\n<li>$m</li>\n<!-- /wp:list-item -->";
	}
	return "<!-- wp:list -->\n<ul class=\"wp-block-list\">$ic</ul>\n<!-- /wp:list -->\n\n";
}
function cy_kategori( $ad, $slug ) {
	$t = term_exists( $slug, 'category' );
	$t = $t ? $t : wp_insert_term( $ad, 'category', array( 'slug' => $slug ) );
	return is_array( $t ) ? array( (int) $t['term_id'] ) : array();
}

/** Blog haberi: rakamlar 29.12.2026 itibarıyla yazıdaki kaynaklardan. */
function cy_haber_ekle() {
	if ( get_option( 'cy_haber' ) || ! current_user_can( 'publish_posts' ) ) {
		return;
	}
	update_option( 'cy_haber', 1, false );

	$p      = 'cy_blok_p';
	$h      = 'cy_blok_h';
	$liste  = 'cy_blok_liste';
	$icerik = $p( '1 Ocak 2027’de emlak vergisine esas değerler yüzde 27,83 artacak. Oran, 24 Kasım 2026 tarihli Resmî Gazete’de yayımlandı. Önceki yıllardan farklı olarak bu kez oranın yarısı değil, tamamı uygulanacak.' )
		. $h( 'Ne değişti?' )
		. $p( 'Emlak vergi değeri her yıl yeniden değerleme oranının yarısı kadar artırılıyordu. 2025 sonunda yürürlüğe giren 7566 sayılı Kanun bu kuralı değiştirdi. 2027, 2028 ve 2029’da artış, oranın tamamı üzerinden hesaplanacak. Eski kural sürseydi 2027 artışı yaklaşık yüzde 13,9 olacaktı.' )
		. $h( 'Meram’da bir konut için örnek' )
		. $p( 'Konya büyükşehir olduğu için konutta vergi oranı binde 2’dir. 2026 vergi değeri 2.000.000 TL olan bir konutta hesap yaklaşık olarak şöyledir:' )
		. $liste( array(
			'2026 vergisi: 4.000 TL',
			'2027 vergi değeri: 2.556.600 TL',
			'2027 vergisi: yaklaşık 5.113 TL',
			'Yüzde 10 kültür varlıkları katkı payıyla birlikte: yaklaşık 5.625 TL',
		) )
		. $p( 'Büyükşehirlerde oran iş yerinde binde 4, arsada binde 6, arazide binde 2’dir. Kendi vergi değerinizi belediyenizden öğrenebilirsiniz.' )
		. $h( 'Alım satımı da ilgilendiriyor' )
		. $p( 'Tapu harcının oranı değişmedi: alıcı yüzde 2, satıcı yüzde 2 öder. Ancak harç, emlak vergi değerinden düşük bir bedel üzerinden hesaplanamaz. Vergi değeri yükseldiğinde bu alt sınır da yükselir.' )
		. $h( 'Ne zaman ödenir?' )
		. $p( 'Emlak vergisi iki taksitte ödenir. İlk taksit mart, nisan ve mayıs aylarında, ikinci taksit kasım ayında yatırılır.' )
		. $p( 'Cumhurbaşkanının artış oranını düşürme yetkisi bulunuyor. 28 Aralık 2026 itibarıyla 2027 için böyle bir karar yayımlanmadı. Kesin tutar için belediyenizin tahakkukunu esas alın.' )
		. $h( 'Kaynaklar' )
		. $liste( array(
			'<a href="https://www.muhasebetr.com/guncelmevzuat/mevzuat_oku.php?mevzuat_id=7263">Vergi Usul Kanunu Genel Tebliği (Sıra No: 599), Resmî Gazete 24.11.2026, sayı 33440</a>',
			'<a href="https://www.alomaliye.com/2025/12/31/emlak-vergisi-kanunu-genel-tebligi-seri-no-89/">Emlak Vergisi Kanunu Genel Tebliği (Seri No: 89)</a>',
			'<a href="https://www.pwc.com.tr/tr/Hizmetlerimiz/vergi/vergi-bultenleri/2025/7566-sayili-kanunun-vergi-duzenlemeleri.pdf">PwC Türkiye, 7566 sayılı Kanun’un vergi düzenlemeleri</a>',
			'<a href="https://www.endeks24.com/emlak-vergisi-degerine-2027-de-yuzde-27-83-artis-yarim-oran-kurali-kalkti">Endeks24, 28.12.2026</a>',
		) );

	cy_hazir_kayit(
		array(
			'post_type'     => 'post',
			'post_status'   => 'publish',
			'post_title'    => '2027’de emlak vergisi değerleri yüzde 27,83 artıyor',
			'post_name'     => '2027-emlak-vergisi-artisi',
			'post_excerpt'  => '1 Ocak 2027’de emlak vergi değerleri yüzde 27,83 artacak. Meram’dan örnek hesap, tapu harcına etkisi ve ödeme zamanları.',
			'post_content'  => $icerik,
			'post_category' => cy_kategori( 'Emlak haberleri', 'emlak-haberleri' ),
		),
		array(),
		array( 'haber-emlak-vergisi-2027' => '2027 emlak vergisi değer artışı: yüzde 27,83' )
	);
}
add_action( 'admin_init', 'cy_haber_ekle', 21 );

/** Alakova rehberi: bilgiler firmanın Instagram'da yayınladığı rehberden (Aralık 2026). */
function cy_rehber_ekle() {
	if ( get_option( 'cy_rehber' ) || ! current_user_can( 'publish_posts' ) ) {
		return;
	}
	update_option( 'cy_rehber', 1, false );
	$bag    = function ( $yol, $yazi ) {
		return '<a href="' . esc_url( home_url( $yol ) ) . '">' . $yazi . '</a>';
	};
	$icerik = cy_blok_p( 'Alakova, Konya’nın Meram ilçesinde bir mahalledir. Ofisimiz de burada, Çamlıca Caddesi’ndedir. Mahallede ev, dükkan veya arsa arayanların en çok sorduğu adresleri tek sayfada topladık: otobüs, okul, sağlık, market, cami ve resmî kurumlar.' )
		. cy_blok_h( 'Alakova’dan hangi otobüs geçer?' )
		. cy_blok_liste( array(
			'<strong>16-A</strong>: Alaaddin yönü, Asarçay Elmacı hattı',
			'<strong>79-A</strong>: Alaaddin yönü, Aybahçe hattı',
			'<strong>125-A</strong>: Alaaddin yönü, Loras Telafer hattı',
			'<strong>124-A ve 124-B</strong>: Yeni Meram Sanayi hattı',
			'<strong>Alakova Otobüs Hareket Merkezi</strong>: Firuze Sokak No: 8, (0332) 205 42 55',
		) )
		. cy_blok_p( 'Güncel sefer saatleri için Konya Büyükşehir Belediyesi’nin <a href="https://atus.konya.bel.tr">atus.konya.bel.tr</a> sayfasına bakın.' )
		. cy_blok_h( 'Alakova’daki okullar ve kurs merkezi' )
		. cy_blok_liste( array(
			'<strong>Alakova İlkokulu</strong>: 15714. Sokak, (0332) 375 61 07',
			'<strong>Alakova Ortaokulu</strong>: Alakova Mahallesi, (0332) 375 61 07',
			'<strong>Yavuz Sultan Selim Ortaokulu</strong>: 15478. Sokak No: 19, (0332) 375 01 08',
			'<strong>Yavuz Sultan Selim İmam Hatip Ortaokulu</strong>: Çamlıca Caddesi No: 25, (0332) 375 00 66',
			'<strong>Hadimi Anadolu Lisesi</strong>: 15291. Sokak No: 7, (0332) 375 01 35',
			'<strong>Şehit Fethi Sekin Mesleki ve Teknik Anadolu Lisesi</strong>: 15627. Sokak No: 10, (0332) 331 31 15',
			'<strong>Alakova KOMEK Kurs Merkezi</strong>: Kaş Caddesi, 15702. Sokak, Şehir Konağı No: 237/1, (0332) 205 30 03',
		) )
		. cy_blok_h( 'Aile sağlığı merkezi ve eczaneler' )
		. cy_blok_liste( array(
			'<strong>45 No’lu Havva ve Memiş Koçak Aile Sağlığı Merkezi</strong>: Telafer Mah. 15513. Sokak, (0332) 375 02 54',
			'<strong>Özipek Eczanesi</strong>: 15513. Sokak No: 22/B',
			'<strong>Soylu Hadim Eczanesi</strong>: 15513. Sokak No: 22/A',
			'<strong>Yasin Eczanesi</strong>: Esfendiyar Caddesi No: 86/B',
		) )
		. cy_blok_p( 'Acil durumda 112’yi arayın. Nöbetçi eczaneyi ayrıca kontrol edin.' )
		. cy_blok_h( 'Marketler' )
		. cy_blok_liste( array(
			'<strong>BİM</strong>: Hacı Bayram Veli Caddesi No: 27/A',
			'<strong>ŞOK</strong>: Hacı Bayram Veli Caddesi No: 3A',
			'<strong>A101</strong>: Telafer Mah. 15476. Sokak',
			'<strong>Arıcı Market</strong>: Bahar Gülü Caddesi No: 21/B',
		) )
		. cy_blok_h( 'Camiler' )
		. cy_blok_liste( array(
			'<strong>Alakova Mahallesi Camii</strong>: Dostluk Caddesi No: 33',
			'<strong>Musab Bin Umeyr Camii</strong>: 15539. Sokak No: 10',
			'<strong>Alsancak Camii</strong>: Alsancak Caddesi No: 64',
			'<strong>Alakova Aybahçe Parseller Camii</strong>: 15364. Sokak No: 5',
		) )
		. cy_blok_h( 'Meram’daki resmî kurumlar' )
		. cy_blok_p( 'Tapu ve belediye işlemleri için mahalle dışındaki adresler:' )
		. cy_blok_liste( array(
			'<strong>Meram Kaymakamlığı ve Tapu</strong>: Azerbaycan Caddesi No: 68, kaymakamlık (0332) 351 88 30',
			'<strong>Meram Belediyesi</strong>: Azerbaycan Caddesi No: 5, 444 3 042',
			'<strong>Meram İtfaiye Merkezi</strong>: Çeçenistan Caddesi No: 95',
		) )
		. cy_blok_h( 'Alakova’da ev, dükkan veya arsa mı arıyorsunuz?' )
		. cy_blok_p( 'Yayındaki ' . $bag( '/islem/satilik/', 'satılık' ) . ' ve ' . $bag( '/islem/kiralik/', 'kiralık' ) . ' ilanlarımıza bakabilir, mahallede tamamladığımız ' . $bag( '/projeler/', 'inşaat projesini' ) . ' inceleyebilirsiniz. Sorularınız için ' . $bag( '/iletisim/', 'ofisimize' ) . ' uğrayabilir veya 0555 677 40 30’u arayabilirsiniz.' )
		. cy_blok_p( 'Bu rehber Aralık 2026’da derlendi. Değişen veya eksik bir adres görürseniz bize yazın, düzeltelim.' );
	cy_hazir_kayit(
		array(
			'post_type'     => 'post',
			'post_status'   => 'publish',
			'post_title'    => 'Alakova Mahallesi rehberi: otobüs, okul, sağlık ve market adresleri',
			'post_name'     => 'alakova-mahallesi-rehberi',
			'post_excerpt'  => 'Meram Alakova’da otobüs hatları, okullar, KOMEK, aile sağlığı merkezi, eczane, market, cami ve resmî kurumların adres ve telefonları.',
			'post_content'  => $icerik,
			'post_category' => cy_kategori( 'Mahalle rehberi', 'mahalle-rehberi' ),
		),
		array(),
		array( 'rehber-alakova' => 'Alakova Mahallesi rehberi, Meram Konya' )
	);
}
add_action( 'admin_init', 'cy_rehber_ekle', 22 );
