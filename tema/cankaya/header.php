<?php defined( 'ABSPATH' ) || exit; ?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="preload" href="<?php echo esc_url( get_template_directory_uri() . '/assets/font/hind-madurai-Regular.woff2' ); ?>" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="<?php echo esc_url( get_template_directory_uri() . '/assets/font/hind-madurai-Bold.woff2' ); ?>" as="font" type="font/woff2" crossorigin>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="atla" href="#icerik">İçeriğe geç</a>
<aside class="serit" aria-label="Telefon ve sosyal medya"><div class="kap">
	<a href="tel:<?php echo esc_attr( CYT_TEL ); ?>"><?php cyt_ciz( 'telefon' ); ?><?php echo esc_html( CYT_TEL_YAZI ); ?></a>
	<span class="serit-adres"><?php echo esc_html( CYT_ADRES . ' | ' . CYT_SAAT ); ?></span>
	<?php cyt_sosyal(); ?>
</div></aside>
<header class="ust"><div class="kap">
	<?php if ( has_custom_logo() ) : ?>
		<div class="marka"><?php the_custom_logo(); ?></div>
	<?php else : ?>
		<a class="marka" href="<?php echo esc_url( home_url( '/' ) ); ?>">ÇANKAYA<small>GAYRİMENKUL İNŞAAT</small></a>
	<?php endif; ?>
	<nav id="ana-menu" aria-label="Ana menü"><?php cyt_menu(); ?></nav>
	<button class="menu-ac" type="button" aria-controls="ana-menu" aria-expanded="false"><span></span><span class="screen-reader-text">Menü</span></button>
	<a class="btn btn-k ust-dugme" href="<?php echo esc_url( cyt_sayfa( 'mulk-sat' ) ); ?>">Mülkünüzü Satalım</a>
</div></header>
<main id="icerik">
