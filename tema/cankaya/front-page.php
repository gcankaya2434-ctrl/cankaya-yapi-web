<?php
defined( 'ABSPATH' ) || exit;
get_header();
$gorsel = get_header_image();
?>
<div class="vitrin<?php echo $gorsel ? ' gorsel' : ''; ?>"<?php if ( $gorsel ) : ?> style="background-image:linear-gradient(90deg,rgba(21,16,13,.92),rgba(46,28,17,.55)),url('<?php echo esc_url( $gorsel ); ?>')"<?php endif; ?>>
	<div class="kap">
		<p class="ust-yazi">Çankaya Gayrimenkul İnşaat</p>
		<h1>İnşaatta ve emlakta Konya’da yanınızdayız</h1>
		<p class="alt-yazi">İnşaat, arsa, satış, alım ve kiralama. Meram Alakova’daki ofisimizden.</p>
		<div class="dugmeler">
			<a class="btn btn-t" href="<?php echo esc_url( post_type_exists( 'proje' ) ? (string) get_post_type_archive_link( 'proje' ) : cyt_sayfa( 'insaat' ) ); ?>">Projelerimiz</a>
			<a class="btn btn-c" href="<?php echo esc_url( cyt_sayfa( 'iletisim' ) ); ?>">Bize ulaşın</a>
		</div>
	</div>
</div>

<nav class="kap hizmet" aria-label="Emlak">
	<?php
	$kisayol = array(
		'Satılık' => array( cyt_terim_adres( 'islem', 'satilik' ), 'M4 11 12 4l8 7v9H4zM10 20v-5h4v5' ),
		'Kiralık' => array( cyt_terim_adres( 'islem', 'kiralik' ), 'M14 4a5 5 0 1 0 0 10 5 5 0 0 0 0-10zM10.500 12.500 4 19v2h4v-2h2v-2h2l1.500-1.500' ),
		'Arsa'    => array( cyt_terim_adres( 'emlak_turu', 'arsa' ), 'M3 7l6-3 6 3 6-3v13l-6 3-6-3-6 3zM9 4v13M15 7v13' ),
		'Daire'   => array( cyt_terim_adres( 'emlak_turu', 'daire' ), 'M5 21V3h14v18M3 21h18M9 7h2M13 7h2M9 11h2M13 11h2M9 15h2M13 15h2' ),
		'Dükkan'  => array( cyt_terim_adres( 'emlak_turu', 'dukkan' ), 'M4 10v11h16V10M3 10l2-6h14l2 6zM9 21v-6h6v6' ),
	);
	foreach ( $kisayol as $ad => $k ) {
		printf( '<a href="%s"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="%s"/></svg>%s</a>', esc_url( $k[0] ), esc_attr( $k[1] ), esc_html( $ad ) );
	}
	?>
</nav>
<div class="kap arama-kutu"><?php cyt_arama(); ?></div>

<section class="bolum insaat-bant"><div class="kap">
	<div>
		<p class="ust-yazi">İnşaat</p>
		<h2>Arsanız veya inşaat düşünceniz için görüşelim</h2>
	</div>
	<div class="dugmeler">
		<a class="btn btn-t" href="<?php echo esc_url( cyt_wa( 'Merhaba, inşaat hakkında görüşmek istiyorum.' ) ); ?>">WhatsApp'tan yazın</a>
		<a class="btn btn-c" href="<?php echo esc_url( cyt_sayfa( 'insaat' ) ); ?>">İnşaat sayfası</a>
	</div>
</div></section>

<?php
$projeler = cyt_projeler( 3 );
if ( $projeler ) :
	?>
	<section class="bolum"><div class="kap">
		<div class="baslik"><h2>Projelerimiz</h2><a href="<?php echo esc_url( (string) get_post_type_archive_link( 'proje' ) ); ?>">Tüm projeler</a></div>
		<div class="izgara"><?php array_map( 'cyt_proje_karti', $projeler ); ?></div>
	</div></section>
	<?php
endif;

$kareler = array();
foreach ( cyt_projeler( 8 ) as $p ) {
	foreach ( array_slice( cyt_fotograflar( $p->ID ), 0, 3 ) as $sira => $f ) {
		$kareler[] = array( $f, get_the_title( $p ), $sira + 1 );
	}
}
if ( $kareler ) :
	?>
	<section class="bolum gri"><div class="kap">
		<div class="baslik"><h2>Galeri</h2><a href="<?php echo esc_url( cyt_sayfa( 'galeri' ) ); ?>">Tüm fotoğraflar</a></div>
		<div class="galeri-izgara serit-galeri">
			<?php
			foreach ( array_slice( $kareler, 0, 8 ) as $k ) {
				cyt_kare( $k[0], $k[1], $k[2] );
			}
			?>
		</div>
	</div></section>
<?php endif; ?>

<section class="bolum"><div class="kap">
	<div class="baslik"><h2>Güncel ilanlar</h2><a href="<?php echo esc_url( cyt_ilan_adres() ); ?>">Tüm ilanlar</a></div>
	<?php
	$ilanlar = post_type_exists( 'ilan' ) ? get_posts( array( 'post_type' => 'ilan', 'numberposts' => 6, 'fields' => 'ids' ) ) : array();
	if ( $ilanlar ) {
		echo '<div class="izgara">';
		array_map( 'cyt_ilan_karti', $ilanlar );
		echo '</div>';
	} else {
		echo '<div class="bos">İlanlarımız hazırlanıyor. Aradığınız mülkü bize yazın, yardımcı olalım.</div>';
	}
	?>
</div></section>

<section class="bolum gri"><div class="kap">
	<h2>Size nasıl yardımcı olalım?</h2>
	<div class="niyet">
		<?php
		$niyetler = array(
			'Satın almak istiyorum' => array( 'Bütçenizi ve istediğiniz bölgeyi yazın.', 'Merhaba, satın almak istiyorum.' ),
			'Satmak istiyorum'      => array( 'Eviniz, dükkanınız veya arsanız için yazın.', 'Merhaba, mülkümü satmak istiyorum.' ),
			'Kiralamak istiyorum'   => array( 'Aradığınız yeri tarif edin.', 'Merhaba, kiralık yer arıyorum.' ),
			'Kiraya vermek istiyorum' => array( 'Eviniz veya dükkanınız için yazın.', 'Merhaba, mülkümü kiraya vermek istiyorum.' ),
		);
		foreach ( $niyetler as $ad => $n ) {
			printf( '<a href="%s">%s<span>%s</span></a>', esc_url( cyt_wa( $n[1] ) ), esc_html( $ad ), esc_html( $n[0] ) );
		}
		?>
	</div>
</div></section>

<?php
$yazilar = new WP_Query( array( 'posts_per_page' => 3, 'ignore_sticky_posts' => true ) );
if ( $yazilar->have_posts() ) :
	$blog = (int) get_option( 'page_for_posts' );
	?>
	<section class="bolum"><div class="kap">
		<div class="baslik"><h2>Blog</h2><?php if ( $blog ) : ?><a href="<?php echo esc_url( get_permalink( $blog ) ); ?>">Tüm yazılar</a><?php endif; ?></div>
		<div class="izgara">
			<?php
			while ( $yazilar->have_posts() ) {
				$yazilar->the_post();
				cyt_yazi_karti();
			}
			wp_reset_postdata();
			?>
		</div>
	</div></section>
<?php endif; ?>

<section class="bolum gri"><div class="kap"><?php cyt_iletisim_blogu(); ?></div></section>
<?php
get_footer();
