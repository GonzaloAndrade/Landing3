<?php
/**
 * Site footer.
 *
 * @package WP_Vibecoder_Starter
 */
?>
<footer class="site-footer">
	<div class="site-container site-footer__top">
		<a class="brand brand--footer" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<span class="brand__mark" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 3v18M3 12h18"/></svg></span>
			<span>Clara<span>Saluddd</span></span>
		</a>
		<p><?php esc_html_e( 'Medicina cercana para cuidar lo que más importa.', 'wp-vibecoder-starter' ); ?></p>
		<div class="footer-contact">
			<a href="tel:+59320000000">+593 2 000 0000</a>
			<a href="mailto:citas@clarasalud.com">citas@clarasalud.com</a>
		</div>
	</div>
	<div class="site-container site-footer__bottom">
		<p>
			<?php
			printf(
				/* translators: %s: Current year. */
				esc_html__( '© %s Clara Salud. Todos los derechos reservados.', 'wp-vibecoder-starter' ),
				esc_html( wp_date( 'Y' ) )
			);
			?>
		</p>
		<p><?php esc_html_e( 'Atención presencial y online', 'wp-vibecoder-starter' ); ?></p>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
