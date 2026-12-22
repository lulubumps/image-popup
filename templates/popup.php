<?php
/** Frontend modal; $c is normalized and $img is escaped by WordPress core. */
defined( 'ABSPATH' ) || exit;
?>
<dialog id="lbp-popup" aria-label="<?php esc_attr_e( 'Aviso de imagen', 'image-popup' ); ?>" data-duration="<?php echo esc_attr( 'manual' === $c['mode'] ? 0 : max( 1, min( 300, (int) $c['seconds'] ) ) ); ?>">
            <div class="lbp-popup-content">
                <button type="button" class="lbp-close" aria-label="<?php esc_attr_e( 'Cerrar aviso', 'image-popup' ); ?>" autofocus><span aria-hidden="true">&times;</span></button>
                <?php echo $img; // Generated and escaped by WordPress core. ?>
            </div>
        </dialog>
