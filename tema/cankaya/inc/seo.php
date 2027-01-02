<?php
/**
 * Arama motoru ayarları: başlık, açıklama, dizin kuralları ve yapılandırılmış veri.
 * Bir SEO eklentisi kuruluysa hepsi ona bırakılır.
 */
defined( 'ABSPATH' ) || exit;

const CYT_FIRMA = 'Çankaya Gayrimenkul İnşaat';

function cyt_seo_eklentisi() {
	return defined( 'RANK_MATH_VERSION' ) || defined( 'WPSEO_VERSION' ) || defined( 'AIOSEO_VERSION' );
}

/** İçeriği henüz yazılmamış deneme kayıtları: arama sonuçlarına ve site haritasına girmez, içerik eklenince kendiliğinden girer. */
function cyt_ince( $id ) {
	$tur = get_post_type( $id );
	if ( 'post' !== $tur && 'ilan' !== $tur ) {
		return false;
	}
	$metin = trim( html_entity_decode( wp_strip_all_tags( strip_shortcodes( (string) get_post_field( 'post_content', $id ) ) ), ENT_QUOTES, 'UTF-8' ) );
	$sayi  = count( preg_split( '/[\s\x{00A0}]+/u', $metin, -1, PREG_SPLIT_NO_EMPTY ) );
	return 'post' === $tur ? $sayi < 30 : $sayi < 5 && ! has_post_thumbnail( $id );
}

function cyt_ince_liste( $tur ) {
	return array_values( array_filter( get_posts( array( 'post_type' => $tur, 'numberposts' => 300, 'fields' => 'ids' ) ), 'cyt_ince' ) );
}

function cyt_dizin_disi() {
	if ( is_search() || is_author() || is_date() || is_attachment() || is_tax( 'durum' ) || ( is_post_type_archive( 'ilan' ) && cyt_filtreli() ) ) {
		return true;
	}
	if ( is_category() || is_tag() || is_tax() ) {
		$t = get_queried_object();
		return ! $t->count || 'uncategorized' === $t->slug;
	}
	return is_singular() && cyt_ince( get_queried_object_id() );
}

add_filter( 'wp_robots', function ( $r ) {
	if ( cyt_dizin_disi() ) {
		$r['noindex'] = true;
		$r['follow']  = true;
	}
	return $r;
} );

// Site haritası yalnız dizine girecek adresleri taşır.
add_filter( 'wp_sitemaps_add_provider', function ( $p, $ad ) {
	return 'users' === $ad ? false : $p;
}, 10, 2 );
add_filter( 'wp_sitemaps_taxonomies', function ( $t ) {
	unset( $t['durum'] );
	return $t;
} );
add_filter( 'wp_sitemaps_posts_query_args', function ( $s, $tur ) {
	if ( 'post' === $tur || 'ilan' === $tur ) {
		$s['post__not_in'] = array_merge( $s['post__not_in'] ?? array(), cyt_ince_liste( $tur ) ); // phpcs:ignore WordPressVIPMinimum -- küçük liste.
	}
	return $s;
}, 10, 2 );
add_filter( 'wp_sitemaps_taxonomies_query_args', function ( $s, $tax ) {
	$t = 'category' === $tax ? get_term_by( 'slug', 'uncategorized', 'category' ) : null;
	if ( $t ) {
		$s['exclude'] = array( $t->term_id );
	}
	return $s;
}, 10, 2 );

