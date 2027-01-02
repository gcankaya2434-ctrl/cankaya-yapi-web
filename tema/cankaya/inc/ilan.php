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

/** Arama formundaki alanlar (adres parametreleri). */
function cyt_arama_alanlari() {
	return array( 'islem', 'emlak_turu', 'mahalle', 'alt', 'ust', 'oda', 'banyo' );
}

function cyt_filtreli() {
	foreach ( cyt_arama_alanlari() as $k ) {
		if ( '' !== cyt_get( $k ) ) {
			return true;
		}
	}
	return false;
}

add_action( 'pre_get_posts', function ( $q ) {
	if ( is_admin() || ! $q->is_main_query() || ! $q->is_post_type_archive( 'ilan' ) ) {
		return;
	}
	$q->set( 'posts_per_page', 12 );
	$meta = array();
	$m    = cyt_get( 'mahalle' );
	if ( '' !== $m ) {
		$meta[] = array( 'key' => 'cy_mahalle', 'value' => $m );
	}
	foreach ( array(
		'alt'   => array( 'cy_fiyat', '>=' ),
		'ust'   => array( 'cy_fiyat', '<=' ),
		'oda'   => array( 'cy_oda', '>=' ), // "3+1" sayıya çevrilirken 3 olur.
		'banyo' => array( 'cy_banyo', '>=' ),
	) as $k => $f ) {
		$n = (int) preg_replace( '/\D/', '', cyt_get( $k ) );
		if ( $n ) {
			$meta[] = array( 'key' => $f[0], 'value' => $n, 'compare' => $f[1], 'type' => 'NUMERIC' );
		}
	}
	if ( $meta ) {
		$q->set( 'meta_query', $meta );
	}
} );

function cyt_tl( $f ) {
	return ctype_digit( $f ) ? number_format( (float) $f, 0, ',', '.' ) . ' TL' : $f;
}

function cyt_fiyat( $id ) {
	$f = (string) get_post_meta( $id, 'cy_fiyat', true );
	return '' === $f ? 'Fiyat için arayın' : cyt_tl( $f );
}

function cyt_terim( $id, $tax ) {
	$t = get_the_terms( $id, $tax );
	return $t && ! is_wp_error( $t ) ? $t[0] : null;
}

function cyt_yer( $id ) {
	return implode( ' / ', array_filter( array( get_post_meta( $id, 'cy_mahalle', true ), get_post_meta( $id, 'cy_ilce', true ) ) ) );
}

function cyt_ilanlar( $args = array() ) {
	return post_type_exists( 'ilan' ) ? get_posts( $args + array( 'post_type' => 'ilan', 'numberposts' => 12, 'fields' => 'ids' ) ) : array();
}

/** Yayındaki ilanların mahalleleri: ad => [ adet, fotoğraflı bir ilan ] */
function cyt_mahalleler() {
	static $liste = null;
	if ( null !== $liste ) {
		return $liste;
	}
	$liste = array();
	foreach ( cyt_ilanlar( array( 'numberposts' => 300 ) ) as $id ) {
		$m = trim( (string) get_post_meta( $id, 'cy_mahalle', true ) );
		if ( '' === $m ) {
			continue;
		}
		if ( ! isset( $liste[ $m ] ) ) {
			$liste[ $m ] = array( 0, 0 );
		}
		++$liste[ $m ][0];
		if ( ! $liste[ $m ][1] && has_post_thumbnail( $id ) ) {
			$liste[ $m ][1] = $id;
		}
	}
	ksort( $liste );
	return $liste;
}

/** İlan durumu: [ slug, ad ]; yayındaysa null. */
function cyt_durum( $id ) {
	$k  = (string) get_post_meta( $id, 'cy_durum', true );
	$ad = function_exists( 'cy_durumlar' ) ? ( cy_durumlar()[ $k ] ?? '' ) : '';
	return $ad ? array( $k, $ad ) : null;
}

