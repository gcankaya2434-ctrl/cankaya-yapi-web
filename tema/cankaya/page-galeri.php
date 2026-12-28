<?php
defined( 'ABSPATH' ) || exit;
get_header();
$kareler  = array();
$projeler = cyt_projeler( 100 );
foreach ( $projeler as $p ) {
	$durum = cyt_terim( $p->ID, 'durum' );
	foreach ( cyt_fotograflar( $p->ID ) as $sira => $f ) {
		$kareler[] = array( $f, get_the_title( $p ), $sira + 1, $p->ID, $durum ? $durum->slug : '' );
	}
}
cyt_sayfa_basligi( single_post_title( '', false ) );
?>
<section class="bolum"><div class="kap">
	<?php if ( $kareler ) : ?>
		<div class="suzgec" hidden>
			<div class="sekmeler" role="group" aria-label="Proje durumu">
				<button type="button" data-durum="" aria-pressed="true">Tümü</button>
				<?php
				$durumlar = get_terms( array( 'taxonomy' => 'durum' ) );
				foreach ( is_wp_error( $durumlar ) ? array() : $durumlar as $d ) {
					printf( '<button type="button" data-durum="%s" aria-pressed="false">%s</button>', esc_attr( $d->slug ), esc_html( $d->name ) );
				}
				?>
			</div>
			<label>Proje
				<select id="proje-sec">
					<option value="">Tüm projeler</option>
					<?php foreach ( $projeler as $p ) : ?>
						<option value="<?php echo (int) $p->ID; ?>"><?php echo esc_html( get_the_title( $p ) ); ?></option>
					<?php endforeach; ?>
				</select>
			</label>
			<p class="sayi" aria-live="polite"></p>
		</div>
		<div class="galeri-izgara" id="galeri-tum">
			<?php
			foreach ( $kareler as $k ) {
				cyt_kare( $k[0], $k[1], $k[2], 'data-proje="' . (int) $k[3] . '" data-durum="' . esc_attr( $k[4] ) . '"' );
			}
			?>
		</div>
	<?php else : ?>
		<div class="orta"><?php cyt_baslik( 'Galeri', 'Çankaya İnşaat’tan görünümler', 'Üç boyutlu bina görselleri. Büyütmek için dokunun.' ); ?></div>
		<?php cyt_bina_galerisi(); ?>
	<?php endif; ?>
	<?php
	while ( have_posts() ) {
		the_post();
		the_content();
	}
	?>
</div></section>
<?php
get_footer();
