<?php
/**
 * Ana sayfa ve iç sayfaların ortak bölümleri.
 */
defined( 'ABSPATH' ) || exit;

/** Küçük üst yazı, başlık ve açıklama. Başlıkta [[...]] arası vurgulanır. */
function cyt_baslik( $ust, $baslik, $metin = '' ) {
	echo '<div class="bolum-bas">';
	echo '<p class="kicker">' . cyt_cizim( 'ev' ) . esc_html( $ust ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput -- sabit SVG.
	echo '<h2>' . wp_kses( str_replace( array( '[[', ']]' ), array( '<em>', '</em>' ), $baslik ), array( 'em' => array() ) ) . '</h2>';
	if ( $metin ) {
		echo '<p class="bolum-metin">' . esc_html( $metin ) . '</p>';
	}
	echo '</div>';
}

/** İç sayfaların koyu başlık alanı ve sayfa yolu. */
function cyt_sayfa_basligi( $baslik, $ara = array() ) {
	?>
	<div class="sayfa-ust"><div class="kap">
		<h1><?php echo esc_html( $baslik ); ?></h1>
		<nav class="yol" aria-label="Sayfa yolu">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Ana Sayfa</a>
			<?php foreach ( $ara as $ad => $url ) : ?>
				<span aria-hidden="true">/</span> <a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $ad ); ?></a>
			<?php endforeach; ?>
			<span aria-hidden="true">/</span> <span><?php echo esc_html( $baslik ); ?></span>
		</nav>
		<?php cyt_yol_semasi( $baslik, $ara ); ?>
	</div></div>
	<?php
}

/** Yatay kayan şerit. Oklar ve noktalar tema.js ile gelir; JavaScript yoksa parmakla kayar. */
function cyt_kayar_basla( $sinif, $etiket ) {
	printf( '<div class="kayar %s"><div class="kayar-ic" tabindex="0" role="group" aria-label="%s">', esc_attr( $sinif ), esc_attr( $etiket ) );
}
function cyt_kayar_bitir() {
	echo '</div><div class="kayar-dugme" hidden><button type="button" class="geri" aria-label="Geri">' . cyt_cizim( 'geri' ) . '</button><span class="noktalar"></span><button type="button" class="ileri" aria-label="İleri">' . cyt_cizim( 'ok' ) . '</button></div></div>'; // phpcs:ignore WordPress.Security.EscapeOutput -- sabit SVG.
}

function cyt_kategoriler() {
	// Kartlar panelden gelir (Yazılar > Kategoriler). Kendiliğinden oluşan kategoriler sayılmaz;
	// kişinin eklediği kategori yoksa bölüm basılmaz.
	$hazir = array( 'emlak-haberleri', 'mahalle-rehberi', 'uncategorized' );
	$liste = array();
	foreach ( get_categories( array( 'hide_empty' => false, 'exclude' => array( (int) get_option( 'default_category' ) ) ) ) as $k ) {
		if ( ! in_array( $k->slug, $hazir, true ) ) {
			$liste[] = array( $k->name, get_category_link( $k ), 'ev', $k->description ? $k->description : cyt_bas_harf( $k->name ) . ' yazıları.' );
		}
	}
	if ( ! $liste ) {
		return;
	}
	?>
	<section class="bolum"><div class="kap">
		<?php cyt_baslik( 'Kategoriler', 'Kategorinizi seçin', 'İlgilendiğiniz konuyu seçin.' ); ?>
		<?php cyt_kayar_basla( 'kategori', 'Kategoriler' ); ?>
			<?php foreach ( $liste as $k ) : ?>
				<a href="<?php echo esc_url( $k[1] ); ?>">
					<?php cyt_ciz( $k[2] ); ?>
					<h3><?php echo esc_html( $k[0] ); ?></h3>
					<p><?php echo esc_html( $k[3] ); ?></p>
				</a>
			<?php endforeach; ?>
		<?php cyt_kayar_bitir(); ?>
	</div></section>
	<?php
}

