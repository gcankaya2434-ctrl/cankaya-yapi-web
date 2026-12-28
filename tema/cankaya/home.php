<?php
defined( 'ABSPATH' ) || exit;
get_header();
if ( is_search() ) {
	$baslik = 'Arama: ' . get_search_query();
} else {
	$baslik = is_home() ? 'Blog' : wp_strip_all_tags( get_the_archive_title() );
}
cyt_sayfa_basligi( $baslik );
?>
<section class="bolum"><div class="kap yanli">
	<div>
		<h2 class="screen-reader-text">Yazı listesi</h2>
		<?php if ( have_posts() ) : ?>
			<div class="izgara ikili-izgara">
				<?php
				while ( have_posts() ) {
					the_post();
					cyt_yazi_karti();
				}
				?>
			</div>
			<?php the_posts_pagination( array( 'prev_text' => 'Önceki', 'next_text' => 'Sonraki' ) ); ?>
		<?php else : ?>
			<div class="bos">Henüz yazı yok.</div>
		<?php endif; ?>
	</div>
	<?php get_sidebar(); ?>
</div></section>
<?php
get_footer();
