<?php
defined( 'ABSPATH' ) || exit;
get_header();
global $wp_query;
$baslik = '';
if ( is_tax() ) {
	$baslik = single_term_title( '', false );
} else {
	foreach ( array( 'islem', 'emlak_turu' ) as $tax ) {
		$t = cyt_get( $tax ) ? get_term_by( 'slug', cyt_get( $tax ), $tax ) : null;
		if ( $t ) {
			$baslik .= ( $baslik ? ' ' : '' ) . $t->name;
		}
	}
}
$adet = (int) wp_count_posts( 'ilan' )->publish;
cyt_sayfa_basligi( $baslik ? $baslik . ' İlanları' : 'İlanlar' );
?>
<section class="bolum"><div class="kap">
	<?php cyt_arama(); ?>
	<?php if ( $adet ) : ?><h2 class="sonuc-sayisi"><?php echo (int) $wp_query->found_posts; ?> ilan</h2><?php endif; ?>
	<?php if ( have_posts() ) : ?>
		<div class="izgara dortlu-izgara">
			<?php
			while ( have_posts() ) {
				the_post();
				cyt_ilan_karti( get_the_ID() );
			}
			?>
		</div>
		<?php the_posts_pagination( array( 'prev_text' => 'Önceki', 'next_text' => 'Sonraki' ) ); ?>
	<?php else : ?>
		<div class="bos"><p><?php echo $adet ? 'Bu aramaya uygun ilan bulunamadı.' : 'İlanlarımız hazırlanıyor. Aradığınız mülkü bize yazın, yardımcı olalım.'; ?></p><a class="btn btn-wa" href="<?php echo esc_url( cyt_wa( 'Merhaba, sitenizde aradığım ilanı bulamadım.' ) ); ?>">Aradığınızı bize yazın</a></div>
	<?php endif; ?>
</div></section>
<?php
$bilgi = cyt_filtreli() ? null : cyt_liste_bilgisi();
if ( $bilgi && ! is_paged() ) {
	echo '<section class="bolum liste-bilgi"><div class="kap yazi-ic"><h2>' . esc_html( $bilgi[2] ) . '</h2><p>' . wp_kses( implode( '</p><p>', $bilgi[3] ), array( 'a' => array( 'href' => array() ), 'p' => array() ) ) . '</p></div></section>';
}
cyt_bolum_paylasimlar( 8 );
get_footer();
