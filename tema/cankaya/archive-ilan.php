<?php
defined( 'ABSPATH' ) || exit;
get_header();
global $wp_query;
$baslik = 'İlanlar';
foreach ( array( 'islem' => cyt_get( 'islem' ), 'emlak_turu' => cyt_get( 'emlak_turu' ) ) as $tax => $slug ) {
	$t = $slug ? get_term_by( 'slug', $slug, $tax ) : null;
	if ( $t ) {
		$baslik = 'İlanlar' === $baslik ? $t->name : $baslik . ' ' . $t->name;
	}
}
?>
<div class="kap sayfa-bas"><h1><?php echo esc_html( $baslik ); ?></h1><p class="yer"><?php echo (int) $wp_query->found_posts; ?> ilan</p></div>
<div class="kap" style="padding-top:60px"><?php cyt_arama(); ?></div>
<section class="bolum"><div class="kap">
	<?php if ( have_posts() ) : ?>
		<div class="izgara">
			<?php
			while ( have_posts() ) {
				the_post();
				cyt_ilan_karti( get_the_ID() );
			}
			?>
		</div>
		<?php the_posts_pagination( array( 'prev_text' => 'Önceki', 'next_text' => 'Sonraki' ) ); ?>
	<?php else : ?>
		<div class="bos"><p>Bu aramaya uygun ilan bulunamadı.</p><a class="btn btn-wa" href="<?php echo esc_url( cyt_wa( 'Merhaba, sitenizde aradığım ilanı bulamadım.' ) ); ?>">Aradığınızı bize yazın</a></div>
	<?php endif; ?>
</div></section>
<?php
get_footer();
