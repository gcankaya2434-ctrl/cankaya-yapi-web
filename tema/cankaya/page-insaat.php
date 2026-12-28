<?php
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	?>
	<article class="kap yazi">
		<h1><?php the_title(); ?></h1>
		<?php the_content(); ?>
		<p>Arsanız veya inşaat projeniz için bizimle görüşün.</p>
		<p class="dugmeler"><a class="btn btn-wa" href="<?php echo esc_url( cyt_wa( 'Merhaba, inşaat hakkında görüşmek istiyorum.' ) ); ?>">WhatsApp'tan yaz</a><a class="btn btn-s" href="tel:<?php echo esc_attr( CYT_TEL ); ?>">Ara</a></p>
	</article>
	<?php
endwhile;
get_footer();