function cyt_bolgeler() {
	$mahalleler = cyt_mahalleler();
	if ( ! $mahalleler ) {
		return;
	}
	?>
	<section class="bolum"><div class="kap">
		<?php cyt_baslik( 'Bölgeler', 'Mahalleye göre ilanlar', 'İlanımız bulunan mahalleler.' ); ?>
		<?php cyt_kayar_basla( 'bolge', 'Mahalleler' ); ?>
			<?php foreach ( $mahalleler as $ad => $m ) : ?>
				<a href="<?php echo esc_url( cyt_ilan_adres( array( 'mahalle' => $ad ) ) ); ?>">
					<?php echo $m[1] ? get_the_post_thumbnail( $m[1], 'medium_large', array( 'alt' => '' ) ) : ''; ?>
					<span><strong><?php echo esc_html( $ad ); ?></strong><?php echo (int) $m[0]; ?> ilan</span>
				</a>
			<?php endforeach; ?>
		<?php cyt_kayar_bitir(); ?>
	</div></section>
	<?php
}

/** Özelleştirmede seçilen fotoğraf; seçilmediyse temanın çizimi. */
function cyt_foto( $ayar, $cizim, $alt ) {
	$id = (int) get_theme_mod( $ayar );
	if ( $id && wp_attachment_is_image( $id ) ) {
		echo wp_get_attachment_image( $id, 'medium_large', false, array( 'loading' => 'lazy' ) );
		return;
	}
	$yol   = get_template_directory_uri() . '/assets/' . $cizim;
	$kucuk = str_replace( '.webp', '-k.webp', $cizim );
	$kume  = '';
	// Telefona küçük kopya gider.
	if ( $kucuk !== $cizim && is_file( get_template_directory() . '/assets/' . $kucuk ) ) {
		$en   = wp_getimagesize( get_template_directory() . '/assets/' . $cizim );
		$kk   = wp_getimagesize( get_template_directory() . '/assets/' . $kucuk );
		$kume = sprintf( ' srcset="%s %dw, %s %dw" sizes="(max-width:600px) 55vw, 360px"', esc_url( get_template_directory_uri() . '/assets/' . $kucuk ), $kk[0], esc_url( $yol ), $en[0] );
	}
	printf( '<img src="%s"%s alt="%s" width="600" height="600" loading="lazy">', esc_url( $yol ), $kume, esc_attr( $alt ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- $kume yukarıda kaçırıldı.
}

function cyt_bolum_hakkimizda() {
	$oran = cyt_ayar( 'oran_sayi' );
	?>
	<section class="bolum hakkimizda"><div class="kap">
		<div class="kolaj">
			<div class="kolaj-1"><?php cyt_foto( 'cyt_foto1', 'bina-aksam-dik.webp', 'Çankaya İnşaat projesinin akşam görünümü' ); ?></div>
			<div class="kolaj-2"><?php cyt_foto( 'cyt_foto2', 'anahtar-teslim.webp', '' ); ?></div>
			<?php if ( $oran ) : ?>
				<p class="rozet-ev"><strong><?php echo esc_html( $oran ); ?></strong><?php echo esc_html( cyt_bas_harf( cyt_ayar( 'oran_yazi' ) ) ); ?></p>
			<?php endif; ?>
		</div>
		<div>
			<?php cyt_baslik( 'Hakkımızda', 'Doğru gayrimenkule ulaşmanız için yanınızdayız', (string) get_theme_mod( 'cyt_hakkimizda_metin', cyt_hakkimizda_metni() ) ); ?>
			<ul class="ozet-liste">
				<?php
				foreach ( array( 'insaat' => 'İnşaat ve kat karşılığı', 'arsa' => 'Arsa alım satımı', 'satilik' => 'Satış ve alım', 'anahtar' => 'Kiralama' ) as $i => $ad ) {
					echo '<li><span>' . cyt_cizim( $i ) . '</span>' . esc_html( $ad ) . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput -- sabit SVG.
				}
				?>
			</ul>
			<?php if ( ! is_page( 'hakkimizda' ) ) : ?>
				<a class="btn btn-c" href="<?php echo esc_url( cyt_sayfa( 'hakkimizda' ) ); ?>">Devamını okuyun</a>
			<?php else : ?>
				<a class="btn btn-c" href="<?php echo esc_url( cyt_sayfa( 'iletisim' ) ); ?>">Bize ulaşın</a>
			<?php endif; ?>
		</div>
	</div></section>
	<?php
}

function cyt_bolum_hizmetler() {
	$hizmetler = array(
		array( 'insaat', 'İnşaat', 'Arsanızın ve inşaat projenizin değerlendirilmesi için görüşelim.', cyt_sayfa( 'insaat' ) ),
		array( 'kat', 'Kat karşılığı inşaat', 'Arsanızı kat karşılığı değerlendirmek için bilgilerinizi gönderin, görüşelim.', cyt_sayfa( 'kat-karsiligi-insaat' ) ),
		array( 'arsa', 'Arsa alım satımı', 'Arsa alıp satıyoruz. Satılık arsalarımızı inceleyin veya arsanız için bize yazın.', cyt_terim_adres( 'emlak_turu', 'arsa' ) ),
		array( 'satilik', 'Satış', 'Eviniz, dükkanınız veya arsanızın satış sürecini birlikte yürütelim.', cyt_sayfa( 'mulk-sat' ) ),
		array( 'alim', 'Alım', 'Bütçenize ve tercih ettiğiniz bölgeye uygun seçenekleri birlikte değerlendirelim.', cyt_ilan_adres() ),
		array( 'anahtar', 'Kiralama', 'Kiralık arayışınızda ve evinizi veya dükkanınızı kiraya verirken yanınızdayız.', cyt_terim_adres( 'islem', 'kiralik' ) ),
	);
	?>
	<section class="bolum koyu santiye"><div class="kap">
		<?php cyt_baslik( 'Hizmetlerimiz', '[[Emlak ve inşaat]] hizmetlerimiz', 'Alım, satım, kiralama ve inşaat süreçlerinizde kurumsal destek.' ); ?>
		<?php cyt_kayar_basla( 'hizmetler', 'Hizmetler' ); ?>
			<?php foreach ( $hizmetler as $h ) : ?>
				<a href="<?php echo esc_url( $h[3] ); ?>">
					<?php cyt_ciz( $h[0] ); ?>
					<h3><?php echo esc_html( $h[1] ); ?></h3>
					<p><?php echo esc_html( $h[2] ); ?></p>
				</a>
			<?php endforeach; ?>
		<?php cyt_kayar_bitir(); ?>
	</div></section>
	<?php
}

function cyt_bolum_neden() {
	$nedenler = array(
		array( 'konum', 'Yerel ofis', 'Meram Alakova’da, Çamlıca Caddesi’ndeyiz.' ),
		array( 'saat', 'Her gün açık', 'Her gün 09.00 - 19.00 arasında ulaşabilirsiniz.' ),
		array( 'insaat', 'Emlak ve inşaat bir arada', 'Arsa, daire, dükkan ve inşaat hizmetlerini tek çatı altında sunuyoruz.' ),
		array( 'mesaj', 'Doğrudan iletişim', 'Telefon ve WhatsApp üzerinden bize doğrudan ulaşabilirsiniz.' ),
	);
	?>
	<section class="bolum neden"><div class="kap">
		<div>
			<?php cyt_baslik( 'Neden Çankaya?', 'Bilişim, inşaat ve gayrimenkulde 30 yıla yakın deneyim' ); ?>
			<p>1997 yılından bu yana bilişim, inşaat ve gayrimenkul alanında edindiğimiz birikimi, güven ve özen anlayışıyla sizlere sunuyoruz. Farklı lokasyonlardaki çeşitli projelere, kimi zaman sürecin tamamını üstlenerek, kimi zaman belirli aşamalarında yer alarak katkı sağladık.</p>
			<p>Alım, satım, kiralama ve inşaat süreçlerinizi yüz yüze görüşmek için sizi Meram Alakova’daki ofisimize bekliyoruz.</p>
		</div>
		<ul class="dortlu">
			<?php foreach ( $nedenler as $n ) : ?>
				<li><?php cyt_ciz( $n[0] ); ?><h3><?php echo esc_html( $n[1] ); ?></h3><p><?php echo esc_html( $n[2] ); ?></p></li>
			<?php endforeach; ?>
		</ul>
	</div></section>
	<?php
}

/** Müşteri yorumu eklenene kadar aynı düzende firmanın kendi ilkeleri görünür. */
function cyt_bolum_ilkeler() {
	$ilkeler = array(
		array( 'kisi', 'İnsan odaklı hizmet', 'Beklentilerinizi dinler, ihtiyacınıza uygun seçenekleri birlikte değerlendiririz.' ),
		array( 'mesaj', 'Açık bilgilendirme', 'Alım, satım, kiralama ve inşaat süreçlerinde seçenekleri açıkça paylaşırız.' ),
		array( 'ev', 'Müşteri memnuniyeti', 'Hizmet anlayışımızın merkezinde memnuniyetiniz yer alır.' ),
		array( 'insaat', 'Sektör deneyimi', '1997 yılından bu yana bilişim, inşaat ve gayrimenkul sektöründe hizmet veriyoruz.' ),
	);
	?>
	<section class="bolum yorumlar"><div class="kap">
		<div class="halka" aria-hidden="true"><?php foreach ( $ilkeler as $i ) : ?><span><?php cyt_ciz( $i[0] ); ?></span><?php endforeach; ?></div>
		<div>
			<?php cyt_baslik( 'Hizmet anlayışımız', 'Hizmet ilkelerimiz' ); ?>
			<?php cyt_kayar_basla( 'tekli', 'Hizmet ilkelerimiz' ); ?>
				<?php foreach ( $ilkeler as $i ) : ?>
					<div><h3><?php echo esc_html( $i[1] ); ?></h3><p><?php echo esc_html( $i[2] ); ?></p></div>
				<?php endforeach; ?>
			<?php cyt_kayar_bitir(); ?>
		</div>
	</div></section>
	<?php
}

function cyt_bolum_yorumlar() {
	$yorumlar = post_type_exists( 'cy_yorum' ) ? get_posts( array( 'post_type' => 'cy_yorum', 'numberposts' => 8 ) ) : array();
	if ( ! $yorumlar ) {
		cyt_bolum_ilkeler();
		return;
	}
	?>
	<section class="bolum yorumlar"><div class="kap">
		<div class="halka" aria-hidden="true">
			<?php
			foreach ( array_slice( $yorumlar, 0, 4 ) as $y ) {
				echo '<span>' . ( has_post_thumbnail( $y ) ? get_the_post_thumbnail( $y, 'thumbnail', array( 'alt' => '' ) ) : cyt_cizim( 'kisi' ) ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput -- çekirdek işlevi ve sabit SVG.
			}
			?>
		</div>
		<div>
			<?php cyt_baslik( 'Yorumlar', 'Müşterilerimiz ne diyor?' ); ?>
			<?php cyt_kayar_basla( 'tekli', 'Müşteri yorumları' ); ?>
				<?php foreach ( $yorumlar as $y ) : ?>
					<?php $puan = min( 5, max( 0, (int) get_post_meta( $y->ID, 'cy_puan', true ) ) ); ?>
					<figure>
						<blockquote><?php echo esc_html( wp_strip_all_tags( $y->post_content ) ); ?></blockquote>
						<figcaption>
							<strong><?php echo esc_html( get_the_title( $y ) ); ?></strong>
							<span><?php echo esc_html( (string) get_post_meta( $y->ID, 'cy_alt_baslik', true ) ); ?></span>
							<?php if ( $puan ) : ?><span class="yildiz" role="img" aria-label="5 üzerinden <?php echo (int) $puan; ?>"><?php echo esc_html( str_repeat( '★', $puan ) ); ?></span><?php endif; ?>
						</figcaption>
					</figure>
				<?php endforeach; ?>
			<?php cyt_kayar_bitir(); ?>
		</div>
	</div></section>
	<?php
}

/** Kredi taksit hesabı tarayıcıda yapılır; faiz oranını ziyaretçi girer. */
function cyt_bolum_hesap() {
	if ( ! get_theme_mod( 'cyt_hesap', true ) ) {
		return;
	}
	?>
	<section class="bolum hesap-bolum"><div class="kap">
		<form class="hesap" id="hesap" hidden>
			<h2>Kredi taksit hesaplama</h2>
			<div class="hesap-ic">
				<div>
					<label for="h-tutar">Kredi tutarı (TL)</label>
					<input id="h-tutar" type="number" min="0" step="10000" value="1000000" inputmode="numeric">
					<label for="h-faiz">Aylık faiz oranı (%)</label>
					<input id="h-faiz" type="number" min="0" max="20" step="0.01" inputmode="decimal" placeholder="Bankanızın oranı">
					<label for="h-vade">Vade (ay)</label>
					<input id="h-vade" type="number" min="1" max="360" value="120" inputmode="numeric">
				</div>
				<dl aria-live="polite">
					<dt>Aylık taksit</dt><dd id="h-taksit">Faiz oranını girin</dd>
					<dt>Toplam faiz</dt><dd id="h-toplam-faiz">-</dd>
					<dt>Toplam ödeme</dt><dd id="h-toplam">-</dd>
				</dl>
				<div class="pasta" id="h-pasta"><span><i></i>Ana para</span><span><i></i>Faiz</span></div>
			</div>
			<p class="not">Tahmini hesaplamadır ve konut kredisine göredir; faiz oranını bankanızdan öğrenip yazın. Diğer kredilerde vergi eklenebilir. Banka masrafları ve sigorta dahil değildir; kesin tutarı bankanız bildirir.</p>
		</form>
		<img class="hesap-resim" src="<?php echo esc_url( get_template_directory_uri() . '/assets/maket.webp' ); ?>" alt="" width="800" height="760" loading="lazy">
	</div></section>
	<?php
}

/** E-posta toplamaz; yazılan istek WhatsApp'ta açılır. */
function cyt_bolum_haber() {
	?>
	<section class="haber"><div class="kap">
		<div>
			<p class="kicker"><?php cyt_ciz( 'ev' ); ?>Haberdar olun</p>
			<h2>Talebinizi bize iletin</h2>
			<p>Talebinize uygun gayrimenkulleri sizinle paylaşalım.</p>
		</div>
		<form action="<?php echo esc_url( 'https://wa.me/' . ltrim( CYT_TEL, '+' ) ); ?>" method="get">
			<label class="screen-reader-text" for="haber-metin">Aradığınız mülk</label>
			<input id="haber-metin" name="text" required placeholder="Örn. Alakova’da satılık 3+1">
			<button class="btn btn-k" type="submit">WhatsApp’tan gönder</button>
			<?php cyt_kvkk_not(); ?>
		</form>
	</div></section>
	<?php
}

function cyt_yazi_karti() {
	$kategori = get_the_category();
	$kategori = $kategori && 'uncategorized' !== $kategori[0]->slug && 'genel' !== $kategori[0]->slug ? $kategori[0]->name : '';
	?>
	<a <?php post_class( 'kart yazi-karti' ); ?> href="<?php the_permalink(); ?>">
		<div class="foto">
			<?php echo has_post_thumbnail() ? get_the_post_thumbnail( null, 'medium_large', array( 'alt' => '' ) ) : 'Çankaya Blog'; ?>
			<span class="tarih"><?php echo esc_html( get_the_date() ); ?><?php echo $kategori ? ' | ' . esc_html( $kategori ) : ''; ?></span>
		</div>
		<div class="ic">
			<h3><?php the_title(); ?></h3>
			<span class="devam">Devamını oku <?php cyt_ciz( 'ok' ); ?></span>
		</div>
	</a>
	<?php
}

function cyt_bolum_yazilar() {
	$yazilar = new WP_Query( array( 'posts_per_page' => 6, 'ignore_sticky_posts' => true, 'no_found_rows' => true ) );
	if ( ! $yazilar->have_posts() ) {
		return;
	}
	?>
	<section class="bolum"><div class="kap">
		<?php cyt_baslik( 'Blog', 'Güncel yazılar', 'Emlak, arsa ve inşaat üzerine yazılarımız.' ); ?>
		<?php cyt_kayar_basla( 'yazilar', 'Blog yazıları' ); ?>
			<?php
			while ( $yazilar->have_posts() ) {
				$yazilar->the_post();
				cyt_yazi_karti();
			}
			wp_reset_postdata();
			?>
		<?php cyt_kayar_bitir(); ?>
	</div></section>
	<?php
}

function cyt_bolum_cagri() {
	?>
	<section class="cagri" aria-label="Hızlı seçenekler"><div class="kap">
		<div>
			<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/ikon-ev.webp' ); ?>" alt="" width="110" height="93" loading="lazy">
			<div><h2>Gayrimenkul mü arıyorsunuz?</h2><p>Daire, dükkan ve arsa seçeneklerimizi inceleyin.</p></div>
			<a class="btn btn-s" href="<?php echo esc_url( cyt_ilan_adres() ); ?>">İlanları inceleyin</a>
		</div>
		<div>
			<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/ikon-anahtar.webp' ); ?>" alt="" width="110" height="110" loading="lazy">
			<div><h2>Mülkünüzü mü satacaksınız?</h2><p>Eviniz, dükkanınız veya arsanız için bilgilerinizi iletin.</p></div>
			<a class="btn btn-s" href="<?php echo esc_url( cyt_sayfa( 'mulk-sat' ) ); ?>">Mülkünüzü satalım</a>
		</div>
	</div></section>
	<?php
}

/** Sosyal medyada yayınlananlar: site kartı biçiminde, büyütme penceresinde açılır. Panelden kapatılabilir. */
function cyt_bolum_paylasimlar( $adet = 4 ) {
	if ( ! function_exists( 'cy_paylasim_acik' ) || ! cy_paylasim_acik() ) {
		return;
	}
	$liste = get_posts( array( 'post_type' => 'cy_paylasim', 'numberposts' => $adet ) );
	if ( ! $liste ) {
		return;
	}
	?>
	<section class="bolum paylasimlar"><div class="kap">
		<div class="orta"><?php cyt_baslik( 'Sosyal medya', 'Son paylaşımlarımız', 'Instagram ve Facebook sayfalarımızda yayınladıklarımız.' ); ?></div>
		<div class="izgara dortlu-izgara"><?php array_map( 'cyt_paylasim_karti', $liste ); ?></div>
		<div class="takip"><p>Bizi takip edin</p><?php cyt_sosyal( 'buyuk' ); ?></div>
	</div></section>
	<?php
}

function cyt_paylasim_karti( $p ) {
	$baslik = get_the_title( $p );
	$etiket = (string) get_post_meta( $p->ID, 'cy_etiket', true );
	$metin  = (string) get_post_meta( $p->ID, 'cy_metin', true );
	$ig     = (string) get_post_meta( $p->ID, 'cy_instagram', true );
	$video  = (string) get_post_meta( $p->ID, 'cy_video_dosya', true );
	$foto   = cyt_fotograflar( $p->ID );
	if ( ! $foto ) {
		return;
	}
	?>
	<div class="kart paylasim">
		<div class="foto">
			<?php if ( $video ) : ?>
				<a class="kare" href="<?php echo esc_url( $video ); ?>" data-video data-baslik="<?php echo esc_attr( $baslik ); ?>"><?php echo wp_get_attachment_image( $foto[0], 'medium_large', false, array( 'alt' => $baslik, 'loading' => 'lazy' ) ); ?><span class="oynat"><?php cyt_ciz( 'oynat' ); ?></span></a>
				<?php
			else :
				foreach ( $foto as $i => $f ) {
					cyt_kare( $f, $baslik, $i + 1 ); // İlki kapaktır, diğerleri büyütme penceresinde gezilir.
				}
			endif;
			?>
		</div>
		<div class="ic">
			<?php if ( $etiket ) : ?><span class="etiket"><?php echo esc_html( $etiket ); ?></span><?php endif; ?>
			<h3><?php echo esc_html( $baslik ); ?></h3>
			<?php if ( $metin ) : ?><p class="paylasim-metin"><?php echo esc_html( $metin ); ?></p><?php endif; ?>
			<div class="kart-alt">
				<a class="btn btn-k kare-ac" href="<?php echo esc_url( $video ? $video : (string) wp_get_attachment_image_url( $foto[0], 'full' ) ); ?>"><?php if ( $video ) { cyt_ciz( 'oynat' ); } echo $video ? 'Videoyu izle' : ( count( $foto ) > 1 ? 'İncele (' . (int) count( $foto ) . ')' : 'Büyüt' ); ?><span class="screen-reader-text">: <?php echo esc_html( $baslik ); ?></span></a>
				<?php if ( $ig ) : ?>
					<span class="sosyal"><a class="ag-instagram" href="<?php echo esc_url( $ig ); ?>" aria-label="<?php echo esc_attr( $baslik . ', Instagram’da aç' ); ?>" rel="noopener"><?php echo cyt_simge( 'instagram' ); // phpcs:ignore WordPress.Security.EscapeOutput -- sabit SVG. ?></a></span>
				<?php endif; ?>
			</div>
		</div>
	</div>
	<?php
}

/** WhatsApp formlarının alanları: etiket hem görünür hem mesaja yazılır. */
function cyt_form_secim( $id, $etiket, $secenekler ) {
	printf( '<div><label for="%1$s">%2$s</label><select id="%1$s" data-etiket="%2$s">', esc_attr( $id ), esc_attr( $etiket ) );
	foreach ( $secenekler as $s ) {
		echo '<option>' . esc_html( $s ) . '</option>';
	}
	echo '</select></div>';
}
function cyt_form_kutu( $id, $etiket, $ek = '' ) {
	printf( '<div><label for="%1$s">%2$s</label><input id="%1$s" data-etiket="%2$s" %3$s></div>', esc_attr( $id ), esc_attr( $etiket ), $ek ); // phpcs:ignore WordPress.Security.EscapeOutput -- $ek şablonlardaki sabit metinlerdir.
}
