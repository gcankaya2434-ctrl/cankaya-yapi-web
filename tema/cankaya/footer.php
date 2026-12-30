<?php defined( 'ABSPATH' ) || exit; ?>
</main>
<footer class="alt"><div class="kap">
	<div>
		<?php if ( has_custom_logo() ) : ?>
			<div class="marka"><?php the_custom_logo(); ?></div>
		<?php else : ?>
			<strong class="alt-ad">Çankaya Gayrimenkul İnşaat</strong>
		<?php endif; ?>
		<p>Meram Konya’da inşaat, kat karşılığı, arsa alım satımı, satış, alım ve kiralama.</p>
		<?php cyt_sosyal(); ?>
	</div>
	<div>
		<strong>Ofis Adresi</strong>
		<p class="alt-satir"><?php cyt_ciz( 'telefon' ); ?><a href="tel:<?php echo esc_attr( CYT_TEL ); ?>"><?php echo esc_html( CYT_TEL_YAZI ); ?></a></p>
		<p class="alt-satir"><?php cyt_ciz( 'posta' ); ?><a href="mailto:<?php echo esc_attr( antispambot( CYT_EPOSTA ) ); ?>"><?php echo esc_html( antispambot( CYT_EPOSTA ) ); ?></a></p>
		<p class="alt-satir"><?php cyt_ciz( 'konum' ); ?><?php echo esc_html( CYT_ADRES ); ?></p>
		<p class="alt-satir"><?php cyt_ciz( 'saat' ); ?><?php echo esc_html( CYT_SAAT ); ?></p>
		<a class="btn btn-b" href="<?php echo esc_url( cyt_wa( 'Merhaba, bilgi almak istiyorum.' ) ); ?>">WhatsApp’tan yazın</a>
	</div>
	<div>
		<strong>Hızlı Bağlantılar</strong>
		<ul class="baglantilar">
			<?php
			$baglantilar = array(
				'Hakkımızda'          => cyt_sayfa( 'hakkimizda' ),
				'İlanlar'             => cyt_ilan_adres(),
				'Projeler'            => cyt_proje_adres(),
				'Blog'                => cyt_blog_adres(),
				'İletişim'            => cyt_sayfa( 'iletisim' ),
				'Kat Karşılığı İnşaat'      => cyt_sayfa( 'kat-karsiligi-insaat' ),
				'Mülkünüzü Satalım'         => cyt_sayfa( 'mulk-sat' ),
				'Sık Sorulan Sorular' => cyt_sayfa( 'sss' ),
				'Gizlilik ve KVKK'     => get_privacy_policy_url(),
			);
			foreach ( array_filter( $baglantilar ) as $ad => $url ) {
				echo '<li>' . cyt_cizim( 'ok' ) . '<a href="' . esc_url( $url ) . '">' . esc_html( $ad ) . '</a></li>'; // phpcs:ignore WordPress.Security.EscapeOutput -- sabit SVG.
			}
			?>
		</ul>
	</div>
	<?php $son = get_posts( array( 'numberposts' => 2 ) ); ?>
	<?php if ( $son ) : ?>
		<div>
			<strong>Haberler</strong>
			<?php foreach ( $son as $y ) : ?>
				<a class="alt-yazi-kart" href="<?php echo esc_url( get_permalink( $y ) ); ?>">
					<?php echo get_the_post_thumbnail( $y, 'thumbnail', array( 'alt' => '' ) ); ?>
					<span><?php echo esc_html( get_the_title( $y ) ); ?></span>
				</a>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
	<div class="son">© <?php echo esc_html( wp_date( 'Y' ) ); ?> Çankaya Gayrimenkul İnşaat. Tüm hakları saklıdır.
	<?php
	if ( get_option( 'cy_yetki_no' ) ) {
		echo ' Yetki belgesi no: ' . esc_html( get_option( 'cy_yetki_no' ) );
	}
	?>
	</div>
</div></footer>
<button type="button" class="basa" aria-label="Sayfanın başına dön" hidden><?php cyt_ciz( 'yukari' ); ?></button>
<?php cyt_sohbet(); ?>
<?php wp_footer(); ?>
</body>
</html>
