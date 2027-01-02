<?php
/**
 * Plugin Name: Çankaya İlan
 * Description: Emlak ilanları, inşaat projeleri ve sosyal medya paylaşımları. İsteğe bağlı olarak, zorunlu bilgisi eksik ilanı yayınlatmaz.
 * Version: 0.11.0
 * Requires at least: 6.6
 * Requires PHP: 7.4
 * License: GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

const CY_TELEFON = '905556774030';

require __DIR__ . '/projeler.php';
require __DIR__ . '/yorum-ekip.php';
require __DIR__ . '/paylasim.php';
require __DIR__ . '/hazir.php';
require __DIR__ . '/blog.php';

/** Alanlar: anahtar => [ etiket, yayın için zorunlu mu ] */
function cy_alanlar() {
	return array(
		'cy_fiyat'     => array( 'Fiyat (TL)', true ),
		'cy_il'        => array( 'İl', true ),
		'cy_ilce'      => array( 'İlçe', true ),
		'cy_mahalle'   => array( 'Mahalle', true ),
		'cy_ada'       => array( 'Ada', true ),
		'cy_parsel'    => array( 'Parsel', true ),
		'cy_alan'      => array( 'Alan (m²)', true ),
		'cy_tapu'      => array( 'Tapu durumu', true ),
		'cy_eids'      => array( 'EİDS ilan izni (alındıysa "evet" yazın)', true ),
		'cy_oda'       => array( 'Oda sayısı (ör. 3+1)', false ),
		'cy_banyo'     => array( 'Banyo sayısı', false ),
		'cy_kat'       => array( 'Kat', false ),
		'cy_bina_yasi' => array( 'Bina yaşı', false ),
		'cy_cephe'     => array( 'Cephe', false ),
		'cy_isinma'    => array( 'Isınma', false ),
		'cy_imar'      => array( 'İmar / iskân durumu', false ),
		'cy_emsal'     => array( 'Emsal (arsa)', false ),
		'cy_enerji'    => array( 'Enerji kimlik belgesi', false ),
		'cy_eski_fiyat' => array( 'Eski fiyat (TL, yalnız indirim varsa)', false ),
		'cy_danisman'  => array( 'Danışman adı', false ),
		'cy_video'     => array( 'Video bağlantısı (YouTube)', false ),
	);
}

/** İlanın satış aşaması: tek seçim. Boş değer "yayında" demektir. */
function cy_durumlar() {
	return array(
		'beklemede' => 'Beklemede',
		'opsiyonlu' => 'Opsiyonlu',
		'kapora'    => 'Kaporası alındı',
		'satildi'   => 'Satıldı',
		'kiralandi' => 'Kiralandı',
	);
}

/** Tanıtım rozetleri: birden çok seçilebilir. */
function cy_rozet_listesi() {
	return array(
		'yeni'      => 'Yeni ilan',
		'fiyat'     => 'Fiyatı düştü',
		'acil'      => 'Acil',
		'firsat'    => 'Fırsat',
		'yatirim'   => 'Yatırımlık',
		'kredi'     => 'Krediye uygun',
		'takas'     => 'Takasa uygun',
		'sifir'     => 'Sıfır bina',
		'iskan'     => 'İskanlı',
		'teslim'    => 'Hemen teslim',
		'esyali'    => 'Eşyalı',
		'kiracili'  => 'Kiracılı',
		'kat'       => 'Kat karşılığı',
		'site'      => 'Site içinde',
	);
}

/** "yeni,kredi" biçiminde saklanır; listede olmayan değer atılır. */
function cy_rozet_temizle( $deger ) {
	$deger = is_array( $deger ) ? $deger : explode( ',', (string) $deger );
	return implode( ',', array_intersect( array_keys( cy_rozet_listesi() ), array_map( 'sanitize_key', $deger ) ) );
}

function cy_durum_temizle( $deger ) {
	$deger = sanitize_key( $deger );
	return isset( cy_durumlar()[ $deger ] ) ? $deger : '';
}

function cy_engel_acik() {
	return '1' === get_option( 'cy_engel', '1' );
}

/** "3.450.000 TL" yazılsa da arama ve gösterim için yalnız rakam saklanır. */
function cy_fiyat_temizle( $deger ) {
	$sade = preg_replace( '/\s|TL|₺|\./iu', '', sanitize_text_field( $deger ) );
	$sade = preg_replace( '/,\d{1,2}$/', '', $sade );
	return ctype_digit( $sade ) ? $sade : sanitize_text_field( $deger );
}

