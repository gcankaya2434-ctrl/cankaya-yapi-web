<?php
/**
 * Görünüm > Özelleştir > Ana sayfa. Boş bırakılan rakam ve oran sitede görünmez.
 */
defined( 'ABSPATH' ) || exit;

add_action( 'customize_register', function ( $wp_customize ) {
	$wp_customize->add_section( 'cyt_ana', array(
		'title'       => 'Ana sayfa bölümleri',
		'description' => 'Rakamlara yalnız gerçek bilgileri yazın; boş olan görünmez. Büyük fotoğraf "Başlık görseli" bölümünden seçilir.',
	) );
	$yazi = function ( $k, $ad, $tur = 'text', $varsayilan = '' ) use ( $wp_customize ) {
		$wp_customize->add_setting( $k, array( 'default' => $varsayilan, 'sanitize_callback' => 'textarea' === $tur ? 'sanitize_textarea_field' : 'sanitize_text_field' ) );
		$wp_customize->add_control( $k, array( 'label' => $ad, 'section' => 'cyt_ana', 'type' => $tur ) );
	};
	for ( $i = 1; $i <= 3; $i++ ) {
		$yazi( "cyt_rakam{$i}_sayi", "Üst alan rakam $i", 'text', cyt_varsayilan( "rakam{$i}_sayi" ) );
		$yazi( "cyt_rakam{$i}_yazi", "Üst alan rakam $i açıklaması", 'text', cyt_varsayilan( "rakam{$i}_yazi" ) );
	}
	$yazi( 'cyt_oran_sayi', 'Hakkımızda rozeti', 'text', cyt_varsayilan( 'oran_sayi' ) );
	$yazi( 'cyt_oran_yazi', 'Hakkımızda rozet açıklaması', 'text', cyt_varsayilan( 'oran_yazi' ) );
	$yazi( 'cyt_hakkimizda_metin', 'Ana sayfa hakkımızda metni', 'textarea', cyt_hakkimizda_metni() );
	foreach ( array( 'cyt_foto1' => 'Hakkımızda fotoğrafı 1', 'cyt_foto2' => 'Hakkımızda fotoğrafı 2' ) as $k => $ad ) {
		$wp_customize->add_setting( $k, array( 'sanitize_callback' => 'absint' ) );
		$wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, $k, array( 'label' => $ad, 'section' => 'cyt_ana', 'mime_type' => 'image' ) ) );
	}
	$wp_customize->add_setting( 'cyt_hesap', array( 'default' => true, 'sanitize_callback' => 'rest_sanitize_boolean' ) );
	$wp_customize->add_control( 'cyt_hesap', array( 'label' => 'Kredi taksit hesaplamayı göster', 'section' => 'cyt_ana', 'type' => 'checkbox' ) );
} );

/** Firmanın verdiği bilgilerle hazır değerler; Özelleştir'den değiştirilir veya silinir. */
function cyt_varsayilan( $k ) {
	$d = array(
		'rakam1_sayi' => '1997',
		'rakam1_yazi' => 'Kuruluş yılı',
		'rakam2_sayi' => '7 gün',
		'rakam2_yazi' => 'Açık ofis',
		'rakam3_sayi' => '5',
		'rakam3_yazi' => 'Hizmet alanı',
		'oran_sayi'   => '1997',
		'oran_yazi'   => 'yılından bugüne',
	);
	return $d[ $k ] ?? '';
}

function cyt_ayar( $k ) {
	return (string) get_theme_mod( 'cyt_' . $k, cyt_varsayilan( $k ) );
}

function cyt_hakkimizda_metni() {
	return '1997 yılında kurulan Çankaya Gayrimenkul İnşaat, 30 yıla yakın süredir bilişim, inşaat ve gayrimenkul sektöründe hizmet vermektedir. İnsan odaklı hizmet anlayışımızın merkezinde müşteri memnuniyeti yer alır.';
}