/** Liste sayfalarının arama başlığı, açıklaması ve altındaki kısa bilgi: slug => [ başlık, açıklama, alt başlık, paragraflar ] */
function cyt_liste_bilgisi() {
	$bagla = function ( $url, $yazi ) {
		return '<a href="' . esc_url( $url ) . '">' . esc_html( $yazi ) . '</a>';
	};
	$rehber = get_page_by_path( 'alakova-mahallesi-rehberi', OBJECT, 'post' );
	$rehber = $rehber && 'publish' === $rehber->post_status ? ' Mahalleyi tanımak için ' . $bagla( get_permalink( $rehber ), 'Alakova rehberimize' ) . ' bakabilirsiniz.' : '';
	$ofis   = 'Ofisimiz Meram’ın Alakova Mahallesi’ndedir.';
	$sss    = $bagla( cyt_sayfa( 'sss' ), 'Sık sorulan sorular' );
	$d      = array(
		'ilanlar' => array(
			'Meram ve Konya Satılık, Kiralık İlanlar',
			'Meram ve Konya’da satılık ve kiralık daire, dükkan ve arsa ilanları. Alakova’daki ofisimizden bilgi alın: ' . CYT_TEL_YAZI . '.',
			'Meram ve Alakova’da emlak ilanları',
			array( $ofis . ' Bu sayfada yayındaki ' . $bagla( cyt_terim_adres( 'islem', 'satilik' ), 'satılık' ) . ' ve ' . $bagla( cyt_terim_adres( 'islem', 'kiralik' ), 'kiralık' ) . ' ilanlarımız yer alır. İlanları işlem, emlak türü, mahalle ve fiyata göre süzebilirsiniz.' . $rehber ),
		),
		'satilik' => array(
			'Meram Konya Satılık Daire, Arsa ve Dükkan',
			'Meram ve Alakova’da satılık daire, arsa ve dükkan ilanları. Fiyat, konum ve yer gösterme için ' . CYT_TEL_YAZI . '.',
			'Meram ve Alakova’da satılık emlak',
			array(
				$ofis . ' Satılık daire, dükkan veya arsa arıyorsanız aradığınız özellikleri bize yazın.' . $rehber,
				'Satın almadan önce tapu kaydını, imar durumunu ve varsa ipotek veya haciz kaydını kontrol edin. Tapu harcı alıcı için yüzde 2, satıcı için yüzde 2’dir. Ayrıntılar: ' . $sss . '.',
			),
		),
		'kiralik' => array(
			'Meram Konya Kiralık Daire ve Dükkan',
			'Meram ve Alakova’da kiralık daire ve dükkan ilanları. Bilgi ve yer gösterme için ' . CYT_TEL_YAZI . '.',
			'Meram ve Alakova’da kiralık daire ve dükkan',
			array( $ofis . ' Kiralık daire veya dükkan arıyorsanız bütçenizi ve aradığınız özellikleri bize yazın.' . $rehber, 'Evinizi veya dükkanınızı kiraya vermek istiyorsanız ' . $bagla( cyt_sayfa( 'mulk-sat' ), 'mülk formunu' ) . ' doldurabilirsiniz.' ),
		),
		'daire'   => array(
			'Meram Konya Satılık ve Kiralık Daire',
			'Meram ve Alakova’da satılık ve kiralık daire ilanları. Oda sayısı, alan ve fiyat bilgisi için ' . CYT_TEL_YAZI . '.',
			'Meram ve Alakova’da daireler',
			array( $ofis . ' Satılık ve kiralık dairelerimizi buradan inceleyebilirsiniz. Okul, otobüs ve sağlık merkezine yakınlık sizin için önemliyse bize yazın, buna göre bakalım.' . $rehber ),
		),
		'dukkan'  => array(
			'Meram Konya Satılık ve Kiralık Dükkan',
			'Meram ve Alakova’da satılık ve kiralık dükkan ilanları. Bilgi ve yer gösterme için ' . CYT_TEL_YAZI . '.',
			'Meram ve Alakova’da dükkanlar',
			array( $ofis . ' Dükkan ararken yapacağınız işi, istediğiniz alanı ve cepheyi bize yazın.', 'Kiralamadan önce yapacağınız işin ruhsat koşullarını belediyeye sormanızı öneririz.' ),
		),
		'arsa'    => array(
			'Meram Konya Satılık Arsa',
			'Meram ve Alakova’da satılık arsa ilanları, arsa alım satımı. İmar ve tapu bilgisi için ' . CYT_TEL_YAZI . '.',
			'Meram ve Alakova’da satılık arsa',
			array( $ofis . ' Arsa alım satımı yapıyoruz. Arsanızı satmak için ' . $bagla( cyt_sayfa( 'mulk-sat' ), 'mülk formunu' ) . ' doldurabilir, ' . $bagla( cyt_sayfa( 'kat-karsiligi-insaat' ), 'kat karşılığı inşaat' ) . ' seçeneğine de bakabilirsiniz.', 'Arsa alırken tapunun türüne (arsa, tarla, müstakil veya hisseli), imar durumuna, emsale, yola cephesine ve altyapıya bakın. Güncel imar durumu belediyeden öğrenilir.' ),
		),
	);
	if ( is_post_type_archive( 'ilan' ) ) {
		return $d['ilanlar'];
	}
	return is_tax( array( 'islem', 'emlak_turu' ) ) ? ( $d[ get_queried_object()->slug ] ?? null ) : null;
}

