<?php
/**
 * 30 günlük blog serisi: paket bir kez eklenir; ilk yazı hemen, kalanlar her gün 09.00'da yayınlanır.
 * Satır biçimi: "## " ara başlık, "- " madde, diğerleri paragraf.
 */
defined( 'ABSPATH' ) || exit;

function cy_blog_blok( $metin ) {
	$metin = preg_replace( '/\[([^\]]+)\]\(([^)]+)\)/u', '<a href="$2">$1</a>', $metin );
	$cikti = '';
	$liste = array();
	foreach ( explode( "\n", trim( $metin ) . "\n\n" ) as $s ) {
		if ( 0 === strpos( $s, '- ' ) ) {
			$liste[] = substr( $s, 2 );
			continue;
		}
		if ( $liste ) {
			$cikti .= cy_blok_liste( $liste );
			$liste  = array();
		}
		if ( 0 === strpos( $s, '## ' ) ) {
			$cikti .= cy_blok_h( substr( $s, 3 ) );
		} elseif ( '' !== $s ) {
			$cikti .= cy_blok_p( $s );
		}
	}
	return $cikti;
}

// Anahtar kelimeyi ilgili sayfaya bağlar: yazı başına en çok 2 bağlantı, aynı sayfaya bir kez, başlıklara dokunmaz.
function cy_blog_baglanti( $govde ) {
	$hedef = array(
		'kat karşılığı inşaat'  => '/kat-karsiligi-insaat/',
		'kat karşılığı arsa'    => '/kat-karsiligi-insaat/',
		'Konya inşaat firmaları' => '/projeler/',
		'Meram inşaat'          => '/projeler/',
		'Alakova kiralık daire' => '/islem/kiralik/',
		'Alakova kiralık dükkan' => '/islem/kiralik/',
		'Meram kiralık daire'   => '/islem/kiralik/',
		'Meram kiralık dükkan'  => '/islem/kiralik/',
		'Alakova satılık daire' => '/islem/satilik/',
		'Alakova satılık arsa'  => '/islem/satilik/',
		'Meram satılık daire'   => '/islem/satilik/',
		'Meram satılık arsa'    => '/islem/satilik/',
		'Konya Meram’da emlakçı' => '/iletisim/',
		'Konya Meram’da bir emlakçıyla' => '/iletisim/',
		'Konya Meram’da emlakçı ile' => '/iletisim/',
	);
	$satir = explode( "\n", $govde );
	$sayi  = 0;
	foreach ( $hedef as $kelime => $adres ) {
		foreach ( $satir as $i => $s ) {
			if ( $sayi >= 2 || false !== strpos( implode( "\n", $satir ), '](' . $adres . ')' ) ) {
				break;
			}
			// Başlık ya da zaten bağlantısı olan satır atlanır.
			if ( 0 === strpos( $s, '## ' ) || false !== strpos( $s, '](' ) ) {
				continue;
			}
			$yeni = preg_replace( '/(?<!\pL)' . preg_quote( $kelime, '/' ) . '(?!\pL)/iu', '[$0](' . $adres . ')', $s, 1, $n );
			if ( $n ) {
				$satir[ $i ] = $yeni;
				++$sayi;
			}
		}
	}
	return implode( "\n", $satir );
}

function cy_blog_yazilari() {
	$son   = "\n## Bize Ulaşın\nSorularınız için 0555 677 40 30’u arayabilirsiniz. Ofisimiz Alakova Mah. Çamlıca Cd. No:34/c adresinde, her gün 09.00-19.00 açık.";
	$yazi  = array();
	$parca = preg_split( '/^=== /m', require __DIR__ . '/blog-yazilar.php', -1, PREG_SPLIT_NO_EMPTY );
	foreach ( $parca as $p ) {
		list( $bas, $govde ) = explode( "\n", $p, 2 );
		$a      = array_map( 'trim', explode( '|', $bas ) );
		$yazi[] = array(
			'adres'    => $a[0],
			'baslik'   => $a[1],
			'ozet'     => $a[2],
			'etiket'   => array_map( 'trim', explode( ';', $a[3] ) ),
			'govde'    => cy_blog_baglanti( trim( $govde ) ) . $son,
		);
	}
	return $yazi;
}

function cy_blog_ekle() {
	if ( get_option( 'cy_blog30' ) || ! current_user_can( 'publish_posts' ) ) {
		return;
	}
	update_option( 'cy_blog30', 1, false );
	$bugun = current_datetime();
	$sira  = 0;
	foreach ( cy_blog_yazilari() as $i => $r ) {
		// Daha önce eklenmiş yazıya dokunulmaz.
		if ( get_page_by_path( $r['adres'], OBJECT, 'post' ) ) {
			continue;
		}
		$gun = $sira ? $bugun->modify( "+$sira day" )->setTime( 9, 0 ) : $bugun;
		cy_hazir_kayit(
			array(
				'post_type'     => 'post',
				'post_status'   => $sira ? 'future' : 'publish',
				'post_date'     => $gun->format( 'Y-m-d H:i:s' ),
				'post_title'    => $r['baslik'],
				'post_name'     => $r['adres'],
				'post_excerpt'  => $r['ozet'],
				'post_content'  => cy_blog_blok( $r['govde'] ),
				'post_category' => cy_kategori( 'Emlak haberleri', 'emlak-haberleri' ),
				'tags_input'    => $r['etiket'],
			),
			array(),
			array( 'blog-' . ( $i + 1 ) => $r['baslik'] )
		);
		++$sira;
	}
}
add_action( 'admin_init', 'cy_blog_ekle', 23 );

// Metni sadeleştirilen yazılar bir kez güncellenir; panelden elle değiştirilmiş yazıya dokunulmaz.
function cy_blog_iz( $icerik ) {
	return md5( preg_replace( '/\s+/u', '', html_entity_decode( wp_strip_all_tags( $icerik ), ENT_QUOTES, 'UTF-8' ) ) );
}

function cy_blog_sadelestir() {
	if ( get_option( 'cy_blog_sade' ) || ! current_user_can( 'publish_posts' ) ) {
		return;
	}
	update_option( 'cy_blog_sade', 1, false );
	$eski = require __DIR__ . '/blog-eski-iz.php';
	foreach ( cy_blog_yazilari() as $r ) {
		$yazi = get_page_by_path( $r['adres'], OBJECT, 'post' );
		if ( $yazi && isset( $eski[ $r['adres'] ] ) && cy_blog_iz( $yazi->post_content ) === $eski[ $r['adres'] ] ) {
			wp_update_post(
				wp_slash(
					array(
						'ID'           => $yazi->ID,
						'post_content' => cy_blog_blok( $r['govde'] ),
					)
				)
			);
		}
	}
}
add_action( 'admin_init', 'cy_blog_sadelestir', 24 );

// Etiket sayfaları birkaç yazılık listedir; aramaya kapatılır ve site haritasına girmez.
add_filter( 'wp_robots', function ( $r ) {
	if ( is_tag() ) {
		$r['noindex'] = true;
		$r['follow']  = true;
	}
	return $r;
} );
add_filter( 'wp_sitemaps_taxonomies', function ( $t ) {
	unset( $t['post_tag'] );
	return $t;
} );
