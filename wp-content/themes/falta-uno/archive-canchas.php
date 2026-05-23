<?php
/**
 * Listado de canchas (archive del CPT `canchas`).
 *
 * Filtros visuales (tipo + búsqueda). El filtro por tipo es UI placeholder
 * hasta que existan los meta boxes (Día 3) — ahí se conecta vía `pre_get_posts`
 * leyendo el query var `?tipo=`.
 *
 * @package FaltaUno
 */

get_header();

$fu_busqueda = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '';
$fu_tipo     = isset( $_GET['tipo'] ) ? sanitize_text_field( wp_unslash( $_GET['tipo'] ) ) : '';
$fu_total    = (int) $GLOBALS['wp_query']->found_posts;
$fu_archive  = get_post_type_archive_link( 'canchas' );
?>

<!-- HEADER DEL ARCHIVE -->
<section class="bg-light border-bottom py-4">
	<div class="container">
		<nav aria-label="breadcrumb" class="small mb-2">
			<ol class="breadcrumb mb-0">
				<li class="breadcrumb-item"><a class="text-decoration-none" href="<?php echo esc_url( home_url( '/' ) ); ?>">Inicio</a></li>
				<li class="breadcrumb-item active" aria-current="page">Canchas</li>
			</ol>
		</nav>

		<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3">
			<div>
				<h1 class="h2 fw-bold mb-1">Canchas disponibles</h1>
				<p class="text-secondary mb-0 small">
					<?php
					if ( $fu_busqueda ) {
						printf(
							/* translators: 1 = cantidad de resultados, 2 = término buscado */
							esc_html( _n( '%1$d resultado para "%2$s"', '%1$d resultados para "%2$s"', $fu_total, 'falta-uno' ) ),
							$fu_total,
							esc_html( $fu_busqueda )
						);
					} else {
						printf(
							esc_html( _n( '%d cancha publicada', '%d canchas publicadas', $fu_total, 'falta-uno' ) ),
							$fu_total
						);
					}
					?>
				</p>
			</div>

			<form action="<?php echo esc_url( $fu_archive ); ?>" method="get" role="search" class="d-flex gap-2" style="max-width:420px;">
				<input type="search" name="s" class="form-control" placeholder="Buscar cancha..." value="<?php echo esc_attr( $fu_busqueda ); ?>">
				<?php if ( $fu_tipo ) : ?>
					<input type="hidden" name="tipo" value="<?php echo esc_attr( $fu_tipo ); ?>">
				<?php endif; ?>
				<button type="submit" class="btn btn-primary fw-semibold"><i class="bi bi-search"></i></button>
			</form>
		</div>
	</div>
</section>

<!-- FILTROS POR TIPO (UI placeholder hasta meta boxes - Día 3) -->
<section class="bg-white border-bottom py-3">
	<div class="container">
		<div class="d-flex flex-wrap gap-2 align-items-center">
			<span class="small text-secondary me-2">Filtrar por tipo:</span>
			<?php
			$fu_tipos = array(
				''         => 'Todas',
				'futbol5'  => 'Fútbol 5',
				'futbol7'  => 'Fútbol 7',
				'futbol11' => 'Fútbol 11',
			);
			foreach ( $fu_tipos as $slug => $label ) {
				$url = $slug
					? add_query_arg( 'tipo', $slug, $fu_archive )
					: ( $fu_busqueda ? add_query_arg( 's', $fu_busqueda, $fu_archive ) : $fu_archive );
				$is_active = ( $slug === $fu_tipo );
				$classes   = $is_active
					? 'btn btn-sm btn-primary rounded-pill fw-semibold'
					: 'btn btn-sm btn-outline-secondary rounded-pill';
				printf(
					'<a href="%s" class="%s">%s</a>',
					esc_url( $url ),
					esc_attr( $classes ),
					esc_html( $label )
				);
			}
			?>
		</div>
	</div>
</section>

<!-- GRID DE CANCHAS -->
<section class="py-5">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="row g-3">
				<?php while ( have_posts() ) : the_post(); ?>
					<div class="col-12 col-sm-6 col-lg-4">
						<article <?php post_class( 'card h-100 shadow-sm border-0' ); ?>>
							<?php if ( has_post_thumbnail() ) : ?>
								<a href="<?php the_permalink(); ?>" class="text-decoration-none">
									<?php the_post_thumbnail( 'medium_large', array( 'class' => 'card-img-top object-fit-cover', 'style' => 'height:200px;' ) ); ?>
								</a>
							<?php else : ?>
								<a href="<?php the_permalink(); ?>" class="card-img-top bg-light d-flex align-items-center justify-content-center text-decoration-none" style="height:200px;">
									<i class="bi bi-image text-secondary display-4"></i>
								</a>
							<?php endif; ?>
							<div class="card-body d-flex flex-column">
								<h2 class="h5 fw-semibold mb-2">
									<a class="text-decoration-none text-dark stretched-link" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
								</h2>
								<div class="d-flex flex-wrap gap-1 mb-3">
									<span class="badge text-bg-light border"><i class="bi bi-geo-alt"></i> Zona</span>
									<span class="badge text-bg-light border">Fútbol 5</span>
								</div>
								<div class="mt-auto small text-secondary">
									<i class="bi bi-currency-dollar"></i> Consultá horarios y precios
								</div>
							</div>
						</article>
					</div>
				<?php endwhile; ?>
			</div>

			<!-- PAGINACIÓN -->
			<nav class="mt-5" aria-label="Paginación de canchas">
				<?php
				the_posts_pagination(
					array(
						'mid_size'  => 2,
						'prev_text' => '&larr; Anteriores',
						'next_text' => 'Siguientes &rarr;',
						'class'     => 'pagination justify-content-center',
					)
				);
				?>
			</nav>
		<?php else : ?>
			<div class="text-center py-5">
				<i class="bi bi-search display-1 text-secondary opacity-50"></i>
				<h3 class="h5 mt-3 fw-semibold">No encontramos canchas</h3>
				<p class="text-secondary mb-4">Probá con otra búsqueda o sacá los filtros.</p>
				<a href="<?php echo esc_url( $fu_archive ); ?>" class="btn btn-outline-primary fw-semibold">Ver todas las canchas</a>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