/** Sabit sayfalar: slug => [ arama başlığı, açıklama ] */
function cyt_sayfa_bilgisi() {
	if ( is_front_page() ) {
		return array( 'Meram Konya Emlak ve İnşaat', 'Meram Alakova’da emlak ofisi ve inşaat firması. Konya’da satılık, kiralık daire, dükkan ve arsa; alım satım, kiralama ve inşaat. ' . CYT_TEL_YAZI . '.' );
	}
	if ( is_home() ) {
		return array( 'Konya Emlak ve İnşaat Blogu', 'Konya ve Meram’da emlak, arsa ve inşaat üzerine güncel haberler ve mahalle rehberleri.' );
	}
	if ( is_post_type_archive( 'proje' ) ) {
		return array( 'Meram Konya İnşaat Projelerimiz', 'Çankaya Gayrimenkul İnşaat’ın Meram Konya’daki inşaat projeleri, fotoğrafları ve yapım aşamaları.' );
	}
	if ( ! is_page() ) {
		return null;
	}
	$d = array(
		'insaat'     => array( 'Meram Konya İnşaat Firması', 'Çankaya Gayrimenkul İnşaat, 1997’den bugüne Meram Konya’da inşaat. Arsanız ve inşaat projeniz için görüşelim: ' . CYT_TEL_YAZI . '.' ),
		'kat-karsiligi-insaat' => array( 'Meram Konya Kat Karşılığı İnşaat', 'Meram ve Konya’da arsanız için kat karşılığı inşaat. Ada, parsel ve imar bilgilerini gönderin, görüşelim: ' . CYT_TEL_YAZI . '.' ),
		'iletisim'   => array( 'İletişim: Meram Alakova Emlak Ofisi', 'Çankaya Gayrimenkul İnşaat: ' . CYT_TEL_YAZI . ', ' . CYT_ADRES . '. ' . CYT_SAAT . '.' ),
		'hakkimizda' => array( 'Hakkımızda: 1997’den Bugüne Emlak ve İnşaat', '1997’de kurulan Çankaya Gayrimenkul İnşaat, Meram Konya’da inşaat, arsa alım satımı, konut alım, satım ve kiralama hizmeti verir. Kat karşılığı inşaat yapar.' ),
		'mulk-sat'   => array( 'Meram’da Evinizi, Dükkanınızı, Arsanızı Satalım', 'Meram ve Konya’da evinizi, dükkanınızı veya arsanızı satmak; evinizi veya dükkanınızı kiraya vermek için formu doldurun. ' . CYT_TEL_YAZI . '.' ),
		'sss'        => array( 'Emlak ve Arsa Hakkında Sık Sorulan Sorular', 'Tapu masrafını kim öder, emlakçı hizmet bedeli ne kadar, arsa alırken nelere bakılır? Kısa ve kaynaklı yanıtlar.' ),
		'galeri'     => array( 'Proje Fotoğrafları, Meram Alakova', 'Meram Alakova’daki tamamlanan inşaat projemizin fotoğrafları ve yapım aşamaları.' ),
	);
	return $d[ get_queried_object()->post_name ] ?? null;
}

