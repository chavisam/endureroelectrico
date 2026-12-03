<?php
/**
 * Episode card used by the home and archive templates.
 *
 * @package Endurero_Electrico
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$distance     = get_post_meta( get_the_ID(), '_ee_distance', true );
$battery_used = get_post_meta( get_the_ID(), '_ee_battery_used', true );
$categories   = get_the_category();
?>
<a class="episode-card" href="<?php the_permalink(); ?>">
	<div class="episode-card__image">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'ee-episode-card' ); ?>
		<?php else : ?>
			<span class="episode-card__placeholder"><?php esc_html_e( 'Diario de campo', 'endurero-electrico' ); ?></span>
		<?php endif; ?>
		<span class="episode-card__play" aria-hidden="true">↗</span>
	</div>
	<div class="episode-card__body">
		<div class="episode-card__meta">
			<span><?php echo esc_html( get_the_date() ); ?></span>
			<?php if ( ! empty( $categories ) ) : ?><span><?php echo esc_html( $categories[0]->name ); ?></span><?php endif; ?>
		</div>
		<h3 class="episode-card__title"><?php the_title(); ?></h3>
		<p class="episode-card__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
		<div class="episode-card__stats">
			<?php if ( $distance ) : ?><span><?php echo esc_html( $distance ); ?> km</span><?php endif; ?>
			<?php if ( $battery_used ) : ?><span><?php echo esc_html( $battery_used ); ?>% batería</span><?php endif; ?>
			<span><?php esc_html_e( 'Leer crónica', 'endurero-electrico' ); ?> →</span>
		</div>
	</div>
</a>
