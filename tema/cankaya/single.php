<?php
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	cyt_sayfa_basligi( get_the_title(), array( 'Blog' => cyt_blog_adres() ) );
	?>
	<div class="bolum"><div class="kap yanli">
		<article id="yazi-<?php the_ID(); ?>" <?php post_class( 'yazi' ); ?>>
			<p class="yer"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time> | <a href="<?php echo esc_url( cyt_sayfa( 'hakkimizda' ) ); ?>">Çankaya Gayrimenkul İnşaat</a></p>
			<?php the_post_thumbnail( 'large' ); ?>
			<?php the_content(); ?>
			<?php wp_link_pages( array( 'before' => '<p class="sayfalar">Sayfalar: ', 'after' => '</p>' ) ); ?>
			<?php the_tags( '<p class="etiketler">Etiketler: ', ', ', '</p>' ); ?>
			<p class="dugmeler"><a class="btn btn-wa" href="<?php echo esc_url( 'https://wa.me/?text=' . rawurlencode( cyt_duz_baslik() . ' ' . get_permalink() ) ); ?>">WhatsApp’ta paylaş</a></p>
		</article>
		<?php get_sidebar(); ?>
	</div></div>
	<?php
endwhile;
get_footer();
