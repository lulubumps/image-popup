<?php
/**
 * Plugin Name: Image Popup
 * Plugin URI: https://github.com/lulubumps/image-popup
 * Description: Muestra avisos exclusivamente de imagen en páginas seleccionadas, con cierre automático o manual.
 * Version: 1.0.0
 * Author: Lulubumps
 * Author URI: https://github.com/lulubumps
 * Requires at least: 6.2
 * Requires PHP: 7.4
 * License: GPL-2.0-or-later
 * Text Domain: image-popup
 */

defined( 'ABSPATH' ) || exit;

final class LBP_Image_Popup {
	const TYPE = 'lbp_image_popup';
	const META = '_lbp_popup_config';
	const VERSION = '1.0.0';
	private static $campaign = null;

	public static function init() {
		add_action( 'init', array( __CLASS__, 'register' ) );
		add_action( 'add_meta_boxes_' . self::TYPE, array( __CLASS__, 'metabox' ) );
		add_action( 'save_post_' . self::TYPE, array( __CLASS__, 'save' ), 10, 2 );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'admin_assets' ) );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'front_assets' ) );
		add_action( 'wp_footer', array( __CLASS__, 'render' ), 5 );
	}

	public static function register() {
		register_post_type( self::TYPE, array(
			'labels' => array(
				'name' => __( 'Image Popups', 'image-popup' ),
				'singular_name' => __( 'Image Popup', 'image-popup' ),
				'add_new_item' => __( 'Crear aviso de imagen', 'image-popup' ),
				'edit_item' => __( 'Editar aviso de imagen', 'image-popup' ),
				'add_new' => __( 'Añadir aviso', 'image-popup' ),
			),
			'public' => false,
			'show_ui' => true,
			'show_in_rest' => false,
			'publicly_queryable' => false,
			'exclude_from_search' => true,
			'rewrite' => false,
			'query_var' => false,
			'menu_icon' => 'dashicons-format-image',
			'supports' => array( 'title' ),
			'map_meta_cap' => false,
			'capabilities' => array_fill_keys( array(
				'edit_post', 'read_post', 'delete_post', 'edit_posts', 'edit_others_posts',
				'publish_posts', 'read_private_posts', 'delete_posts', 'delete_private_posts',
				'delete_published_posts', 'delete_others_posts', 'edit_private_posts',
				'edit_published_posts', 'create_posts'
			), 'manage_options' ),
		) );
	}

	public static function config( $id ) {
		$value = get_post_meta( $id, self::META, true );
		return wp_parse_args( is_array( $value ) ? $value : array(), array(
			'image' => 0, 'scope' => 'selected', 'pages' => array(), 'seconds' => 8, 'mode' => 'both',
		) );
	}

	public static function metabox() {
		add_meta_box( 'lbp-popup-settings', __( 'Configuración del aviso', 'image-popup' ), array( __CLASS__, 'fields' ), self::TYPE, 'normal', 'high' );
	}

	public static function fields( $post ) {
		$c = self::config( $post->ID );
		wp_nonce_field( 'lbp_save_popup', 'lbp_nonce' );
		?>
		<div class="lbp-admin">
			<section>
				<h3><?php esc_html_e( 'Imagen del aviso', 'image-popup' ); ?></h3>
				<p><?php esc_html_e( 'Selecciona una imagen de la biblioteca o carga una nueva. El título del aviso es solo para administración.', 'image-popup' ); ?></p>
				<input type="hidden" name="lbp_image" id="lbp-image" value="<?php echo esc_attr( $c['image'] ); ?>">
				<div id="lbp-preview"><?php if ( self::valid_image( $c['image'] ) ) { echo wp_get_attachment_image( $c['image'], 'medium' ); } ?></div>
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
		<?php
	}

	public static function valid_image( $id ) {
		return $id > 0 && 'attachment' === get_post_type( $id ) && 'inherit' === get_post_field( 'post_status', $id )
			&& in_array( get_post_mime_type( $id ), array( 'image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/avif' ), true );
	}

	public static function save( $id, $post ) {
		if ( ! current_user_can( 'manage_options' ) || wp_is_post_revision( $id ) || wp_is_post_autosave( $id )
			|| ! isset( $_POST['lbp_nonce'] ) || ! is_string( $_POST['lbp_nonce'] )
			|| ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['lbp_nonce'] ) ), 'lbp_save_popup' ) ) {
			return;
		}
		$read = static function ( $key, $default ) {
			return isset( $_POST[$key] ) && is_string( $_POST[$key] ) ? sanitize_text_field( wp_unslash( $_POST[$key] ) ) : $default;
		};
		$image = absint( $read( 'lbp_image', '0' ) );
		$pages = array();
		if ( isset( $_POST['lbp_pages'] ) && is_array( $_POST['lbp_pages'] ) ) {
			foreach ( $_POST['lbp_pages'] as $raw ) {
				if ( ! is_string( $raw ) ) { continue; }
				$page = absint( $raw );
				if ( 'page' === get_post_type( $page ) && 'publish' === get_post_status( $page ) ) { $pages[] = $page; }
			}
		}
		update_post_meta( $id, self::META, array(
			'image' => self::valid_image( $image ) ? $image : 0,
			'scope' => 'all' === $read( 'lbp_scope', 'selected' ) ? 'all' : 'selected',
			'pages' => array_values( array_unique( $pages ) ),
			'seconds' => max( 1, min( 300, (int) $read( 'lbp_seconds', '8' ) ) ),
			'mode' => 'manual' === $read( 'lbp_mode', 'both' ) ? 'manual' : 'both',
		) );
	}

	public static function admin_assets( $hook ) {
		$screen = get_current_screen();
		if ( ! $screen || self::TYPE !== $screen->post_type || ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) { return; }
		wp_enqueue_media();
		wp_enqueue_script( 'lbp-admin', plugins_url( 'assets/admin.js', __FILE__ ), array( 'jquery' ), self::VERSION, true );
		wp_enqueue_style( 'lbp-admin', plugins_url( 'assets/admin.css', __FILE__ ), array(), self::VERSION );
	}

	public static function front_assets() {
		if ( is_admin() || is_feed() || is_preview() || is_404() || ( is_singular() && post_password_required() ) ) { return; }
		$ids = get_posts( array( 'post_type' => self::TYPE, 'post_status' => 'publish', 'numberposts' => -1, 'fields' => 'ids', 'orderby' => array( 'date' => 'DESC', 'ID' => 'DESC' ), 'no_found_rows' => true ) );
		foreach ( $ids as $id ) {
			$c = self::config( $id );
			if ( ! self::valid_image( $c['image'] ) ) { continue; }
			if ( 'all' !== $c['scope'] && ( ! is_page() || ! in_array( get_queried_object_id(), (array) $c['pages'], true ) ) ) { continue; }
			self::$campaign = $c;
			break;
		}
		if ( ! self::$campaign ) { return; }
		wp_enqueue_style( 'lbp-popup', plugins_url( 'assets/popup.css', __FILE__ ), array(), self::VERSION );
		wp_enqueue_script( 'lbp-popup', plugins_url( 'assets/popup.js', __FILE__ ), array(), self::VERSION, true );
	}

	public static function render() {
		$c = self::$campaign;
		if ( ! $c ) { return; }
		$alt = trim( (string) get_post_meta( $c['image'], '_wp_attachment_image_alt', true ) );
		$img = wp_get_attachment_image( $c['image'], 'full', false, array( 'class' => 'lbp-popup-image', 'alt' => $alt ?: __( 'Aviso de imagen', 'image-popup' ), 'loading' => 'eager', 'decoding' => 'async' ) );
		if ( ! $img ) { return; }
		?>
		<dialog id="lbp-popup" aria-label="<?php esc_attr_e( 'Aviso de imagen', 'image-popup' ); ?>" data-duration="<?php echo esc_attr( 'manual' === $c['mode'] ? 0 : max( 1, min( 300, (int) $c['seconds'] ) ) ); ?>">
			<div class="lbp-popup-content">
				<button type="button" class="lbp-close" aria-label="<?php esc_attr_e( 'Cerrar aviso', 'image-popup' ); ?>" autofocus><span aria-hidden="true">&times;</span></button>
				<?php echo $img; // Generated and escaped by WordPress core. ?>
			</div>
		</dialog>
		<?php
	}
}
LBP_Image_Popup::init();
