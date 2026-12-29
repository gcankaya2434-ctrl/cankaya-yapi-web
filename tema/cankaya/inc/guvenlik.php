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

// WordPress sürüm etiketini gizle. Stil ve betiklerdeki ?ver= kalır; güncellemeden sonra önbelleği o yeniler.
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );

// Akışta (feed) ve gömme (oEmbed) yanıtında kullanıcı adı yerine firma adı görünsün.
add_filter( 'the_author', function ( $ad ) {
	return is_admin() ? $ad : get_bloginfo( 'name' );
} );
add_filter( 'oembed_response_data', function ( $veri ) {
	$veri['author_name'] = get_bloginfo( 'name' );
	$veri['author_url']  = home_url( '/' );
	return $veri;
} );

// Panelden tema ve eklenti dosyası düzenlenemesin (hesap ele geçirilirse kod yazılamasın).
if ( ! defined( 'DISALLOW_FILE_EDIT' ) ) {
	define( 'DISALLOW_FILE_EDIT', true );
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
