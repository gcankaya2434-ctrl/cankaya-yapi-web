<?php defined( 'ABSPATH' ) || exit; ?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="atla" href="#icerik">İçeriğe geç</a>
<header class="ust"><div class="kap">
	<?php if ( has_custom_logo() ) : ?>
		<div class="marka"><?php the_custom_logo(); ?></div>
	<?php else : ?>
		<a class="marka" href="<?php echo esc_url( home_url( '/' ) ); ?>">ÇANKAYA<small>GAYRİMENKUL İNŞAAT</small></a>
	<?php endif; ?>
	<nav id="ana-menu" aria-label="Ana menü"><?php cyt_menu(); ?></nav>
	<button class="btn menu-ac" type="button" aria-controls="ana-menu" aria-expanded="false">Menü</button>
</div></header>
<main id="icerik">
