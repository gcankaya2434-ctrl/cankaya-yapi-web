<?php
/**
 * Instagram'da yayınlanmış ilk paylaşımları ve iki kiralık ilan taslağını bir kez ekler. Silinirse geri gelmez.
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