/** Seçili rozetler: slug => ad. Eski fiyat yeniden yüksekse "Fiyatı düştü" kendiliğinden eklenir. */
function cyt_rozetler( $id ) {
	if ( ! function_exists( 'cy_rozet_listesi' ) ) {
		return array();
	}
	$secili = explode( ',', (string) get_post_meta( $id, 'cy_rozetler', true ) );
	if ( (float) get_post_meta( $id, 'cy_eski_fiyat', true ) > (float) get_post_meta( $id, 'cy_fiyat', true ) && (float) get_post_meta( $id, 'cy_fiyat', true ) > 0 ) {
		$secili[] = 'fiyat';
	}
	return array_intersect_key( cy_rozet_listesi(), array_flip( $secili ) );
}

function cyt_rozet_serit( $id ) {
	$rozetler = cyt_rozetler( $id );
	if ( ! $rozetler ) {
		return;
	}
	echo '<ul class="etiketler">';
	foreach ( $rozetler as $k => $ad ) {
		printf( '<li class="e-%s">%s</li>', esc_attr( $k ), esc_html( $ad ) );
	}
	echo '</ul>';
}

function cyt_ilan_karti( $id ) {
	$islem = cyt_terim( $id, 'islem' );
	$tur   = cyt_terim( $id, 'emlak_turu' );
	$alan  = (string) get_post_meta( $id, 'cy_alan', true );
	$eski  = (string) get_post_meta( $id, 'cy_eski_fiyat', true );
	$kim   = (string) get_post_meta( $id, 'cy_danisman', true );
	$ozet  = array_filter( array(
		array( 'daire' === ( $tur->slug ?? '' ) ? 'daire' : ( 'arsa' === ( $tur->slug ?? '' ) ? 'arsa' : 'dukkan' ), $tur->name ?? '', 'Tür' ),
		array( 'yatak', (string) get_post_meta( $id, 'cy_oda', true ), 'Oda' ),
		array( 'banyo', (string) get_post_meta( $id, 'cy_banyo', true ), 'Banyo' ),
		array( 'alan', $alan ? $alan . ' m²' : '', 'Alan' ),
	), function ( $o ) {
		return '' !== $o[1];
	} );
	$durum = cyt_durum( $id );
	?>
	<a class="kart ilan-karti" href="<?php echo esc_url( get_permalink( $id ) ); ?>" data-islem="<?php echo esc_attr( $islem->slug ?? '' ); ?>">
		<div class="foto">
			<?php if ( get_post_meta( $id, 'cy_one_cikan', true ) ) : ?><span class="rozet one">Öne çıkan</span><?php endif; ?>
			<?php if ( $islem ) : ?><span class="rozet islem <?php echo esc_attr( $islem->slug ); ?>"><?php echo esc_html( $islem->name ); ?></span><?php endif; ?>
			<?php echo has_post_thumbnail( $id ) ? get_the_post_thumbnail( $id, 'medium_large' ) : 'Fotoğraf eklenecek'; ?>
			<?php if ( $durum ) : ?><span class="durum-serit d-<?php echo esc_attr( $durum[0] ); ?>"><?php echo esc_html( $durum[1] ); ?></span><?php endif; ?>
		</div>
		<div class="ic">
			<h3><?php echo esc_html( get_the_title( $id ) ); ?></h3>
			<?php if ( cyt_yer( $id ) ) : ?><p class="yer"><?php cyt_ciz( 'konum' ); ?><?php echo esc_html( cyt_yer( $id ) ); ?></p><?php endif; ?>
			<?php cyt_rozet_serit( $id ); ?>
			<?php if ( $ozet ) : ?>
				<ul class="ozellikler">
					<?php foreach ( $ozet as $o ) : ?>
						<li><?php cyt_ciz( $o[0] ); ?><span class="screen-reader-text"><?php echo esc_html( $o[2] ); ?>: </span><?php echo esc_html( $o[1] ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
			<div class="kart-alt">
				<span class="fiyat"><?php echo esc_html( cyt_fiyat( $id ) ); ?><?php if ( $eski ) : ?> <del><?php echo esc_html( cyt_tl( $eski ) ); ?></del><?php endif; ?></span>
				<?php if ( $kim ) : ?><span class="kim"><?php cyt_ciz( 'kisi' ); ?><?php echo esc_html( $kim ); ?></span><?php endif; ?>
			</div>
		</div>
	</a>
	<?php
}

/** Arama kartı. $kimlik aynı sayfada iki form olursa etiketleri ayırır. */
function cyt_arama( $kimlik = 'a' ) {
	$islem = cyt_get( 'islem' ) ?: ( is_tax( 'islem' ) ? get_queried_object()->slug : '' );
	$tur   = cyt_get( 'emlak_turu' ) ?: ( is_tax( 'emlak_turu' ) ? get_queried_object()->slug : '' );
	$sec   = function ( $k, $etiket, $secenekler, $secili ) use ( $kimlik ) {
		printf( '<div><label for="%1$s-%2$s">%3$s</label><select id="%1$s-%2$s" name="%2$s"><option value="">Hepsi</option>', esc_attr( $kimlik ), esc_attr( $k ), esc_html( $etiket ) );
		foreach ( $secenekler as $v => $ad ) {
			printf( '<option value="%s" %s>%s</option>', esc_attr( $v ), selected( (string) $secili, (string) $v, false ), esc_html( $ad ) );
		}
		echo '</select></div>';
	};
	$turler = array();
	foreach ( taxonomy_exists( 'emlak_turu' ) ? get_terms( array( 'taxonomy' => 'emlak_turu', 'hide_empty' => false ) ) : array() as $t ) {
		$turler[ $t->slug ] = $t->name;
	}
	$mahalleler = array_keys( cyt_mahalleler() );
	?>
	<form class="ara" action="<?php echo esc_url( cyt_ilan_adres() ); ?>" method="get" role="search" aria-label="İlan ara">
		<?php
		// Kalıcı bağlantı kapalıysa arşiv adresindeki post_type korunur.
		if ( ! get_option( 'permalink_structure' ) ) {
			echo '<input type="hidden" name="post_type" value="ilan">';
		}
		$sec( 'islem', 'İşlem', array( 'satilik' => 'Satılık', 'kiralik' => 'Kiralık' ), $islem );
		$sec( 'emlak_turu', 'Emlak türü', $turler, $tur );
		$sec( 'mahalle', 'Mahalle', array_combine( $mahalleler, $mahalleler ), cyt_get( 'mahalle' ) );
		?>
		<div><label for="<?php echo esc_attr( $kimlik ); ?>-alt">En az fiyat (TL)</label><input id="<?php echo esc_attr( $kimlik ); ?>-alt" name="alt" inputmode="numeric" value="<?php echo esc_attr( cyt_get( 'alt' ) ); ?>" placeholder="Sınır yok"></div>
		<div><label for="<?php echo esc_attr( $kimlik ); ?>-ust">En çok fiyat (TL)</label><input id="<?php echo esc_attr( $kimlik ); ?>-ust" name="ust" inputmode="numeric" value="<?php echo esc_attr( cyt_get( 'ust' ) ); ?>" placeholder="Sınır yok"></div>
		<?php
		$sec( 'oda', 'En az oda', array( 1 => '1+', 2 => '2+', 3 => '3+', 4 => '4+', 5 => '5+' ), cyt_get( 'oda' ) );
		$sec( 'banyo', 'En az banyo', array( 1 => '1+', 2 => '2+', 3 => '3+' ), cyt_get( 'banyo' ) );
		?>
		<button class="btn btn-s" type="submit">İlan ara</button>
	</form>
	<?php
}
