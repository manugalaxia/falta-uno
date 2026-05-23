<?php
/**
 * Ficha individual de una cancha (single del CPT `canchas`).
 *
 * Layout mobile-first:
 *  - Galería (foto principal + miniaturas placeholder)
 *  - Datos básicos (tipo, ubicación, teléfono, precio) — placeholders hasta meta boxes (Día 3)
 *  - Calendario de disponibilidad (contenedor listo, FullCalendar se enchufa Día 6)
 *  - Descripción libre del post
 *  - CTA Reservar
 *
 * @package FaltaUno
 */

get_header();

while ( have_posts() ) :
	the_post();

	// Los meta keys con prefijo fu_ vienen poblados desde el Día 3 (meta boxes).
	// Hasta entonces estos returns vacíos triggerean el fallback "placeholder".
	$fu_direccion = get_post_meta( get_the_ID(), 'fu_cancha_direccion', true );
	$fu_tipo      = get_post_meta( get_the_ID(), 'fu_cancha_tipo', true );
	$fu_precio    = get_post_meta( get_the_ID(), 'fu_cancha_precio_hora', true );
	$fu_telefono  = get_post_meta( get_the_ID(), 'fu_cancha_telefono', true );

	$fu_tipo_labels = array(
		'futbol5'  => 'Fútbol 5',
		'futbol7'  => 'Fútbol 7',
		'futbol11' => 'Fútbol 11',
	);
	$fu_tipo_label = $fu_tipo && isset( $fu_tipo_labels[ $fu_tipo ] ) ? $fu_tipo_labels[ $fu_tipo ] : 'Tipo a confirmar';
	?>

	<!-- BREADCRUMB -->
	<section class="bg-light border-bottom py-3">
		<div class="container">
			<nav aria-label="breadcrumb" class="small mb-0">
				<ol class="breadcrumb mb-0">
					<li class="breadcrumb-item"><a class="text-decoration-none" href="<?php echo esc_url( home_url( '/' ) ); ?>">Inicio</a></li>
					<li class="breadcrumb-item"><a class="text-decoration-none" href="<?php echo esc_url( get_post_type_archive_link( 'canchas' ) ); ?>">Canchas</a></li>
					<li class="breadcrumb-item active" aria-current="page"><?php the_title(); ?></li>
				</ol>
			</nav>
		</div>
	</section>

	<!-- GALERÍA + HEADER -->
	<section class="py-4 py-lg-5">
		<div class="container">
			<div class="row g-4">

				<div class="col-lg-7">
					<?php if ( has_post_thumbnail() ) : ?>
						<?php the_post_thumbnail( 'large', array( 'class' => 'img-fluid rounded-4 w-100 object-fit-cover', 'style' => 'max-height:420px;' ) ); ?>
					<?php else : ?>
						<div class="bg-light rounded-4 d-flex align-items-center justify-content-center" style="height:380px;">
							<div class="text-center text-secondary">
								<i class="bi bi-image display-1"></i>
								<p class="mt-2 mb-0 small">Foto próximamente</p>
							</div>
						</div>
					<?php endif; ?>

					<div class="row row-cols-3 g-2 mt-2">
						<?php for ( $i = 0; $i < 3; $i++ ) : ?>
							<div class="col">
								<div class="bg-light rounded-3 d-flex align-items-center justify-content-center" style="height:80px;">
									<i class="bi bi-image text-secondary fs-3 opacity-50"></i>
								</div>
							</div>
						<?php endfor; ?>
					</div>
				</div>

				<div class="col-lg-5">
					<div class="d-flex flex-wrap gap-2 mb-2">
						<span class="badge text-bg-primary"><?php echo esc_html( $fu_tipo_label ); ?></span>
						<span class="badge text-bg-light border"><i class="bi bi-star-fill text-warning"></i> Nueva</span>
					</div>

					<h1 class="h2 fw-bold mb-2"><?php the_title(); ?></h1>

					<p class="text-secondary mb-3">
						<i class="bi bi-geo-alt-fill text-primary"></i>
						<?php echo $fu_direccion ? esc_html( $fu_direccion ) : '<span class="opacity-75">Dirección a confirmar</span>'; ?>
					</p>

					<div class="card border-0 shadow-sm mb-3">
						<div class="card-body">
							<div class="row text-center g-3">
								<div class="col-6 border-end">
									<div class="text-secondary small">Precio por hora</div>
									<div class="h4 fw-bold mb-0 text-primary">
										<?php echo $fu_precio ? '$' . esc_html( number_format( (float) $fu_precio, 0, ',', '.' ) ) : '—'; ?>
									</div>
								</div>
								<div class="col-6">
									<div class="text-secondary small">Contacto</div>
									<div class="h6 fw-semibold mb-0">
										<?php echo $fu_telefono ? esc_html( $fu_telefono ) : '—'; ?>
									</div>
								</div>
							</div>
						</div>
					</div>

					<a href="#fu-calendario" class="btn btn-primary btn-lg w-100 fw-semibold mb-2">
						<i class="bi bi-calendar-check me-1"></i> Reservar horario
					</a>
					<a href="#fu-mapa" class="btn btn-outline-secondary w-100">
						<i class="bi bi-map me-1"></i> Ver en el mapa
					</a>
				</div>
			</div>
		</div>
	</section>

	<!-- CALENDARIO (contenedor listo para FullCalendar — Día 6) -->
	<section class="bg-light py-5" id="fu-calendario">
		<div class="container">
			<h2 class="h4 fw-bold mb-3"><i class="bi bi-calendar3 text-primary"></i> Disponibilidad</h2>
			<div class="card border-0 shadow-sm">
				<div class="card-body p-4">
					<!--
						Contenedor para FullCalendar.js. La inicialización JS llega en el Día 6
						(endpoint AJAX de disponibilidad + render). El data-cancha-id queda
						disponible para el JS futuro.
					-->
					<div
						id="fu-calendario-cancha"
						data-cancha-id="<?php echo esc_attr( get_the_ID() ); ?>"
						class="d-flex align-items-center justify-content-center text-secondary"
						style="min-height:360px; border:2px dashed #dee2e6; border-radius:.75rem;"
					>
						<div class="text-center">
							<i class="bi bi-calendar2-week display-2 opacity-25"></i>
							<p class="mt-3 mb-0">Vas a ver acá los horarios disponibles</p>
							<p class="small opacity-75 mb-0">(calendario interactivo — próximamente)</p>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- DESCRIPCIÓN + MAPA -->
	<section class="py-5">
		<div class="container">
			<div class="row g-4">
				<div class="col-lg-7">
					<h2 class="h4 fw-bold mb-3">Sobre la cancha</h2>
					<div class="text-secondary">
						<?php
						if ( get_the_content() ) {
							the_content();
						} else {
							echo '<p class="opacity-75">El dueño todavía no agregó una descripción.</p>';
						}
						?>
					</div>
				</div>
				<div class="col-lg-5" id="fu-mapa">
					<h2 class="h4 fw-bold mb-3">Ubicación</h2>
					<div class="bg-light rounded-4 d-flex align-items-center justify-content-center" style="height:280px;">
						<div class="text-center text-secondary">
							<i class="bi bi-map display-3 text-primary"></i>
							<p class="small mb-0 mt-2">Mapa (Google Maps — Día 7)</p>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<?php
endwhile;

get_footer();
