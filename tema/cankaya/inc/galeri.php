<?php
/**
 * Projeler ve fotoğraf galerisi.
 */
defined( 'ABSPATH' ) || exit;

/** Bir ilan ya da projenin fotoğraf kimlikleri: kapak, sonra seçilenler (seçilmediyse yazıya yüklenenler). */
function cyt_fotograflar( $id ) {
	$secili = wp_parse_id_list( (string) get_post_meta( $id, 'cy_galeri', true ) );
	if ( ! array_filter( $secili ) ) {
		$secili = array_keys( get_attached_media( 'image', $id ) );
	}
	$hepsi = array_merge( array( (int) get_post_thumbnail_id( $id ) ), $secili );
	return array_values( array_filter( array_unique( $hepsi ), 'wp_attachment_is_image' ) );
}

/** Tek galeri karesi. JavaScript yoksa bağlantı büyük fotoğrafı açar. */
function cyt_kare( $foto, $baslik, $sira, $veri = '' ) {
	$alt = trim( (string) get_post_meta( $foto, '_wp_attachment_image_alt', true ) );
	$baslik = $alt ? $alt : $baslik; // Büyütünce altında görselin kendi açıklaması yazar.
	$alt    = $alt ? $alt : $baslik . ', fotoğraf ' . $sira;
	printf(
		'<a class="kare" href="%s" data-baslik="%s" %s>%s</a>',
		esc_url( (string) wp_get_attachment_image_url( $foto, 'full' ) ),
		esc_attr( $baslik ),
		$veri, // phpcs:ignore WordPress.Security.EscapeOutput -- çağıran esc_attr ile hazırlar.
		wp_get_attachment_image( $foto, 'medium_large', false, array( 'alt' => $alt, 'loading' => 'lazy' ) )
	);
}

function cyt_bina_kareleri() {
	return array(
		'on-gunduz'   => 'Önden görünüm, gündüz',
		'sag-gunduz'  => 'Sağdan görünüm, gündüz',
		'sol-aksam'   => 'Soldan görünüm, akşam',
		'on-aksam'    => 'Önden görünüm, akşam',
		'sol-gunduz'  => 'Soldan görünüm, gündüz',
		'sag-aksam'   => 'Sağdan görünüm, akşam',
		'arka-gunduz' => 'Diğer cepheden görünüm, gündüz',
		'arka-aksam'  => 'Diğer cepheden görünüm, akşam',
	);
}

/** Panelde proje yokken gösterilen, firmanın kendi üç boyutlu proje görselleri. */
function cyt_bina_galerisi( $sinir = 8 ) {
	$yol = get_template_directory_uri() . '/assets/galeri/';
	echo '<div class="galeri-izgara bina-galerisi">';
	foreach ( array_slice( cyt_bina_kareleri(), 0, $sinir, true ) as $dosya => $ad ) {
		printf(
			'<a class="kare" href="%1$s.webp" data-baslik="%2$s"><img src="%1$s-k.webp" alt="Çankaya İnşaat projesi: %2$s" width="640" height="357" loading="lazy"></a>',
			esc_url( $yol . $dosya ),
			esc_attr( $ad )
		);
	}
	echo '</div>';
}

/**
 * Projenin görsellerini gruplar halinde basar. Ortam kitaplığında "Altyazı"sı aynı olan görseller
 * o başlık altında toplanır; altyazısızlar ilk gruptadır.
 */
function cyt_proje_gruplari( $proje, $ilk_baslik, $sinir = 100 ) {
	$gruplar = array( '' => array() );
	foreach ( cyt_fotograflar( $proje->ID ) as $f ) {
		$gruplar[ trim( (string) wp_get_attachment_caption( $f ) ) ][] = $f;
	}
	foreach ( array_filter( $gruplar ) as $ad => $fotolar ) {
		$baslik = '' === $ad ? $ilk_baslik : $ad;
		if ( $baslik ) {
			echo '<h2 class="ara-baslik">' . esc_html( $baslik ) . '</h2>';
		}
		echo '<div class="galeri-izgara bina-galerisi">';
		foreach ( array_slice( $fotolar, 0, $sinir ) as $sira => $f ) {
			cyt_kare( $f, get_the_title( $proje ), $sira + 1 );
		}
		echo '</div>';
	}
}

/** Konum ve durum; tek projenin başlık altı yazısı. */
function cyt_proje_ozet( $proje ) {
	$durum = cyt_terim( $proje->ID, 'durum' );
	return get_the_title( $proje ) . ': ' . implode( ', ', array_filter( array( (string) get_post_meta( $proje->ID, 'cy_konum', true ), $durum ? $durum->name : '' ) ) );
}

function cyt_projeler( $adet ) {
	return post_type_exists( 'proje' ) ? get_posts( array( 'post_type' => 'proje', 'numberposts' => $adet ) ) : array();
}

function cyt_proje_karti( $proje ) {
	$foto  = cyt_fotograflar( $proje->ID );
	$durum = cyt_terim( $proje->ID, 'durum' );
	$konum = get_post_meta( $proje->ID, 'cy_konum', true );
	?>
	<a class="kart proje-karti" href="<?php echo esc_url( get_permalink( $proje ) ); ?>">
		<div class="foto"><?php echo $foto ? wp_get_attachment_image( $foto[0], 'medium_large', false, array( 'alt' => get_the_title( $proje ) ) ) : 'Çankaya İnşaat'; ?>
			<?php if ( $durum ) : ?><span class="rozet"><?php echo esc_html( $durum->name ); ?></span><?php endif; ?>
		</div>
		<div class="ic">
			<h3><?php echo esc_html( get_the_title( $proje ) ); ?></h3>
			<?php if ( $konum ) : ?><p class="yer"><?php echo esc_html( $konum ); ?></p><?php endif; ?>
		</div>
	</a>
	<?php
}
