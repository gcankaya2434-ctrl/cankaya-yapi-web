<?php
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	cyt_sayfa_basligi( get_the_title() );
	$projeler = cyt_projeler( 8 );
	?>
	<section class="bolum"><div class="kap">
		<div class="iki insaat-giris"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/galeri/sag-gunduz.webp' ); ?>" alt="Çankaya İnşaat projesinin sağdan görünümü" width="1600" height="893">
		<div class="yazi-ic">
			<?php cyt_baslik( 'İnşaat', '1997’den bugüne inşaat sektöründeyiz' ); ?>
			<p>Meram Konya merkezli bir bilişim, inşaat ve gayrimenkul firmasıyız. Farklı lokasyonlardaki çeşitli projelere, kimi zaman sürecin tamamını üstlenerek, kimi zaman belirli aşamalarında yer alarak katkı sağladık. Arsanızın ve inşaat projenizin değerlendirilmesi için sizi ofisimize bekliyoruz.</p>
			<p>Arsanız için kat karşılığı inşaat da yapıyoruz. Ayrıntılar: <a href="<?php echo esc_url( cyt_sayfa( 'kat-karsiligi-insaat' ) ); ?>">kat karşılığı inşaat</a>.</p>
			<?php the_content(); ?>
			<p class="dugmeler"><a class="btn btn-wa" href="<?php echo esc_url( cyt_wa( 'Merhaba, inşaat hakkında görüşmek istiyorum.' ) ); ?>">WhatsApp’tan yazın</a><a class="btn btn-s" href="tel:<?php echo esc_attr( CYT_TEL ); ?>">Arayın</a></p>
		</div></div>
		<?php if ( 1 === count( $projeler ) && cyt_fotograflar( $projeler[0]->ID ) ) : ?>
			<?php cyt_proje_gruplari( $projeler[0], get_the_title( $projeler[0] ) ); ?>
			<p class="orta"><a class="btn btn-c" href="<?php echo esc_url( get_permalink( $projeler[0] ) ); ?>">Projeyi inceleyin</a></p>
		<?php elseif ( $projeler ) : ?>
			<h2 class="ara-baslik">Projelerimiz</h2>
			<div class="izgara dortlu-izgara"><?php array_map( 'cyt_proje_karti', $projeler ); ?></div>
		<?php else : ?>
			<h2 class="ara-baslik">Projemizden görünümler</h2>
			<?php cyt_bina_galerisi(); ?>
		<?php endif; ?>
	</div></section>
	<?php
endwhile;
cyt_bolum_cagri();
get_footer();
