<?php
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	cyt_sayfa_basligi( get_the_title() );
	?>
	<section class="bolum"><div class="kap sss">
		<?php
		// Sayfaya "Ayrıntılar" blokları eklenirse onlar, eklenmezse aşağıdaki hazır sorular görünür.
		if ( '' !== trim( get_the_content() ) ) {
			the_content();
		} else {
			$sorular = array(
				'Hangi hizmetleri veriyorsunuz?'                              => 'İnşaat, arsa alım satımı, satış, alım ve kiralama.',
				'Ofisiniz nerede?'                                            => CYT_ADRES . '.',
				'Hangi saatlerde açıksınız?'                                  => CYT_SAAT . ' arasında.',
				'Mülkümü satmak veya kiraya vermek için ne yapmalıyım?'       => '"Mülkünüzü Satalım" sayfasındaki formu doldurun ya da telefonla arayın.',
				'İlandaki mülkü görmek istiyorum, nasıl randevu alırım?'      => 'İlan sayfasındaki WhatsApp düğmesinden yazın veya telefonla arayın; uygun bir zaman belirleyelim.',
			);
			$ilk     = true;
			foreach ( $sorular as $s => $c ) {
				echo '<details' . ( $ilk ? ' open' : '' ) . '><summary>' . esc_html( $s ) . '</summary><p>' . esc_html( $c ) . '</p></details>';
				$ilk = false;
			}
		}
		?>
	</div></section>
	<?php
endwhile;
cyt_bolum_cagri();
get_footer();
