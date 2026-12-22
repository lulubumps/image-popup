<?php
/** Verify that actual WordPress loads each bundled gettext file on demand. */
if ( 'cli' !== PHP_SAPI || ! getenv( 'LBP_TEST_WP_ROOT' ) || 'true' !== getenv( 'CI' ) ) {
    exit( 1 );
}
$locale = getenv( 'LBP_TEST_LOCALE' );
$expected = array(
    'en_US' => 'Image Popups',
    'es_ES' => 'Avisos de imagen',
    'pt_BR' => 'Avisos de imagem',
    'pt_PT' => 'Avisos de imagem',
);
if ( ! isset( $expected[$locale] ) ) { exit( 1 ); }
// Preinitialize the filter before WordPress boots, matching a fresh request in
// each locale rather than changing the locale after JIT has cached its result.
$GLOBALS['wp_filter']['pre_determine_locale'][10][] = array(
    'function' => static function () use ( $locale ) { return $locale; },
    'accepted_args' => 1,
);
require rtrim( getenv( 'LBP_TEST_WP_ROOT' ), '/' ) . '/wp-load.php';
$actual = __( 'Image Popups', 'image-popup' );
if ( $expected[$locale] !== $actual ) {
    fwrite( STDERR, "FAIL: bundled catalog $locale: $actual\n" );
    exit( 1 );
}
echo "PASS: bundled catalog $locale\n";

// Verify the actual popup template keeps responsive image attributes and removes
// arbitrary event handlers (as if another extension altered the image HTML).
$c = array( 'mode'=>'both', 'seconds'=>8 );
$img = '<img src="https://example.test/image.png" srcset="https://example.test/image.png 400w" sizes="100vw" alt="Mock" onerror="alert(1)" loading="eager" decoding="async">';
ob_start();
require LBP_IMAGE_POPUP_DIR . 'templates/popup.php';
$markup = ob_get_clean();
if ( false === strpos( $markup, 'srcset=' ) || false === strpos( $markup, 'sizes=' ) || false !== strpos( $markup, 'onerror=' ) ) {
    fwrite( STDERR, "FAIL: image escaping or responsive attributes\n" );
    exit( 1 );
}
echo "PASS: image markup escapes event handlers and preserves responsive attributes\n";
