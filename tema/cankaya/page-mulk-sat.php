<?php
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	cyt_sayfa_basligi( 'Mülkünüzü satalım veya kiraya verelim' );
	?>
	<section class="bolum"><div class="kap dar">
		<p>Meram ve Konya’da evinizi, dükkanınızı veya arsanızı satmak; evinizi veya dükkanınızı kiraya vermek için formu doldurun. Ada, parsel, alan ve tapu durumu bilgileri elinizdeyse not alanına ekleyin.</p>
		<?php the_content(); ?>
		<form class="form kart-form" id="mulk-formu" data-giris="Merhaba, mülkümle ilgili bilgi bırakıyorum." hidden>
			<h2>Kişisel bilgiler</h2>
			<div class="ikili">
				<?php
				cyt_form_kutu( 'm-ad', 'Adınız', 'autocomplete="given-name" required' );
				cyt_form_kutu( 'm-soyad', 'Soyadınız', 'autocomplete="family-name"' );
				cyt_form_secim( 'm-iliski', 'Mülkle ilişkiniz', array( 'Mal sahibiyim', 'Vekil veya yetkiliyim', 'Diğer' ) );
				cyt_form_secim( 'm-nereden', 'Bize nereden ulaştınız?', array( 'Google', 'Facebook', 'Instagram', 'Tabela', 'Tanıdık', 'Diğer' ) );
				?>
			</div>
			<h2>Mülk bilgileri</h2>
			<div class="ikili">
				<?php
				cyt_form_secim( 'm-islem', 'Ne yapmak istiyorsunuz?', array( 'Satmak', 'Kiraya vermek' ) );
				cyt_form_secim( 'm-tur', 'Mülk türü', array( 'Daire', 'Dükkan', 'Arsa', 'Diğer' ) );
				cyt_form_kutu( 'm-ilce', 'İlçe' );
				cyt_form_kutu( 'm-mahalle', 'Mahalle', 'required' );
				cyt_form_kutu( 'm-alan', 'Alan (m²)', 'inputmode="numeric"' );
				cyt_form_kutu( 'm-oda', 'Oda sayısı' );
				cyt_form_kutu( 'm-yas', 'Bina yaşı', 'inputmode="numeric"' );
				cyt_form_kutu( 'm-fiyat', 'Beklediğiniz fiyat (TL)', 'inputmode="numeric"' );
				?>
			</div>
			<label for="m-not">Eklemek istedikleriniz</label>
			<textarea id="m-not" data-etiket="Not" rows="4"></textarea>
			<button class="btn btn-wa" type="submit">WhatsApp’ta aç</button>
			<p class="not">Bilgileriniz bu sitede saklanmaz. WhatsApp açılır, mesajı oradan siz gönderirsiniz.</p>
			<?php cyt_kvkk_not(); ?>
		</form>
		<noscript><p><a class="btn btn-wa" href="<?php echo esc_url( cyt_wa( 'Merhaba, mülkümü satmak veya kiraya vermek istiyorum.' ) ); ?>">WhatsApp’tan yazın</a></p></noscript>
	</div></section>
	<?php
endwhile;
get_footer();
