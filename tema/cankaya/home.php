<?php
defined( 'ABSPATH' ) || exit;
get_header();
?>
<div class="kap sayfa-bas">
	<h1><?php echo esc_html( is_home() ? 'Blog' : wp_strip_all_tags( get_the_archive_title() ) ); ?></h1>
	<ul class="menu" style="flex-wrap:wrap;margin-top:12px"><?php wp_list_categories( array( 'title_li' => '', 'hide_title_if_empty' => true, 'show_option_none' => '', 'exclude' => (string) get_option( 'default_category' ) ) ); ?></ul>
</div>
<section class="bolum"><div class="kap">
	<?php if ( have_posts() ) : ?>
		<div class="izgara">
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
</div></section>
<?php
get_footer();
