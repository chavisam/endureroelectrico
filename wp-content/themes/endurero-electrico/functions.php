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
define( 'EE_CONTACT_EMAIL', 'hola@endureroelectrico.com' );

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

function ee_get_episode_zero_url() {
	$episode_zero = get_page_by_path( 'episodio-0', OBJECT, 'episodio' );

	if ( $episode_zero instanceof WP_Post && 'publish' === $episode_zero->post_status ) {
		return get_permalink( $episode_zero );
	}

	$archive_url = get_post_type_archive_link( 'episodio' );

	return $archive_url ? $archive_url : home_url( '/#episodios' );
}

function ee_get_spanish_provinces() {
	return array(
		'A Coruña',
		'Álava',
		'Albacete',
		'Alicante',
		'Almería',
		'Asturias',
		'Ávila',
		'Badajoz',
		'Barcelona',
		'Bizkaia',
		'Burgos',
		'Cáceres',
		'Cádiz',
		'Cantabria',
		'Castellón',
		'Ciudad Real',
		'Córdoba',
		'Cuenca',
		'Gipuzkoa',
		'Girona',
		'Granada',
		'Guadalajara',
		'Huelva',
		'Huesca',
		'Illes Balears',
		'Jaén',
		'La Rioja',
		'Las Palmas',
		'León',
		'Lleida',
		'Lugo',
		'Madrid',
		'Málaga',
		'Murcia',
		'Navarra',
		'Ourense',
		'Palencia',
		'Pontevedra',
		'Salamanca',
		'Santa Cruz de Tenerife',
		'Segovia',
		'Sevilla',
		'Soria',
		'Tarragona',
		'Teruel',
		'Toledo',
		'Valencia',
		'Valladolid',
		'Zamora',
		'Zaragoza',
		'Ceuta',
		'Melilla',
	);
}

function ee_contact_redirect( $status ) {
	$redirect_url = add_query_arg( 'ee_contact', sanitize_key( $status ), home_url( '/' ) );
	wp_safe_redirect( $redirect_url . '#contacto' );
	exit;
}

