<?php
/**
 * Pie de página del sitio.
 *
 * @package FaltaUno
 */
?>
</main>

<footer class="bg-dark text-white-50 mt-5 py-5">
	<div class="container">
		<div class="row gy-4">
			<div class="col-md-4">
				<h5 class="text-white fw-bold mb-2"><span class="text-primary">⚽</span> Falta Uno</h5>
				<p class="small mb-0">Reservá tu cancha en dos minutos. Disponibilidad real, pago online, sin llamadas.</p>
			</div>
			<div class="col-md-4">
				<h6 class="text-white text-uppercase fw-semibold small mb-3">Plataforma</h6>
				<ul class="list-unstyled small">
					<li class="mb-2"><a class="link-light text-decoration-none" href="<?php echo esc_url( get_post_type_archive_link( 'canchas' ) ); ?>">Buscar canchas</a></li>
					<li class="mb-2"><a class="link-light text-decoration-none" href="<?php echo esc_url( home_url( '/como-funciona/' ) ); ?>">Cómo funciona</a></li>
					<li class="mb-2"><a class="link-light text-decoration-none" href="<?php echo esc_url( home_url( '/registro/' ) ); ?>">Soy dueño de cancha</a></li>
				</ul>
			</div>
			<div class="col-md-4">
				<h6 class="text-white text-uppercase fw-semibold small mb-3">Contacto</h6>
				<p class="small mb-1">hola@faltauno.com.ar</p>
				<p class="small mb-0">Argentina</p>
			</div>
		</div>
		<hr class="border-secondary my-4">
		<p class="small text-center mb-0">&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> Falta Uno. Todos los derechos reservados.</p>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
