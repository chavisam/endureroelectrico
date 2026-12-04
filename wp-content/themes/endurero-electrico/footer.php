<?php
/**
 * The footer.
 *
 * @package Endurero_Electrico
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<footer class="site-footer">
	<div class="site-footer__inner">
		<p class="site-footer__copy">&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> Endurero Eléctrico · Kilómetro a kilómetro.</p>
		<div class="site-footer__legal">
			<a href="<?php echo esc_attr( 'mailto:' . EE_CONTACT_EMAIL ); ?>"><?php esc_html_e( 'Contacto', 'endurero-electrico' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/privacidad/' ) ); ?>"><?php esc_html_e( 'Privacidad', 'endurero-electrico' ); ?></a>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
