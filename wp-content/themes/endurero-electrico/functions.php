<?php
/**
 * Theme setup and episode content type.
 *
 * @package Endurero_Electrico
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'EE_THEME_VERSION', '1.0.0' );

function ee_theme_setup() {
	load_theme_textdomain( 'endurero-electrico', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );

	register_nav_menus(
		array(
			'primary' => __( 'Navegación principal', 'endurero-electrico' ),
		)
	);

	add_image_size( 'ee-episode-card', 720, 480, true );
}
add_action( 'after_setup_theme', 'ee_theme_setup' );

function ee_enqueue_assets() {
	$style_path  = get_stylesheet_directory() . '/style.css';
	$script_path = get_template_directory() . '/assets/js/theme.js';

	wp_enqueue_style(
		'ee-theme',
		get_stylesheet_uri(),
		array(),
		file_exists( $style_path ) ? (string) filemtime( $style_path ) : EE_THEME_VERSION
	);

	wp_enqueue_script(
		'ee-theme',
		get_template_directory_uri() . '/assets/js/theme.js',
		array(),
		file_exists( $script_path ) ? (string) filemtime( $script_path ) : EE_THEME_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'ee_enqueue_assets' );

function ee_register_episode_post_type() {
	$labels = array(
		'name'                  => __( 'Episodios', 'endurero-electrico' ),
		'singular_name'         => __( 'Episodio', 'endurero-electrico' ),
		'add_new_item'          => __( 'Añadir episodio', 'endurero-electrico' ),
		'edit_item'             => __( 'Editar episodio', 'endurero-electrico' ),
		'new_item'              => __( 'Nuevo episodio', 'endurero-electrico' ),
		'view_item'             => __( 'Ver episodio', 'endurero-electrico' ),
		'view_items'            => __( 'Ver episodios', 'endurero-electrico' ),
		'search_items'          => __( 'Buscar episodios', 'endurero-electrico' ),
		'not_found'             => __( 'No hay episodios todavía.', 'endurero-electrico' ),
		'not_found_in_trash'    => __( 'No hay episodios en la papelera.', 'endurero-electrico' ),
		'all_items'             => __( 'Todos los episodios', 'endurero-electrico' ),
		'featured_image'        => __( 'Imagen destacada', 'endurero-electrico' ),
		'set_featured_image'    => __( 'Asignar imagen destacada', 'endurero-electrico' ),
		'remove_featured_image' => __( 'Quitar imagen destacada', 'endurero-electrico' ),
	);

	register_post_type(
		'episodio',
		array(
			'labels'        => $labels,
			'public'        => true,
			'has_archive'   => true,
			'menu_icon'     => 'dashicons-video-alt3',
			'rewrite'       => array( 'slug' => 'episodios' ),
			'show_in_rest'  => true,
			'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
			'taxonomies'    => array( 'category', 'post_tag' ),
		)
	);
}
add_action( 'init', 'ee_register_episode_post_type' );

function ee_add_episode_meta_box() {
	add_meta_box(
		'ee_episode_data',
		__( 'Datos de la salida', 'endurero-electrico' ),
		'ee_render_episode_meta_box',
		'episodio',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes_episodio', 'ee_add_episode_meta_box' );

function ee_render_episode_meta_box( $post ) {
	wp_nonce_field( 'ee_save_episode_data', 'ee_episode_nonce' );

	$fields = array(
		'_ee_distance'     => __( 'Distancia (km)', 'endurero-electrico' ),
		'_ee_battery_used' => __( 'Batería consumida (%)', 'endurero-electrico' ),
		'_ee_terrain'      => __( 'Terreno', 'endurero-electrico' ),
		'_ee_youtube_url'  => __( 'URL del vídeo de YouTube', 'endurero-electrico' ),
	);
	?>
	<div class="ee-admin-fields">
		<?php foreach ( $fields as $key => $label ) : ?>
			<p>
				<label for="<?php echo esc_attr( $key ); ?>"><strong><?php echo esc_html( $label ); ?></strong></label><br>
				<input
					class="widefat"
					id="<?php echo esc_attr( $key ); ?>"
					name="<?php echo esc_attr( $key ); ?>"
					type="<?php echo '_ee_youtube_url' === $key ? 'url' : 'text'; ?>"
					value="<?php echo esc_attr( get_post_meta( $post->ID, $key, true ) ); ?>"
				>
			</p>
		<?php endforeach; ?>
		<p><?php esc_html_e( 'Añade también una imagen destacada y utiliza el editor para escribir la crónica, insertar fotos o pegar un enlace de YouTube.', 'endurero-electrico' ); ?></p>
	</div>
	<?php
}

function ee_save_episode_data( $post_id ) {
	if ( ! isset( $_POST['ee_episode_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ee_episode_nonce'] ) ), 'ee_save_episode_data' ) ) {
		return;
	}

	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$fields = array( '_ee_distance', '_ee_battery_used', '_ee_terrain', '_ee_youtube_url' );

	foreach ( $fields as $field ) {
		if ( ! isset( $_POST[ $field ] ) ) {
			continue;
		}

		$value = wp_unslash( $_POST[ $field ] );
		if ( ! is_string( $value ) ) {
			continue;
		}

		$value = '_ee_youtube_url' === $field ? esc_url_raw( $value ) : sanitize_text_field( $value );

		if ( '' === $value ) {
			delete_post_meta( $post_id, $field );
		} else {
			update_post_meta( $post_id, $field, $value );
		}
	}
}
add_action( 'save_post_episodio', 'ee_save_episode_data' );

function ee_fallback_menu() {
	$archive_url = get_post_type_archive_link( 'episodio' );

	return '<ul class="site-nav__list">'
		. '<li><a href="' . esc_url( home_url( '/' ) ) . '#maquina">' . esc_html__( 'La máquina', 'endurero-electrico' ) . '</a></li>'
		. '<li><a href="' . esc_url( $archive_url ? $archive_url : home_url( '/' ) ) . '">' . esc_html__( 'Episodios', 'endurero-electrico' ) . '</a></li>'
		. '<li><a href="' . esc_url( home_url( '/' ) ) . '#ruta">' . esc_html__( 'Hoja de ruta', 'endurero-electrico' ) . '</a></li>'
		. '<li><a href="' . esc_url( home_url( '/' ) ) . '#contacto">' . esc_html__( 'Contacto', 'endurero-electrico' ) . '</a></li>'
		. '</ul>';
}
