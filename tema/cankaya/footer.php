<?php defined( 'ABSPATH' ) || exit; ?>
</main>
<footer class="alt"><div class="kap">
	<div><strong>Çankaya Gayrimenkul İnşaat</strong><?php echo esc_html( CYT_ADRES ); ?><br><?php echo esc_html( CYT_SAAT ); ?></div>
	<div><strong>Hizmetler</strong><ul><li>İnşaat</li><li>Arsa alım satımı</li><li>Satış ve alım</li><li>Kiralama</li></ul></div>
	<div><strong>İletişim</strong><ul><li><a href="tel:<?php echo esc_attr( CYT_TEL ); ?>"><?php echo esc_html( CYT_TEL_YAZI ); ?></a></li><li><a href="<?php echo esc_url( cyt_sayfa( 'iletisim' ) ); ?>">İletişim sayfası</a></li></ul><?php cyt_sosyal(); ?></div>
	<div class="son">© <?php echo esc_html( wp_date( 'Y' ) ); ?> Çankaya Gayrimenkul İnşaat
	<?php
	if ( get_option( 'cy_yetki_no' ) ) {
		echo ' | Yetki belgesi no: ' . esc_html( get_option( 'cy_yetki_no' ) );
	}
	?>
	</div>
</div></footer>
<?php cyt_sohbet(); ?>
<?php wp_footer(); ?>
</body>
</html>
