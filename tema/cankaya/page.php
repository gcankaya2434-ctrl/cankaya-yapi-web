<?php
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	?>
	<article id="sayfa-<?php the_ID(); ?>" <?php post_class( 'kap yazi' ); ?>>
		<h1><?php the_title(); ?></h1>
		<?php the_content(); ?>
		<?php wp_link_pages( array( 'before' => '<p class="sayfalar">Sayfalar: ', 'after' => '</p>' ) ); ?>
	</article>
	<?php
endwhile;
get_footer();