add_filter( 'document_title_separator', function ( $a ) {
	return cyt_seo_eklentisi() ? $a : '|';
} );
add_filter( 'document_title_parts', function ( $p ) {
	if ( cyt_seo_eklentisi() ) {
		return $p;
	}
	$b = cyt_liste_bilgisi() ?? cyt_sayfa_bilgisi();
	if ( $b && ! cyt_filtreli() ) {
		$p['title'] = $b[0];
	} elseif ( is_singular( 'ilan' ) ) {
		$yer        = cyt_yer( get_queried_object_id() );
		$p['title'] = get_the_title( get_queried_object_id() ) . ', ' . ( $yer ? str_replace( ' / ', ' ', $yer ) . ' Konya' : 'Meram Konya' );
	}
	unset( $p['tagline'] );
	$p['title'] = cyt_bas_harf( (string) $p['title'] );
	$p['site'] = CYT_FIRMA;
	// Uzun yazı başlığı arama sonucunda kesilmesin diye firma adı eklenmez.
	if ( is_singular( 'post' ) && mb_strlen( $p['title'] ) > 45 ) {
		unset( $p['site'] );
	}
	return $p;
} );

function cyt_aciklama() {
	$b = cyt_liste_bilgisi() ?? cyt_sayfa_bilgisi();
	if ( $b ) {
		return $b[1];
	}
	if ( is_singular() ) {
		$id = get_queried_object_id();
		if ( 'ilan' === get_post_type( $id ) ) {
			$alan   = (string) get_post_meta( $id, 'cy_alan', true );
			$parca  = array( get_the_title( $id ), str_replace( ' / ', ', ', cyt_yer( $id ) ), $alan ? $alan . ' m²' : '', cyt_fiyat( $id ) );
			return implode( '. ', array_filter( $parca ) ) . '. Bilgi ve yer gösterme: ' . CYT_TEL_YAZI . '.';
		}
		return wp_trim_words( wp_strip_all_tags( get_post_field( 'post_excerpt', $id ) ?: strip_shortcodes( get_post_field( 'post_content', $id ) ) ), 25, '…' );
	}
	if ( is_category() || is_tag() || is_tax() ) {
		return single_term_title( '', false ) . ': ' . CYT_FIRMA . ', Meram Konya.';
	}
	return '';
}

