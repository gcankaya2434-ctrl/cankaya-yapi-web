<?php
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	$id    = get_the_ID();
	$islem = cyt_terim( $id, 'islem' );
	$tur   = cyt_terim( $id, 'emlak_turu' );
	$foto  = cyt_fotograflar( $id );
	$mesaj = 'Merhaba, şu ilan hakkında bilgi almak istiyorum: ' . get_the_title() . ' ' . get_permalink();
	?>
	<div class="kap ilan-ust">
		<nav class="yol" aria-label="Sayfa yolu">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Ana sayfa</a> ›
			<a href="<?php echo esc_url( cyt_ilan_adres() ); ?>">İlanlar</a>
			<?php if ( $islem ) : ?> › <a href="<?php echo esc_url( cyt_ilan_adres( array( 'islem' => $islem->slug ) ) ); ?>"><?php echo esc_html( $islem->name ); ?></a><?php endif; ?>
		</nav>
		<h1><?php the_title(); ?></h1>
		<p class="yer"><?php echo esc_html( implode( '  •  ', array_filter( array( $islem ? $islem->name : '', $tur ? $tur->name : '', cyt_yer( $id ) ) ) ) ); ?></p>
	</div>
	<div class="kap duzen">
		<div>
			<?php if ( $foto ) : ?>
				<div class="galeri">
					<a class="foto buyuk" id="buyuk-bag" href="<?php echo esc_url( (string) wp_get_attachment_image_url( $foto[0], 'full' ) ); ?>" data-baslik="<?php echo esc_attr( get_the_title() ); ?>" aria-label="Fotoğrafı büyüt"><?php echo wp_get_attachment_image( $foto[0], 'large', false, array( 'id' => 'buyuk-foto' ) ); ?></a>
					<?php if ( count( $foto ) > 1 ) : ?>
						<div class="kucukler">
							<?php foreach ( $foto as $i => $f ) : ?>
								<button type="button" data-buyuk="<?php echo esc_url( wp_get_attachment_image_url( $f, 'large' ) ); ?>" aria-current="<?php echo $i ? 'false' : 'true'; ?>" aria-label="Fotoğraf <?php echo (int) $i + 1; ?>"><?php echo wp_get_attachment_image( $f, 'thumbnail' ); ?></button>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>
			<?php endif; ?>
			<h2 style="margin:24px 0 8px">Açıklama</h2>
			<?php the_content(); ?>
		</div>
		<aside class="kutu">
			<div class="fiyat"><?php echo esc_html( cyt_fiyat( $id ) ); ?></div>
			<a class="btn btn-wa" href="<?php echo esc_url( cyt_wa( $mesaj ) ); ?>">WhatsApp'tan sor</a>
			<a class="btn btn-s" href="tel:<?php echo esc_attr( CYT_TEL ); ?>">Ara: <?php echo esc_html( CYT_TEL_YAZI ); ?></a>
			<table class="ozellik"><tbody>
				<tr><th>İlan no</th><td><?php echo (int) $id; ?></td></tr>
				<?php
				if ( function_exists( 'cy_alanlar' ) ) {
					foreach ( cy_alanlar() as $k => $a ) {
						$d = (string) get_post_meta( $id, $k, true );
						if ( '' !== $d && ! in_array( $k, array( 'cy_fiyat', 'cy_eids' ), true ) ) {
							printf( '<tr><th>%s</th><td>%s</td></tr>', esc_html( $a[0] ), esc_html( $d ) );
						}
					}
				}
				?>
			</tbody></table>
			<?php
			$kunye = array_filter( array( get_option( 'cy_unvan' ), get_option( 'cy_yetki_no' ) ? 'Yetki belgesi no: ' . get_option( 'cy_yetki_no' ) : '' ) );
			if ( $kunye ) {
				echo '<p class="kunye">' . esc_html( implode( ' | ', $kunye ) ) . '</p>';
			}
			?>
		</aside>
	</div>
	<?php
endwhile;
get_footer();
