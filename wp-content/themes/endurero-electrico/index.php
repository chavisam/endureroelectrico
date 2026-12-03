<?php
/**
 * Fallback template for standard posts and pages.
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
			<p class="eyebrow"><?php esc_html_e( 'Endurero Eléctrico', 'endurero-electrico' ); ?></p>
			<h1><?php echo esc_html( is_home() ? __( 'Diario de campo.', 'endurero-electrico' ) : wp_strip_all_tags( get_the_archive_title() ) ); ?></h1>
		</div>
	</header>
	<div class="section-shell archive-content">
		<?php if ( have_posts() ) : ?>
			<div class="episode-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<a class="episode-card" href="<?php the_permalink(); ?>">
						<div class="episode-card__image">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'ee-episode-card' ); ?>
							<?php else : ?>
								<span class="episode-card__placeholder"><?php esc_html_e( 'Diario de campo', 'endurero-electrico' ); ?></span>
							<?php endif; ?>
						</div>
						<div class="episode-card__body">
							<div class="episode-card__meta"><span><?php echo esc_html( get_the_date() ); ?></span></div>
							<h2 class="episode-card__title"><?php the_title(); ?></h2>
							<p class="episode-card__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
						</div>
					</a>
					<?php
				endwhile;
				?>
			</div>
			<div class="pagination"><?php the_posts_pagination(); ?></div>
		<?php else : ?>
			<p><?php esc_html_e( 'Todavía no hay publicaciones.', 'endurero-electrico' ); ?></p>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
