<?php
defined( 'ABSPATH' ) || exit;
get_header();
$gorsel = get_header_image();
$adet   = post_type_exists( 'ilan' ) ? (int) wp_count_posts( 'ilan' )->publish : 0;
?>
<div class="vitrin">
	<div class="sahne">
		<?php if ( $gorsel ) : ?>
			<img class="secili" src="<?php echo esc_url( $gorsel ); ?>" alt="" width="1200" height="960" fetchpriority="high">
		<?php else : ?>
			<?php
			$yol = get_template_directory_uri() . '/assets/vitrin';
			// İlk açı hemen, diğer ikisi sayfa yüklendikten sonra iner (tema.js).
			foreach ( array( '', '-on', '-sag' ) as $i => $aci ) :
				$kume = $yol . $aci . '-k.webp 800w, ' . $yol . $aci . '.webp 1600w';
				?>
				<img <?php echo $i ? 'data-src' : 'src'; ?>="<?php echo esc_url( $yol . $aci . '.webp' ); ?>" <?php echo $i ? 'data-srcset' : 'srcset'; ?>="<?php echo esc_attr( $kume ); ?>" sizes="(max-width:960px) 100vw, 900px" alt="<?php echo $i ? '' : 'Çankaya İnşaat projesi, akşam görünümü'; ?>" width="1600" height="893"<?php echo $i ? '' : ' fetchpriority="high"'; ?>>
			<?php endforeach; ?>
		<?php endif; ?>
	</div>
<div class="kap">
	<div class="vitrin-yazi">
		<p class="kicker"><?php cyt_ciz( 'ev' ); ?>Çankaya Gayrimenkul İnşaat’a hoş geldiniz</p>
		<h1>Gayrimenkul ve <em>İnşaatta</em> Dünden Bugüne Yanınızdayız</h1>
		<p>Meram Konya’da arsa, daire ve dükkan alım satımı, kiralama ve inşaat alanlarında insan odaklı hizmet sunuyoruz.</p>
		<?php
		$rakamlar = array();
		foreach ( array( 1 => 'daire', 2 => 'saat', 3 => 'insaat' ) as $i => $simge ) {
			$sayi = cyt_ayar( "rakam{$i}_sayi" );
			if ( '' !== $sayi ) {
				$rakamlar[] = array( $simge, $sayi, cyt_ayar( "rakam{$i}_yazi" ) );
			}
		}
		if ( $rakamlar ) :
			?>
			<ul class="rakamlar">
				<?php foreach ( $rakamlar as $r ) : ?>
					<li><?php cyt_ciz( $r[0] ); ?><strong><?php echo esc_html( $r[1] ); ?></strong><?php echo esc_html( cyt_bas_harf( $r[2] ) ); ?></li>
				<?php endforeach; ?>
			</ul>
		<?php else : ?>
			<div class="dugmeler">
				<a class="btn btn-k" href="<?php echo esc_url( cyt_ilan_adres() ); ?>">İlanlara bakın</a>
				<a class="btn btn-ac" href="<?php echo esc_url( cyt_proje_adres() ); ?>">Projelerimiz</a>
			</div>
		<?php endif; ?>
	</div>
</div></div>
<div class="arama-alani"><div class="kap">
	<p class="arama-ust"><span aria-hidden="true">♥</span> <?php echo $adet ? 'Yayında ' . (int) $adet . ' ilanımız var.' : 'Aradığınız mülkü bize yazın, yardımcı olalım.'; ?></p>
	<?php cyt_arama(); ?>
</div></div>

<?php
cyt_kategoriler();

