<?php
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	cyt_sayfa_basligi( 'Mülkünüzü satalım veya kiraya verelim' );
	$secim = function ( $id, $etiket, $secenekler ) {
		printf( '<div><label for="%1$s">%2$s</label><select id="%1$s" data-etiket="%2$s">', esc_attr( $id ), esc_attr( $etiket ) );
		foreach ( $secenekler as $s ) {
			echo '<option>' . esc_html( $s ) . '</option>';
		}
		echo '</select></div>';
	};
	$kutu  = function ( $id, $etiket, $ek = '' ) {
		printf( '<div><label for="%1$s">%2$s</label><input id="%1$s" data-etiket="%2$s" %3$s></div>', esc_attr( $id ), esc_attr( $etiket ), $ek ); // phpcs:ignore WordPress.Security.EscapeOutput -- $ek aşağıdaki sabit metinlerdir.
	};
	?>
	<section class="bolum"><div class="kap dar">
		<p>Meram ve Konya’da evinizi, dükkanınızı veya arsanızı satmak; evinizi veya dükkanınızı kiraya vermek için formu doldurun. Ada, parsel, alan ve tapu durumu bilgileri elinizdeyse not alanına ekleyin.</p>
		<?php the_content(); ?>
		<form class="form kart-form" id="mulk-formu" hidden>
			<h2>Kişisel bilgiler</h2>
			<div class="ikili">
				<?php
				$kutu( 'm-ad', 'Adınız', 'autocomplete="given-name" required' );
				$kutu( 'm-soyad', 'Soyadınız', 'autocomplete="family-name"' );
				$secim( 'm-iliski', 'Mülkle ilişkiniz', array( 'Mal sahibiyim', 'Vekil veya yetkiliyim', 'Diğer' ) );
				$secim( 'm-nereden', 'Bize nereden ulaştınız?', array( 'Google', 'Facebook', 'Instagram', 'Tabela', 'Tanıdık', 'Diğer' ) );
				?>
			</div>
			<h2>Mülk bilgileri</h2>
			<div class="ikili">
				<?php
				$secim( 'm-islem', 'Ne yapmak istiyorsunuz?', array( 'Satmak', 'Kiraya vermek' ) );
				$secim( 'm-tur', 'Mülk türü', array( 'Daire', 'Dükkan', 'Arsa', 'Diğer' ) );
				$kutu( 'm-ilce', 'İlçe' );
				$kutu( 'm-mahalle', 'Mahalle', 'required' );
				$kutu( 'm-alan', 'Alan (m²)', 'inputmode="numeric"' );
				$kutu( 'm-oda', 'Oda sayısı' );
				$kutu( 'm-yas', 'Bina yaşı', 'inputmode="numeric"' );
				$kutu( 'm-fiyat', 'Beklediğiniz fiyat (TL)', 'inputmode="numeric"' );
				?>
			</div>
			<label for="m-not">Eklemek istedikleriniz</label>
			<textarea id="m-not" data-etiket="Not" rows="4"></textarea>
			<button class="btn btn-wa" type="submit">WhatsApp’ta aç</button>
			<p class="not">Bilgileriniz bu sitede saklanmaz. WhatsApp açılır, mesajı oradan siz gönderirsiniz.</p>
		</form>
		<noscript><p><a class="btn btn-wa" href="<?php echo esc_url( cyt_wa( 'Merhaba, mülkümü satmak veya kiraya vermek istiyorum.' ) ); ?>">WhatsApp’tan yazın</a></p></noscript>
	</div></section>
	<?php
endwhile;
get_footer();
