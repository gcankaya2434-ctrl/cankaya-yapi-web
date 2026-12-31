<?php
defined( 'ABSPATH' ) || exit;

// Firma bilgileri tek yerde.
const CYT_TEL      = '+905556774030';
const CYT_TEL_YAZI = '0555 677 40 30';
const CYT_EPOSTA   = 'iletisim@cankayayapi.com';
const CYT_ADRES    = 'Alakova Mah. Çamlıca Cd. No:34/c, Meram / Konya';
const CYT_SAAT     = 'Her gün 09.00 - 19.00';

require get_template_directory() . '/inc/simge.php';
require get_template_directory() . '/inc/baslik.php';
require get_template_directory() . '/inc/olcum.php';
require get_template_directory() . '/inc/ilan.php';
require get_template_directory() . '/inc/seo.php';
require get_template_directory() . '/inc/bot.php';
require get_template_directory() . '/inc/sosyal.php';
require get_template_directory() . '/inc/galeri.php';
require get_template_directory() . '/inc/ilk-proje.php';
require get_template_directory() . '/inc/ayar.php';
require get_template_directory() . '/inc/bolumler.php';
require get_template_directory() . '/inc/guvenlik.php';
require get_template_directory() . '/inc/duzeltme.php';

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	// Blog yazarken editör sitedeki görünüme benzesin.
	add_theme_support( 'editor-styles' );
	add_editor_style( 'editor.css' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array( 'height' => 120, 'width' => 320, 'flex-width' => true, 'flex-height' => true ) );
	add_theme_support( 'custom-header', array( 'width' => 1200, 'height' => 960, 'header-text' => false ) );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	// Eklenti, ilan bilgi tablosunu kendisi eklemesin; tema gösteriyor.
	add_theme_support( 'cankaya-ilan-sablon' );
	register_nav_menus( array( 'ana' => 'Ana menü' ) );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'cankaya', get_stylesheet_uri(), array(), wp_get_theme()->get( 'Version' ) );
	wp_enqueue_script( 'cankaya', get_template_directory_uri() . '/tema.js', array(), wp_get_theme()->get( 'Version' ), true );
} );

/**
 * Eksik sayfaları oluşturur. Her sayfa bir kez denenir; sonradan silinen sayfa geri gelmez.
 */
function cyt_sayfalari_olustur() {
	$sayfalar = array(
		'ana-sayfa'  => 'Ana Sayfa',
		'blog'       => 'Blog',
		'hakkimizda' => 'Hakkımızda',
		'insaat'     => 'İnşaat',
		'kat-karsiligi-insaat' => 'Kat Karşılığı İnşaat',
		'galeri'     => 'Galeri',
		'mulk-sat'   => 'Mülkünüzü Satalım',
		'sss'        => 'Sık Sorulan Sorular',
		'iletisim'   => 'İletişim',
		'gizlilik-politikasi' => 'Gizlilik ve KVKK',
	);
	$denenen = (array) get_option( 'cyt_sayfalar', array() );
	$id      = array();
	foreach ( $sayfalar as $slug => $ad ) {
		$sayfa = get_page_by_path( $slug );
		if ( $sayfa ) {
			$id[ $slug ] = $sayfa->ID;
		} elseif ( ! in_array( $slug, $denenen, true ) ) {
			$id[ $slug ] = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $ad, 'post_name' => $slug ) );
		}
		$denenen[] = $slug;
	}
	update_option( 'cyt_sayfalar', array_values( array_unique( $denenen ) ), false );
	// Alt bölümdeki bağlantı WordPress'in gizlilik sayfası ayarından gelir; yayında bir sayfa seçili değilse bizimkini seç.
	if ( ! get_privacy_policy_url() && ! empty( $id['gizlilik-politikasi'] ) ) {
		update_option( 'wp_page_for_privacy_policy', $id['gizlilik-politikasi'] );
	}
	if ( 'page' !== get_option( 'show_on_front' ) && isset( $id['ana-sayfa'], $id['blog'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $id['ana-sayfa'] );
		update_option( 'page_for_posts', $id['blog'] );
	}
}

add_action( 'after_switch_theme', function () {
	cyt_sayfalari_olustur();
	// Okunaklı adresler: yalnız hiç ayarlanmamışsa.
	if ( ! get_option( 'permalink_structure' ) ) {
		global $wp_rewrite;
		$wp_rewrite->set_permalink_structure( '/%postname%/' );
	}
	flush_rewrite_rules();
} );

// Tema güncellenince (yeni zip yüklenince) etkinleştirme çalışmaz; yeni sayfalar panelde bir kez oluşturulur.
add_action( 'admin_init', function () {
	$surum = wp_get_theme()->get( 'Version' );
	if ( get_option( 'cyt_surum' ) !== $surum && current_user_can( 'publish_pages' ) ) {
		cyt_sayfalari_olustur();
		update_option( 'cyt_surum', $surum );
		cyt_indexnow_hepsi();
	}
} );

