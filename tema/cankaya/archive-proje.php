<?php
defined( 'ABSPATH' ) || exit;
get_header();
$durumlar = get_terms( array( 'taxonomy' => 'durum', 'hide_empty' => false ) );
cyt_sayfa_basligi( is_tax( 'durum' ) ? single_term_title( '', false ) . ' Projeler' : 'Projelerimiz' );
?>
<section class="bolum"><div class="kap">
	<nav class="sekmeler" aria-label="Proje durumu">
		<a href="<?php echo esc_url( cyt_proje_adres() ); ?>"<?php echo is_tax( 'durum' ) ? '' : ' aria-current="page"'; ?>>Tümü</a>
		<?php
		foreach ( is_wp_error( $durumlar ) ? array() : $durumlar as $d ) {
			printf( '<a href="%s"%s>%s</a>', esc_url( (string) get_term_link( $d ) ), is_tax( 'durum', $d->slug ) ? ' aria-current="page"' : '', esc_html( $d->name ) );
		}
		?>
	</nav>
	<h2 class="screen-reader-text">Proje listesi</h2>
	<?php if ( have_posts() ) : ?>
		<div class="izgara dortlu-izgara">
			<?php
			while ( have_posts() ) {
				the_post();
				cyt_proje_karti( get_post() );
			}
			?>
		</div>
		<?php the_posts_pagination( array( 'prev_text' => 'Önceki', 'next_text' => 'Sonraki' ) ); ?>
	<?php else : ?>
		<div class="bos">Projeler hazırlanıyor.</div>
	<?php endif; ?>
</div></section>
<?php
get_footer();
