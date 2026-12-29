<?php
/**
 * Google Analytics. Kimlik Özelleştir ekranından girilir. Kod, çerez eklentisi (CookieAdmin)
 * ziyaretçiden "analytics" onayı alana kadar çalışmaz.
 */
defined( 'ABSPATH' ) || exit;

/** Kimliğin kendisi de, Google'ın verdiği kodun tamamı da yapıştırılabilir. */
function cyt_ga_temizle( $d ) {
	return preg_match( '/\bG-[A-Z0-9]{6,14}\b/', strtoupper( (string) $d ), $e ) ? $e[0] : '';
}

add_action( 'customize_register', function ( $wp_customize ) {
	$wp_customize->add_section( 'cyt_olcum', array( 'title' => 'Google Analytics', 'description' => 'Ölçüm kimliğini (G- ile başlar) yapıştırın. Ziyaretçi çerez onayı vermeden ölçüm yapılmaz. CookieAdmin eklentisi açık kalmalıdır.' ) );
	$wp_customize->add_setting( 'cyt_ga', array( 'sanitize_callback' => 'cyt_ga_temizle' ) );
	$wp_customize->add_control( 'cyt_ga', array( 'label' => 'Ölçüm kimliği', 'section' => 'cyt_olcum', 'type' => 'text' ) );
} );

add_action( 'wp_head', function () {
	$id = cyt_ga_temizle( get_theme_mod( 'cyt_ga', '' ) );
	// Siteyi düzenleyenlerin kendi gezintisi sayılmaz.
	if ( ! $id || is_customize_preview() || current_user_can( 'edit_posts' ) ) {
		return;
	}
	// phpcs:disable WordPress.WP.EnqueuedResources.NonEnqueuedScript -- onaydan önce çalışmaması için text/plain basılır.
	printf( '<script type="text/plain" data-cookieadmin-category="analytics" async src="%s"></script>' . "\n", esc_url( 'https://www.googletagmanager.com/gtag/js?id=' . $id ) );
	printf( '<script type="text/plain" data-cookieadmin-category="analytics">window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag("js",new Date());gtag("config",%s);</script>' . "\n", wp_json_encode( $id ) );
	// phpcs:enable
}, 20 );
