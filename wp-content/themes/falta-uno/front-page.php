<?php
/**
 * Home del sitio.
 *
 * Hero + buscador + grid de canchas destacadas + placeholder del mapa.
 *
 * @package FaltaUno
 */

get_header();
?>

<!-- HERO -->
<section class="bg-light py-5 py-lg-6 border-bottom">
	<div class="container">
		<div class="row align-items-center g-4">
			<div class="col-lg-7">
				<h1 class="display-5 fw-bold mb-3">
					Reservá tu cancha de fútbol <span class="text-primary">en dos minutos</span>
				</h1>
				<p class="lead text-secondary mb-4">
					Disponibilidad real, pago online, sin llamadas ni mensajes. Encontrá la cancha que te queda cerca y bloqueá tu horario.
				</p>
				<form class="row g-2" action="<?php echo esc_url( get_post_type_archive_link( 'canchas' ) ); ?>" method="get" role="search">
					<div class="col-12 col-md">
						<label for="fuQ" class="visually-hidden">Buscar canchas</label>
						<input type="search" name="s" id="fuQ" class="form-control form-control-lg" placeholder="Zona, barrio o nombre de cancha">
					</div>
					<div class="col-12 col-md-auto">
						<button type="submit" class="btn btn-primary btn-lg fw-semibold w-100">
							<i class="bi bi-search me-1"></i> Buscar
						</button>
					</div>
				</form>
				<div class="d-flex flex-wrap gap-2 mt-3">
					<a href="<?php echo esc_url( add_query_arg( 'tipo', 'futbol5', get_post_type_archive_link( 'canchas' ) ) ); ?>" class="btn btn-sm btn-outline-secondary rounded-pill">Fútbol 5</a>
					<a href="<?php echo esc_url( add_query_arg( 'tipo', 'futbol7', get_post_type_archive_link( 'canchas' ) ) ); ?>" class="btn btn-sm btn-outline-secondary rounded-pill">Fútbol 7</a>
					<a href="<?php echo esc_url( add_query_arg( 'tipo', 'futbol11', get_post_type_archive_link( 'canchas' ) ) ); ?>" class="btn btn-sm btn-outline-secondary rounded-pill">Fútbol 11</a>
				</div>
			</div>
			<div class="col-lg-5 d-none d-lg-block">
				<div class="ratio ratio-4x3 bg-white border rounded-4 d-flex align-items-center justify-content-center text-secondary">
					<div class="d-flex flex-column align-items-center justify-content-center">
						<i class="bi bi-geo-alt-fill display-1 text-primary"></i>
						<p class="mt-2 mb-0 small">Mapa de canchas (próximamente)</p>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- CANCHAS DESTACADAS -->
<section class="py-5">
	<div class="container">
		<div class="d-flex align-items-end justify-content-between mb-4">
			<div>
				<h2 class="fw-bold mb-1">Canchas destacadas</h2>
				<p class="text-secondary mb-0 small">Las más reservadas de la semana</p>
			</div>
			<a href="<?php echo esc_url( get_post_type_archive_link( 'canchas' ) ); ?>" class="link-primary text-decoration-none fw-semibold small">Ver todas <i class="bi bi-arrow-right"></i></a>
		</div>

		<div class="row g-3">
			<?php
			$fu_destacadas = new WP_Query(
				array(
					'post_type'      => 'canchas',
					'posts_per_page' => 6,
					'post_status'    => 'publish',
				)
			);

			if ( $fu_destacadas->have_posts() ) :
				while ( $fu_destacadas->have_posts() ) :
					$fu_destacadas->the_post();
					?>
					<div class="col-12 col-sm-6 col-lg-4">
						<div class="card h-100 shadow-sm border-0">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'medium_large', array( 'class' => 'card-img-top object-fit-cover', 'style' => 'height:180px;' ) ); ?>
							<?php else : ?>
								<div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height:180px;">
									<i class="bi bi-image text-secondary display-4"></i>
								</div>
							<?php endif; ?>
							<div class="card-body d-flex flex-column">
								<h5 class="card-title fw-semibold mb-2"><?php the_title(); ?></h5>
								<div class="d-flex flex-wrap gap-1 mb-3">
									<span class="badge text-bg-light border">Fútbol 5</span>
									<span class="badge text-bg-light border"><i class="bi bi-geo-alt"></i> Zona</span>
								</div>
								<a href="<?php the_permalink(); ?>" class="btn btn-outline-primary btn-sm mt-auto fw-semibold">Ver cancha</a>
							</div>
						</div>
					</div>
					<?php
				endwhile;
				wp_reset_postdata();
			else :
				?>
				<div class="col-12">
					<div class="alert alert-light border text-center text-secondary mb-0">
						Todavía no hay canchas publicadas.
					</div>
				</div>
				<?php
			endif;
			?>
		</div>
	</div>
</section>

<!-- CTA DUEÑOS -->
<section class="bg-primary bg-opacity-10 py-5">
	<div class="container">
		<div class="row align-items-center g-3">
			<div class="col-lg-8">
				<h3 class="fw-bold mb-2">¿Tenés una cancha?</h3>
				<p class="mb-0 text-secondary">Sumala a Falta Uno y empezá a recibir reservas online. Sin comisiones por publicación durante el lanzamiento.</p>
			</div>
			<div class="col-lg-4 text-lg-end">
				<a href="<?php echo esc_url( home_url( '/registro/' ) ); ?>" class="btn btn-primary btn-lg fw-semibold">Publicar mi cancha</a>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
