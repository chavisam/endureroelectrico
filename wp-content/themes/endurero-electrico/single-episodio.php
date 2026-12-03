<?php
/**
 * Single episode.
 *
 * @package Endurero_Electrico
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="contenido" class="section-shell single-content">
	<?php
	while ( have_posts() ) :
		the_post();
		$distance     = get_post_meta( get_the_ID(), '_ee_distance', true );
		$battery_used = get_post_meta( get_the_ID(), '_ee_battery_used', true );
		$terrain      = get_post_meta( get_the_ID(), '_ee_terrain', true );
		$youtube_url  = get_post_meta( get_the_ID(), '_ee_youtube_url', true );
		?>
		<article <?php post_class( 'single-episode' ); ?>>
			<header class="single-episode__header">
				<p class="eyebrow"><?php echo esc_html( get_the_date() ); ?> · <?php esc_html_e( 'Crónica de campo', 'endurero-electrico' ); ?></p>
				<h1><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p class="single-episode__intro"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
			</header>

			<?php if ( $distance || $battery_used || $terrain ) : ?>
				<div class="single-episode__stats" aria-label="<?php esc_attr_e( 'Datos de la salida', 'endurero-electrico' ); ?>">
					<?php if ( $distance ) : ?><div class="single-episode__stat"><strong><?php echo esc_html( $distance ); ?> km</strong><span><?php esc_html_e( 'Distancia', 'endurero-electrico' ); ?></span></div><?php endif; ?>
					<?php if ( $battery_used ) : ?><div class="single-episode__stat"><strong><?php echo esc_html( $battery_used ); ?>%</strong><span><?php esc_html_e( 'Batería consumida', 'endurero-electrico' ); ?></span></div><?php endif; ?>
					<?php if ( $terrain ) : ?><div class="single-episode__stat"><strong><?php echo esc_html( $terrain ); ?></strong><span><?php esc_html_e( 'Terreno', 'endurero-electrico' ); ?></span></div><?php endif; ?>
					<div class="single-episode__stat"><strong><?php echo esc_html( get_the_date( 'd.m.Y' ) ); ?></strong><span><?php esc_html_e( 'Fecha', 'endurero-electrico' ); ?></span></div>
				</div>
			<?php endif; ?>

			<?php if ( $youtube_url ) : ?>
				<div class="single-episode__media"><?php echo wp_kses_post( wp_oembed_get( $youtube_url ) ); ?></div>
			<?php endif; ?>

			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="single-episode__featured"><?php the_post_thumbnail( 'large' ); ?></figure>
			<?php endif; ?>

			<div class="entry-content"><?php the_content(); ?></div>
			<a class="back-link" href="<?php echo esc_url( get_post_type_archive_link( 'episodio' ) ); ?>">← <?php esc_html_e( 'Volver a episodios', 'endurero-electrico' ); ?></a>
		</article>
		<?php
	endwhile;
	?>
</main>
<?php
get_footer();
