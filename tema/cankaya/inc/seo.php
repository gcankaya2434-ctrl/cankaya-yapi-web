<?php
/**
 * Temel arama motoru ayarları. Bir SEO eklentisi kuruluysa açıklama ve şema ona bırakılır.
 */
defined( 'ABSPATH' ) || exit;

function cyt_seo_eklentisi() {
	return defined( 'RANK_MATH_VERSION' ) || defined( 'WPSEO_VERSION' ) || defined( 'AIOSEO_VERSION' );
}

/** Filtreli arama ve site içi arama sonuçları dizine girmez; bağlantıları izlenir. */
add_filter( 'wp_robots', function ( $r ) {
	$filtreli = is_post_type_archive( 'ilan' ) && cyt_filtreli();
	if ( $filtreli || is_search() ) {
		$r['noindex'] = true;
		$r['follow']  = true;
	}
	return $r;
} );

// Kullanıcı adları site haritasına girmesin.
add_filter( 'wp_sitemaps_add_provider', function ( $p, $ad ) {
	return 'users' === $ad ? false : $p;
}, 10, 2 );

function cyt_aciklama() {
	if ( is_front_page() ) {
		return 'Çankaya Gayrimenkul İnşaat, Meram Konya. Satılık ve kiralık daire, dükkan, arsa; alım satım, kiralama ve inşaat. ' . CYT_TEL_YAZI;
	}
	if ( is_page( 'insaat' ) ) {
		return 'Meram Konya’da arsa ve inşaat projeleri için Çankaya Gayrimenkul İnşaat ile görüşün. ' . CYT_TEL_YAZI;
	}
	if ( is_page( 'iletisim' ) ) {
		return 'Çankaya Gayrimenkul İnşaat iletişim: ' . CYT_TEL_YAZI . ', ' . CYT_ADRES . '. ' . CYT_SAAT . '.';
	}
	if ( is_page( 'hakkimizda' ) ) {
		return 'Çankaya Gayrimenkul İnşaat hakkında: Meram Konya’da inşaat, arsa, satış, alım ve kiralama.';
	}
	if ( is_page( 'mulk-sat' ) ) {
		return 'Meram Konya’da evinizi, dükkanınızı veya arsanızı satmak için bilgi bırakın. ' . CYT_TEL_YAZI;
	}
	if ( is_page( 'sss' ) ) {
		return 'Çankaya Gayrimenkul İnşaat hakkında sık sorulan sorular.';
	}
	if ( is_page( 'galeri' ) ) {
		return 'Çankaya Gayrimenkul İnşaat proje fotoğrafları, Meram Konya.';
	}
	if ( is_post_type_archive( 'proje' ) ) {
		return 'Çankaya Gayrimenkul İnşaat projeleri, Meram Konya.';
	}
	if ( is_singular() ) {
		$id = get_queried_object_id();
		if ( 'ilan' === get_post_type( $id ) ) {
			$islem = cyt_terim( $id, 'islem' );
			$tur   = cyt_terim( $id, 'emlak_turu' );
			return trim( implode( ' ', array_filter( array( cyt_yer( $id ), $islem ? $islem->name : '', $tur ? $tur->name : '' ) ) ) . '. ' . get_the_title( $id ) . '. ' . cyt_fiyat( $id ) . '.' );
		}
		return wp_trim_words( wp_strip_all_tags( get_post_field( 'post_excerpt', $id ) ?: strip_shortcodes( get_post_field( 'post_content', $id ) ) ), 25, '…' );
	}
	if ( is_home() ) {
		return 'Konya emlak, arsa ve inşaat üzerine güncel yazılar. Çankaya Gayrimenkul İnşaat blogu.';
	}
	if ( is_tax() || is_category() ) {
		return single_term_title( '', false ) . ' - Çankaya Gayrimenkul İnşaat, Meram Konya.';
	}
	if ( is_post_type_archive( 'ilan' ) ) {
		return 'Konya satılık ve kiralık ilanlar. Çankaya Gayrimenkul İnşaat.';
	}
	return '';
}

add_action( 'wp_head', function () {
	if ( cyt_seo_eklentisi() ) {
		return;
	}
	$a = cyt_aciklama();
	if ( $a ) {
		printf( "<meta name=\"description\" content=\"%s\">\n", esc_attr( $a ) );
	}
	// Tekil sayfalarda WordPress canonical ekler; liste sayfaları için biz ekleriz.
	if ( ! is_singular() ) {
		$url = '';
		if ( is_post_type_archive( 'ilan' ) && ! cyt_filtreli() ) {
			$url = get_post_type_archive_link( 'ilan' );
		} elseif ( is_post_type_archive( 'proje' ) ) {
			$url = get_post_type_archive_link( 'proje' );
		} elseif ( is_tax() || is_category() || is_tag() ) {
			$url = get_term_link( get_queried_object() );
		} elseif ( is_home() ) {
			$url = get_permalink( (int) get_option( 'page_for_posts' ) );
		}
		if ( $url && ! is_wp_error( $url ) ) {
			$sayfa = (int) get_query_var( 'paged' );
			printf( "<link rel=\"canonical\" href=\"%s\">\n", esc_url( $sayfa > 1 ? get_pagenum_link( $sayfa, false ) : $url ) );
		}
	}
	$gorsel = is_singular() ? get_the_post_thumbnail_url( null, 'large' ) : '';
	$gorsel = $gorsel ? $gorsel : get_template_directory_uri() . '/assets/paylasim.jpg';
	foreach ( array(
		'og:locale'      => 'tr_TR',
		'og:site_name'   => get_bloginfo( 'name' ),
		'og:type'        => is_singular( 'post' ) ? 'article' : 'website',
		'og:title'       => wp_get_document_title(),
		'og:description' => $a,
		'og:url'         => is_singular() ? get_permalink() : '',
		'og:image'       => $gorsel,
	) as $k => $v ) {
		if ( $v ) {
			printf( "<meta property=\"%s\" content=\"%s\">\n", esc_attr( $k ), esc_attr( $v ) );
		}
	}

	$sema = null;
	if ( is_front_page() ) {
		$sema = array(
			'@type'        => 'RealEstateAgent',
			'name'         => 'Çankaya Gayrimenkul İnşaat',
			'url'          => home_url( '/' ),
			'telephone'    => CYT_TEL,
			'address'      => array( '@type' => 'PostalAddress', 'streetAddress' => 'Alakova Mah. Çamlıca Cd. No:34/c', 'addressLocality' => 'Meram', 'addressRegion' => 'Konya', 'addressCountry' => 'TR' ),
			'openingHours' => 'Mo-Su 09:00-19:00',
			'sameAs'       => array_values( array_filter( array_map( 'cyt_ag_adresi', array_keys( cyt_aglar() ) ) ) ),
		);
	} elseif ( is_singular( 'post' ) ) {
		$sema = array( '@type' => 'BlogPosting', 'headline' => get_the_title(), 'datePublished' => get_the_date( 'c' ), 'dateModified' => get_the_modified_date( 'c' ), 'mainEntityOfPage' => get_permalink(), 'publisher' => array( '@type' => 'Organization', 'name' => 'Çankaya Gayrimenkul İnşaat' ) );
		if ( $gorsel ) {
			$sema['image'] = $gorsel;
		}
	}
	if ( $sema ) {
		echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org' ) + $sema, JSON_HEX_TAG | JSON_UNESCAPED_UNICODE ) . "</script>\n";
	}
}, 5 );
