<?php
/**
 * Çizgi simgeler (bu tema için çizildi).
 */
defined( 'ABSPATH' ) || exit;

function cyt_cizim( $ad ) {
	$yol = array(
		'ev'      => 'M3 11 12 4l9 7M5 10v10h14V10M10 20v-6h4v6',
		'daire'   => 'M5 21V3h14v18M3 21h18M9 7h2M13 7h2M9 11h2M13 11h2M9 15h2M13 15h2',
		'dukkan'  => 'M4 10v11h16V10M3 10l2-6h14l2 6zM9 21v-6h6v6',
		'arsa'    => 'M3 7l6-3 6 3 6-3v13l-6 3-6-3-6 3zM9 4v13M15 7v13',
		'satilik' => 'M3 12V4h8l10 10-8 8zM7.500 8.500h.010',
		'anahtar' => 'M14 4a5 5 0 1 0 0 10 5 5 0 0 0 0-10zM10.500 12.500 4 19v2h4v-2h2v-2h2l1.500-1.500',
		'insaat'  => 'M3 21h18M6 21V5l12 3M6 8h12M16 8v5M14.500 13h3v3h-3zM3 5h3',
		'kat'     => 'M12 3l9 5-9 5-9-5zM3 12l9 5 9-5M3 16l9 5 9-5',
		'alim'    => 'M12 21s-7-6.200-7-11a7 7 0 0 1 14 0c0 4.800-7 11-7 11zM12 12.500a2.500 2.500 0 1 0 0-5 2.500 2.500 0 0 0 0 5z',
		'saat'    => 'M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18zM12 7v5l3 2',
		'mesaj'   => 'M4 5h16v11H9l-5 4zM8 9h8M8 12h5',
		'posta'   => 'M3 6h18v12H3zM3 7l9 7 9-7',
		'konum'   => 'M12 21s-7-6.200-7-11a7 7 0 0 1 14 0c0 4.800-7 11-7 11zM12 12.500a2.500 2.500 0 1 0 0-5 2.500 2.500 0 0 0 0 5z',
		'yatak'   => 'M3 18v-9M3 14h18v4M21 14v-2a3 3 0 0 0-3-3h-7v5M7 12.500a1.500 1.500 0 1 0 0-3 1.500 1.500 0 0 0 0 3z',
		'banyo'   => 'M4 12h16v3a4 4 0 0 1-4 4H8a4 4 0 0 1-4-4zM6 12V6a2 2 0 0 1 4 0M7 19l-1 2M17 19l1 2',
		'alan'    => 'M4 9V4h5M15 4h5v5M20 15v5h-5M9 20H4v-5',
		'telefon' => 'M5 4h4l2 5-2.500 1.500a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A15 15 0 0 1 3 6a2 2 0 0 1 2-2z',
		'kisi'    => 'M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM4 21c0-4 3.500-6 8-6s8 2 8 6',
		'ok'      => 'M4 12h16M14 6l6 6-6 6',
		'geri'    => 'M20 12H4M10 6l-6 6 6 6',
		'oynat'   => 'M8 5v14l11-7z',
		'yukari'  => 'M6 13l6-6 6 6M6 19l6-6 6 6',
	);
	return '<svg class="cizim" viewBox="0 0 24 24" width="24" height="24" aria-hidden="true" focusable="false"><path d="' . esc_attr( $yol[ $ad ] ) . '"/></svg>';
}

/** cyt_cizim() yalnız yukarıdaki sabit çizimleri döndürür. */
function cyt_ciz( $ad ) {
	echo cyt_cizim( $ad ); // phpcs:ignore WordPress.Security.EscapeOutput -- sabit SVG.
}
