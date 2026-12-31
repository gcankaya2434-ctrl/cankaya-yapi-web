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
