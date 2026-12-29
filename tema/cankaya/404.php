<?php
defined( 'ABSPATH' ) || exit;
get_header();
cyt_sayfa_basligi( 'Sayfa bulunamadı' );
?>
<div class="bolum"><div class="kap orta"><p>Aradığınız sayfa taşınmış veya kaldırılmış olabilir.</p><p><a class="btn btn-k" href="<?php echo esc_url( home_url( '/' ) ); ?>">Ana sayfaya dön</a></p></div></div>
<?php
get_footer();
