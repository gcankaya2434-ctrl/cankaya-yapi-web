<?php
/**
 * Sosyal medya paylaşımları: panelden elle eklenir ya da Instagram'dan kendiliğinden gelir.
 *
 * Instagram bağlantısını "WPZOOM Social Feed Widget" eklentisi kurar ve yeniler; burada yalnız onun
 * sakladığı anahtarla firmanın kendi gönderileri okunur. Görsel ve video siteye kopyalanır,
 * ziyaretçinin tarayıcısı Instagram'a bağlanmaz.
 */
defined( 'ABSPATH' ) || exit;

function cy_paylasim_turu_kaydet() {
	register_post_type( 'cy_paylasim', array(
		'labels'    => array(
			'name'          => 'Paylaşımlar',
			'singular_name' => 'Paylaşım',
			'add_new_item'  => 'Yeni paylaşım ekle',
			'edit_item'     => 'Paylaşımı düzenle',
		),
		'public'    => false,
		'show_ui'   => true,
		'menu_icon' => 'dashicons-instagram',
		'supports'  => array( 'title', 'thumbnail' ),
	) );
}
add_action( 'init', 'cy_paylasim_turu_kaydet' );

function cy_paylasim_acik() {
	return '1' === get_option( 'cy_paylasim_goster', '1' );
}

/* ---------- Instagram'dan getirme ---------- */

