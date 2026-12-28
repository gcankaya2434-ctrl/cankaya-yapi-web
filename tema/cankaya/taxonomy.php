<?php
defined( 'ABSPATH' ) || exit;
// İşlem ve emlak türü arşivleri aynı kart düzenini kullanır.
get_header();
?>
<div class="kap sayfa-bas"><h1><?php single_term_title(); ?></h1></div>
<section class="bolum"><div class="kap"><div class="izgara">
	<?php
	while ( have_posts() ) {
		the_post();
		cyt_ilan_karti( get_the_ID() );
	}
	?>
</div>
<?php if ( ! have_posts() ) : ?><div class="bos">Bu bölümde henüz ilan yok.</div><?php endif; ?>
<?php the_posts_pagination(); ?></div></section>
<?php
get_footer();
