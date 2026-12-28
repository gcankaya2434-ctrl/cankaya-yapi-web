<?php
defined( 'ABSPATH' ) || exit;

// Firma bilgileri tek yerde.
const CYT_TEL      = '+905556774030';
const CYT_TEL_YAZI = '0555 677 40 30';
const CYT_ADRES    = 'Alakova Mah. Çamlıca Cd. No:34/c, Meram / Konya';
const CYT_SAAT     = 'Her gün 09.00 - 19.00';

require get_template_directory() . '/inc/ilan.php';
require get_template_directory() . '/inc/seo.php';
require get_template_directory() . '/inc/sosyal.php';
require get_template_directory() . '/inc/galeri.php';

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
	add_theme_support( 'custom-header', array( 'width' => 1920, 'height' => 800, 'header-text' => false ) );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	// Eklenti, ilan bilgi tablosunu kendisi eklemesin; tema gösteriyor.
	add_theme_support( 'cankaya-ilan-sablon' );
	register_nav_menus( array( 'ana' => 'Ana menü' ) );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'cankaya', get_stylesheet_uri(), array(), wp_get_theme()->get( 'Version' ) );
	wp_enqueue_script( 'cankaya', get_template_directory_uri() . '/tema.js', array(), wp_get_theme()->get( 'Version' ), true );
} );

/** İlk etkinleştirmede Ana Sayfa, Blog, İnşaat ve İletişim sayfalarını oluşturur. Var olana dokunmaz. */
add_action( 'after_switch_theme', function () {
	$id = array();
	foreach ( array( 'ana-sayfa' => 'Ana Sayfa', 'blog' => 'Blog', 'insaat' => 'İnşaat', 'galeri' => 'Galeri', 'iletisim' => 'İletişim' ) as $slug => $ad ) {
		$sayfa       = get_page_by_path( $slug );
		$id[ $slug ] = $sayfa ? $sayfa->ID : wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $ad, 'post_name' => $slug ) );
	}
	if ( 'page' !== get_option( 'show_on_front' ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $id['ana-sayfa'] );
		update_option( 'page_for_posts', $id['blog'] );
	}
	// Okunaklı adresler: yalnız hiç ayarlanmamışsa.
	if ( ! get_option( 'permalink_structure' ) ) {
		global $wp_rewrite;
		$wp_rewrite->set_permalink_structure( '/%postname%/' );
	}
	flush_rewrite_rules();
} );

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

/** Menü atanmadıysa gösterilecek menü. */
function cyt_menu() {
	if ( has_nav_menu( 'ana' ) ) {
		wp_nav_menu( array( 'theme_location' => 'ana', 'container' => false, 'menu_class' => 'menu' ) );
		return;
	}
	$blog = (int) get_option( 'page_for_posts' );
	$ogeler = array( 'İnşaat' => cyt_sayfa( 'insaat' ) );
	if ( post_type_exists( 'proje' ) ) {
		$ogeler['Projeler'] = (string) get_post_type_archive_link( 'proje' );
		$ogeler['Galeri']   = cyt_sayfa( 'galeri' );
	}
	$ogeler += array(
		'Satılık'  => cyt_terim_adres( 'islem', 'satilik' ),
		'Kiralık'  => cyt_terim_adres( 'islem', 'kiralik' ),
		'Arsa'     => cyt_terim_adres( 'emlak_turu', 'arsa' ),
		'Blog'     => $blog ? get_permalink( $blog ) : cyt_sayfa( 'blog' ),
		'İletişim' => cyt_sayfa( 'iletisim' ),
	);
	echo '<ul class="menu">';
	foreach ( $ogeler as $ad => $url ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( $url ), esc_html( $ad ) );
	}
	echo '</ul>';
}

function cyt_iletisim_blogu() {
	?>
	<div class="iki">
		<div>
			<h2>Ofisimize bekleriz</h2>
			<ul class="bilgi-liste">
				<li><strong>Adres:</strong> <?php echo esc_html( CYT_ADRES ); ?></li>
				<li><strong>Telefon:</strong> <a href="tel:<?php echo esc_attr( CYT_TEL ); ?>"><?php echo esc_html( CYT_TEL_YAZI ); ?></a></li>
				<li><strong>Çalışma saatleri:</strong> <?php echo esc_html( CYT_SAAT ); ?></li>
			</ul>
			<div class="dugmeler">
				<a class="btn btn-wa" href="<?php echo esc_url( cyt_wa( 'Merhaba, bilgi almak istiyorum.' ) ); ?>">WhatsApp'tan yaz</a>
				<a class="btn btn-s" href="https://www.google.com/maps/search/?api=1&amp;query=<?php echo rawurlencode( CYT_ADRES ); ?>">Yol tarifi al</a>
			</div>
		</div>
		<iframe title="Ofis konumu" loading="lazy" src="https://www.google.com/maps?q=<?php echo rawurlencode( CYT_ADRES ); ?>&amp;output=embed"></iframe>
	</div>
	<?php
}

function cyt_yazi_karti() {
	?>
	<a <?php post_class( 'kart' ); ?> href="<?php the_permalink(); ?>">
		<div class="foto"><?php echo has_post_thumbnail() ? get_the_post_thumbnail( null, 'medium_large' ) : 'Çankaya Blog'; ?></div>
		<div class="ic">
			<p class="yer"><?php echo esc_html( get_the_date() ); ?></p>
			<<?php echo is_front_page() ? 'h3' : 'h2'; ?>><?php the_title(); ?></<?php echo is_front_page() ? 'h3' : 'h2'; ?>>
			<p class="ozet"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18 ) ); ?></p>
		</div>
	</a>
	<?php
}