/** Bağlı hesabın anahtarı ve (Facebook üzerinden bağlandıysa) hesap kimliği; bağlantı yoksa boş dizi. */
function cy_ig_hesap() {
	$hesap = get_posts( array( 'post_type' => 'wpz-insta_user', 'post_status' => 'any', 'numberposts' => 1, 'orderby' => 'ID', 'order' => 'DESC', 'meta_key' => '_wpz-insta_token' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	$anahtar = $hesap ? (string) get_post_meta( $hesap[0]->ID, '_wpz-insta_token', true ) : '';
	return '' === $anahtar ? array() : array(
		'anahtar' => $anahtar,
		'sayfa'   => preg_replace( '/\D/', '', (string) get_post_meta( $hesap[0]->ID, '_wpz-insta_page_id', true ) ),
	);
}

/** Gönderi adresindeki kısa kod: aynı paylaşım iki kez eklenmesin. */
function cy_ig_kod( $adres ) {
	return preg_match( '~/(?:p|reel|tv)/([\w-]+)~', (string) $adres, $m ) ? $m[1] : '';
}

/** Açıklamadan başlık ve kısa metin. Etiketler (#...) atılır, kişinin cümlesi değiştirilmez. */
function cy_ig_metin( $aciklama ) {
	$satirlar = array();
	foreach ( preg_split( '/\R/u', (string) $aciklama ) as $s ) {
		$s = trim( preg_replace( '/\s+/u', ' ', preg_replace( '/#[\p{L}\p{N}_]+/u', '', $s ) ) );
		if ( '' !== $s ) {
			$satirlar[] = $s;
		}
	}
	$baslik = (string) array_shift( $satirlar );
	return array( $baslik ? wp_html_excerpt( $baslik, 80, '…' ) : 'Instagram paylaşımı', wp_html_excerpt( implode( ' ', $satirlar ), 170, '…' ) );
}

/** Instagram sunucusundaki dosyayı ortam kitaplığına kopyalar. */
function cy_ig_dosya( $adres, $ad, $uzanti, $ebeveyn, $alt ) {
	if ( ! preg_match( '~^https://[\w.-]+\.(?:cdninstagram\.com|fbcdn\.net)/~', (string) $adres ) ) {
		return 0;
	}
	$gecici = download_url( $adres, 60 );
	if ( is_wp_error( $gecici ) ) {
		return 0;
	}
	if ( 'mp4' !== $uzanti ) {
		$tur    = wp_get_image_mime( $gecici );
		$uzanti = array( 'image/jpeg' => 'jpg', 'image/webp' => 'webp', 'image/png' => 'png' )[ $tur ] ?? 'jpg';
	}
	$id = media_handle_sideload( array( 'name' => $ad . '.' . $uzanti, 'tmp_name' => $gecici ), $ebeveyn, $alt );
	if ( is_wp_error( $id ) ) {
		wp_delete_file( $gecici );
		return 0;
	}
	update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	return $id;
}

/** Yeni gönderileri siteye ekler. Sonuç cümlesi döner ve ayar sayfasında gösterilir. */
function cy_ig_getir() {
	$hesap = cy_ig_hesap();
	if ( ! $hesap ) {
		return 'Instagram hesabı henüz bağlı değil.';
	}
	if ( get_transient( 'cy_ig_kilit' ) ) {
		return 'Şu anda getiriliyor, biraz sonra yeniden bakın.';
	}
	set_transient( 'cy_ig_kilit', 1, 10 * MINUTE_IN_SECONDS );
	$sonuc = cy_ig_getir_ic( $hesap );
	delete_transient( 'cy_ig_kilit' );
	update_option( 'cy_ig_durum', wp_date( 'd.m.Y H:i' ) . ': ' . $sonuc, false );
	return $sonuc;
}

function cy_ig_getir_ic( $hesap ) {
	$uc    = $hesap['sayfa'] ? 'https://graph.facebook.com/v21.0/' . $hesap['sayfa'] . '/media' : 'https://graph.instagram.com/me/media';
	$yanit = wp_safe_remote_get( add_query_arg( array(
		'fields'       => rawurlencode( 'id,caption,media_type,media_url,thumbnail_url,permalink,timestamp,children{media_type,media_url,thumbnail_url}' ),
		'limit'        => 12,
		'access_token' => rawurlencode( $hesap['anahtar'] ),
	), $uc ), array( 'timeout' => 20 ) );
	$veri  = is_wp_error( $yanit ) ? null : json_decode( wp_remote_retrieve_body( $yanit ), true );
	if ( ! isset( $veri['data'] ) || ! is_array( $veri['data'] ) ) {
		return 'Instagram yanıt vermedi (kod ' . ( is_wp_error( $yanit ) ? 'yok' : (int) wp_remote_retrieve_response_code( $yanit ) ) . '). Sitedeki paylaşımlar duruyor; sürerse hesabı yeniden bağlayın.';
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$var = array();
	foreach ( get_posts( array( 'post_type' => 'cy_paylasim', 'post_status' => array( 'publish', 'draft', 'pending', 'private', 'future', 'trash' ), 'numberposts' => -1, 'fields' => 'ids' ) ) as $id ) {
		$var[ cy_ig_kod( get_post_meta( $id, 'cy_instagram', true ) ) ] = $id;
	}
	$yeni = 0;
	foreach ( $veri['data'] as $g ) {
		$kod = cy_ig_kod( $g['permalink'] ?? '' );
		if ( '' === $kod || isset( $var[ $kod ] ) || $yeni >= 4 ) { // Sunucu yorulmasın: her seferinde en çok 4 yeni gönderi.
			continue;
		}
		$video   = 'VIDEO' === ( $g['media_type'] ?? '' );
		$kareler = array();
		foreach ( $g['children']['data'] ?? array( $g ) as $k ) {
			$kareler[] = 'VIDEO' === ( $k['media_type'] ?? '' ) ? ( $k['thumbnail_url'] ?? '' ) : ( $k['media_url'] ?? '' );
		}
		list( $baslik, $metin ) = cy_ig_metin( $g['caption'] ?? '' );
		$zaman = strtotime( (string) ( $g['timestamp'] ?? '' ) );
		$zaman = $zaman ? $zaman : time();
		$id    = wp_insert_post( wp_slash( array(
			'post_type'     => 'cy_paylasim',
			'post_status'   => 'draft', // Görseli inene kadar sitede görünmez.
			'post_title'    => $baslik,
			'post_date'     => wp_date( 'Y-m-d H:i:s', $zaman ),
			'post_date_gmt' => gmdate( 'Y-m-d H:i:s', $zaman ),
		) ) );
		if ( ! $id ) {
			continue;
		}
		$foto = array();
		foreach ( array_filter( $kareler ) as $i => $adres ) {
			$foto[] = cy_ig_dosya( $adres, 'instagram-' . $kod . '-' . ( $i + 1 ), 'jpg', $id, $baslik );
		}
		$foto = array_values( array_filter( $foto ) );
		if ( ! $foto ) {
			wp_delete_post( $id, true );
			continue;
		}
		$film = $video ? cy_ig_dosya( $g['media_url'] ?? '', 'instagram-' . $kod, 'mp4', $id, $baslik ) : 0;
		set_post_thumbnail( $id, $foto[0] );
		update_post_meta( $id, 'cy_galeri', implode( ',', $foto ) );
		update_post_meta( $id, 'cy_etiket', $video ? 'Reels' : 'Gönderi' );
		update_post_meta( $id, 'cy_metin', wp_slash( $metin ) );
		update_post_meta( $id, 'cy_instagram', esc_url_raw( $g['permalink'] ) );
		if ( $film ) {
			update_post_meta( $id, 'cy_video_dosya', wp_get_attachment_url( $film ) );
		}
		wp_update_post( array( 'ID' => $id, 'post_status' => 'publish' ) );
		++$yeni;
	}
	return $yeni ? $yeni . ' yeni paylaşım eklendi.' : 'Yeni paylaşım yok.';
}
add_action( 'cy_ig_saatlik', 'cy_ig_getir' );

add_action( 'init', function () {
	$acik  = cy_paylasim_acik() && '1' === get_option( 'cy_ig_oto', '1' );
	$kurul = wp_next_scheduled( 'cy_ig_saatlik' );
	if ( $acik && ! $kurul ) {
		wp_schedule_event( time() + MINUTE_IN_SECONDS, 'hourly', 'cy_ig_saatlik' );
	} elseif ( ! $acik && $kurul ) {
		wp_clear_scheduled_hook( 'cy_ig_saatlik' );
	}
} );

/* ---------- Ayar sayfası ---------- */

add_action( 'admin_init', function () {
	foreach ( array( 'cy_paylasim_goster', 'cy_ig_oto' ) as $k ) {
		register_setting( 'cy_paylasim', $k, array( 'sanitize_callback' => function ( $d ) {
			return '1' === $d ? '1' : '0';
		} ) );
	}
} );

add_action( 'admin_menu', function () {
	add_submenu_page( 'edit.php?post_type=cy_paylasim', 'Paylaşım ayarları', 'Ayarlar (aç / kapat)', 'manage_options', 'cy-paylasim-ayar', function () {
		echo '<div class="wrap"><h1>Paylaşım ayarları</h1><form method="post" action="options.php">';
		settings_fields( 'cy_paylasim' );
		echo '<table class="form-table">';
		foreach ( array(
			'cy_paylasim_goster' => array( 'Sitede göster', 'Paylaşımlar bölümü ana sayfada ve İlanlar sayfasında görünsün' ),
			'cy_ig_oto'          => array( 'Instagram’dan getir', 'Yeni paylaşımlar saatte bir kendiliğinden eklensin' ),
		) as $k => $y ) {
			printf(
				'<tr><th>%1$s</th><td><input type="hidden" name="%2$s" value="0"><label><input type="checkbox" name="%2$s" value="1" %3$s> %4$s</label></td></tr>',
				esc_html( $y[0] ),
				esc_attr( $k ),
				checked( get_option( $k, '1' ), '1', false ),
				esc_html( $y[1] )
			);
		}
		echo '</table>';
		submit_button();
		echo '</form><h2>Instagram bağlantısı</h2>';
		if ( cy_ig_hesap() ) {
			echo '<p>Hesap bağlı. ' . esc_html( (string) get_option( 'cy_ig_durum' ) ) . '</p>';
			echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="cy_ig_simdi">';
			wp_nonce_field( 'cy_ig_simdi' );
			echo '<button class="button button-primary">Şimdi getir</button></form>';
		} else {
			echo '<ol><li>Instagram hesabınız işletme veya içerik üretici hesabı olmalı (ücretsiz).</li>';
			echo '<li><a href="' . esc_url( admin_url( 'plugin-install.php?s=WPZOOM+Social+Feed+Widget&tab=search&type=term' ) ) . '">WPZOOM Social Feed Widget</a> eklentisini kurup etkinleştirin.</li>';
			echo '<li>O eklentide "Connect with Instagram" düğmesine basın, Instagram’a giriş yapıp izin verin.</li>';
			echo '<li>Bu sayfaya dönün, "Şimdi getir" düğmesine basın.</li></ol>';
		}
		echo '<p class="description">Tek bir paylaşımı gizlemek için onu Taslak yapın.</p></div>';
	} );
} );

add_action( 'admin_post_cy_ig_simdi', function () {
	check_admin_referer( 'cy_ig_simdi' );
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'Yetkiniz yok.' );
	}
	cy_ig_getir();
	wp_safe_redirect( admin_url( 'edit.php?post_type=cy_paylasim&page=cy-paylasim-ayar' ) );
	exit;
} );
