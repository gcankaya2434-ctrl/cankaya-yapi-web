<?php
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	cyt_sayfa_basligi( get_the_title() );
	?>
	<section class="bolum"><div class="kap sss">
		<?php
		// Sayfaya "Ayrıntılar" blokları eklenirse onlar, eklenmezse aşağıdaki hazır sorular görünür.
		if ( '' !== trim( get_the_content() ) ) {
			the_content();
		} else {
			$ilk = true;
			foreach ( cyt_sorular() as $s => $c ) {
				echo '<details' . ( $ilk ? ' open' : '' ) . '><summary>' . esc_html( $s ) . '</summary><p>' . wp_kses( $c, array( 'a' => array( 'href' => array() ) ) ) . '</p></details>';
				$ilk = false;
			}
		}
		?>
	</div></section>
	<?php
endwhile;
cyt_bolum_cagri();
get_footer();
