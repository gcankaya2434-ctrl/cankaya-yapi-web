<?php
defined( 'ABSPATH' ) || exit;
get_header();
$durumlar = get_terms( array( 'taxonomy' => 'durum', 'hide_empty' => false ) );
?>
<div class="giris kucuk"><div class="kap"><h1><?php echo esc_html( is_tax( 'durum' ) ? single_term_title( '', false ) . ' projeler' : 'Projelerimiz' ); ?></h1></div></div>
<section class="bolum"><div class="kap">
	<nav class="cipler" aria-label="Proje durumu">
		<a href="<?php echo esc_url( (string) get_post_type_archive_link( 'proje' ) ); ?>"<?php echo is_tax( 'durum' ) ? '' : ' aria-current="page"'; ?>>Tümü</a>
		<?php
		foreach ( is_wp_error( $durumlar ) ? array() : $durumlar as $d ) {
			printf( '<a href="%s"%s>%s</a>', esc_url( (string) get_term_link( $d ) ), is_tax( 'durum', $d->slug ) ? ' aria-current="page"' : '', esc_html( $d->name ) );
		}
		?>
	</nav>
	<?php if ( have_posts() ) : ?>
		<div class="izgara">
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
