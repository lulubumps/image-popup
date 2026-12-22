<?php
/** Admin settings markup; receives a normalized $c array from LBP_Admin::fields(). */
defined( 'ABSPATH' ) || exit;
?>
<div class="lbp-admin">
            <section>
                <h3><?php esc_html_e( 'Notice image', 'image-popup' ); ?></h3>
                <p><?php esc_html_e( 'Select an image from the Media Library or upload a new one. The notice title is for administration only.', 'image-popup' ); ?></p>
                <input type="hidden" name="lbp_image" id="lbp-image" value="<?php echo esc_attr( $c['image'] ); ?>">
                <div id="lbp-preview"><?php if ( LBP_Config::valid_image( $c['image'] ) ) { echo wp_get_attachment_image( $c['image'], 'medium' ); } ?></div>
                <button type="button" class="button button-primary" id="lbp-pick"><?php esc_html_e( 'Select image', 'image-popup' ); ?></button>
                <button type="button" class="button" id="lbp-remove"><?php esc_html_e( 'Remove image', 'image-popup' ); ?></button>
            </section>
            <section>
                <h3><?php esc_html_e( 'Notice dismissal', 'image-popup' ); ?></h3>
                <label for="lbp-mode"><?php esc_html_e( 'Dismissal mode', 'image-popup' ); ?></label>
                <select name="lbp_mode" id="lbp-mode">
                    <option value="both" <?php selected( $c['mode'], 'both' ); ?>><?php esc_html_e( 'Automatic and manual', 'image-popup' ); ?></option>
                    <option value="manual" <?php selected( $c['mode'], 'manual' ); ?>><?php esc_html_e( 'Manual only', 'image-popup' ); ?></option>
                </select>
                <p><label for="lbp-seconds"><?php esc_html_e( 'Duration in seconds', 'image-popup' ); ?></label>
                <input type="number" id="lbp-seconds" name="lbp_seconds" min="1" max="300" value="<?php echo esc_attr( $c['seconds'] ); ?>"></p>
                <p class="description"><?php esc_html_e( 'The timer starts when the image finishes loading. A close button is always available for accessibility.', 'image-popup' ); ?></p>
            </section>
            <section>
                <h3><?php esc_html_e( 'Where to display', 'image-popup' ); ?></h3>
                <label><input type="radio" name="lbp_scope" value="selected" <?php checked( $c['scope'], 'selected' ); ?>> <?php esc_html_e( 'Selected pages', 'image-popup' ); ?></label>
                <label><input type="radio" name="lbp_scope" value="all" <?php checked( $c['scope'], 'all' ); ?>> <?php esc_html_e( 'Entire public site', 'image-popup' ); ?></label>
                <div class="lbp-pages">
                    <input type="search" id="lbp-search" placeholder="<?php esc_attr_e( 'Search pages…', 'image-popup' ); ?>" aria-label="<?php esc_attr_e( 'Search pages', 'image-popup' ); ?>">
                    <div id="lbp-pages">
                    <?php foreach ( get_pages( array( 'post_status' => 'publish', 'sort_column' => 'post_title' ) ) as $page ) : ?>
                        <label><input type="checkbox" name="lbp_pages[]" value="<?php echo esc_attr( $page->ID ); ?>" <?php checked( in_array( (int) $page->ID, (array) $c['pages'], true ) ); ?>> <?php echo esc_html( $page->post_title ?: __( '(Untitled)', 'image-popup' ) ); ?></label>
                    <?php endforeach; ?>
                    </div>
                </div>
                <p class="description"><?php esc_html_e( 'Publish the notice to enable it. Switch to draft to disable it. If several notices match, the most recently published one is shown.', 'image-popup' ); ?></p>
            </section>
        </div>
