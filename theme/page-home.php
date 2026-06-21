<?php
/**
 * Home page template.
 *
 * @package WP_Vibecoder_Starter
 */

get_header();
?>

<main id="primary" class="site-main">
	<section class="hero" aria-labelledby="hero-title">
		<div class="site-container hero__grid">
			<div class="hero__content">
				<p class="eyebrow"><span aria-hidden="true"></span><?php esc_html_e( 'Medicina humana, atención cercana', 'wp-vibecoder-starter' ); ?></p>
				<h1 id="hero-title"><?php esc_html_e( 'Tu salud, explicada con claridad.', 'wp-vibecoder-starter' ); ?></h1>
				<p class="hero__lead"><?php esc_html_e( 'Te acompañamos con consultas sin prisas, diagnósticos claros y un plan de cuidado pensado para tu vida.', 'wp-vibecoder-starter' ); ?></p>
				<div class="hero__actions">
					<a class="button" href="#contacto"><?php esc_html_e( 'Reservar una cita', 'wp-vibecoder-starter' ); ?><span aria-hidden="true">→</span></a>
					<a class="text-link" href="tel:+59320000000">
						<span class="icon-circle" aria-hidden="true">
							<svg viewBox="0 0 24 24"><path d="M8.7 3.4 10.3 7c.2.5.1 1-.3 1.4L8.6 9.8a13.2 13.2 0 0 0 5.6 5.6l1.4-1.4c.4-.4.9-.5 1.4-.3l3.6 1.6c.5.2.8.7.7 1.3l-.5 3.1c-.1.6-.6 1-1.2 1C10.6 20.7 3.3 13.4 3.3 4.4c0-.6.4-1.1 1-1.2l3.1-.5c.6-.1 1.1.2 1.3.7Z"/></svg>
						</span>
						<?php esc_html_e( 'Llámanos', 'wp-vibecoder-starter' ); ?>
					</a>
				</div>
				<div class="hero__trust">
					<div class="avatar-group" aria-hidden="true"><span>A</span><span>M</span><span>L</span></div>
					<p><strong><?php esc_html_e( 'Más de 2.000 pacientes', 'wp-vibecoder-starter' ); ?></strong><br><?php esc_html_e( 'ya cuidan su salud con nosotros', 'wp-vibecoder-starter' ); ?></p>
				</div>
			</div>

			<div class="hero__visual">
				<div class="hero__image-wrap">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/medical-hero.jpg' ); ?>" alt="<?php esc_attr_e( 'Doctora de Clara Salud en una consulta luminosa', 'wp-vibecoder-starter' ); ?>" width="1717" height="916">
				</div>
				<div class="rating-card">
					<span class="rating-card__icon" aria-hidden="true">★</span>
					<p><strong>4.9/5</strong><span><?php esc_html_e( 'Valoración de pacientes', 'wp-vibecoder-starter' ); ?></span></p>
				</div>
			</div>
		</div>
	</section>

	<section class="section services" id="servicios" aria-labelledby="services-title">
		<div class="site-container">
			<div class="section-heading">
				<div>
					<p class="eyebrow"><?php esc_html_e( 'Cómo podemos ayudarte', 'wp-vibecoder-starter' ); ?></p>
					<h2 id="services-title"><?php esc_html_e( 'Cuidado médico para cada etapa.', 'wp-vibecoder-starter' ); ?></h2>
				</div>
				<p><?php esc_html_e( 'Un equipo cercano que escucha, previene y te ayuda a tomar mejores decisiones sobre tu salud.', 'wp-vibecoder-starter' ); ?></p>
			</div>

			<div class="service-grid">
				<article class="service-card">
					<span class="service-card__icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 21s-8-4.6-8-11a4.5 4.5 0 0 1 8-2.8A4.5 4.5 0 0 1 20 10c0 6.4-8 11-8 11Z"/><path d="m8 12 2.2 2.2L16 9"/></svg></span>
					<h3><?php esc_html_e( 'Medicina general', 'wp-vibecoder-starter' ); ?></h3>
					<p><?php esc_html_e( 'Atención integral para resolver tus dudas, síntomas y necesidades de salud cotidianas.', 'wp-vibecoder-starter' ); ?></p>
					<a href="#contacto"><?php esc_html_e( 'Saber más', 'wp-vibecoder-starter' ); ?><span aria-hidden="true">→</span></a>
				</article>
				<article class="service-card service-card--accent">
					<span class="service-card__icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 19h16M6 16l3-4 3 2 5-7 2 2"/><path d="M6 5v11"/></svg></span>
					<h3><?php esc_html_e( 'Chequeos preventivos', 'wp-vibecoder-starter' ); ?></h3>
					<p><?php esc_html_e( 'Revisiones personalizadas para detectar riesgos a tiempo y cuidar tu bienestar a largo plazo.', 'wp-vibecoder-starter' ); ?></p>
					<a href="#contacto"><?php esc_html_e( 'Saber más', 'wp-vibecoder-starter' ); ?><span aria-hidden="true">→</span></a>
				</article>
				<article class="service-card">
					<span class="service-card__icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="13" rx="2"/><path d="m8 21 4-3 4 3M8 10h.01M12 10h.01M16 10h.01"/></svg></span>
					<h3><?php esc_html_e( 'Consulta online', 'wp-vibecoder-starter' ); ?></h3>
					<p><?php esc_html_e( 'Habla con un profesional desde donde estés y recibe orientación de forma cómoda y segura.', 'wp-vibecoder-starter' ); ?></p>
					<a href="#contacto"><?php esc_html_e( 'Saber más', 'wp-vibecoder-starter' ); ?><span aria-hidden="true">→</span></a>
				</article>
			</div>
		</div>
	</section>

	<section class="section about" id="nosotros" aria-labelledby="about-title">
		<div class="site-container about__grid">
			<div class="about__visual" aria-hidden="true">
				<div class="about__shape about__shape--one"></div>
				<div class="about__shape about__shape--two">
					<span>15+</span>
					<p><?php esc_html_e( 'años cuidando de familias', 'wp-vibecoder-starter' ); ?></p>
				</div>
				<div class="about__quote"><?php esc_html_e( 'Cuidar también es escuchar.', 'wp-vibecoder-starter' ); ?></div>
			</div>
			<div class="about__content">
				<p class="eyebrow"><?php esc_html_e( 'Una medicina diferente', 'wp-vibecoder-starter' ); ?></p>
				<h2 id="about-title"><?php esc_html_e( 'Primero te escuchamos. Después, cuidamos.', 'wp-vibecoder-starter' ); ?></h2>
				<p><?php esc_html_e( 'Creemos que una buena consulta empieza por comprenderte. Por eso dedicamos tiempo a explicarte cada paso y construir contigo un plan que tenga sentido.', 'wp-vibecoder-starter' ); ?></p>
				<ul class="check-list">
					<li><?php esc_html_e( 'Profesionales con experiencia y vocación', 'wp-vibecoder-starter' ); ?></li>
					<li><?php esc_html_e( 'Consultas claras, cercanas y sin prisas', 'wp-vibecoder-starter' ); ?></li>
					<li><?php esc_html_e( 'Seguimiento continuo y personalizado', 'wp-vibecoder-starter' ); ?></li>
				</ul>
				<a class="text-link text-link--arrow" href="#contacto"><?php esc_html_e( 'Conoce nuestro enfoque', 'wp-vibecoder-starter' ); ?><span aria-hidden="true">→</span></a>
			</div>
		</div>
	</section>

	<section class="section process" id="como-funciona" aria-labelledby="process-title">
		<div class="site-container">
			<div class="process__heading">
				<p class="eyebrow"><?php esc_html_e( 'Empezar es sencillo', 'wp-vibecoder-starter' ); ?></p>
				<h2 id="process-title"><?php esc_html_e( 'Tu cita, en tres pasos.', 'wp-vibecoder-starter' ); ?></h2>
			</div>
			<ol class="steps">
				<li><span>01</span><h3><?php esc_html_e( 'Elige tu consulta', 'wp-vibecoder-starter' ); ?></h3><p><?php esc_html_e( 'Cuéntanos qué necesitas y encuentra la atención adecuada.', 'wp-vibecoder-starter' ); ?></p></li>
				<li><span>02</span><h3><?php esc_html_e( 'Reserva tu horario', 'wp-vibecoder-starter' ); ?></h3><p><?php esc_html_e( 'Escoge el día y la hora que mejor encajen contigo.', 'wp-vibecoder-starter' ); ?></p></li>
				<li><span>03</span><h3><?php esc_html_e( 'Te acompañamos', 'wp-vibecoder-starter' ); ?></h3><p><?php esc_html_e( 'Recibe atención cercana y un plan claro para seguir cuidándote.', 'wp-vibecoder-starter' ); ?></p></li>
			</ol>
		</div>
	</section>

	<section class="testimonial" aria-label="<?php esc_attr_e( 'Testimonio de paciente', 'wp-vibecoder-starter' ); ?>">
		<div class="site-container testimonial__inner">
			<span class="quote-mark" aria-hidden="true">“</span>
			<blockquote><?php esc_html_e( 'Por primera vez sentí que una doctora se tomaba el tiempo de escucharme y explicarme todo sin palabras complicadas.', 'wp-vibecoder-starter' ); ?></blockquote>
			<div class="patient">
				<span aria-hidden="true">CM</span>
				<p><strong><?php esc_html_e( 'Carolina M.', 'wp-vibecoder-starter' ); ?></strong><br><?php esc_html_e( 'Paciente de Clara Salud', 'wp-vibecoder-starter' ); ?></p>
			</div>
		</div>
	</section>

	<section class="section contact" id="contacto" aria-labelledby="contact-title">
		<div class="site-container contact__card">
			<div>
				<p class="eyebrow"><?php esc_html_e( 'Estamos para ayudarte', 'wp-vibecoder-starter' ); ?></p>
				<h2 id="contact-title"><?php esc_html_e( 'Da hoy el primer paso para sentirte mejor.', 'wp-vibecoder-starter' ); ?></h2>
				<p><?php esc_html_e( 'Agenda tu cita y nuestro equipo se pondrá en contacto contigo para confirmar todos los detalles.', 'wp-vibecoder-starter' ); ?></p>
			</div>
			<div class="contact__actions">
				<a class="button button--light" href="tel:+59320000000"><?php esc_html_e( 'Llamar para reservar', 'wp-vibecoder-starter' ); ?><span aria-hidden="true">→</span></a>
				<a href="mailto:citas@clarasalud.com">citas@clarasalud.com</a>
				<small><?php esc_html_e( 'Lunes a viernes · 8:00 a 18:00', 'wp-vibecoder-starter' ); ?></small>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
