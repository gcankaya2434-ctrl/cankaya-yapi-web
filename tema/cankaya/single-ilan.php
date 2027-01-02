<?php
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	$id    = get_the_ID();
	$islem = cyt_terim( $id, 'islem' );
	$tur   = cyt_terim( $id, 'emlak_turu' );
	$foto  = cyt_fotograflar( $id );
	$eski  = (string) get_post_meta( $id, 'cy_eski_fiyat', true );
	$video = (string) get_post_meta( $id, 'cy_video', true );
	$mesaj = 'Merhaba, şu ilan hakkında bilgi almak istiyorum: ' . cyt_duz_baslik() . ' ' . get_permalink();
	$adres = implode( ', ', array_filter( array( get_post_meta( $id, 'cy_mahalle', true ), get_post_meta( $id, 'cy_ilce', true ), get_post_meta( $id, 'cy_il', true ) ) ) );
	$yol   = array( 'İlanlar' => cyt_ilan_adres() );
	if ( $islem ) {
		$yol[ $islem->name ] = cyt_terim_adres( 'islem', $islem->slug );
	}
	cyt_sayfa_basligi( get_the_title(), $yol );
	?>
	<div class="bolum"><div class="kap">
		<?php if ( $foto ) : ?>
			<div class="ilan-galeri adet-<?php echo (int) min( 3, count( $foto ) ); ?>">
				<?php
				foreach ( $foto as $sira => $f ) {
					cyt_kare( $f, get_the_title(), $sira + 1, 2 === $sira && count( $foto ) > 3 ? 'data-fazla="+' . (int) ( count( $foto ) - 3 ) . '"' : '' );
				}
				?>
			</div>
		<?php endif; ?>
		<div class="duzen">
			<div>
				<h2><?php the_title(); ?></h2>
				<?php
				$durum = cyt_durum( $id );
				if ( $durum ) {
					printf( '<p class="durum-serit tek d-%s">%s</p>', esc_attr( $durum[0] ), esc_html( $durum[1] ) );
				}
				cyt_rozet_serit( $id );
				?>
				<ul class="ozellikler yatay">
					<?php
					$alan = (string) get_post_meta( $id, 'cy_alan', true );
					foreach ( array(
						array( 'ev', $tur ? $tur->name : '', 'Tür' ),
						array( 'yatak', (string) get_post_meta( $id, 'cy_oda', true ), 'Oda' ),
						array( 'banyo', (string) get_post_meta( $id, 'cy_banyo', true ), 'Banyo' ),
						array( 'alan', $alan ? $alan . ' m²' : '', 'Alan' ),
					) as $o ) {
						if ( '' !== $o[1] ) {
							echo '<li>' . cyt_cizim( $o[0] ) . '<span class="screen-reader-text">' . esc_html( $o[2] ) . ': </span>' . esc_html( $o[1] ) . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput -- sabit SVG.
						}
					}
					?>
				</ul>
				<h3>Açıklama</h3>
				<div class="yazi-ic"><?php the_content(); ?></div>
				<?php
				$gomulu = $video ? wp_oembed_get( esc_url_raw( $video ) ) : '';
				if ( $gomulu ) {
					echo '<h3>Video</h3><div class="video">' . $gomulu . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput -- WordPress oEmbed çıktısı.
				}
				?>
				<form class="form kart-form" id="ilan-formu" action="<?php echo esc_url( 'https://wa.me/' . ltrim( CYT_TEL, '+' ) ); ?>" method="get">
					<h3>Bu ilan için bilgi alın</h3>
					<label for="i-mesaj">Mesajınız</label>
					<textarea id="i-mesaj" name="text" rows="4" required><?php echo esc_textarea( $mesaj ); ?></textarea>
					<button class="btn btn-wa" type="submit">WhatsApp’ta aç</button>
					<?php cyt_kvkk_not(); ?>
				</form>
			</div>
			<aside class="yan">
				<p class="buyuk-fiyat"><?php echo esc_html( cyt_fiyat( $id ) ); ?><?php if ( $eski ) : ?> <del><?php echo esc_html( cyt_tl( $eski ) ); ?></del><?php endif; ?></p>
				<a class="btn btn-wa" href="<?php echo esc_url( cyt_wa( $mesaj ) ); ?>">WhatsApp’tan sorun</a>
				<a class="btn btn-s" href="tel:<?php echo esc_attr( CYT_TEL ); ?>">Arayın: <?php echo esc_html( CYT_TEL_YAZI ); ?></a>
				<h3>İlan özellikleri</h3>
				<table class="ozellik"><tbody>
					<tr><th scope="row">İlan no</th><td><?php echo (int) $id; ?></td></tr>
					<?php
					if ( $islem ) {
						echo '<tr><th scope="row">İşlem</th><td>' . esc_html( $islem->name ) . '</td></tr>';
					}
					if ( $durum ) {
						echo '<tr><th scope="row">Durum</th><td>' . esc_html( $durum[1] ) . '</td></tr>';
					}
					if ( function_exists( 'cy_alanlar' ) ) {
						foreach ( cy_alanlar() as $k => $a ) {
							$d = (string) get_post_meta( $id, $k, true );
							if ( '' !== $d && ! in_array( $k, array( 'cy_fiyat', 'cy_eski_fiyat', 'cy_eids', 'cy_video', 'cy_il', 'cy_ilce', 'cy_mahalle' ), true ) ) {
								printf( '<tr><th scope="row">%s</th><td>%s</td></tr>', esc_html( trim( preg_replace( '/\s*\(.*\)/u', '', $a[0] ) ) ), esc_html( 'cy_alan' === $k ? $d . ' m²' : $d ) );
							}
						}
					}
					?>
				</tbody></table>
				<?php if ( $adres ) : ?>
					<div class="adres-kutu">
						<p><strong>Konum:</strong> <?php echo esc_html( $adres ); ?></p>
						<?php cyt_harita( $adres, 'Mahalle haritası' ); ?>
					</div>
				<?php endif; ?>
				<?php
				$kunye = array_filter( array( get_option( 'cy_unvan' ), get_option( 'cy_yetki_no' ) ? 'Yetki belgesi no: ' . get_option( 'cy_yetki_no' ) : '' ) );
				if ( $kunye ) {
					echo '<p class="kunye">' . esc_html( implode( ' | ', $kunye ) ) . '</p>';
				}
				?>
			</aside>
		</div>
	</div></div>
	<?php
endwhile;
get_footer();
