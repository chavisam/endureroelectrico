<?php
/**
 * The front page.
 *
 * @package Endurero_Electrico
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$episodes_url = get_post_type_archive_link( 'episodio' );
get_header();
?>
<main id="contenido">
	<section class="hero" aria-labelledby="hero-title">
		<div class="hero__inner">
			<div class="hero__copy">
				<p class="hero__kicker"><?php esc_html_e( 'Diario de una temporada eléctrica · 2027', 'endurero-electrico' ); ?></p>
				<h1 id="hero-title"><?php esc_html_e( 'Enduro sin', 'endurero-electrico' ); ?> <span><?php esc_html_e( 'atajos.', 'endurero-electrico' ); ?></span></h1>
				<p class="hero__description"><?php esc_html_e( 'Una Talaria, barro de verdad y un objetivo: llegar a la competición contando cada kilómetro, cada ajuste y cada lección.', 'endurero-electrico' ); ?></p>
				<div class="hero__actions">
					<a class="button" href="<?php echo esc_url( $episodes_url ? $episodes_url : home_url( '/' ) . '#episodios' ); ?>"><?php esc_html_e( 'Ver episodios', 'endurero-electrico' ); ?> <span aria-hidden="true">↗</span></a>
					<a class="button button--outline" href="#contacto"><?php esc_html_e( 'Prueba / info Talaria', 'endurero-electrico' ); ?></a>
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
					<p class="eyebrow"><?php esc_html_e( 'KM 12 · La máquina', 'endurero-electrico' ); ?></p>
					<h2 id="machine-title"><?php esc_html_e( 'Eléctrica. Preparada para carrera.', 'endurero-electrico' ); ?></h2>
				</div>
				<p class="section-heading__aside"><?php esc_html_e( 'Una Talaria Komodo L3e puesta a punto para explorar qué puede hacer una moto eléctrica cuando el terreno se complica.', 'endurero-electrico' ); ?></p>
			</div>
			<div class="machine-panel">
				<div class="machine-panel__visual">
					<p class="machine-panel__visual-label"><?php esc_html_e( 'Ficha de máquina · edición de carrera', 'endurero-electrico' ); ?></p>
					<p class="machine-panel__visual-caption"><?php esc_html_e( 'Komodo L3e', 'endurero-electrico' ); ?></p>
				</div>
				<div>
					<div class="machine-panel__specs">
						<div class="spec"><span class="spec__value">32<span aria-hidden="true"> kW</span></span><span class="spec__label"><?php esc_html_e( 'Potencia máxima', 'endurero-electrico' ); ?></span></div>
						<div class="spec"><span class="spec__value">&lt;100<span aria-hidden="true"> kg</span></span><span class="spec__label"><?php esc_html_e( 'Peso aproximado', 'endurero-electrico' ); ?></span></div>
						<div class="spec"><span class="spec__value">L3e</span><span class="spec__label"><?php esc_html_e( 'Homologación', 'endurero-electrico' ); ?></span></div>
						<div class="spec"><span class="spec__value">2×</span><span class="spec__label"><?php esc_html_e( 'Estrategia de batería', 'endurero-electrico' ); ?></span></div>
					</div>
					<p class="machine-panel__note"><?php esc_html_e( 'Neumáticos FIM con mousse, suspensiones y protecciones: preparación probada salida a salida. La estrategia de doble batería se pondrá a prueba en el paddock.', 'endurero-electrico' ); ?></p>
				</div>
			</div>
		</div>
	</section>

	<section class="section" id="episodios" aria-labelledby="episodes-title">
		<div class="section-shell">
			<div class="section-heading">
				<div>
					<p class="eyebrow"><?php esc_html_e( 'KM 25 · Datos reales, sin filtros', 'endurero-electrico' ); ?></p>
					<h2 id="episodes-title"><?php esc_html_e( 'Crónicas de campo.', 'endurero-electrico' ); ?></h2>
				</div>
				<p class="section-heading__aside"><?php esc_html_e( 'Entrenamientos, carreras y pruebas de autonomía. Cada episodio incluye lo que pasó y los datos que ayudan a entenderlo.', 'endurero-electrico' ); ?></p>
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
						<p class="eyebrow"><?php esc_html_e( 'Primer episodio en preparación', 'endurero-electrico' ); ?></p>
						<p><?php esc_html_e( 'Aquí aparecerán las crónicas del proyecto con sus fotos, vídeos y telemetría de cada salida.', 'endurero-electrico' ); ?></p>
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

	<section class="section" id="ruta" aria-labelledby="roadmap-title">
		<div class="section-shell">
			<div class="section-heading">
				<div>
					<p class="eyebrow"><?php esc_html_e( 'KM 38 · Hoja de ruta', 'endurero-electrico' ); ?></p>
					<h2 id="roadmap-title"><?php esc_html_e( 'Destino: línea de salida.', 'endurero-electrico' ); ?></h2>
				</div>
				<p class="section-heading__aside"><?php esc_html_e( 'El plan se irá ajustando según lo que aprendamos en cada salida. La temporada empieza con pruebas; la competición marcará el ritmo.', 'endurero-electrico' ); ?></p>
			</div>
			<div class="roadmap">
				<article class="roadmap__item">
					<span class="roadmap__quarter"><?php esc_html_e( 'T1 · 2027', 'endurero-electrico' ); ?></span>
					<div><h3><?php esc_html_e( 'Medir y entender', 'endurero-electrico' ); ?></h3><p><?php esc_html_e( 'Primeros tests de autonomía, consumo y comportamiento en distintos terrenos.', 'endurero-electrico' ); ?></p></div>
					<span class="roadmap__status"><?php esc_html_e( 'Próximo', 'endurero-electrico' ); ?></span>
				</article>
				<article class="roadmap__item">
					<span class="roadmap__quarter"><?php esc_html_e( 'T2 · 2027', 'endurero-electrico' ); ?></span>
					<div><h3><?php esc_html_e( 'Afinar la puesta a punto', 'endurero-electrico' ); ?></h3><p><?php esc_html_e( 'Adaptación de la moto y estrategia de batería para jornadas más exigentes.', 'endurero-electrico' ); ?></p></div>
					<span class="roadmap__status"><?php esc_html_e( 'Próximo', 'endurero-electrico' ); ?></span>
				</article>
				<article class="roadmap__item">
					<span class="roadmap__quarter"><?php esc_html_e( 'T3 · 2027', 'endurero-electrico' ); ?></span>
					<div><h3><?php esc_html_e( 'Probarse en carrera', 'endurero-electrico' ); ?></h3><p><?php esc_html_e( 'Participación en pruebas de cross-country y aprendizaje en condiciones reales.', 'endurero-electrico' ); ?></p></div>
					<span class="roadmap__status"><?php esc_html_e( 'Próximo', 'endurero-electrico' ); ?></span>
				</article>
				<article class="roadmap__item">
					<span class="roadmap__quarter"><?php esc_html_e( 'T4 · 2027', 'endurero-electrico' ); ?></span>
					<div><h3><?php esc_html_e( 'Cerrar el ciclo', 'endurero-electrico' ); ?></h3><p><?php esc_html_e( 'Auditoría mecánica, conclusiones de temporada y siguientes objetivos.', 'endurero-electrico' ); ?></p></div>
					<span class="roadmap__status"><?php esc_html_e( 'Próximo', 'endurero-electrico' ); ?></span>
				</article>
			</div>
		</div>
	</section>

	<section class="section section--tight" id="contacto" aria-labelledby="contact-title">
		<div class="section-shell">
			<div class="contact-panel">
				<div>
					<p class="eyebrow"><?php esc_html_e( 'META · Comunidad y pruebas', 'endurero-electrico' ); ?></p>
					<h2 id="contact-title"><?php esc_html_e( '¿Quieres probar la eléctrica?', 'endurero-electrico' ); ?></h2>
					<p><?php esc_html_e( 'Cuéntanos qué buscas y te pondremos en contacto con el equipo de Talaria Iberia para información o pruebas disponibles.', 'endurero-electrico' ); ?></p>
				</div>
				<div class="contact-panel__action">
					<a class="button" href="mailto:hola@endureroelectrico.com?subject=Informaci%C3%B3n%20Talaria"><?php esc_html_e( 'Solicitar información', 'endurero-electrico' ); ?> <span aria-hidden="true">↗</span></a>
				</div>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
