<?php
/** Admin settings markup; receives a normalized $c array from LBP_Admin::fields(). */
defined( 'ABSPATH' ) || exit;
?>
<div class="lbp-admin">
            <section>
                <h3><?php esc_html_e( 'Imagen del aviso', 'image-popup' ); ?></h3>
                <p><?php esc_html_e( 'Selecciona una imagen de la biblioteca o carga una nueva. El título del aviso es solo para administración.', 'image-popup' ); ?></p>
                <input type="hidden" name="lbp_image" id="lbp-image" value="<?php echo esc_attr( $c['image'] ); ?>">
                <div id="lbp-preview"><?php if ( LBP_Config::valid_image( $c['image'] ) ) { echo wp_get_attachment_image( $c['image'], 'medium' ); } ?></div>
                <button type="button" class="button button-primary" id="lbp-pick"><?php esc_html_e( 'Seleccionar imagen', 'image-popup' ); ?></button>
                <button type="button" class="button" id="lbp-remove"><?php esc_html_e( 'Quitar imagen', 'image-popup' ); ?></button>
            </section>
            <section>
                <h3><?php esc_html_e( 'Cierre del aviso', 'image-popup' ); ?></h3>
                <label for="lbp-mode"><?php esc_html_e( 'Modo de cierre', 'image-popup' ); ?></label>
                <select name="lbp_mode" id="lbp-mode">
                    <option value="both" <?php selected( $c['mode'], 'both' ); ?>><?php esc_html_e( 'Automático y manual', 'image-popup' ); ?></option>
                    <option value="manual" <?php selected( $c['mode'], 'manual' ); ?>><?php esc_html_e( 'Solo manual', 'image-popup' ); ?></option>
                </select>
                <p><label for="lbp-seconds"><?php esc_html_e( 'Duración en segundos', 'image-popup' ); ?></label>
                <input type="number" id="lbp-seconds" name="lbp_seconds" min="1" max="300" value="<?php echo esc_attr( $c['seconds'] ); ?>"></p>
                <p class="description"><?php esc_html_e( 'El tiempo comienza cuando la imagen termina de cargar. Siempre existe un botón de cierre por accesibilidad.', 'image-popup' ); ?></p>
            </section>
            <section>
                <h3><?php esc_html_e( 'Dónde mostrarlo', 'image-popup' ); ?></h3>
                <label><input type="radio" name="lbp_scope" value="selected" <?php checked( $c['scope'], 'selected' ); ?>> <?php esc_html_e( 'Páginas seleccionadas', 'image-popup' ); ?></label>
                <label><input type="radio" name="lbp_scope" value="all" <?php checked( $c['scope'], 'all' ); ?>> <?php esc_html_e( 'Todo el sitio público', 'image-popup' ); ?></label>
                <div class="lbp-pages">
                    <input type="search" id="lbp-search" placeholder="<?php esc_attr_e( 'Buscar páginas…', 'image-popup' ); ?>" aria-label="<?php esc_attr_e( 'Buscar páginas', 'image-popup' ); ?>">
                    <div id="lbp-pages">
                    <?php foreach ( get_pages( array( 'post_status' => 'publish', 'sort_column' => 'post_title' ) ) as $page ) : ?>
                        <label><input type="checkbox" name="lbp_pages[]" value="<?php echo esc_attr( $page->ID ); ?>" <?php checked( in_array( (int) $page->ID, (array) $c['pages'], true ) ); ?>> <?php echo esc_html( $page->post_title ?: __( '(Sin título)', 'image-popup' ) ); ?></label>
                    <?php endforeach; ?>
                    </div>
                </div>
                <p class="description"><?php esc_html_e( 'Publica el aviso para activarlo. Cambia a borrador para desactivarlo. Si coinciden varios, se muestra primero el publicado más recientemente.', 'image-popup' ); ?></p>
            </section>
        </div>
