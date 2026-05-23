<?php
/**
 * Template Name: Login (Falta Uno)
 *
 * Formulario de login visual. La lógica de autenticación se conecta en el Día 8
 * (sin wp-login.php — handler propio que llama a wp_signon()).
 *
 * @package FaltaUno
 */

get_header();
?>

<section class="py-5 py-lg-6">
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-12 col-md-8 col-lg-5">
				<div class="card border-0 shadow-sm">
					<div class="card-body p-4 p-lg-5">
						<div class="text-center mb-4">
							<div class="display-4 text-primary mb-2">⚽</div>
							<h1 class="h3 fw-bold mb-1">Ingresá a tu cuenta</h1>
							<p class="text-secondary small mb-0">Reservá canchas o gestioná las tuyas</p>
						</div>

						<form action="<?php echo esc_url( home_url( '/login/' ) ); ?>" method="post" class="needs-validation" novalidate>
							<div class="mb-3">
								<label for="fuEmail" class="form-label small fw-semibold">Email</label>
								<input type="email" class="form-control form-control-lg" id="fuEmail" name="fu_email" required autocomplete="email">
							</div>

							<div class="mb-3">
								<div class="d-flex justify-content-between align-items-center">
									<label for="fuPass" class="form-label small fw-semibold mb-0">Contraseña</label>
									<a href="<?php echo esc_url( home_url( '/recuperar/' ) ); ?>" class="small text-decoration-none">Olvidé mi contraseña</a>
								</div>
								<input type="password" class="form-control form-control-lg" id="fuPass" name="fu_password" required autocomplete="current-password">
							</div>

							<div class="form-check mb-4">
								<input class="form-check-input" type="checkbox" id="fuRemember" name="fu_remember" value="1">
								<label class="form-check-label small" for="fuRemember">Mantener sesión iniciada</label>
							</div>

							<?php wp_nonce_field( 'fu_login', 'fu_login_nonce' ); ?>

							<button type="submit" class="btn btn-primary btn-lg w-100 fw-semibold mb-3">
								Ingresar
							</button>
						</form>

						<hr class="my-4">

						<p class="text-center small text-secondary mb-0">
							¿Todavía no tenés cuenta?
							<a href="<?php echo esc_url( home_url( '/registro/' ) ); ?>" class="fw-semibold text-decoration-none">Registrate</a>
						</p>
					</div>
				</div>

				<p class="text-center small text-secondary mt-3 mb-0">
					<i class="bi bi-shield-lock"></i> Login seguro. Tus datos no se comparten.
				</p>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
