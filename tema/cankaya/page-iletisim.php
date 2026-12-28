<?php
defined( 'ABSPATH' ) || exit;
get_header();
?>
<div class="kap sayfa-bas"><h1><?php single_post_title(); ?></h1></div>
<section class="bolum"><div class="kap"><?php cyt_iletisim_blogu(); ?></div></section>
<?php
get_footer();
