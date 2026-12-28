<?php
defined( 'ABSPATH' ) || exit;
get_header();
$gorsel = get_header_image();
?>
<div class="giris<?php echo $gorsel ? ' gorsel' : ''; ?>"<?php if ( $gorsel ) : ?> style="background-image:linear-gradient(rgba(0,0,0,.6),rgba(0,0,0,.6)),url('<?php echo esc_url( $gorsel ); ?>')"<?php endif; ?>>
	<div class="kap">
		<h1>Konya'da eviniz, dükkanınız ve arsanız için</h1>
		<p>Satış, alım, kiralama, arsa ve inşaat. Meram Alakova'daki ofisimizden.</p>
	</div>
</div>
<div class="kap"><?php cyt_arama(); ?></div>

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