/** Mesaj ve paylaşım metni için başlık: WordPress'in &#8217; gibi kodlarını gerçek karaktere çevirir. */
function cyt_duz_baslik( $id = 0 ) {
	return html_entity_decode( get_the_title( $id ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
}

function cyt_wa( $mesaj ) {
	return 'https://wa.me/' . ltrim( CYT_TEL, '+' ) . '?text=' . rawurlencode( $mesaj );
}

function cyt_sayfa( $slug ) {
	$s = get_page_by_path( $slug );
	return $s ? get_permalink( $s ) : home_url( '/' . $slug . '/' );
}

function cyt_terim_adres( $tax, $slug ) {
	$l = taxonomy_exists( $tax ) ? get_term_link( $slug, $tax ) : null;
	return $l && ! is_wp_error( $l ) ? $l : cyt_ilan_adres( array( $tax => $slug ) );
}

function cyt_blog_adres() {
	$blog = (int) get_option( 'page_for_posts' );
	return $blog ? get_permalink( $blog ) : cyt_sayfa( 'blog' );
}

function cyt_proje_adres() {
	return post_type_exists( 'proje' ) ? (string) get_post_type_archive_link( 'proje' ) : cyt_sayfa( 'insaat' );
}

/** Formların altındaki aydınlatma metni bağlantısı. */
function cyt_kvkk_not() {
	printf( '<p class="not"><a href="%s">Gizlilik ve KVKK Aydınlatma Metni</a></p>', esc_url( cyt_sayfa( 'gizlilik-politikasi' ) ) );
}

/** Google haritası yalnız fonksiyonel çerez onayından sonra yüklenir (tema.js). */
function cyt_harita( $adres, $baslik, $sinif = '' ) {
	$q = rawurlencode( $adres );
	printf( '<iframe class="%s" title="%s" loading="lazy" data-onayli-src="%s"></iframe>', esc_attr( $sinif ), esc_attr( $baslik ), esc_url( 'https://www.google.com/maps?q=' . $q . '&output=embed' ) );
	printf( '<p class="harita-bekle">Harita, fonksiyonel çerezlere onay verince görünür. <a href="%s">Google Haritalar’da açın</a></p>', esc_url( 'https://www.google.com/maps/search/?api=1&query=' . $q ) );
}

/** Menü atanmadıysa gösterilecek menü: başlık => [ adres, alt öğeler ] */
function cyt_menu() {
	if ( has_nav_menu( 'ana' ) ) {
		wp_nav_menu( array( 'theme_location' => 'ana', 'container' => false, 'menu_class' => 'menu' ) );
		return;
	}
	$insaat = array( 'İnşaat' => cyt_sayfa( 'insaat' ), 'Kat Karşılığı İnşaat' => cyt_sayfa( 'kat-karsiligi-insaat' ) );
	if ( post_type_exists( 'proje' ) ) {
		$insaat['Projeler'] = cyt_proje_adres();
		$insaat['Galeri']   = cyt_sayfa( 'galeri' );
	}
	$ogeler = array(
		'Ana Sayfa'  => array( home_url( '/' ), array() ),
		'Hakkımızda' => array( cyt_sayfa( 'hakkimizda' ), array() ),
		'İlanlar'    => array(
			cyt_ilan_adres(),
			array(
				'Satılık' => cyt_terim_adres( 'islem', 'satilik' ),
				'Kiralık' => cyt_terim_adres( 'islem', 'kiralik' ),
				'Daire'   => cyt_terim_adres( 'emlak_turu', 'daire' ),
				'Dükkan'  => cyt_terim_adres( 'emlak_turu', 'dukkan' ),
				'Arsa'    => cyt_terim_adres( 'emlak_turu', 'arsa' ),
			),
		),
		'İnşaat'     => array( cyt_sayfa( 'insaat' ), $insaat ),
		'Blog'       => array( cyt_blog_adres(), array() ),
		'İletişim'   => array(
			cyt_sayfa( 'iletisim' ),
			array(
				'İletişim'            => cyt_sayfa( 'iletisim' ),
				'Mülkünüzü Satalım'         => cyt_sayfa( 'mulk-sat' ),
				'Sık Sorulan Sorular' => cyt_sayfa( 'sss' ),
			),
		),
	);
	$simdi = home_url( isset( $_SERVER['REQUEST_URI'] ) ? (string) strtok( esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ), '?' ) : '/' );
	$li    = function ( $ad, $url, $alt = '' ) use ( $simdi ) {
		printf( '<li%s><a href="%s"%s>%s</a>', $alt ? ' class="menu-item-has-children"' : '', esc_url( $url ), untrailingslashit( $url ) === untrailingslashit( $simdi ) ? ' aria-current="page"' : '', esc_html( $ad ) );
	};
	echo '<ul class="menu">';
	foreach ( $ogeler as $ad => $o ) {
		$li( $ad, $o[0], $o[1] );
		if ( $o[1] ) {
			echo '<ul class="sub-menu">';
			foreach ( $o[1] as $alt_ad => $url ) {
				$li( $alt_ad, $url );
				echo '</li>';
			}
			echo '</ul>';
		}
		echo '</li>';
	}
	echo '</ul>';
}