/** Eksik zorunlu bilgilerin etiketleri. */
function cy_eksikler( $id ) {
	$eksik = array();
	foreach ( array( 'cy_yetki_no' => 'Yetki belgesi no (Ayarlar)', 'cy_unvan' => 'Ticaret unvanı (Ayarlar)' ) as $k => $etiket ) {
		if ( '' === trim( (string) get_option( $k ) ) ) {
			$eksik[] = $etiket;
		}
	}
	foreach ( cy_alanlar() as $k => $a ) {
		$deger = trim( (string) get_post_meta( $id, $k, true ) );
		if ( $a[1] && ( '' === $deger || ( 'cy_eids' === $k && 'evet' !== strtolower( $deger ) ) ) ) {
			$eksik[] = 'cy_eids' === $k ? 'EİDS ilan izni' : $a[0];
		}
	}
	foreach ( array( 'islem' => 'İşlem (satılık/kiralık)', 'emlak_turu' => 'Emlak türü' ) as $tax => $etiket ) {
		if ( ! has_term( '', $tax, $id ) ) {
			$eksik[] = $etiket;
		}
	}
	return $eksik;
}

function cy_turleri_kaydet() {
	register_post_type( 'ilan', array(
		'labels'       => array(
			'name'          => 'İlanlar',
			'singular_name' => 'İlan',
			'add_new_item'  => 'Yeni ilan ekle',
			'edit_item'     => 'İlanı düzenle',
		),
		'public'       => true,
		'has_archive'  => 'ilanlar',
		'rewrite'      => array( 'slug' => 'ilan' ),
		'show_in_rest' => true,
		'menu_icon'    => 'dashicons-admin-home',
		'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ),
	) );
	foreach ( array( 'islem' => 'İşlem', 'emlak_turu' => 'Emlak türü' ) as $tax => $ad ) {
		register_taxonomy( $tax, 'ilan', array(
			'label'             => $ad,
			'hierarchical'      => true,
			'show_in_rest'      => true,
			'show_admin_column' => true,
		) );
	}
	foreach ( cy_alanlar() as $k => $a ) {
		register_post_meta( 'ilan', $k, array(
			'type'              => 'string',
			'description'       => $a[0],
			'single'            => true,
			'show_in_rest'      => true,
			'sanitize_callback' => in_array( $k, array( 'cy_fiyat', 'cy_eski_fiyat' ), true ) ? 'cy_fiyat_temizle' : 'sanitize_text_field',
			'auth_callback'     => function ( $izin, $key, $post_id ) {
				return current_user_can( 'edit_post', $post_id );
			},
		) );
	}
	foreach ( array( 'cy_durum' => 'İlan durumu', 'cy_rozetler' => 'İlan rozetleri (virgülle)' ) as $k => $ad ) {
		register_post_meta( 'ilan', $k, array(
			'type'              => 'string',
			'description'       => $ad,
			'single'            => true,
			'show_in_rest'      => true,
			'sanitize_callback' => 'cy_durum' === $k ? 'cy_durum_temizle' : 'cy_rozet_temizle',
			'auth_callback'     => function ( $izin, $key, $post_id ) {
				return current_user_can( 'edit_post', $post_id );
			},
		) );
	}
	register_post_meta( 'ilan', 'cy_one_cikan', array(
		'type'              => 'string',
		'description'       => 'Öne çıkan ilan ("1")',
		'single'            => true,
		'show_in_rest'      => true,
		'sanitize_callback' => 'sanitize_text_field',
		'auth_callback'     => 'cy_meta_yetkisi',
	) );
}
add_action( 'init', 'cy_turleri_kaydet' );

register_deactivation_hook( __FILE__, function () {
	wp_clear_scheduled_hook( 'cy_ig_saatlik' );
	flush_rewrite_rules();
} );

register_activation_hook( __FILE__, function () {
	cy_turleri_kaydet();
	cy_proje_turu_kaydet();
	foreach ( array( 'Devam eden', 'Tamamlanan' ) as $t ) {
		if ( ! term_exists( $t, 'durum' ) ) {
			wp_insert_term( $t, 'durum' );
		}
	}
	foreach ( array( 'islem' => array( 'Satılık', 'Kiralık' ), 'emlak_turu' => array( 'Daire', 'Dükkan', 'Arsa' ) ) as $tax => $terimler ) {
		foreach ( $terimler as $t ) {
			if ( ! term_exists( $t, $tax ) ) {
				wp_insert_term( $t, $tax );
			}
		}
	}
	flush_rewrite_rules();
} );

// Klasik düzenleyici: alanlar ve yayın aynı istekte kaydedilir, kontrol doğru çalışır.
add_filter( 'use_block_editor_for_post_type', function ( $kullan, $tur ) {
	return in_array( $tur, array( 'ilan', 'proje' ), true ) ? false : $kullan;
}, 10, 2 );

