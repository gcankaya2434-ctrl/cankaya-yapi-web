<?php
/**
 * Arama ve yapay zekâ botları için: robots.txt, llms.txt, IndexNow bildirimi ve site doğrulama kodları.
 */
defined( 'ABSPATH' ) || exit;

function cyt_dogrulama() {
	return array(
		'google' => array( 'Google Search Console', 'google-site-verification' ),
		'bing'   => array( 'Bing Webmaster Tools', 'msvalidate.01' ),
		'yandex' => array( 'Yandex Webmaster', 'yandex-verification' ),
	);
}

/** Etiketin tamamı da yapıştırılsa yalnız kodu saklar. */
function cyt_dogrulama_temizle( $d ) {
	if ( preg_match( '/content\s*=\s*["\']([^"\']+)/i', (string) $d, $e ) ) {
		$d = $e[1];
	}
	return preg_replace( '/[^A-Za-z0-9_\-=.]/', '', wp_strip_all_tags( (string) $d ) );
}

add_action( 'customize_register', function ( $wp_customize ) {
	$wp_customize->add_section( 'cyt_dogrula', array( 'title' => 'Arama motoru doğrulama', 'description' => 'Search Console veya Bing’in verdiği HTML etiketini ya da yalnız içindeki kodu yapıştırın.' ) );
	foreach ( cyt_dogrulama() as $k => $ad ) {
		$wp_customize->add_setting( 'cyt_dogrula_' . $k, array( 'sanitize_callback' => 'cyt_dogrulama_temizle' ) );
		$wp_customize->add_control( 'cyt_dogrula_' . $k, array( 'label' => $ad[0], 'section' => 'cyt_dogrula', 'type' => 'text' ) );
	}
} );

// Arama ve yapay zekâ botlarına açık izin; yönetim paneli herkese kapalı kalır.
add_filter( 'robots_txt', function ( $r, $acik ) {
	if ( ! $acik ) {
		return $r;
	}
	$botlar = array( 'OAI-SearchBot', 'ChatGPT-User', 'GPTBot', 'ClaudeBot', 'Claude-SearchBot', 'Claude-User', 'PerplexityBot', 'Perplexity-User', 'Google-Extended', 'Applebot', 'Applebot-Extended', 'Bingbot', 'YandexBot' );
	return "User-agent: " . implode( "\nUser-agent: ", $botlar ) . "\nDisallow: /wp-admin/\nAllow: /wp-admin/admin-ajax.php\n\n" . $r;
}, 5, 2 );

function cyt_llms() {
	$satir = array(
		'# ' . CYT_FIRMA,
		'',
		'> 1997’den bugüne Konya’nın Meram ilçesinde konut alım, satım ve kiralama, arsa alım satımı, inşaat ve kat karşılığı inşaat.',
		'',
		'## İletişim',
		'- Telefon: ' . CYT_TEL_YAZI . ' (' . CYT_TEL . ')',
		'- E-posta: ' . CYT_EPOSTA,
		'- Adres: ' . CYT_ADRES,
		'- Çalışma saatleri: ' . CYT_SAAT,
	);
	foreach ( cyt_aglar() as $k => $ad ) {
		if ( cyt_ag_adresi( $k ) ) {
			$satir[] = '- ' . $ad . ': ' . cyt_ag_adresi( $k );
		}
	}
	array_push( $satir, '', '## Hizmetler', '- Konut alımı ve satışı', '- Kiralama', '- Arsa alım satımı', '- İnşaat', '- Kat karşılığı inşaat', '', '## Hizmet bölgesi', '- Alakova Mahallesi, Meram, Konya', '', '## Sayfalar' );
	foreach ( array( 'hakkimizda', 'insaat', 'kat-karsiligi-insaat', 'galeri', 'mulk-sat', 'sss', 'iletisim' ) as $s ) {
		$p = get_page_by_path( $s );
		if ( $p && 'publish' === $p->post_status ) {
			$satir[] = '- [' . $p->post_title . '](' . get_permalink( $p ) . ')';
		}
	}
	$satir[] = '- [İlanlar](' . cyt_ilan_adres() . ')';
	foreach ( array( 'ilan' => 'Güncel ilanlar', 'proje' => 'Projeler', 'post' => 'Yazılar' ) as $tur => $ad ) {
		$kayit = post_type_exists( $tur ) ? get_posts( array( 'post_type' => $tur, 'numberposts' => 30 ) ) : array();
		$ic    = array();
		foreach ( $kayit as $k ) {
			if ( ! cyt_ince( $k->ID ) ) {
				$ic[] = '- [' . html_entity_decode( get_the_title( $k ), ENT_QUOTES, 'UTF-8' ) . '](' . get_permalink( $k ) . ')' . ( 'ilan' === $tur ? ': ' . cyt_fiyat( $k->ID ) : '' );
			}
		}
		if ( $ic ) {
			array_push( $satir, '', '## ' . $ad, ...$ic );
		}
	}
	return implode( "\n", $satir ) . "\n";
}

