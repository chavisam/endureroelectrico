<?php
/**
 * The front page.
 *
 * @package Endurero_Electrico
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$episodes_url     = get_post_type_archive_link( 'episodio' );
$episode_zero_url = ee_get_episode_zero_url();
get_header();
?>
<main id="contenido">
	<section class="hero" aria-labelledby="hero-title">
		<div class="hero__inner">
			<div class="hero__copy">
				<p class="hero__kicker"><?php esc_html_e( 'Temporada 2027 · Off-road eléctrico', 'endurero-electrico' ); ?></p>
				<h1 id="hero-title"><?php esc_html_e( 'Enduro sin', 'endurero-electrico' ); ?> <span><?php esc_html_e( 'atajos.', 'endurero-electrico' ); ?></span></h1>
				<p class="hero__description"><?php esc_html_e( 'Endurero Eléctrico es un proyecto audiovisual y de competición centrado en las motos off-road eléctricas, contado desde mi perspectiva como usuario amateur que viene de la bicicleta. Documentaremos desde dentro el día a día: del uso real en el monte a la parrilla de salida de las competiciones de enduro.', 'endurero-electrico' ); ?></p>
				<div class="hero__actions">
					<a class="button" href="<?php echo esc_url( $episode_zero_url ); ?>"><?php esc_html_e( 'Ver episodio 0', 'endurero-electrico' ); ?> <span aria-hidden="true">↗</span></a>
					<a class="button button--outline" href="#contacto"><?php esc_html_e( 'Quiero probar una Talaria', 'endurero-electrico' ); ?></a>
				</div>
			</div>
			<div class="hero__telemetry">
				<div class="telemetry-card" aria-label="<?php esc_attr_e( 'Panel de telemetría del proyecto', 'endurero-electrico' ); ?>">
					<div class="telemetry-card__top">
						<span><?php esc_html_e( 'Sistema · Endurero eléctrico', 'endurero-electrico' ); ?></span>
						<span class="live-dot"><?php esc_html_e( 'En marcha', 'endurero-electrico' ); ?></span>
					</div>
					<span class="telemetry-card__number">KM 00</span>
					<p class="telemetry-card__caption"><?php esc_html_e( 'Punto de partida · temporada 2027', 'endurero-electrico' ); ?></p>
					<div class="telemetry-card__bottom">
						<span><?php esc_html_e( 'Objetivo', 'endurero-electrico' ); ?></span>
						<strong><?php esc_html_e( 'Piston Rodeo', 'endurero-electrico' ); ?></strong>
					</div>
				</div>
				<p class="hero__index"><?php esc_html_e( 'Expediente 001 / Talaria Komodo L3e', 'endurero-electrico' ); ?></p>
			</div>
		</div>
	</section>

	<section class="section" id="maquina" aria-labelledby="machine-title">
		<div class="section-shell">
			<div class="section-heading">
				<div>
					<p class="eyebrow"><?php esc_html_e( 'KM 00 · Mi máquina', 'endurero-electrico' ); ?></p>
					<h2 id="machine-title"><?php esc_html_e( 'Datos, datos, datos.', 'endurero-electrico' ); ?></h2>
				</div>
				<p class="section-heading__aside"><?php esc_html_e( 'Será uno de nuestros contenidos habituales en los vídeos: intentaremos exprimir los datos al máximo. Esta es la Talaria Komodo que nos acompañará durante la temporada.', 'endurero-electrico' ); ?></p>
			</div>
			<div class="machine-panel">
				<div class="machine-gallery" aria-label="<?php esc_attr_e( 'Fotografías de Talaria Komodo', 'endurero-electrico' ); ?>">
					<figure class="machine-gallery__item">
						<img class="machine-gallery__image" src="https://thumb.wikimedia.org/wikipedia/commons/thumb/f/f6/Talaria_Komodo_TL6000_L3E.jpg/500px-Talaria_Komodo_TL6000_L3E.jpg" alt="<?php esc_attr_e( 'Talaria Komodo TL6000 L3e', 'endurero-electrico' ); ?>" width="500" height="606" loading="lazy" decoding="async" referrerpolicy="no-referrer">
						<figcaption class="machine-gallery__credit">
							<strong><?php esc_html_e( 'Komodo TL6000 L3e', 'endurero-electrico' ); ?></strong>
							<span><?php esc_html_e( 'Foto: 802xr ·', 'endurero-electrico' ); ?> <a href="https://commons.wikimedia.org/wiki/File:Talaria_Komodo_TL6000_L3E.jpg" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Wikimedia Commons', 'endurero-electrico' ); ?></a> · <a href="https://creativecommons.org/licenses/by/4.0/" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'CC BY 4.0', 'endurero-electrico' ); ?></a>. <?php esc_html_e( 'Encuadre adaptado.', 'endurero-electrico' ); ?></span>
						</figcaption>
					</figure>
					<figure class="machine-gallery__item">
						<img class="machine-gallery__image" src="https://thumb.wikimedia.org/wikipedia/commons/thumb/6/61/Talaria_Komodo_TL6000_MX.jpg/500px-Talaria_Komodo_TL6000_MX.jpg" alt="<?php esc_attr_e( 'Talaria Komodo TL6000 MX', 'endurero-electrico' ); ?>" width="500" height="608" loading="lazy" decoding="async" referrerpolicy="no-referrer">
						<figcaption class="machine-gallery__credit">
							<strong><?php esc_html_e( 'Komodo TL6000 MX', 'endurero-electrico' ); ?></strong>
							<span><?php esc_html_e( 'Foto: 802xr ·', 'endurero-electrico' ); ?> <a href="https://commons.wikimedia.org/wiki/File:Talaria_Komodo_TL6000_MX.jpg" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Wikimedia Commons', 'endurero-electrico' ); ?></a> · <a href="https://creativecommons.org/licenses/by/4.0/" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'CC BY 4.0', 'endurero-electrico' ); ?></a>. <?php esc_html_e( 'Encuadre adaptado.', 'endurero-electrico' ); ?></span>
						</figcaption>
					</figure>
				</div>
				<div>
					<div class="machine-panel__specs">
						<div class="spec"><span class="spec__value">32<span aria-hidden="true"> kW</span></span><span class="spec__label"><?php esc_html_e( '43 CV · potencia', 'endurero-electrico' ); ?></span></div>
						<div class="spec"><span class="spec__value">97,2<span aria-hidden="true"> V</span></span><span class="spec__label"><?php esc_html_e( 'Tensión nominal', 'endurero-electrico' ); ?></span></div>
						<div class="spec"><span class="spec__value">45<span aria-hidden="true"> Ah</span></span><span class="spec__label"><?php esc_html_e( 'Capacidad', 'endurero-electrico' ); ?></span></div>
						<div class="spec"><span class="spec__value">98<span aria-hidden="true"> kg</span></span><span class="spec__label"><?php esc_html_e( 'Peso', 'endurero-electrico' ); ?></span></div>
						<div class="spec"><span class="spec__value">754<span aria-hidden="true"> Nm</span></span><span class="spec__label"><?php esc_html_e( 'Par máximo', 'endurero-electrico' ); ?></span></div>
						<div class="spec"><span class="spec__value">L3e</span><span class="spec__label"><?php esc_html_e( 'Homologación', 'endurero-electrico' ); ?></span></div>
					</div>
					<p class="machine-panel__note"><?php esc_html_e( 'Aquí tienes el enlace directo a nuestro Episodio 0, donde empieza el proyecto y presentamos la moto.', 'endurero-electrico' ); ?></p>
					<div class="section__action">
						<a class="button button--outline" href="<?php echo esc_url( $episode_zero_url ); ?>"><?php esc_html_e( 'Ver episodio 0', 'endurero-electrico' ); ?> <span aria-hidden="true">↗</span></a>
					</div>
				</div>
			</div>
		</div>
	</section>

	<section class="section" id="reto" aria-labelledby="challenge-title">
		<div class="section-shell">
			<div class="section-heading">
				<div>
					<p class="eyebrow"><?php esc_html_e( 'KM 12 · El reto', 'endurero-electrico' ); ?></p>
					<h2 id="challenge-title"><?php esc_html_e( 'Del sendero a la parrilla.', 'endurero-electrico' ); ?></h2>
				</div>
				<p class="section-heading__aside"><?php esc_html_e( 'Llevaremos la Talaria Komodo de los senderos habituales de entrenamiento a la parrilla de salida de varias carreras de enduro tradicional y cross-country. En 2027 contaremos con el respaldo directo de Talaria Iberia, que nos proporcionará una segunda batería de recambio para realizar pit-stops rápidos en carrera.', 'endurero-electrico' ); ?></p>
			</div>
			<a class="button button--outline" href="#episodios"><?php esc_html_e( 'Ver vídeo del reto', 'endurero-electrico' ); ?> <span aria-hidden="true">↘</span></a>
		</div>
	</section>

	<section class="section" id="episodios" aria-labelledby="episodes-title">
		<div class="section-shell">
			<div class="section-heading">
				<div>
					<p class="eyebrow"><?php esc_html_e( 'KM 24 · El proyecto', 'endurero-electrico' ); ?></p>
					<h2 id="episodes-title"><?php esc_html_e( 'Uso real. Condiciones reales.', 'endurero-electrico' ); ?></h2>
				</div>
				<p class="section-heading__aside"><?php esc_html_e( 'Este será el lugar donde llevaremos al límite a las motos eléctricas en uso real y condiciones reales: con un piloto amateur y una moto prácticamente de serie luchando de tú a tú contra las motos de combustión y eléctricas más potentes del mercado.', 'endurero-electrico' ); ?></p>
			</div>
			<div class="section__action section__action--before-grid">
				<a class="button button--outline" href="#episodios"><?php esc_html_e( 'Ver vídeo en acción', 'endurero-electrico' ); ?> <span aria-hidden="true">↘</span></a>
			</div>

			<div class="episode-grid">
				<?php
				$episodes = new WP_Query(
					array(
						'post_type'           => 'episodio',
						'posts_per_page'      => 3,
						'ignore_sticky_posts' => true,
					)
				);

				if ( $episodes->have_posts() ) :
					while ( $episodes->have_posts() ) :
						$episodes->the_post();
						get_template_part( 'template-parts/episode-card' );
					endwhile;
					wp_reset_postdata();
				else :
					?>
					<div class="episode-grid__empty">
						<p class="eyebrow"><?php esc_html_e( 'Episodios en preparación', 'endurero-electrico' ); ?></p>
						<p><?php esc_html_e( 'Aquí iremos publicando entrenamientos, carreras y pruebas reales con sus fotos, vídeos y datos de cada salida.', 'endurero-electrico' ); ?></p>
					</div>
				<?php endif; ?>
			</div>

			<?php if ( $episodes_url && get_posts( array( 'post_type' => 'episodio', 'numberposts' => 4 ) ) ) : ?>
				<div class="section__action">
					<a class="button button--outline" href="<?php echo esc_url( $episodes_url ); ?>"><?php esc_html_e( 'Explorar todos los episodios', 'endurero-electrico' ); ?> <span aria-hidden="true">→</span></a>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<section class="section" id="calendario" aria-labelledby="roadmap-title">
		<div class="section-shell">
			<div class="section-heading">
				<div>
					<p class="eyebrow"><?php esc_html_e( 'KM 36 · Controversia y calendario', 'endurero-electrico' ); ?></p>
					<h2 id="roadmap-title"><?php esc_html_e( 'Un calendario alternativo.', 'endurero-electrico' ); ?></h2>
				</div>
				<p class="section-heading__aside"><?php esc_html_e( 'Sabéis que las motos eléctricas a día de hoy están «demonizadas» por las federaciones: competir es casi imposible al no aceptarlas en muchas carreras y, en otras, simplemente te meten en una categoría residual sin clasificaciones ni segmentación real entre las propias eléctricas. Por eso hemos decidido trazar un calendario alternativo para 2027, volcando nuestros recursos en las Piston Rodeo y algún bonus track especial.', 'endurero-electrico' ); ?></p>
			</div>
			<p class="calendar-link-note"><?php esc_html_e( 'El calendario se centrará en las pruebas', 'endurero-electrico' ); ?> <a href="https://pistonrodeo.com/" target="_blank" rel="noopener noreferrer">Piston Rodeo</a> <?php esc_html_e( 'y en algún bonus track especial.', 'endurero-electrico' ); ?></p>
			<div class="roadmap">
				<article class="roadmap__item">
					<span class="roadmap__quarter"><?php esc_html_e( 'T1 · 2027', 'endurero-electrico' ); ?></span>
					<div><h3><?php esc_html_e( 'Tests y preparación', 'endurero-electrico' ); ?></h3><p><?php esc_html_e( 'Pruebas de autonomía, terreno y ajustes iniciales de la moto.', 'endurero-electrico' ); ?></p></div>
					<span class="roadmap__status"><?php esc_html_e( 'Próximo', 'endurero-electrico' ); ?></span>
				</article>
				<article class="roadmap__item">
					<span class="roadmap__quarter"><?php esc_html_e( 'T2 · 2027', 'endurero-electrico' ); ?></span>
					<div><h3><?php esc_html_e( 'Adaptación de carrera', 'endurero-electrico' ); ?></h3><p><?php esc_html_e( 'Puesta a punto, estrategia de batería y ensayos de pit-stop.', 'endurero-electrico' ); ?></p></div>
					<span class="roadmap__status"><?php esc_html_e( 'Próximo', 'endurero-electrico' ); ?></span>
				</article>
				<article class="roadmap__item">
					<span class="roadmap__quarter"><?php esc_html_e( 'T3 · 2027', 'endurero-electrico' ); ?></span>
					<div><h3><?php esc_html_e( 'Piston Rodeo', 'endurero-electrico' ); ?></h3><p><?php esc_html_e( 'Participación en pruebas de enduro y cross-country, según calendario y confirmación de las carreras.', 'endurero-electrico' ); ?></p></div>
					<span class="roadmap__status"><?php esc_html_e( 'Próximo', 'endurero-electrico' ); ?></span>
				</article>
				<article class="roadmap__item">
					<span class="roadmap__quarter"><?php esc_html_e( 'T4 · 2027', 'endurero-electrico' ); ?></span>
					<div><h3><?php esc_html_e( 'Bonus track y balance', 'endurero-electrico' ); ?></h3><p><?php esc_html_e( 'Alguna cita especial, revisión de la moto y conclusiones de temporada.', 'endurero-electrico' ); ?></p></div>
					<span class="roadmap__status"><?php esc_html_e( 'Próximo', 'endurero-electrico' ); ?></span>
				</article>
			</div>
			<div class="section__action">
				<a class="button button--outline" href="<?php echo esc_url( $episodes_url ? $episodes_url : home_url( '/#episodios' ) ); ?>"><?php esc_html_e( 'Ver vídeo calendario 2027', 'endurero-electrico' ); ?> <span aria-hidden="true">↗</span></a>
			</div>
		</div>
	</section>

	<section class="section section--tight" id="contacto" aria-labelledby="contact-title">
		<div class="section-shell">
			<div class="contact-panel">
				<div>
					<p class="eyebrow"><?php esc_html_e( 'KM 48 · Meta', 'endurero-electrico' ); ?></p>
					<h2 id="contact-title"><?php esc_html_e( '¿Quién dijo que una eléctrica no sirve?', 'endurero-electrico' ); ?></h2>
					<p><?php esc_html_e( 'Si has llegado hasta aquí, estarás igual de excitado que nosotros. Nos gustan las motos y la competición. ¿Quieres probar una Talaria? Rellena el formulario y nos pondremos en contacto contigo.', 'endurero-electrico' ); ?></p>
				</div>
				<?php
				$contact_status = isset( $_GET['ee_contact'] ) && is_string( $_GET['ee_contact'] ) ? sanitize_key( wp_unslash( $_GET['ee_contact'] ) ) : '';
				if ( 'success' === $contact_status ) :
					?>
					<p class="form-notice form-notice--success" role="status"><?php esc_html_e( '¡Solicitud enviada! Nos pondremos en contacto contigo.', 'endurero-electrico' ); ?></p>
				<?php elseif ( 'error' === $contact_status ) : ?>
					<p class="form-notice form-notice--error" role="alert"><?php printf( esc_html__( 'No se ha podido enviar la solicitud. Comprueba los datos e inténtalo de nuevo o escríbenos a %s.', 'endurero-electrico' ), esc_html( EE_CONTACT_EMAIL ) ); ?></p>
				<?php endif; ?>
				<form class="contact-form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
					<input type="hidden" name="action" value="ee_send_contact">
					<input type="hidden" name="ee_tracking_code" value="ENDUREROELECTRICO">
					<?php wp_nonce_field( 'ee_contact_submission', 'ee_contact_nonce' ); ?>
					<div class="contact-form__trap" aria-hidden="true">
						<label for="ee-company-website"><?php esc_html_e( 'Deja este campo vacío', 'endurero-electrico' ); ?></label>
						<input id="ee-company-website" type="text" name="ee_company_website" value="" tabindex="-1" autocomplete="off">
					</div>
					<div class="contact-form__grid">
						<div class="form-field">
							<label for="ee-name"><?php esc_html_e( 'Nombre', 'endurero-electrico' ); ?></label>
							<input id="ee-name" name="ee_name" type="text" autocomplete="name" maxlength="120" required>
						</div>
						<div class="form-field">
							<label for="ee-province"><?php esc_html_e( 'Provincia', 'endurero-electrico' ); ?></label>
							<select id="ee-province" name="ee_province" autocomplete="address-level1" required>
								<option value=""><?php esc_html_e( 'Selecciona tu provincia', 'endurero-electrico' ); ?></option>
								<?php foreach ( ee_get_spanish_provinces() as $province ) : ?>
									<option value="<?php echo esc_attr( $province ); ?>"><?php echo esc_html( $province ); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
						<div class="form-field">
							<label for="ee-phone"><?php esc_html_e( 'Teléfono', 'endurero-electrico' ); ?></label>
							<input id="ee-phone" name="ee_phone" type="tel" autocomplete="tel" inputmode="tel" maxlength="25" required>
						</div>
						<div class="form-field">
							<label for="ee-email"><?php esc_html_e( 'Email', 'endurero-electrico' ); ?></label>
							<input id="ee-email" name="ee_email" type="email" autocomplete="email" maxlength="254" required>
						</div>
						<div class="form-field contact-form__model">
							<label for="ee-model"><?php esc_html_e( '¿Qué modelo quieres probar?', 'endurero-electrico' ); ?></label>
							<select id="ee-model" name="ee_model" required>
								<option value=""><?php esc_html_e( 'Selecciona un modelo', 'endurero-electrico' ); ?></option>
								<option value="Talaria Komodo"><?php esc_html_e( 'Talaria Komodo', 'endurero-electrico' ); ?></option>
								<option value="Talaria Sting Pro"><?php esc_html_e( 'Talaria Sting Pro', 'endurero-electrico' ); ?></option>
								<option value="Talaria Sting R"><?php esc_html_e( 'Talaria Sting R', 'endurero-electrico' ); ?></option>
								<option value="Talaria XXX Pro"><?php esc_html_e( 'Talaria XXX Pro', 'endurero-electrico' ); ?></option>
							</select>
						</div>
					</div>
					<div class="form-field form-field--consent">
						<label for="ee-privacy-consent">
							<input id="ee-privacy-consent" name="ee_privacy_consent" type="checkbox" value="1" required>
							<span><?php esc_html_e( 'He leído y acepto la', 'endurero-electrico' ); ?> <a href="<?php echo esc_url( home_url( '/privacidad/' ) ); ?>"><?php esc_html_e( 'Política de privacidad', 'endurero-electrico' ); ?></a>.</span>
						</label>
					</div>
					<p class="contact-form__privacy-note"><?php esc_html_e( 'Usaremos tus datos para gestionar esta solicitud de prueba. El código de seguimiento ENDUREROELECTRICO se incluirá automáticamente.', 'endurero-electrico' ); ?></p>
					<button class="button" type="submit"><?php esc_html_e( 'Quiero probar una Talaria', 'endurero-electrico' ); ?> <span aria-hidden="true">↗</span></button>
				</form>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