add_action( 'add_meta_boxes_ilan', function () {
	remove_meta_box( 'postcustom', 'ilan', 'normal' );
	add_meta_box( 'cy_bilgi', 'İlan bilgileri', function ( $post ) {
		wp_nonce_field( 'cy_kaydet', 'cy_nonce' );
		$eksik = cy_eksikler( $post->ID );
		if ( $eksik ) {
			echo '<p style="color:#b32d2e"><strong>' . ( cy_engel_acik() ? 'Yayın için eksik: ' : 'Uyarı, eksik bilgi: ' ) . '</strong>' . esc_html( implode( ', ', $eksik ) ) . '</p>';
		}
		printf(
			'<p><input type="hidden" name="cy_one_cikan" value="0"><label><input type="checkbox" name="cy_one_cikan" value="1" %s> <strong>Öne çıkan ilan</strong> (ana sayfada ayrıca gösterilir)</label></p>',
			checked( get_post_meta( $post->ID, 'cy_one_cikan', true ), '1', false )
		);
		$durum = get_post_meta( $post->ID, 'cy_durum', true );
		echo '<p><label for="cy_durum"><strong>İlan durumu</strong></label> <select id="cy_durum" name="cy_durum"><option value="">Yayında</option>';
		foreach ( cy_durumlar() as $k => $ad ) {
			printf( '<option value="%s" %s>%s</option>', esc_attr( $k ), selected( $durum, $k, false ), esc_html( $ad ) );
		}
		echo '</select></p><fieldset><legend><strong>Rozetler</strong> (yalnız doğru olanı işaretleyin)</legend><input type="hidden" name="cy_rozetler[]" value="">';
		$secili = explode( ',', (string) get_post_meta( $post->ID, 'cy_rozetler', true ) );
		foreach ( cy_rozet_listesi() as $k => $ad ) {
			printf( '<label style="display:inline-block;margin:6px 16px 0 0"><input type="checkbox" name="cy_rozetler[]" value="%s" %s> %s</label>', esc_attr( $k ), checked( in_array( $k, $secili, true ), true, false ), esc_html( $ad ) );
		}
		echo '</fieldset>';
		echo '<table class="form-table">';
		foreach ( cy_alanlar() as $k => $a ) {
			printf(
				'<tr><th><label for="%1$s">%2$s%3$s</label></th><td><input class="regular-text" id="%1$s" name="%1$s" value="%4$s"></td></tr>',
				esc_attr( $k ),
				esc_html( $a[0] ),
				$a[1] ? ' *' : '',
				esc_attr( get_post_meta( $post->ID, $k, true ) )
			);
		}
		echo '</table>';
	}, 'ilan', 'normal', 'high' );
} );