/** IndexNow anahtarı: Bing, Yandex ve ortak arama motorlarına "bu adres değişti" bildirimi için. Gizli değildir. */
function cyt_indexnow_anahtar() {
	$a = (string) get_option( 'cyt_indexnow' );
	if ( ! preg_match( '/^[a-f0-9]{32}$/', $a ) ) {
		$a = md5( wp_generate_uuid4() );
		update_option( 'cyt_indexnow', $a );
	}
	return $a;
}

add_action( 'parse_request', function () {
	$yol = isset( $_SERVER['REQUEST_URI'] ) ? (string) wp_parse_url( esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ), PHP_URL_PATH ) : '';
	$kok = (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH );
	if ( '.txt' !== substr( $yol, -4 ) || 0 !== strpos( $yol, $kok ) ) {
		return;
	}
	$dosya = substr( $yol, strlen( $kok ) );
	if ( 'llms.txt' === $dosya && get_option( 'blog_public' ) ) {
		$metin = cyt_llms();
	} elseif ( cyt_indexnow_anahtar() . '.txt' === $dosya ) {
		$metin = cyt_indexnow_anahtar();
	} else {
		return;
	}
	status_header( 200 );
	header( 'Content-Type: text/plain; charset=utf-8' );
	header( 'X-Content-Type-Options: nosniff' );
	echo $metin; // phpcs:ignore WordPress.Security.EscapeOutput -- düz metin dosyası.
	exit;
} );

function cyt_indexnow( $adresler ) {
	$alan = (string) wp_parse_url( home_url(), PHP_URL_HOST );
	// Deneme ve yerel kurulumlar bildirim göndermez.
	if ( ! $adresler || ! get_option( 'blog_public' ) || 'cankayayapi.com' !== $alan ) {
		return;
	}
	wp_remote_post( 'https://api.indexnow.org/indexnow', array(
		'blocking' => false,
		'timeout'  => 3,
		'headers'  => array( 'Content-Type' => 'application/json; charset=utf-8' ),
		'body'     => wp_json_encode( array( 'host' => $alan, 'key' => cyt_indexnow_anahtar(), 'keyLocation' => home_url( '/' . cyt_indexnow_anahtar() . '.txt' ), 'urlList' => array_values( array_unique( $adresler ) ) ) ),
	) );
}

// Yayınlanan, güncellenen veya yayından kalkan içerik bildirilir; aynı adres 10 dakikada bir kez.
add_action( 'wp_after_insert_post', function ( $id, $p, $guncel, $once ) {
	$yayinda = 'publish' === $p->post_status;
	$vardi   = $once && 'publish' === $once->post_status;
	if ( ! in_array( $p->post_type, array( 'post', 'page', 'ilan', 'proje' ), true ) || ( ! $yayinda && ! $vardi ) || ( $yayinda && cyt_ince( $id ) ) || get_transient( 'cyt_in_' . $id ) ) {
		return;
	}
	set_transient( 'cyt_in_' . $id, 1, 10 * MINUTE_IN_SECONDS );
	$adres = array( get_permalink( $yayinda ? $p : $once ) );
	if ( 'ilan' === $p->post_type ) {
		$adres[] = cyt_ilan_adres();
	}
	cyt_indexnow( $adres );
}, 20, 4 );

/** Tema yüklenince yayındaki bütün sayfalar bir kez bildirilir. */
function cyt_indexnow_hepsi() {
	$adres = array_filter( array( home_url( '/' ), cyt_ilan_adres(), get_post_type_archive_link( 'proje' ) ) );
	foreach ( get_posts( array( 'post_type' => array( 'post', 'page', 'ilan', 'proje' ), 'numberposts' => 500 ) ) as $p ) {
		if ( ! cyt_ince( $p->ID ) ) {
			$adres[] = get_permalink( $p );
		}
	}
	cyt_indexnow( $adres );
}

/** WordPress'in site haritasına koymadığı liste sayfaları: ilanlar ve projeler. */
add_action( 'init', function () {
	if ( ! class_exists( 'WP_Sitemaps_Provider' ) || cyt_seo_eklentisi() ) {
		return;
	}
	wp_register_sitemap_provider( 'listeler', new class() extends WP_Sitemaps_Provider {
		public function __construct() {
			$this->name        = 'listeler';
			$this->object_type = 'liste';
		}
		public function get_url_list( $page_num, $object_subtype = '' ) {
			$l = array();
			foreach ( array( 'ilan', 'proje' ) as $tur ) {
				$adres = get_post_type_archive_link( $tur );
				if ( $adres && (int) ( wp_count_posts( $tur )->publish ?? 0 ) > 0 ) {
					$l[] = array( 'loc' => $adres );
				}
			}
			return $l;
		}
		public function get_max_num_pages( $object_subtype = '' ) {
			return $this->get_url_list( 1 ) ? 1 : 0;
		}
	} );
}, 20 );
