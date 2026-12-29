<?php
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	cyt_sayfa_basligi( get_the_title() );
	?>
	<section class="bolum"><div class="kap">
		<?php if ( '' !== trim( get_the_content() ) ) : ?>
			<div class="yazi-ic"><?php the_content(); ?></div>
		<?php else : ?>
			<div class="iki">
				<div>
					<h2>Hikayemiz</h2>
					<p>1997 yılında kurulan Çankaya Gayrimenkul İnşaat, 30 yıla yakın süredir bilişim, inşaat ve gayrimenkul sektöründe hizmet vermektedir. Bu süreçte farklı lokasyonlardaki çeşitli projelere, kimi zaman sürecin tamamını üstlenerek, kimi zaman belirli aşamalarında yer alarak katkı sağladık.</p>
				</div>
				<div>
					<h2>Hizmet anlayışımız</h2>
					<p>İnsan odaklı hizmet anlayışımızın merkezinde müşteri memnuniyeti yer alır. Alım, satım, kiralama ve inşaat süreçlerinde beklentilerinizi dinler, seçenekleri açıkça paylaşır ve doğru bilgiyle karar vermenize destek oluruz.</p>
				</div>
			</div>
			<img class="genis-resim" src="<?php echo esc_url( get_template_directory_uri() . '/assets/cankaya-aksam.webp' ); ?>" alt="Çankaya Gayrimenkul İnşaat tanıtım görseli: satılık ve kiralık daire, satılık arsa, proje takibi, 0555 677 40 30" width="1640" height="720" loading="lazy">
		<?php endif; ?>
	</div></section>
	<?php
endwhile;
cyt_bolum_hakkimizda();
cyt_bolum_haber();
cyt_bolum_yorumlar();
cyt_bolum_cagri();
cyt_bolum_yazilar();
get_footer();
