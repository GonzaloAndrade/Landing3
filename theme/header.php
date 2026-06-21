<?php
/**
 * Site header.
 *
 * @package WP_Vibecoder_Starter
 */
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'wp-vibecoder-starter' ); ?></a>

<header class="site-header">
	<div class="site-container site-header__inner">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'Clara Salud — Inicio', 'wp-vibecoder-starter' ); ?>">
			<span class="brand__mark" aria-hidden="true">
				<svg viewBox="0 0 24 24" role="img"><path d="M12 3v18M3 12h18"/></svg>
			</span>
			<span>Clara<span>Salud</span></span>
		</a>

		<nav class="site-nav" aria-label="<?php esc_attr_e( 'Navegación principal', 'wp-vibecoder-starter' ); ?>">
			<a href="<?php echo esc_url( home_url( '/#servicios' ) ); ?>"><?php esc_html_e( 'Servicios', 'wp-vibecoder-starter' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/#nosotros' ) ); ?>"><?php esc_html_e( 'Nosotros', 'wp-vibecoder-starter' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/#como-funciona' ) ); ?>"><?php esc_html_e( 'Cómo funciona', 'wp-vibecoder-starter' ); ?></a>
		</nav>

		<a class="button button--small" href="<?php echo esc_url( home_url( '/#contacto' ) ); ?>">
			<?php esc_html_e( 'Reservar cita', 'wp-vibecoder-starter' ); ?>
		</a>
	</div>
</header>
