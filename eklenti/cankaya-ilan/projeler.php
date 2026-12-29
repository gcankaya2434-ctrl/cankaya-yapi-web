<?php
/**
 * Projeler (inşaat) ve ilan/proje fotoğraf seçici.
 */
defined( 'ABSPATH' ) || exit;

function cy_proje_turu_kaydet() {
	register_post_type( 'proje', array(
		'labels'       => array(
			'name'          => 'Projeler',
			'singular_name' => 'Proje',
			'add_new_item'  => 'Yeni proje ekle',
			'edit_item'     => 'Projeyi düzenle',
		),
		'public'       => true,
		'has_archive'  => 'projeler',
		'rewrite'      => array( 'slug' => 'proje' ),
		'show_in_rest' => true,
		'menu_icon'    => 'dashicons-building',
		'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ),
	) );
	register_taxonomy( 'durum', 'proje', array(
		'label'             => 'Proje durumu',
		'hierarchical'      => true,
		'show_in_rest'      => true,
		'show_admin_column' => true,
		'rewrite'           => array( 'slug' => 'proje-durumu' ),
	) );
	register_post_meta( 'proje', 'cy_konum', array(
		'type'              => 'string',
		'single'            => true,
		'show_in_rest'      => true,
		'sanitize_callback' => 'sanitize_text_field',
		'auth_callback'     => 'cy_meta_yetkisi',
	) );
	foreach ( array( 'ilan', 'proje', 'cy_paylasim' ) as $tur ) {
		register_post_meta( $tur, 'cy_galeri', array(
			'type'              => 'string',
			'description'       => 'Fotoğraf kimlikleri, virgülle',
			'single'            => true,
			'show_in_rest'      => true,
			'sanitize_callback' => 'cy_kimlik_listesi',
			'auth_callback'     => 'cy_meta_yetkisi',
		) );
	}
}
add_action( 'init', 'cy_proje_turu_kaydet' );

function cy_meta_yetkisi( $izin, $anahtar, $post_id ) {
	return current_user_can( 'edit_post', $post_id );
}

function cy_kimlik_listesi( $deger ) {
	return implode( ',', array_filter( wp_parse_id_list( $deger ) ) );
}

add_action( 'add_meta_boxes', function ( $tur ) {
	if ( ! in_array( $tur, array( 'ilan', 'proje', 'cy_paylasim' ), true ) ) {
		return;
	}
	add_meta_box( 'cy_foto', 'Fotoğraflar (galeri)', function ( $post ) {
		wp_nonce_field( 'cy_foto_kaydet', 'cy_foto_nonce' );
		$deger = (string) get_post_meta( $post->ID, 'cy_galeri', true );
		echo '<input type="hidden" id="cy_galeri" name="cy_galeri" value="' . esc_attr( $deger ) . '">';
		echo '<ul id="cy-foto-liste" style="display:flex;flex-wrap:wrap;gap:8px">';
		foreach ( array_filter( wp_parse_id_list( $deger ) ) as $id ) {
			echo '<li data-id="' . (int) $id . '" style="text-align:center">' . wp_get_attachment_image( $id, array( 100, 100 ) ) . '</li>';
		}
		echo '</ul><p><button type="button" class="button button-primary" id="cy-foto-sec">Fotoğraf ekle</button></p>';
		echo '<p class="description">Birden çok fotoğraf seçebilirsiniz. Kapak için sağdaki "Öne çıkan görsel"i kullanın.</p>';
	}, $tur, 'normal', 'high' );
	if ( 'proje' === $tur ) {
		add_meta_box( 'cy_proje_bilgi', 'Proje bilgisi', function ( $post ) {
			echo '<p><label for="cy_konum">Konum (ör. Meram / Alakova)</label><br><input class="regular-text" id="cy_konum" name="cy_konum" value="' . esc_attr( get_post_meta( $post->ID, 'cy_konum', true ) ) . '"></p>';
		}, $tur, 'normal', 'high' );
	}
} );

foreach ( array( 'ilan', 'proje', 'cy_paylasim' ) as $cy_tur ) {
	add_action( 'save_post_' . $cy_tur, function ( $id ) {
		if ( ! isset( $_POST['cy_foto_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['cy_foto_nonce'] ), 'cy_foto_kaydet' ) || ! current_user_can( 'edit_post', $id ) ) {
			return;
		}
		if ( isset( $_POST['cy_galeri'] ) ) {
			update_post_meta( $id, 'cy_galeri', cy_kimlik_listesi( sanitize_text_field( wp_unslash( $_POST['cy_galeri'] ) ) ) );
		}
		if ( isset( $_POST['cy_konum'] ) ) {
			update_post_meta( $id, 'cy_konum', sanitize_text_field( wp_unslash( $_POST['cy_konum'] ) ) );
		}
	} );
}

add_action( 'admin_enqueue_scripts', function ( $sayfa ) {
	$ekran = get_current_screen();
	if ( in_array( $sayfa, array( 'post.php', 'post-new.php' ), true ) && $ekran && in_array( $ekran->post_type, array( 'ilan', 'proje', 'cy_paylasim' ), true ) ) {
		wp_enqueue_media();
		wp_enqueue_script( 'cy-yonetim', plugins_url( 'yonetim.js', __FILE__ ), array(), '0.10.0', true );
	}
} );
