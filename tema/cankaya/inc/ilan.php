<?php
defined( 'ABSPATH' ) || exit;

function cyt_ilan_adres( $sorgu = array() ) {
	$temel = post_type_exists( 'ilan' ) ? get_post_type_archive_link( 'ilan' ) : home_url( '/ilanlar/' );
	return add_query_arg( $sorgu, $temel );
}

/** Adres çubuğundaki arama değerini güvenle okur. */
function cyt_get( $k ) {
	// Salt okunur arama parametresi; durum değiştirmez.
	return isset( $_GET[ $k ] ) && is_string( $_GET[ $k ] ) ? sanitize_text_field( wp_unslash( $_GET[ $k ] ) ) : '';
}

add_action( 'pre_get_posts', function ( $q ) {
	if ( is_admin() || ! $q->is_main_query() || ! $q->is_post_type_archive( 'ilan' ) ) {
		return;
	}
	$q->set( 'posts_per_page', 12 );
	$meta = array();
	$m    = cyt_get( 'mahalle' );
	if ( '' !== $m ) {
		$meta[] = array( 'key' => 'cy_mahalle', 'value' => $m, 'compare' => 'LIKE' );
	}
	$ust = (int) preg_replace( '/\D/', '', cyt_get( 'ust' ) );
	if ( $ust ) {
		$meta[] = array( 'key' => 'cy_fiyat', 'value' => $ust, 'compare' => '<=', 'type' => 'NUMERIC' );
	}
	if ( $meta ) {
		$q->set( 'meta_query', $meta );
	}
} );

function cyt_fiyat( $id ) {
	$f = (string) get_post_meta( $id, 'cy_fiyat', true );
	if ( '' === $f ) {
		return 'Fiyat için arayın';
	}
	return ctype_digit( $f ) ? number_format( (float) $f, 0, ',', '.' ) . ' TL' : $f;
}

function cyt_terim( $id, $tax ) {
	$t = get_the_terms( $id, $tax );
	return $t && ! is_wp_error( $t ) ? $t[0] : null;
}

function cyt_yer( $id ) {
	return implode( ' / ', array_filter( array( get_post_meta( $id, 'cy_ilce', true ), get_post_meta( $id, 'cy_mahalle', true ) ) ) );
}

function cyt_ilan_karti( $id ) {
	$islem = cyt_terim( $id, 'islem' );
	$alan  = get_post_meta( $id, 'cy_alan', true );
	$ozet  = array_filter( array( get_post_meta( $id, 'cy_oda', true ), $alan ? $alan . ' m²' : '' ) );
	?>
	<a class="kart" href="<?php echo esc_url( get_permalink( $id ) ); ?>">
		<div class="foto">
			<?php if ( $islem ) : ?><span class="rozet <?php echo esc_attr( $islem->slug ); ?>"><?php echo esc_html( $islem->name ); ?></span><?php endif; ?>
			<?php echo has_post_thumbnail( $id ) ? get_the_post_thumbnail( $id, 'medium_large' ) : 'Fotoğraf eklenecek'; ?>
		</div>
		<div class="ic">
			<div class="fiyat"><?php echo esc_html( cyt_fiyat( $id ) ); ?></div>
			<<?php echo is_front_page() ? 'h3' : 'h2'; ?>><?php echo esc_html( get_the_title( $id ) ); ?></<?php echo is_front_page() ? 'h3' : 'h2'; ?>>
			<p class="yer"><?php echo esc_html( cyt_yer( $id ) ); ?></p>
			<p class="ozet"><?php echo esc_html( implode( '  •  ', $ozet ) ); ?></p>
		</div>
	</a>
	<?php
}

function cyt_arama() {
	$islem = cyt_get( 'islem' ) ?: ( is_tax( 'islem' ) ? get_queried_object()->slug : '' );
	$tur   = cyt_get( 'emlak_turu' );
	?>
	<form class="ara" action="<?php echo esc_url( cyt_ilan_adres() ); ?>" method="get" role="search" aria-label="İlan ara">
		<?php
		// Kalıcı bağlantı kapalıysa arşiv adresindeki post_type korunur.
		if ( ! get_option( 'permalink_structure' ) ) {
			echo '<input type="hidden" name="post_type" value="ilan">';
		}
		?>
		<div class="sekme">
			<?php foreach ( array( '' => 'Tümü', 'satilik' => 'Satılık', 'kiralik' => 'Kiralık' ) as $v => $ad ) : ?>
				<label><input type="radio" name="islem" value="<?php echo esc_attr( $v ); ?>" <?php checked( $islem, $v ); ?>><span><?php echo esc_html( $ad ); ?></span></label>
			<?php endforeach; ?>
		</div>
		<div class="alanlar">
			<div><label for="a-tur">Emlak türü</label><select id="a-tur" name="emlak_turu"><option value="">Hepsi</option>
				<?php
				$terimler = taxonomy_exists( 'emlak_turu' ) ? get_terms( array( 'taxonomy' => 'emlak_turu', 'hide_empty' => false ) ) : array();
				foreach ( $terimler as $t ) {
					printf( '<option value="%s" %s>%s</option>', esc_attr( $t->slug ), selected( $tur, $t->slug, false ), esc_html( $t->name ) );
				}
				?>
			</select></div>
			<div><label for="a-mah">Mahalle</label><input id="a-mah" name="mahalle" value="<?php echo esc_attr( cyt_get( 'mahalle' ) ); ?>" placeholder="Örn. Alakova"></div>
			<div><label for="a-ust">En yüksek fiyat (TL)</label><input id="a-ust" name="ust" inputmode="numeric" value="<?php echo esc_attr( cyt_get( 'ust' ) ); ?>" placeholder="Sınır yok"></div>
			<button class="btn btn-t" type="submit">İlan ara</button>
		</div>
	</form>
	<?php
}
