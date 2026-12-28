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
	$alt = $alt ? $alt : $baslik . ', fotoğraf ' . $sira;
	printf(
		'<a class="kare" href="%s" data-baslik="%s" %s>%s</a>',
		esc_url( (string) wp_get_attachment_image_url( $foto, 'full' ) ),
		esc_attr( $baslik ),
		$veri, // phpcs:ignore WordPress.Security.EscapeOutput -- çağıran esc_attr ile hazırlar.
		wp_get_attachment_image( $foto, 'medium_large', false, array( 'alt' => $alt, 'loading' => 'lazy' ) )
	);
}

function cyt_projeler( $adet ) {
	return post_type_exists( 'proje' ) ? get_posts( array( 'post_type' => 'proje', 'numberposts' => $adet ) ) : array();
}

function cyt_proje_karti( $proje ) {
	$foto  = cyt_fotograflar( $proje->ID );
	$durum = cyt_terim( $proje->ID, 'durum' );
	$konum = get_post_meta( $proje->ID, 'cy_konum', true );
	$h     = is_front_page() ? 'h3' : 'h2';
	?>
	<a class="kart" href="<?php echo esc_url( get_permalink( $proje ) ); ?>">
		<div class="foto"><?php echo $foto ? wp_get_attachment_image( $foto[0], 'medium_large' ) : 'Çankaya İnşaat'; ?>
			<?php if ( $durum ) : ?><span class="rozet"><?php echo esc_html( $durum->name ); ?></span><?php endif; ?>
		</div>
		<div class="ic">
			<<?php echo esc_attr( $h ); ?>><?php echo esc_html( get_the_title( $proje ) ); ?></<?php echo esc_attr( $h ); ?>>
			<?php if ( $konum ) : ?><p class="yer"><?php echo esc_html( $konum ); ?></p><?php endif; ?>
		</div>
	</a>
	<?php
}
