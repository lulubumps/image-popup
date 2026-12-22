<?php
/** Verify that actual WordPress loads each bundled gettext file on demand. */
if ( 'cli' !== PHP_SAPI || ! getenv( 'LBP_TEST_WP_ROOT' ) || 'true' !== getenv( 'CI' ) ) {
    exit( 1 );
}
require rtrim( getenv( 'LBP_TEST_WP_ROOT' ), '/' ) . '/wp-load.php';
$locale = getenv( 'LBP_TEST_LOCALE' );
$expected = array(
    'en_US' => 'Image Popups',
    'es_ES' => 'Avisos de imagen',
    'pt_BR' => 'Avisos de imagem',
    'pt_PT' => 'Avisos de imagem',
);
if ( ! isset( $expected[$locale] ) ) { exit( 1 ); }
add_filter( 'pre_determine_locale', static function () use ( $locale ) { return $locale; } );
unload_textdomain( 'image-popup', true );
lbp_image_popup_load_textdomain();
$actual = __( 'Image Popups', 'image-popup' );
if ( $expected[$locale] !== $actual ) {
    fwrite( STDERR, "FAIL: bundled catalog $locale: $actual\n" );
    exit( 1 );
}
echo "PASS: bundled catalog $locale\n";
