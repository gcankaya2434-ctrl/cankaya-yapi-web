<?php
/**
 * Müşteri yorumları ve ekip. Sitede ayrı sayfaları yoktur; tema bölüm olarak gösterir.
 */
defined( 'ABSPATH' ) || exit;

/** Ek alanlar: tür => anahtar => etiket */
function cy_kisi_alanlari() {
	return array(
		'cy_yorum' => array(
			'cy_alt_baslik' => 'Kısa bilgi (ör. Alakova, daire alıcısı)',
			'cy_puan'       => 'Yıldız (1-5)',
		),
		'cy_ekip'  => array(
			'cy_gorev' => 'Görevi',
		),
	);
}

add_action( 'init', function () {
	register_post_type( 'cy_yorum', array(
		'labels'    => array(
			'name'          => 'Müşteri yorumları',
			'singular_name' => 'Yorum',
			'add_new_item'  => 'Yeni yorum ekle (ad: yorumu yapan)',
			'edit_item'     => 'Yorumu düzenle',
		),
		'public'    => false,
		'show_ui'   => true,
		'menu_icon' => 'dashicons-format-quote',
		'supports'  => array( 'title', 'editor', 'thumbnail' ),
	) );
	register_post_type( 'cy_ekip', array(
		'labels'    => array(
			'name'          => 'Ekip',
			'singular_name' => 'Kişi',
			'add_new_item'  => 'Ekibe kişi ekle (ad soyad)',
			'edit_item'     => 'Kişiyi düzenle',
		),
		'public'    => false,
		'show_ui'   => true,
		'menu_icon' => 'dashicons-groups',
		'supports'  => array( 'title', 'thumbnail', 'page-attributes' ),
	) );
} );

add_action( 'add_meta_boxes', function ( $tur ) {
	$alanlar = cy_kisi_alanlari();
	if ( ! isset( $alanlar[ $tur ] ) ) {
		return;
	}
	add_meta_box( 'cy_kisi', 'Bilgiler', function ( $post ) use ( $alanlar, $tur ) {
		wp_nonce_field( 'cy_kisi_kaydet', 'cy_kisi_nonce' );
		foreach ( $alanlar[ $tur ] as $k => $etiket ) {
			printf(
				'<p><label for="%1$s">%2$s</label><br><input class="regular-text" id="%1$s" name="%1$s" value="%3$s"></p>',
				esc_attr( $k ),
				esc_html( $etiket ),
				esc_attr( get_post_meta( $post->ID, $k, true ) )
			);
		}
		echo '<p class="description">Fotoğraf için sağdaki "Öne çıkan görsel"i kullanın. Yalnız izin veren kişilerin adını ve fotoğrafını ekleyin.</p>';
	}, $tur, 'normal', 'high' );
} );

add_action( 'save_post', function ( $id, $post ) {
	$alanlar = cy_kisi_alanlari();
	if ( ! isset( $alanlar[ $post->post_type ], $_POST['cy_kisi_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['cy_kisi_nonce'] ), 'cy_kisi_kaydet' ) || ! current_user_can( 'edit_post', $id ) ) {
		return;
	}
	foreach ( array_keys( $alanlar[ $post->post_type ] ) as $k ) {
		if ( isset( $_POST[ $k ] ) ) {
			update_post_meta( $id, $k, sanitize_text_field( wp_unslash( $_POST[ $k ] ) ) );
		}
	}
}, 10, 2 );