$one = cyt_ilanlar( array( 'numberposts' => 4, 'meta_key' => 'cy_one_cikan', 'meta_value' => '1' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
if ( $one ) :
	?>
	<section class="bolum"><div class="kap">
		<div class="orta"><?php cyt_baslik( 'İlanlarımız', 'Öne çıkan ilanlar', 'Sizin için öne aldığımız ilanlar.' ); ?></div>
		<div class="izgara dortlu-izgara"><?php array_map( 'cyt_ilan_karti', $one ); ?></div>
	</div></section>
	<?php
endif;

cyt_bolgeler();
cyt_bolum_hakkimizda();

$ilanlar = cyt_ilanlar();
if ( ! $ilanlar ) {
	cyt_bolum_paylasimlar(); // İlan yokken boş kutudan önce paylaşımlar görünsün.
}
?>
<section class="bolum"><div class="kap">
	<div class="bas-sag">
		<?php cyt_baslik( 'İlanlarımız', 'Güncel ilanlar', 'En son eklenen satılık ve kiralık ilanlar.' ); ?>
		<?php if ( $ilanlar ) : ?>
			<div class="sekmeler" role="group" aria-label="İlanları süz" hidden>
				<button type="button" data-islem="" aria-pressed="true">Tümü</button>
				<button type="button" data-islem="satilik" aria-pressed="false">Satılık</button>
				<button type="button" data-islem="kiralik" aria-pressed="false">Kiralık</button>
			</div>
		<?php endif; ?>
	</div>
	<?php if ( $ilanlar ) : ?>
		<div class="izgara dortlu-izgara" id="guncel"><?php array_map( 'cyt_ilan_karti', $ilanlar ); ?></div>
		<p class="orta"><button type="button" class="btn btn-c daha" hidden>Daha fazla göster</button> <a class="btn btn-c" href="<?php echo esc_url( cyt_ilan_adres() ); ?>">Tüm ilanlar</a></p>
		<p class="bos yok" hidden>Bu bölümde şu an ilan yok.</p>
	<?php else : ?>
		<div class="bos"><p>İlanlarımız hazırlanıyor. Aradığınız mülkü bize yazın, yardımcı olalım.</p><a class="btn btn-wa" href="<?php echo esc_url( cyt_wa( 'Merhaba, mülk arıyorum.' ) ); ?>">WhatsApp’tan yazın</a></div>
	<?php endif; ?>
</div></section>

<?php
if ( $ilanlar ) {
	cyt_bolum_paylasimlar();
}
$projeler = cyt_projeler( 4 );
if ( 1 === count( $projeler ) && cyt_fotograflar( $projeler[0]->ID ) ) :
	$ozet = has_excerpt( $projeler[0] ) ? get_the_excerpt( $projeler[0] ) : cyt_proje_ozet( $projeler[0] );
	?>
	<section class="bolum"><div class="kap">
		<div class="orta"><?php cyt_baslik( 'Projelerimiz', get_the_title( $projeler[0] ), $ozet ); ?></div>
		<div class="ortali"><?php cyt_proje_gruplari( $projeler[0], '', 4 ); ?></div>
		<p class="orta"><a class="btn btn-c" href="<?php echo esc_url( get_permalink( $projeler[0] ) ); ?>">Projeyi inceleyin</a> <a class="btn btn-c" href="<?php echo esc_url( cyt_sayfa( 'galeri' ) ); ?>">Galeri</a></p>
	</div></section>
	<?php
elseif ( $projeler ) :
	?>
	<section class="bolum"><div class="kap">
		<div class="orta"><?php cyt_baslik( 'İnşaat', 'Projelerimiz', 'Devam eden ve tamamlanan işlerimiz.' ); ?></div>
		<div class="izgara dortlu-izgara"><?php array_map( 'cyt_proje_karti', $projeler ); ?></div>
		<p class="orta"><a class="btn btn-c" href="<?php echo esc_url( cyt_proje_adres() ); ?>">Tüm projeler</a> <a class="btn btn-c" href="<?php echo esc_url( cyt_sayfa( 'galeri' ) ); ?>">Galeri</a></p>
	</div></section>
<?php else : ?>
	<section class="bolum"><div class="kap">
		<div class="orta"><?php cyt_baslik( 'İnşaat', 'Projemizden görünümler', 'Projemizin üç boyutlu görselleri. Büyütmek için dokunun.' ); ?></div>
		<?php cyt_bina_galerisi( 4 ); ?>
		<p class="orta"><a class="btn btn-c" href="<?php echo esc_url( cyt_sayfa( 'galeri' ) ); ?>">Galeri</a> <a class="btn btn-c" href="<?php echo esc_url( cyt_sayfa( 'insaat' ) ); ?>">İnşaat</a></p>
	</div></section>
	<?php
endif;

cyt_bolum_hizmetler();
cyt_bolum_neden();
cyt_bolum_yorumlar();
cyt_bolum_hesap();
cyt_bolum_haber();
cyt_bolum_yazilar();
cyt_bolum_cagri();
get_footer();
