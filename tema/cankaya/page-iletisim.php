<?php
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	cyt_sayfa_basligi( get_the_title() );
	?>
	<section class="bolum"><div class="kap iki">
		<div>
			<?php cyt_baslik( 'İletişim', 'Sorularınız için buradayız', 'Telefonla arayın, WhatsApp’tan yazın veya ofisimize gelin.' ); ?>
			<ul class="bilgi-liste">
				<li><span><?php cyt_ciz( 'konum' ); ?></span><div><strong>Ofis</strong><a href="https://www.google.com/maps/search/?api=1&amp;query=<?php echo rawurlencode( CYT_ADRES ); ?>"><?php echo esc_html( CYT_ADRES ); ?></a></div></li>
				<li><span><?php cyt_ciz( 'telefon' ); ?></span><div><strong>Telefon</strong><a href="tel:<?php echo esc_attr( CYT_TEL ); ?>"><?php echo esc_html( CYT_TEL_YAZI ); ?></a></div></li>
				<li><span><?php cyt_ciz( 'posta' ); ?></span><div><strong>E-posta</strong><a href="mailto:<?php echo esc_attr( antispambot( CYT_EPOSTA ) ); ?>"><?php echo esc_html( antispambot( CYT_EPOSTA ) ); ?></a></div></li>
				<li><span><?php cyt_ciz( 'mesaj' ); ?></span><div><strong>WhatsApp</strong><a href="<?php echo esc_url( cyt_wa( 'Merhaba, bilgi almak istiyorum.' ) ); ?>">Mesaj yazın</a></div></li>
				<li><span><?php cyt_ciz( 'saat' ); ?></span><div><strong>Çalışma Saatleri</strong><?php echo esc_html( CYT_SAAT ); ?></div></li>
			</ul>
			<?php cyt_sosyal( 'buyuk' ); ?>
		</div>
		<form class="form" id="iletisim-formu" action="<?php echo esc_url( 'https://wa.me/' . ltrim( CYT_TEL, '+' ) ); ?>" method="get">
			<h2>Bize mesaj gönderin</h2>
			<div class="ikili">
				<div><label for="f-ad">Adınız</label><input id="f-ad" data-etiket="Ad" autocomplete="given-name" required pattern=".*\S.*"></div>
				<div><label for="f-soyad">Soyadınız</label><input id="f-soyad" data-etiket="Soyad" autocomplete="family-name" required pattern=".*\S.*"></div>
				<div><label for="f-tel">Telefonunuz</label><input id="f-tel" type="tel" inputmode="tel" data-etiket="Telefon" autocomplete="tel" placeholder="05xx xxx xx xx" required pattern="(?:[ +\(\)\-]*[0-9]){10,13}[ \)]*" title="Alan koduyla yazın, yalnız rakam"></div>
				<div><label for="f-konu">Hizmet</label><select id="f-konu" data-etiket="Konu" required>
					<option value="" disabled selected>Seçiniz</option>
					<?php foreach ( array_keys( cyt_konular() ) as $konu ) : ?>
						<option><?php echo esc_html( $konu ); ?></option>
					<?php endforeach; ?>
				</select></div>
			</div>
			<label for="f-mesaj">Mesajınız</label>
			<textarea id="f-mesaj" name="text" data-etiket="Mesaj" rows="5" required></textarea>
			<p class="not">Bütün alanları doldurun.</p>
			<p class="yol-bas">Nasıl göndermek istersiniz?</p>
			<div class="yollar">
				<button class="btn btn-wa" type="submit"><?php cyt_ciz( 'mesaj' ); ?>WhatsApp ile Gönder</button>
				<button class="btn btn-k" type="submit" value="eposta"><?php cyt_ciz( 'posta' ); ?>E-posta ile Gönder</button>
			</div>
			<p class="not">Mesajınız bu sitede saklanmaz. WhatsApp ya da e-posta uygulamanız açılır, gönder tuşuna siz basarsınız. E-posta açılmazsa <strong><?php echo esc_html( antispambot( CYT_EPOSTA ) ); ?></strong> adresine yazın.</p>
		</form>
	</div></section>
	<div class="kap"><iframe class="harita" title="Ofis konumu" loading="lazy" src="https://www.google.com/maps?q=<?php echo rawurlencode( CYT_ADRES ); ?>&amp;output=embed"></iframe>
	<?php the_content(); ?></div>
	<?php
endwhile;
get_footer();
