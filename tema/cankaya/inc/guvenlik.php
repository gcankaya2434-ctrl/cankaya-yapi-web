<?php
/**
 * Temel güvenlik sıkılaştırması: kullanıcı adı sızıntısını kapat, XML-RPC'yi
 * kapat, sürüm bilgisini gizle, güvenlik başlıkları ekle. Hiçbiri giriş veya
 * paneli etkilemez.
 */
defined( 'ABSPATH' ) || exit;

// XML-RPC: toplu istekle giriş denemesi (system.multicall) ve pingback için kullanılır, siteye gerekmiyor.
// xmlrpc_enabled filtresi tek başına uç noktayı kapatmaz; istek doğrudan reddedilir.
if ( isset( $_SERVER['SCRIPT_NAME'] ) && 'xmlrpc.php' === basename( $_SERVER['SCRIPT_NAME'] ) ) {
	status_header( 403 );
	header( 'Content-Type: text/plain; charset=utf-8' );
	exit( 'XML-RPC kapalı.' );
}
add_filter( 'xmlrpc_enabled', '__return_false' );
add_filter( 'wp_headers', function ( $h ) {
	unset( $h['X-Pingback'] );
	return $h;
} );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wlwmanifest_link' );

// Sürüm bilgisini gizle (readme.html içeriği hosting ayarına bağlı, kod burada versiyon sızıntısını azaltır).
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );
add_filter( 'style_loader_src', 'cyt_surum_gizle', 9999 );
add_filter( 'script_loader_src', 'cyt_surum_gizle', 9999 );
function cyt_surum_gizle( $src ) {
	return remove_query_arg( 'ver', $src );
}

// REST API: kullanıcı listesi giriş yapmamış ziyaretçiye kullanıcı adını vermesin.
add_filter( 'rest_endpoints', function ( $uclar ) {
	if ( ! is_user_logged_in() ) {
		unset( $uclar['/wp/v2/users'], $uclar['/wp/v2/users/(?P<id>[\d]+)'] );
	}
	return $uclar;
} );

// /?author=1 gibi adresler kullanıcı adını vermesin; ana sayfaya yönlendir.
add_action( 'template_redirect', function () {
	if ( is_author() && ! is_user_logged_in() ) {
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
}, 0 );

// Temel güvenlik başlıkları.
add_action( 'send_headers', function () {
	header( 'X-Content-Type-Options: nosniff' );
	header( 'X-Frame-Options: SAMEORIGIN' );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
} );
