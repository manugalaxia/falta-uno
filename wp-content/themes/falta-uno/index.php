<?php
/**
 * Fallback genérico.
 *
 * WordPress lo usa cuando no encuentra un template más específico. En Falta Uno
 * los templates principales son front-page.php, archive-canchas.php y
 * single-canchas.php; este index es solo el catch-all obligatorio.
 *
 * @package FaltaUno
 */

get_header();
?>

<section class="container py-5">
	<?php if ( have_posts() ) : ?>
		<div class="row g-4">
			<?php while ( have_posts() ) : the_post(); ?>
				<div class="col-12 col-md-6 col-lg-4">
					<article <?php post_class( 'card h-100 shadow-sm border-0' ); ?>>
						<?php if ( has_post_thumbnail() ) : ?>
							<?php the_post_thumbnail( 'medium_large', array( 'class' => 'card-img-top object-fit-cover', 'style' => 'height:180px;' ) ); ?>
						<?php endif; ?>
						<div class="card-body d-flex flex-column">
							<h2 class="h5 fw-semibold mb-2"><a class="text-decoration-none text-dark" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<div class="text-secondary small mb-3"><?php the_excerpt(); ?></div>
							<a href="<?php the_permalink(); ?>" class="btn btn-outline-primary btn-sm mt-auto fw-semibold">Ver más</a>
						</div>
					</article>
				</div>
			<?php endwhile; ?>
		</div>

		<nav class="mt-5" aria-label="Paginación">
			<div class="d-flex justify-content-between">
				<div><?php previous_posts_link( '&larr; Anteriores' ); ?></div>
				<div><?php next_posts_link( 'Siguientes &rarr;' ); ?></div>
			</div>
		</nav>
	<?php else : ?>
		<div class="alert alert-light border text-center text-secondary">
			No se encontraron contenidos.
		</div>
	<?php endif; ?>
</section>

<?php
get_footer();
