<?php
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	cyt_sayfa_basligi( get_the_title() );
	?>
	<section class="bolum"><div class="kap">
		<div class="iki insaat-giris"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/galeri/yapim-4-yan-cephe.webp' ); ?>" alt="Meram Alakova’daki projemizin yapım aşaması, iskele ve cephe" width="1600" height="893">
		<div class="yazi-ic">
			<?php cyt_baslik( 'Kat karşılığı inşaat', 'Arsanızı birlikte değerlendirelim' ); ?>
			<p>Meram ve Konya’da kat karşılığı inşaat yapıyoruz. Bu yöntemde arsa sahibi arsasını verir, binayı inşaat firması yapar. Bina bitince daire ve dükkanlar, baştan anlaşılan paya göre arsa sahibi ile firma arasında bölüşülür.</p>
			<?php the_content(); ?>
			<p class="dugmeler"><a class="btn btn-k" href="#arsa-bilgileri">Arsa bilgilerini gönderin</a><a class="btn btn-s" href="tel:<?php echo esc_attr( CYT_TEL ); ?>">Arayın</a></p>
		</div></div>
	</div></section>
	<section class="bolum krem"><div class="kap">
		<h2 class="ara-baslik">Arsanızı satmak mı, kat karşılığı vermek mi?</h2>
		<div class="iki secenek">
			<div>
				<h3><?php cyt_ciz( 'kat' ); ?>Kat karşılığı</h3>
				<ul>
					<li>Arsanızın karşılığını daire veya dükkan olarak alırsınız.</li>
					<li>Karşılığı almak için binanın bitmesini beklersiniz.</li>
					<li>Payınız arsanın konumuna, imar hakkına ve yapılacak binaya göre belirlenir.</li>
				</ul>
			</div>
			<div>
				<h3><?php cyt_ciz( 'arsa' ); ?>Arsa satışı</h3>
				<ul>
					<li>Arsanızın karşılığını para olarak alırsınız.</li>
					<li>İnşaat sürecini beklemezsiniz.</li>
					<li>Arsa alıp satıyoruz; satmak isterseniz de bize yazabilirsiniz.</li>
				</ul>
			</div>
		</div>
	</div></section>
	<section class="bolum" id="arsa-bilgileri"><div class="kap dar">
		<p>İlk değerlendirme için aşağıdaki bilgiler yeterlidir. Bilmediğiniz alanı boş bırakın.</p>
		<form class="form kart-form" id="arsa-formu" data-giris="Merhaba, arsamla ilgili bilgi bırakıyorum." hidden>
			<h2>Arsa bilgileri</h2>
			<div class="ikili">
				<?php
				cyt_form_kutu( 'a-ad', 'Adınız soyadınız', 'autocomplete="name" required' );
				cyt_form_secim( 'a-istek', 'İsteğiniz', array( 'Kat karşılığı vermek', 'Satmak', 'Henüz karar vermedim' ) );
				cyt_form_kutu( 'a-ilce', 'İlçe' );
				cyt_form_kutu( 'a-mahalle', 'Mahalle', 'required' );
				cyt_form_kutu( 'a-ada', 'Ada', 'inputmode="numeric"' );
				cyt_form_kutu( 'a-parsel', 'Parsel', 'inputmode="numeric"' );
				cyt_form_kutu( 'a-alan', 'Alan (m²)', 'inputmode="numeric"' );
				cyt_form_secim( 'a-tapu', 'Tapu durumu', array( 'Bilmiyorum', 'Müstakil', 'Hisseli' ) );
				?>
			</div>
			<label for="a-not">İmar durumu veya eklemek istedikleriniz</label>
			<textarea id="a-not" data-etiket="Not" rows="4"></textarea>
			<button class="btn btn-wa" type="submit">WhatsApp’ta aç</button>
			<p class="not">Bilgileriniz bu sitede saklanmaz. WhatsApp açılır, mesajı oradan siz gönderirsiniz.</p>
			<?php cyt_kvkk_not(); ?>
		</form>
		<noscript><p><a class="btn btn-wa" href="<?php echo esc_url( cyt_wa( 'Merhaba, arsam için kat karşılığı inşaat hakkında görüşmek istiyorum.' ) ); ?>">WhatsApp’tan yazın</a></p></noscript>
	</div></section>
	<section class="bolum liste-bilgi"><div class="kap sss">
		<h2 class="ara-baslik">Arsa sahiplerinin sorduğu sorular</h2>
		<details open><summary>Kat karşılığı oranı yüzde kaçtır?</summary><p>Tek bir oran yoktur. Arsanın konumu, büyüklüğü, cephesi, imar hakkı ve yapım maliyeti oranı belirler. Bilgilerinizi görmeden oran söylemek doğru olmaz.</p></details>
		<details><summary>Arsamın imar durumunu nasıl öğrenirim?</summary><p>İmar durumunu arsanın bağlı olduğu belediyeden öğrenebilirsiniz. Meram’daki arsalar için adres Meram Belediyesi’dir. Ada ve parsel numarası tapuda yazar.</p></details>
		<details><summary>Arsam hisseliyse ne yapmalıyım?</summary><p>Formda tapu durumunu “Hisseli” seçin ve diğer hissedarların görüşünü not alanına yazın. Baştan bilmemiz görüşmeyi kolaylaştırır.</p></details>
	</div></section>
	<?php
endwhile;
cyt_bolum_cagri();
get_footer();
