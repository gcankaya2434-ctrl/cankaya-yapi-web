<?php
/**
 * Firmanın Meram Alakova projesini panele bir kez ekler. Sonradan panelden düzenlenir veya silinir; silinirse geri gelmez.
 */
defined( 'ABSPATH' ) || exit;

function cyt_ilk_proje() {
	if ( get_option( 'cyt_ilk_proje' ) || ! post_type_exists( 'proje' ) || ! current_user_can( 'publish_pages' ) ) {
		return;
	}
	update_option( 'cyt_ilk_proje', 1, false );
	if ( get_posts( array( 'post_type' => 'proje', 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids' ) ) ) {
		return;
	}
	$proje = wp_insert_post( array(
		'post_type'    => 'proje',
		'post_status'  => 'publish',
		'post_title'   => 'Meram Alakova Projemiz',
		'post_name'    => 'meram-alakova',
		'post_content' => "<!-- wp:paragraph -->\n<p>Konya’nın Meram ilçesi Alakova Mahallesi’ndeki projemiz tamamlanmış ve iskanı alınmıştır.</p>\n<!-- /wp:paragraph -->",
		'post_excerpt' => 'Meram Alakova Mahallesi’ndeki projemiz tamamlanmış ve iskanı alınmıştır.',
	) );
	if ( ! $proje ) {
		return;
	}
	update_post_meta( $proje, 'cy_konum', 'Meram / Alakova' );
	$durum = term_exists( 'tamamlanan', 'durum' );
	$durum = $durum ? $durum : wp_insert_term( 'Tamamlanan', 'durum', array( 'slug' => 'tamamlanan' ) );
	if ( is_array( $durum ) ) {
		wp_set_object_terms( $proje, (int) $durum['term_id'], 'durum' );
	}
	$kimlik = cyt_gorseller_ekle( cyt_bina_kareleri(), $proje, '' );
	if ( $kimlik ) {
		set_post_thumbnail( $proje, $kimlik[0] );
	}
}
add_action( 'admin_init', 'cyt_ilk_proje', 20 );

/** Şantiye fotoğraflarını aynı projeye bir kez ekler; projesi önceki sürümde oluşmuş siteler de alır. */
function cyt_yapim_ekle() {
	if ( (int) get_option( 'cyt_yapim' ) >= 2 || ! post_type_exists( 'proje' ) || ! current_user_can( 'publish_pages' ) ) {
		return;
	}
	update_option( 'cyt_yapim', 2, false );
	$proje = get_posts( array( 'post_type' => 'proje', 'name' => 'meram-alakova', 'post_status' => 'any', 'numberposts' => 1 ) );
	if ( $proje ) {
		cyt_gorseller_ekle( cyt_yapim_kareleri(), $proje[0]->ID, 'Yapım aşamaları' );
	}
}
add_action( 'admin_init', 'cyt_yapim_ekle', 21 );

/** Görselleri sırasıyla projenin galerisine ekler, zaten ekli olanı yinelemez; grup adı ortam kitaplığında "Altyazı" olur. */
function cyt_gorseller_ekle( $kareler, $proje, $grup ) {
	$eski   = array_filter( array_map( 'absint', explode( ',', (string) get_post_meta( $proje, 'cy_galeri', true ) ) ) );
	$var    = array();
	foreach ( $eski as $id ) {
		$var[ basename( (string) get_attached_file( $id ), '.webp' ) ] = $id;
	}
	$kimlik = array();
	foreach ( $kareler as $dosya => $ad ) {
		$kimlik[] = isset( $var[ 'alakova-' . $dosya ] ) ? $var[ 'alakova-' . $dosya ] : cyt_gorsel_ekle( $dosya, 'Meram Alakova projemiz: ' . $ad, $proje, $grup );
	}
	$kimlik = array_values( array_filter( $kimlik ) );
	update_post_meta( $proje, 'cy_galeri', implode( ',', array_merge( array_diff( $eski, $kimlik ), $kimlik ) ) );
	return $kimlik;
}

/** Şantiye fotoğrafları, çekim sırasına göre. */
function cyt_yapim_kareleri() {
	return array(
		'yapim-1-hafriyat'  => 'Hafriyat',
		'yapim-2-temel'     => 'Temel kalıpları',
		'yapim-3-usta'       => 'Temel betonunun dökülmesi',
		'yapim-3-beton'      => 'Temel betonu, yakından',
		'yapim-4-doseme'     => 'Döşeme betonunun dökülmesi',
		'yapim-4-dokum-gunu' => 'Beton dökümü sırasında şantiye',
		'yapim-4-demir'      => 'Demir bağlama',
		'yapim-5-cephe'     => 'Cephe çalışması, iskele',
		'yapim-4-yan-cephe' => 'Yan cephe, iskele',
		'yapim-6-on-iskele' => 'Ön cephe, iskele',
		'yapim-7-on-cephe'  => 'İskele söküldükten sonra ön cephe',
		'yapim-8-kose'      => 'Dış cephe, köşeden görünüm',
	);
}

/** Temadaki hazır iki boyu ortam kitaplığına koyar; sunucuya görsel işletmez. */
function cyt_gorsel_ekle( $dosya, $ad, $proje, $grup ) {
	$yol   = get_template_directory() . '/assets/galeri/' . $dosya;
	$buyuk = wp_upload_bits( 'alakova-' . $dosya . '.webp', null, (string) file_get_contents( $yol . '.webp' ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions -- temanın kendi dosyası.
	$kucuk = wp_upload_bits( 'alakova-' . $dosya . '-640x357.webp', null, (string) file_get_contents( $yol . '-k.webp' ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	if ( ! empty( $buyuk['error'] ) || ! empty( $kucuk['error'] ) ) {
		return 0;
	}
	$id = wp_insert_attachment( array( 'post_mime_type' => 'image/webp', 'post_title' => $ad, 'post_excerpt' => $grup, 'post_status' => 'inherit' ), $buyuk['file'], $proje );
	if ( ! $id ) {
		return 0;
	}
	$boy = array( 'file' => wp_basename( $kucuk['file'] ), 'width' => 640, 'height' => 357, 'mime-type' => 'image/webp' );
	wp_update_attachment_metadata( $id, array(
		'width'  => 1600,
		'height' => 893,
		'file'   => _wp_relative_upload_path( $buyuk['file'] ),
		'sizes'  => array( 'medium' => $boy, 'medium_large' => $boy ),
	) );
	update_post_meta( $id, '_wp_attachment_image_alt', $ad );
	return $id;
}
