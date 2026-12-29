<?php
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	cyt_sayfa_basligi( get_the_title() );
	?>
	<article id="sayfa-<?php the_ID(); ?>" <?php post_class( 'bolum' ); ?>><div class="kap yazi">
		<?php the_content(); ?>
		<?php wp_link_pages( array( 'before' => '<p class="sayfalar">Sayfalar: ', 'after' => '</p>' ) ); ?>
	</div></article>
	<?php
endwhile;
get_footer();
