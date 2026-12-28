<?php
defined( 'ABSPATH' ) || exit;
get_header();
$tel = 'tel:' . CYT_TEL;
?>
<div class="giris kucuk"><div class="kap">
	<h1><?php single_post_title(); ?></h1>
	<p>Telefonla, WhatsApp'tan veya ofisimize gelerek bize ulaşabilirsiniz.</p>
</div></div>

<section class="bolum"><div class="kap">
	<div class="kanallar">
		<a href="<?php echo esc_attr( $tel ); ?>"><span>Telefon</span><?php echo esc_html( CYT_TEL_YAZI ); ?></a>
		<a href="<?php echo esc_url( cyt_wa( 'Merhaba, bilgi almak istiyorum.' ) ); ?>"><span>WhatsApp</span>Mesaj yazın</a>
		<a href="https://www.google.com/maps/search/?api=1&amp;query=<?php echo rawurlencode( CYT_ADRES ); ?>"><span>Ofis</span><?php echo esc_html( CYT_ADRES ); ?></a>
		<div><span>Çalışma saatleri</span><?php echo esc_html( CYT_SAAT ); ?></div>
	</div>

	<div class="iki">
		<form class="form" id="iletisim-formu" action="<?php echo esc_url( 'https://wa.me/' . ltrim( CYT_TEL, '+' ) ); ?>" method="get">
			<h2>Bize yazın</h2>
			<label for="f-ad">Adınız</label>
			<input id="f-ad" autocomplete="name">
			<label for="f-konu">Konu</label>
			<select id="f-konu">
				<?php foreach ( array_keys( cyt_konular() ) as $konu ) : ?>
					<option><?php echo esc_html( $konu ); ?></option>
				<?php endforeach; ?>
			</select>
			<label for="f-mesaj">Mesajınız</label>
			<textarea id="f-mesaj" name="text" rows="5" required></textarea>
			<button class="btn btn-wa" type="submit">WhatsApp'ta aç</button>
			<p class="not">Mesajınız bu sitede saklanmaz. WhatsApp açılır, oradan gönderirsiniz.</p>
		</form>
		<iframe title="Ofis konumu" loading="lazy" src="https://www.google.com/maps?q=<?php echo rawurlencode( CYT_ADRES ); ?>&amp;output=embed"></iframe>
	</div>

	<div class="takip"><h2>Bizi takip edin</h2><?php cyt_sosyal( 'buyuk' ); ?></div>
	<?php
	while ( have_posts() ) {
		the_post();
		the_content();
	}
	?>
</div></section>
<?php
get_footer();
