<?php
/**
 * Başlık ve sloganlarda kelimelerin baş harfi büyük yazılır (TDK: ve, ile, veya, mi gibi sözler küçük kalır).
 * Yalnız görünüşü değiştirir; kayıtlı başlıklara dokunmaz.
 */
defined( 'ABSPATH' ) || exit;

function cyt_bas_harf( $metin, &$ilk = true ) {
	return (string) preg_replace_callback(
		'/(?<![\p{L}\p{N}’\'.\/@_-])\p{L}[\p{L}’\']*(?![²³\p{L}])/u',
		function ( $e ) use ( &$ilk ) {
			$k     = $e[0];
			$bas   = $ilk;
			$ilk   = false;
			$kucuk = preg_match( '/^(ve|ile|veya|ya|ki|da|de|m[ıiuü](y[ıiuü]z|y[ıiuü]m|s[ıiuü]n([ıiuü]z)?|d[ıiuü]r)?)$/u', $k );
			if ( $kucuk && ! $bas ) {
				return $k;
			}
			$h     = mb_substr( $k, 0, 1 );
			$buyuk = 'i' === $h ? 'İ' : ( 'ı' === $h ? 'I' : mb_strtoupper( $h ) );
			return $buyuk . mb_substr( $k, 1 );
		},
		$metin
	);
}

/** Sayfadaki h1-h6, soru başlıkları ve küçük üst başlıklar; yazı editöründen eklenenler de dahil. */
function cyt_basliklari_duzelt( $html ) {
	return preg_replace_callback(
		'#(<(h[1-6]|summary)\b[^>]*>|<(p) class="kicker"[^>]*>)(.*?)(</(?:\2|\3)>)#su',
		function ( $e ) {
			$ilk      = true;
			$parcalar = preg_split( '/(<[^>]*>)/', $e[4], -1, PREG_SPLIT_DELIM_CAPTURE );
			foreach ( $parcalar as $i => $p ) {
				if ( $i % 2 || '' === trim( $p ) ) {
					continue;
				}
				$duz            = html_entity_decode( $p, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
				$parcalar[ $i ] = htmlspecialchars( cyt_bas_harf( $duz, $ilk ), ENT_NOQUOTES, 'UTF-8' );
			}
			return $e[1] . implode( '', $parcalar ) . $e[5];
		},
		$html
	) ?? $html;
}

add_action( 'template_redirect', function () {
	if ( ! is_feed() && ! is_robots() ) {
		ob_start( 'cyt_basliklari_duzelt' );
	}
} );
