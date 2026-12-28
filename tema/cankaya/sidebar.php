<?php defined( 'ABSPATH' ) || exit; ?>
<aside class="kenar" aria-label="Blog yan alanı">
	<div>
		<h2>Arama</h2>
		<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<label class="screen-reader-text" for="blog-ara">Yazılarda ara</label>
			<input id="blog-ara" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>">
			<input type="hidden" name="post_type" value="post">
			<button class="btn btn-k" type="submit">Ara</button>
		</form>
	</div>
	<?php $son = get_posts( array( 'numberposts' => 4 ) ); ?>
	<?php if ( $son ) : ?>
		<div>
			<h2>Son yazılar</h2>
			<?php foreach ( $son as $y ) : ?>
				<a class="alt-yazi-kart" href="<?php echo esc_url( get_permalink( $y ) ); ?>">
					<?php echo get_the_post_thumbnail( $y, 'thumbnail', array( 'alt' => '' ) ); ?>
					<span><?php echo esc_html( get_the_title( $y ) ); ?></span>
				</a>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
	<?php $kategoriler = get_categories( array( 'exclude' => (string) get_option( 'default_category' ) ) ); ?>
	<?php if ( $kategoriler ) : ?>
		<div>
			<h2>Kategoriler</h2>
			<ul>
				<?php foreach ( $kategoriler as $k ) : ?>
					<li><a href="<?php echo esc_url( get_category_link( $k ) ); ?>"><?php echo esc_html( $k->name ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</div>
	<?php endif; ?>
</aside>