add_action( 'save_post_ilan', function ( $id ) {
	if ( ! isset( $_POST['cy_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['cy_nonce'] ), 'cy_kaydet' ) || ! current_user_can( 'edit_post', $id ) ) {
		return;
	}
	foreach ( array_merge( array_keys( cy_alanlar() ), array( 'cy_one_cikan' ) ) as $k ) {
		if ( isset( $_POST[ $k ] ) ) {
			update_post_meta( $id, $k, sanitize_text_field( wp_unslash( $_POST[ $k ] ) ) );
		}
	}
	// Temizlik register_post_meta'daki sanitize_callback ile yapılır.
	foreach ( array( 'cy_durum', 'cy_rozetler' ) as $k ) {
		if ( isset( $_POST[ $k ] ) ) {
			update_post_meta( $id, $k, map_deep( wp_unslash( $_POST[ $k ] ), 'sanitize_text_field' ) );
		}
	}
} );

// Panel listesinde durum görünsün.
add_filter( 'manage_ilan_posts_columns', function ( $s ) {
	return $s + array( 'cy_durum' => 'Durum' );
} );
add_action( 'manage_ilan_posts_custom_column', function ( $sutun, $id ) {
	if ( 'cy_durum' === $sutun ) {
		echo esc_html( cy_durumlar()[ get_post_meta( $id, 'cy_durum', true ) ] ?? 'Yayında' );
	}
}, 10, 2 );

// Yayın kilidi: alanlar ve terimler kaydedildikten sonra çalışır (panel, REST, zamanlanmış yayın).
add_action( 'wp_after_insert_post', function ( $id, $post ) {
	if ( 'ilan' !== $post->post_type || ! in_array( $post->post_status, array( 'publish', 'future' ), true ) ) {
		return;
	}
	if ( cy_engel_acik() && cy_eksikler( $id ) ) {
		wp_update_post( array( 'ID' => $id, 'post_status' => 'draft' ) );
	}
}, 10, 2 );

// Claude ve diğer araçlar REST yanıtında neyin eksik olduğunu görsün (yalnız düzenleyebilenler).
add_action( 'rest_api_init', function () {
	register_rest_field( 'ilan', 'eksik_bilgiler', array(
		'get_callback' => function ( $o ) {
			return current_user_can( 'edit_post', $o['id'] ) ? cy_eksikler( $o['id'] ) : array();
		},
		'schema'       => array( 'type' => 'array', 'context' => array( 'view', 'edit' ) ),
	) );
} );

add_action( 'admin_menu', function () {
	add_submenu_page( 'edit.php?post_type=ilan', 'İlan ayarları', 'Ayarlar', 'manage_options', 'cy-ayar', function () {
		echo '<div class="wrap"><h1>İlan ayarları</h1><form method="post" action="options.php">';
		settings_fields( 'cy' );
		echo '<table class="form-table">';
		foreach ( array( 'cy_yetki_no' => 'Yetki belgesi no', 'cy_unvan' => 'Ticaret unvanı' ) as $k => $ad ) {
			printf( '<tr><th>%s</th><td><input class="regular-text" name="%s" value="%s"></td></tr>', esc_html( $ad ), esc_attr( $k ), esc_attr( get_option( $k ) ) );
		}
		printf(
			'<tr><th>Eksik bilgide yayını engelle</th><td><input type="hidden" name="cy_engel" value="0"><label><input type="checkbox" name="cy_engel" value="1" %s> Açık (kapalıysa yalnız uyarır)</label></td></tr>',
			checked( cy_engel_acik(), true, false )
		);
		echo '</table>';
		submit_button();
		echo '</form><p>İlan listesini bir sayfada göstermek için <code>[cankaya_ilanlar]</code> yazın.</p></div>';
	} );
} );

add_action( 'admin_init', function () {
	foreach ( array( 'cy_yetki_no', 'cy_unvan', 'cy_engel' ) as $k ) {
		register_setting( 'cy', $k, array( 'sanitize_callback' => 'sanitize_text_field' ) );
	}
} );

add_filter( 'the_content', function ( $icerik ) {
	if ( current_theme_supports( 'cankaya-ilan-sablon' ) || ! is_singular( 'ilan' ) || ! in_the_loop() || ! is_main_query() || post_password_required() ) {
		return $icerik;
	}
	$id     = get_the_ID();
	$satir  = '';
	$goster = cy_alanlar();
	unset( $goster['cy_eids'], $goster['cy_video'], $goster['cy_eski_fiyat'] );
	foreach ( $goster as $k => $a ) {
		$d = (string) get_post_meta( $id, $k, true );
		if ( '' === $d ) {
			continue;
		}
		if ( 'cy_fiyat' === $k && ctype_digit( $d ) ) {
			$d = number_format( (float) $d, 0, ',', '.' ) . ' TL';
		}
		$satir .= '<tr><th>' . esc_html( $a[0] ) . '</th><td>' . esc_html( $d ) . '</td></tr>';
	}
	$kunye = array_filter( array( get_option( 'cy_unvan' ), get_option( 'cy_yetki_no' ) ? 'Yetki belgesi no: ' . get_option( 'cy_yetki_no' ) : '' ) );
	$wa    = 'https://wa.me/' . CY_TELEFON . '?text=' . rawurlencode( 'Merhaba, şu ilan hakkında bilgi almak istiyorum: ' . get_permalink( $id ) );
	return $icerik . '<table class="cy-bilgi"><tbody>' . $satir . '</tbody></table>'
		. ( $kunye ? '<p>' . esc_html( implode( ' | ', $kunye ) ) . '</p>' : '' )
		. '<p><a class="wp-element-button" href="' . esc_url( $wa ) . '" rel="noopener">WhatsApp\'tan yaz</a></p>';
} );

add_shortcode( 'cankaya_ilanlar', function () {
	$ilanlar = get_posts( array( 'post_type' => 'ilan', 'numberposts' => 24 ) );
	if ( ! $ilanlar ) {
		return '<p>Şu an yayında ilan yok.</p>';
	}
	$html = '<div style="display:grid;gap:24px;grid-template-columns:repeat(auto-fill,minmax(260px,1fr))">';
	foreach ( $ilanlar as $i ) {
		$fiyat = (string) get_post_meta( $i->ID, 'cy_fiyat', true );
		$html .= '<a href="' . esc_url( get_permalink( $i ) ) . '">' . get_the_post_thumbnail( $i, 'medium_large', array( 'style' => 'width:100%;height:auto' ) )
			. '<h3>' . esc_html( get_the_title( $i ) ) . '</h3>'
			. ( ctype_digit( $fiyat ) ? '<p>' . esc_html( number_format( (float) $fiyat, 0, ',', '.' ) ) . ' TL</p>' : '' ) . '</a>';
	}
	return $html . '</div>';
} );