/** Firma kaydı. Yalnız sitede de yazan, firmanın verdiği bilgiler. */
function cyt_firma_semasi() {
	$t    = get_template_directory_uri() . '/assets/';
	$logo = wp_get_attachment_image_url( (int) get_theme_mod( 'custom_logo' ), 'full' );
	return array_filter( array(
		'@type'                     => array( 'RealEstateAgent', 'GeneralContractor' ),
		'@id'                       => home_url( '/#firma' ),
		'name'                      => CYT_FIRMA,
		'url'                       => home_url( '/' ),
		'logo'                      => $logo ? $logo : $t . 'simge-512.png',
		'image'                     => array( $t . 'paylasim.jpg', $t . 'galeri/on-gunduz.webp', $t . 'galeri/sag-gunduz.webp' ),
		'description'               => '1997’den bugüne Meram Konya’da konut alım, satım ve kiralama, arsa alım satımı, inşaat ve kat karşılığı inşaat.',
		'telephone'                 => CYT_TEL,
		'email'                     => CYT_EPOSTA,
		'foundingDate'              => '1997',
		'address'                   => array( '@type' => 'PostalAddress', 'streetAddress' => 'Alakova Mah. Çamlıca Cd. No:34/c', 'addressLocality' => 'Meram', 'addressRegion' => 'Konya', 'addressCountry' => 'TR' ),
		'openingHoursSpecification' => array( '@type' => 'OpeningHoursSpecification', 'dayOfWeek' => array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday' ), 'opens' => '09:00:00', 'closes' => '19:00:00' ),
		'hasMap'                    => 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( CYT_ADRES ),
		'areaServed'                => array(
			array( '@type' => 'Place', 'name' => 'Alakova Mahallesi, Meram' ),
			array( '@type' => 'AdministrativeArea', 'name' => 'Meram' ),
			array( '@type' => 'City', 'name' => 'Konya' ),
		),
		'makesOffer'                => array_map( function ( $h ) {
			return array( '@type' => 'Offer', 'itemOffered' => array( '@type' => 'Service', 'name' => $h ) );
		}, array( 'Konut alımı', 'Konut satışı', 'Kiralama', 'Arsa alım satımı', 'İnşaat', 'Kat karşılığı inşaat' ) ),
		'sameAs'                    => array_values( array_filter( array_map( 'cyt_ag_adresi', array_keys( cyt_aglar() ) ) ) ),
	) );
}

function cyt_ilan_semasi( $id ) {
	$islem = cyt_terim( $id, 'islem' );
	$tur   = cyt_terim( $id, 'emlak_turu' );
	$m     = function ( $k ) use ( $id ) {
		return trim( (string) get_post_meta( $id, $k, true ) );
	};
	$alan  = str_replace( ',', '.', preg_replace( '/[^\d,]/', '', $m( 'cy_alan' ) ) );
	$mulk  = array_filter( array(
		'@type'             => 'daire' === ( $tur->slug ?? '' ) ? 'Apartment' : 'Place',
		'name'              => get_the_title( $id ),
		'numberOfRooms'     => 'daire' === ( $tur->slug ?? '' ) ? $m( 'cy_oda' ) : '',
		'floorSize'         => 'daire' === ( $tur->slug ?? '' ) && $alan ? array( '@type' => 'QuantitativeValue', 'value' => (float) $alan, 'unitCode' => 'MTK' ) : null,
		'address'           => array_filter( array( '@type' => 'PostalAddress', 'streetAddress' => $m( 'cy_mahalle' ), 'addressLocality' => $m( 'cy_ilce' ), 'addressRegion' => $m( 'cy_il' ), 'addressCountry' => 'TR' ) ),
	) );
	$s     = array( '@type' => 'RealEstateListing', 'datePosted' => get_the_date( 'c', $id ), 'mainEntity' => $mulk );
	$fiyat = $m( 'cy_fiyat' );
	if ( ctype_digit( $fiyat ) ) {
		$s['offers'] = array_filter( array(
			'@type'            => 'Offer',
			'price'            => $fiyat,
			'priceCurrency'    => 'TRY',
			'businessFunction' => $islem ? 'http://purl.org/goodrelations/v1#' . ( 'kiralik' === $islem->slug ? 'LeaseOut' : 'Sell' ) : '',
			'offeredBy'        => array( '@id' => home_url( '/#firma' ) ),
			'availability'     => in_array( $m( 'cy_durum' ), array( 'satildi', 'kiralandi' ), true ) ? 'https://schema.org/SoldOut' : '',
		) );
	}
	return $s;
}

add_action( 'wp_head', function () {
	if ( ! has_site_icon() ) {
		$t = get_template_directory_uri() . '/assets/';
		printf( "<link rel=\"icon\" href=\"%1\$s\" sizes=\"192x192\" type=\"image/png\">\n<link rel=\"apple-touch-icon\" href=\"%1\$s\">\n", esc_url( $t . 'simge-192.png' ) );
	}
	foreach ( cyt_dogrulama() as $ayar => $ad ) {
		$kod = (string) get_theme_mod( 'cyt_dogrula_' . $ayar, '' );
		if ( '' !== $kod && is_front_page() ) {
			printf( "<meta name=\"%s\" content=\"%s\">\n", esc_attr( $ad[1] ), esc_attr( $kod ) );
		}
	}
	if ( cyt_seo_eklentisi() ) {
		return;
	}
	$a = cyt_aciklama();
	if ( $a ) {
		printf( "<meta name=\"description\" content=\"%s\">\n", esc_attr( $a ) );
	}
	// Tekil sayfalarda WordPress canonical ekler; liste sayfaları için biz ekleriz.
	$adres = is_singular() ? (string) wp_get_canonical_url() : '';
	if ( ! is_singular() ) {
		if ( is_post_type_archive( 'ilan' ) && ! cyt_filtreli() ) {
			$adres = get_post_type_archive_link( 'ilan' );
		} elseif ( is_post_type_archive( 'proje' ) ) {
			$adres = get_post_type_archive_link( 'proje' );
		} elseif ( is_tax() || is_category() || is_tag() ) {
			$adres = get_term_link( get_queried_object() );
		} elseif ( is_home() ) {
			$adres = get_permalink( (int) get_option( 'page_for_posts' ) );
		}
		$adres = is_wp_error( $adres ) ? '' : (string) $adres;
		if ( $adres ) {
			$sayfa = (int) get_query_var( 'paged' );
			$adres = $sayfa > 1 ? get_pagenum_link( $sayfa, false ) : $adres;
			printf( "<link rel=\"canonical\" href=\"%s\">\n", esc_url( $adres ) );
		}
	}
	$foto   = is_singular() ? wp_get_attachment_image_src( (int) get_post_thumbnail_id(), 'full' ) : false;
	$foto   = $foto ? $foto : array( get_template_directory_uri() . '/assets/paylasim.jpg', 1200, 630 );
	$baslik = wp_get_document_title();
	$yazi   = is_singular( 'post' );
	foreach ( array(
		'og:locale'              => 'tr_TR',
		'og:site_name'           => CYT_FIRMA,
		'og:type'                => $yazi ? 'article' : 'website',
		'og:title'               => $baslik,
		'og:description'         => $a,
		'og:url'                 => $adres,
		'og:image'               => $foto[0],
		'og:image:width'         => $foto[1],
		'og:image:height'        => $foto[2],
		'article:published_time' => $yazi ? get_the_date( 'c' ) : '',
		'article:modified_time'  => $yazi ? get_the_modified_date( 'c' ) : '',
	) as $k => $v ) {
		if ( $v ) {
			printf( "<meta property=\"%s\" content=\"%s\">\n", esc_attr( $k ), esc_attr( $v ) );
		}
	}
	echo "<meta name=\"twitter:card\" content=\"summary_large_image\">\n";
	if ( ! $adres || cyt_dizin_disi() ) {
		return;
	}

	// Firma, site ve sayfa birbirine bağlı tek kayıtta.
	$firma = array( '@id' => home_url( '/#firma' ) );
	$sayfa = array_filter( array(
		'@type'         => 'WebPage',
		'@id'           => $adres . '#sayfa',
		'url'           => $adres,
		'name'          => $baslik,
		'description'   => $a,
		'inLanguage'    => 'tr-TR',
		'isPartOf'      => array( '@id' => home_url( '/#site' ) ),
		'dateModified'  => is_singular() ? get_the_modified_date( 'c' ) : '',
		'primaryImageOfPage' => array( '@type' => 'ImageObject', 'url' => $foto[0], 'width' => $foto[1], 'height' => $foto[2] ),
	) );
	$ek    = array();
	if ( is_front_page() ) {
		$sayfa['about'] = $firma;
	} elseif ( is_page( 'iletisim' ) ) {
		$sayfa['@type']      = 'ContactPage';
		$sayfa['mainEntity'] = $firma;
	} elseif ( is_page( 'hakkimizda' ) ) {
		$sayfa['@type']      = 'AboutPage';
		$sayfa['mainEntity'] = $firma;
	} elseif ( is_page( 'sss' ) && '' === trim( get_queried_object()->post_content ) ) {
		$sayfa['@type']      = 'FAQPage';
		$sayfa['mainEntity'] = array();
		foreach ( cyt_sorular() as $s => $c ) {
			$sayfa['mainEntity'][] = array( '@type' => 'Question', 'name' => $s, 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => wp_strip_all_tags( $c ) ) );
		}
	} elseif ( is_singular( 'ilan' ) ) {
		$sayfa = array_merge( $sayfa, cyt_ilan_semasi( get_queried_object_id() ) );
	} elseif ( $yazi ) {
		$tur  = get_the_category();
		$ek[] = array_filter( array(
			'@type'            => 'BlogPosting',
			'headline'         => get_the_title(),
			'description'      => $a,
			'image'            => array( $foto[0] ),
			'datePublished'    => get_the_date( 'c' ),
			'dateModified'     => get_the_modified_date( 'c' ),
			'author'           => $firma + array( '@type' => 'Organization', 'name' => CYT_FIRMA, 'url' => home_url( '/' ) ),
			'publisher'        => $firma,
			'articleSection'   => $tur ? $tur[0]->name : '',
			'inLanguage'       => 'tr-TR',
			'mainEntityOfPage' => array( '@id' => $adres . '#sayfa' ),
		) );
	} elseif ( ! is_singular() ) {
		$sayfa['@type'] = 'CollectionPage';
	}
	$site  = array( '@type' => 'WebSite', '@id' => home_url( '/#site' ), 'url' => home_url( '/' ), 'name' => CYT_FIRMA, 'inLanguage' => 'tr-TR', 'publisher' => $firma );
	$kayit = array( '@context' => 'https://schema.org', '@graph' => array_merge( array( cyt_firma_semasi(), $site, $sayfa ), $ek ) );
	echo '<script type="application/ld+json">' . wp_json_encode( cyt_coz( $kayit ), JSON_HEX_TAG | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . "</script>\n";
}, 5 );

function cyt_coz( $veri ) {
	array_walk_recursive( $veri, function ( &$v ) {
		if ( is_string( $v ) ) {
			$v = html_entity_decode( $v, ENT_QUOTES, 'UTF-8' );
		}
	} );
	return $veri;
}

/** Sayfa yolu verisi; sayfada görünen yolla aynıdır. */
function cyt_yol_semasi( $baslik, $ara ) {
	if ( cyt_seo_eklentisi() ) {
		return;
	}
	$liste = array( array( 'Ana Sayfa', home_url( '/' ) ) );
	foreach ( $ara as $ad => $url ) {
		$liste[] = array( $ad, $url );
	}
	$liste[] = array( $baslik, '' );
	$oge     = array();
	foreach ( $liste as $i => $l ) {
		$oge[] = array_filter( array( '@type' => 'ListItem', 'position' => $i + 1, 'name' => $l[0], 'item' => $l[1] ) );
	}
	echo '<script type="application/ld+json">' . wp_json_encode( cyt_coz( array( '@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $oge ) ), JSON_HEX_TAG | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>';
}

/** Sık sorulan sorular; yanıtlar düz metin veya bağlantı içerir. */
function cyt_sorular() {
	return array(
		'Hangi hizmetleri veriyorsunuz?'                          => 'Konut alım, satım ve kiralama, arsa alım satımı, inşaat ve kat karşılığı inşaat.',
		'Hangi bölgede çalışıyorsunuz?'                           => 'Ofisimiz Konya’nın Meram ilçesinde, Alakova Mahallesi’ndedir. Meram ve Konya’daki mülkler için bize ulaşabilirsiniz.',
		'Ofisiniz nerede, hangi saatlerde açıksınız?'             => CYT_ADRES . '. ' . CYT_SAAT . ' arasında açığız.',
		'Mülkümü satmak veya kiraya vermek için ne yapmalıyım?'   => '<a href="' . esc_url( cyt_sayfa( 'mulk-sat' ) ) . '">Mülkünüzü Satalım</a> sayfasındaki formu doldurun ya da telefonla arayın. Ada, parsel, alan, oda sayısı ve tapu durumu bilgileri elinizdeyse işiniz kolaylaşır.',
		'Kat karşılığı inşaat yapıyor musunuz?'                   => 'Evet. Arsanızın konum, ada, parsel ve imar bilgilerini <a href="' . esc_url( cyt_sayfa( 'kat-karsiligi-insaat' ) ) . '">kat karşılığı inşaat</a> sayfasındaki formla gönderin, görüşelim. Arsanızı satmak isterseniz onu da değerlendiririz.',
		'İlandaki mülkü görmek istiyorum, nasıl randevu alırım?'  => 'İlan sayfasındaki WhatsApp düğmesinden yazın veya telefonla arayın; uygun bir zaman belirleyelim.',
		'Tapu masrafını kim öder?'                                => 'Tapu harcı satış bedeli üzerinden alıcı için yüzde 2, satıcı için yüzde 2’dir. Harç, emlak vergisi değerinden düşük bir bedelle hesaplanamaz. Harcın yanında tapu müdürlüğünün döner sermaye ücreti de ödenir.',
		'Emlakçı hizmet bedeli en fazla ne kadar olabilir?'       => 'Taşınmaz Ticareti Hakkında Yönetmelik’e göre satışta toplam hizmet bedeli, KDV hariç satış bedelinin yüzde 4’ünü geçemez. Kiralamada üst sınır, KDV hariç bir aylık kiradır.',
		'Arsa alırken nelere dikkat edilmeli?'                    => 'Tapunun türüne (arsa, tarla, müstakil veya hisseli), imar durumuna, emsale, yola cephesine, altyapıya ve tapudaki ipotek veya haciz kaydına bakın. Güncel imar durumunu belediyeden öğrenin.',
	);
}
