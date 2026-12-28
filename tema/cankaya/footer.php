<?php defined( 'ABSPATH' ) || exit; ?>
</main>
<footer class="alt"><div class="kap">
	<div><strong>Çankaya Gayrimenkul İnşaat</strong><?php echo esc_html( CYT_ADRES ); ?><br><?php echo esc_html( CYT_SAAT ); ?></div>
	<div><strong>Hizmetler</strong><ul><li>Satış ve alım</li><li>Kiralama</li><li>Arsa alım satımı</li><li>İnşaat</li></ul></div>
	<div><strong>İletişim</strong><ul><li><a href="tel:<?php echo esc_attr( CYT_TEL ); ?>"><?php echo esc_html( CYT_TEL_YAZI ); ?></a></li><li><a href="<?php echo esc_url( cyt_wa( 'Merhaba, bilgi almak istiyorum.' ) ); ?>">WhatsApp</a></li></ul></div>
	<div class="son">© <?php echo esc_html( wp_date( 'Y' ) ); ?> Çankaya Gayrimenkul İnşaat
	<?php
	if ( get_option( 'cy_yetki_no' ) ) {
		echo ' | Yetki belgesi no: ' . esc_html( get_option( 'cy_yetki_no' ) );
	}
	?>
	</div>
</div></footer>
<?php if ( ! is_singular( 'ilan' ) ) : ?>
<nav class="hizli" aria-label="Hızlı iletişim">
	<a class="btn btn-s" href="tel:<?php echo esc_attr( CYT_TEL ); ?>">Ara</a>
	<a class="btn btn-wa" href="<?php echo esc_url( cyt_wa( 'Merhaba, bilgi almak istiyorum.' ) ); ?>">WhatsApp</a>
</nav>
<?php endif; ?>
<?php wp_footer(); ?>
</body>
</html>
