<?php
/** Arama motoru düzeltmeleri. */
defined( 'ABSPATH' ) || exit;

// Boş görsel açıklaması, görselin ait olduğu yazı veya ilanın başlığıyla dolar.
add_filter( 'post_thumbnail_html', function ( $html, $id ) {
	$ad = esc_attr( html_entity_decode( get_the_title( $id ), ENT_QUOTES, 'UTF-8' ) );
	return str_replace( 'alt=""', 'alt="' . $ad . '"', $html );
}, 10, 2 );

// LiteSpeed site haritasını günlerce saklıyordu; yeni yazı hemen görünsün.
add_action( 'template_redirect', function () {
	if ( get_query_var( 'sitemap' ) ) {
		do_action( 'litespeed_control_set_nocache', 'site haritasi' );
	}
}, 0 );

// Tamamı büyük harfle girilmiş 2+1 ilan başlığı bir kez düzeltilir; adres değişmez.
add_action( 'admin_init', function () {
	if ( get_option( 'cyt_baslik_2arti1' ) || ! current_user_can( 'edit_others_posts' ) ) {
		return;
	}
	$ilan = get_page_by_path( 'alakovada-21-satilik-luks-daireler', OBJECT, 'ilan' );
	if ( ! $ilan ) {
		return;
	}
	if ( ! preg_match( '/\p{Ll}/u', $ilan->post_title ) ) {
		// wp_update_post değil: eksik bilgi kilidi kaydedilen ilanı taslağa çekebilir.
		global $wpdb;
		$wpdb->update( $wpdb->posts, array( 'post_title' => 'Alakova’da 2+1 Satılık Lüks Daireler' ), array( 'ID' => $ilan->ID ) );
		clean_post_cache( $ilan->ID );
	}
	update_option( 'cyt_baslik_2arti1', 1 );
} );

// Logo küçük gösterilir; tarayıcı büyük dosyayı indirmesin.
add_filter( 'get_custom_logo_image_attributes', function ( $a ) {
	$a['sizes'] = '(max-width:600px) 130px, 200px';
	return $a;
} );

// 2+1 satılık ilanın fotoğrafları bir kez eklenir. Panelden fotoğraf girilmişse dokunulmaz.
add_action( 'admin_init', function () {
	if ( get_option( 'cyt_foto_2arti1' ) || ! current_user_can( 'upload_files' ) || ! current_user_can( 'edit_others_posts' ) ) {
		return;
	}
	$ilan = get_page_by_path( 'alakovada-21-satilik-luks-daireler', OBJECT, 'ilan' );
	if ( ! $ilan ) {
		return;
	}
	update_option( 'cyt_foto_2arti1', 1, false ); // Başta yazılır: aynı anda açılan iki sayfa fotoğrafları iki kez eklemesin.
	if ( has_post_thumbnail( $ilan ) || get_post_meta( $ilan->ID, 'cy_galeri', true ) ) {
		return;
	}
	$kimlik = array();
	foreach ( (array) glob( get_template_directory() . '/assets/ilan-2arti1/??.webp' ) as $yol ) {
		$no    = basename( $yol, '.webp' );
		$ad    = 'alakova-satilik-2arti1-' . $no;
		$ek    = substr( $yol, 0, -5 ) . '-k.webp';
		$en    = wp_getimagesize( $yol );
		$kk    = wp_getimagesize( $ek );
		$buyuk = wp_upload_bits( $ad . '.webp', null, (string) file_get_contents( $yol ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions -- temanın kendi dosyası.
		$kucuk = wp_upload_bits( $ad . '-' . $kk[0] . 'x' . $kk[1] . '.webp', null, (string) file_get_contents( $ek ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		if ( ! empty( $buyuk['error'] ) || ! empty( $kucuk['error'] ) ) {
			continue;
		}
		$alt = 'Alakova’da satılık 2+1 daire, fotoğraf ' . (int) $no;
		$id  = wp_insert_attachment( array( 'post_mime_type' => 'image/webp', 'post_title' => $alt, 'post_status' => 'inherit' ), $buyuk['file'], $ilan->ID );
		if ( ! $id ) {
			continue;
		}
		$boy = array( 'file' => wp_basename( $kucuk['file'] ), 'width' => $kk[0], 'height' => $kk[1], 'mime-type' => 'image/webp' );
		wp_update_attachment_metadata( $id, array( 'width' => $en[0], 'height' => $en[1], 'file' => _wp_relative_upload_path( $buyuk['file'] ), 'sizes' => array( 'medium' => $boy, 'medium_large' => $boy ) ) );
		update_post_meta( $id, '_wp_attachment_image_alt', $alt );
		$kimlik[] = $id;
	}
	if ( ! $kimlik ) {
		delete_option( 'cyt_foto_2arti1' );
		return;
	}
	// Meta doğrudan yazılır: ilanı yeniden kaydetmek eksik bilgi kilidiyle taslağa çekebilir.
	update_post_meta( $ilan->ID, 'cy_galeri', implode( ',', $kimlik ) );
	update_post_meta( $ilan->ID, '_thumbnail_id', $kimlik[0] );
	do_action( 'litespeed_purge_all' );
}, 30 );
