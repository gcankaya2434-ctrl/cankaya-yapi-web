<?php
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	$id    = get_the_ID();
	$durum = cyt_terim( $id, 'durum' );
	$konum = (string) get_post_meta( $id, 'cy_konum', true );
	$foto  = cyt_fotograflar( $id );
	cyt_sayfa_basligi( get_the_title(), array( 'Projeler' => cyt_proje_adres() ) );
	?>
	<article id="proje-<?php the_ID(); ?>" <?php post_class( 'bolum' ); ?>><div class="kap">
		<p class="kicker"><?php cyt_ciz( 'insaat' ); ?><?php echo esc_html( implode( '  •  ', array_filter( array( $durum ? $durum->name : '', $konum ) ) ) ); ?></p>
		<div class="yazi-ic"><?php the_content(); ?></div>
		<?php if ( $foto ) : ?>
			<h2 class="ara-baslik">Proje fotoğrafları</h2>
			<div class="galeri-izgara">
				<?php
				foreach ( $foto as $sira => $f ) {
					cyt_kare( $f, get_the_title(), $sira + 1 );
				}
				?>
			</div>
		<?php endif; ?>
		<p class="dugmeler"><a class="btn btn-wa" href="<?php echo esc_url( cyt_wa( 'Merhaba, şu proje hakkında bilgi almak istiyorum: ' . get_the_title() . ' ' . get_permalink() ) ); ?>">WhatsApp’tan sorun</a></p>
	</div></article>
	<?php
endwhile;
get_footer();
