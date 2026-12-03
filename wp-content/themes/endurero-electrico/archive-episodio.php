<?php
/**
 * Episode archive.
 *
 * @package Endurero_Electrico
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="contenido">
	<header class="page-intro">
		<div class="section-shell">
			<p class="eyebrow"><?php esc_html_e( 'KM 25 · Diario de campo', 'endurero-electrico' ); ?></p>
			<h1><?php esc_html_e( 'Episodios y datos.', 'endurero-electrico' ); ?></h1>
			<p class="page-intro__description"><?php esc_html_e( 'Cada salida deja una historia y datos reales de autonomía, terreno y rendimiento. Aquí empieza el registro.', 'endurero-electrico' ); ?></p>
		</div>
	</header>
	<div class="section-shell archive-content">
		<?php if ( have_posts() ) : ?>
			<div class="episode-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/episode-card' );
				endwhile;
				?>
			</div>
			<div class="pagination"><?php the_posts_pagination(); ?></div>
		<?php else : ?>
			<div class="episode-grid__empty">
				<p class="eyebrow"><?php esc_html_e( 'Aún no hay episodios', 'endurero-electrico' ); ?></p>
				<p><?php esc_html_e( 'La primera crónica aparecerá aquí cuando se publique.', 'endurero-electrico' ); ?></p>
			</div>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