function ee_handle_contact_submission() {
	if ( 'POST' !== strtoupper( isset( $_SERVER['REQUEST_METHOD'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) : '' ) ) {
		wp_die( esc_html__( 'Método de solicitud no permitido.', 'endurero-electrico' ), '', array( 'response' => 405 ) );
	}

	$nonce = isset( $_POST['ee_contact_nonce'] ) && is_string( $_POST['ee_contact_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['ee_contact_nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'ee_contact_submission' ) ) {
		ee_contact_redirect( 'error' );
	}

	$honeypot = isset( $_POST['ee_company_website'] ) && is_string( $_POST['ee_company_website'] ) ? trim( wp_unslash( $_POST['ee_company_website'] ) ) : '';
	if ( '' !== $honeypot ) {
		ee_contact_redirect( 'error' );
	}

	$name     = isset( $_POST['ee_name'] ) && is_string( $_POST['ee_name'] ) ? sanitize_text_field( wp_unslash( $_POST['ee_name'] ) ) : '';
	$province = isset( $_POST['ee_province'] ) && is_string( $_POST['ee_province'] ) ? sanitize_text_field( wp_unslash( $_POST['ee_province'] ) ) : '';
	$phone    = isset( $_POST['ee_phone'] ) && is_string( $_POST['ee_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['ee_phone'] ) ) : '';
	$email    = isset( $_POST['ee_email'] ) && is_string( $_POST['ee_email'] ) ? sanitize_email( wp_unslash( $_POST['ee_email'] ) ) : '';
	$model    = isset( $_POST['ee_model'] ) && is_string( $_POST['ee_model'] ) ? sanitize_text_field( wp_unslash( $_POST['ee_model'] ) ) : '';
	$consent  = isset( $_POST['ee_privacy_consent'] ) && '1' === $_POST['ee_privacy_consent'];

	$models = array(
		'Talaria Komodo',
		'Talaria Sting Pro',
		'Talaria Sting R',
		'Talaria XXX Pro',
	);

	if (
		'' === $name ||
		! in_array( $province, ee_get_spanish_provinces(), true ) ||
		! preg_match( '/^[0-9+\s().-]{6,25}$/', $phone ) ||
		! is_email( $email ) ||
		! in_array( $model, $models, true ) ||
		! $consent
	) {
		ee_contact_redirect( 'error' );
	}

	$recipient = EE_CONTACT_EMAIL;
	$subject   = sprintf(
		/* translators: %s: requested Talaria model. */
		__( 'Solicitud de prueba Talaria: %s', 'endurero-electrico' ),
		$model
	);
	$message = implode(
		"\n",
		array(
			__( 'Nueva solicitud de prueba recibida desde Endurero Eléctrico.', 'endurero-electrico' ),
			'',
			sprintf( __( 'Nombre: %s', 'endurero-electrico' ), $name ),
			sprintf( __( 'Provincia: %s', 'endurero-electrico' ), $province ),
			sprintf( __( 'Teléfono: %s', 'endurero-electrico' ), $phone ),
			sprintf( __( 'Email: %s', 'endurero-electrico' ), $email ),
			sprintf( __( 'Modelo: %s', 'endurero-electrico' ), $model ),
			__( 'Aceptó la política de privacidad: Sí', 'endurero-electrico' ),
			sprintf( __( 'Código de seguimiento: %s', 'endurero-electrico' ), 'ENDUREROELECTRICO' ),
		)
	);
	$headers = array( 'Reply-To: ' . $name . ' <' . $email . '>' );

	if ( ! $recipient || ! wp_mail( $recipient, $subject, $message, $headers ) ) {
		ee_contact_redirect( 'error' );
	}

	ee_contact_redirect( 'success' );
}
add_action( 'admin_post_ee_send_contact', 'ee_handle_contact_submission' );
add_action( 'admin_post_nopriv_ee_send_contact', 'ee_handle_contact_submission' );

function ee_fallback_menu() {
	$archive_url = get_post_type_archive_link( 'episodio' );
	$shop_page   = get_page_by_path( 'tienda', OBJECT, 'page' );
	$parts_page  = get_page_by_path( 'recambios', OBJECT, 'page' );
	$is_home     = function_exists( 'is_front_page' ) && is_front_page();
	$is_archive  = function_exists( 'is_post_type_archive' ) && is_post_type_archive( 'episodio' );
	$home_class  = $is_home ? ' current-menu-item' : '';
	$home_current = $is_home ? ' aria-current="page"' : '';
	$archive_class = $is_archive ? ' current-menu-item' : '';
	$archive_current = $is_archive ? ' aria-current="page"' : '';
	$is_shop_current = $shop_page && function_exists( 'is_page' ) && is_page( $shop_page->ID );
	$is_parts_current = $parts_page && function_exists( 'is_page' ) && is_page( $parts_page->ID );
	$shop_item = $shop_page
		? '<li class="menu-item' . ( $is_shop_current ? ' current-menu-item' : '' ) . '"><a href="' . esc_url( get_permalink( $shop_page ) ) . '"' . ( $is_shop_current ? ' aria-current="page"' : '' ) . '>' . esc_html__( 'Tienda', 'endurero-electrico' ) . '</a></li>'
		: '<li class="menu-item menu-item--upcoming"><span class="site-nav__upcoming" aria-disabled="true">' . esc_html__( 'Tienda', 'endurero-electrico' ) . '<small>' . esc_html__( 'Próximamente', 'endurero-electrico' ) . '</small></span></li>';
	$parts_item = $parts_page
		? '<li class="menu-item' . ( $is_parts_current ? ' current-menu-item' : '' ) . '"><a href="' . esc_url( get_permalink( $parts_page ) ) . '"' . ( $is_parts_current ? ' aria-current="page"' : '' ) . '>' . esc_html__( 'Recambios', 'endurero-electrico' ) . '</a></li>'
		: '<li class="menu-item menu-item--upcoming"><span class="site-nav__upcoming" aria-disabled="true">' . esc_html__( 'Recambios', 'endurero-electrico' ) . '<small>' . esc_html__( 'Próximamente', 'endurero-electrico' ) . '</small></span></li>';

	return '<ul class="site-nav__list">'
		. '<li class="menu-item' . $home_class . '"><a href="' . esc_url( home_url( '/' ) ) . '"' . $home_current . '>' . esc_html__( 'Inicio', 'endurero-electrico' ) . '</a></li>'
		. '<li class="menu-item' . $archive_class . '"><a href="' . esc_url( $archive_url ? $archive_url : home_url( '/#episodios' ) ) . '"' . $archive_current . '>' . esc_html__( 'Noticias', 'endurero-electrico' ) . '</a></li>'
		. $shop_item
		. $parts_item
		. '</ul>';
}
