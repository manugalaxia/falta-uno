<?php
/**
 * Template Name: Registro (Falta Uno)
 *
 * Formulario de registro. La asignación de rol según opción elegida
 * ("jugador" / "dueno_cancha") se conecta en el Día 8.
 *
 * @package FaltaUno
 */

get_header();
?>

<section class="py-5 py-lg-6">
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-12 col-md-9 col-lg-6">
				<div class="card border-0 shadow-sm">
					<div class="card-body p-4 p-lg-5">
						<div class="text-center mb-4">
							<div class="display-4 text-primary mb-2">⚽</div>
							<h1 class="h3 fw-bold mb-1">Creá tu cuenta</h1>
							<p class="text-secondary small mb-0">Gratis. Sin tarjeta. Sin compromiso.</p>
						</div>

						<form action="<?php echo esc_url( home_url( '/registro/' ) ); ?>" method="post" class="needs-validation" novalidate>

							<!-- TIPO DE CUENTA -->
							<div class="mb-4">
								<label class="form-label small fw-semibold mb-2">¿Cómo vas a usar Falta Uno?</label>
								<div class="row g-2">
									<div class="col-6">
										<input type="radio" class="btn-check" name="fu_rol" id="fuRolJugador" value="jugador" checked>
										<label class="btn btn-outline-primary w-100 d-flex flex-column align-items-center py-3" for="fuRolJugador">
											<i class="bi bi-person-fill fs-3 mb-1"></i>
											<span class="fw-semibold">Reservar</span>
											<small class="opacity-75">Soy jugador</small>
										</label>
									</div>
									<div class="col-6">
										<input type="radio" class="btn-check" name="fu_rol" id="fuRolDueno" value="dueno_cancha">
										<label class="btn btn-outline-primary w-100 d-flex flex-column align-items-center py-3" for="fuRolDueno">
											<i class="bi bi-building fs-3 mb-1"></i>
											<span class="fw-semibold">Publicar</span>
											<small class="opacity-75">Tengo cancha</small>
										</label>
									</div>
								</div>
							</div>

							<div class="mb-3">
								<label for="fuNombre" class="form-label small fw-semibold">Nombre y apellido</label>
								<input type="text" class="form-control form-control-lg" id="fuNombre" name="fu_nombre" required autocomplete="name">
							</div>

							<div class="mb-3">
								<label for="fuEmailReg" class="form-label small fw-semibold">Email</label>
								<input type="email" class="form-control form-control-lg" id="fuEmailReg" name="fu_email" required autocomplete="email">
							</div>

							<div class="mb-3">
								<label for="fuTel" class="form-label small fw-semibold">Teléfono <span class="text-secondary fw-normal">(opcional)</span></label>
								<input type="tel" class="form-control form-control-lg" id="fuTel" name="fu_telefono" autocomplete="tel" placeholder="+54 9 11 ...">
							</div>

							<div class="mb-3">
								<label for="fuPassReg" class="form-label small fw-semibold">Contraseña</label>
								<input type="password" class="form-control form-control-lg" id="fuPassReg" name="fu_password" required minlength="8" autocomplete="new-password">
								<div class="form-text small">Mínimo 8 caracteres.</div>
							</div>

							<div class="form-check mb-4">
								<input class="form-check-input" type="checkbox" id="fuTerms" name="fu_terms" required>
								<label class="form-check-label small" for="fuTerms">
									Acepto los <a href="#" class="text-decoration-none">términos de servicio</a> y la <a href="#" class="text-decoration-none">política de privacidad</a>.
								</label>
							</div>

							<?php wp_nonce_field( 'fu_registro', 'fu_registro_nonce' ); ?>

							<button type="submit" class="btn btn-primary btn-lg w-100 fw-semibold mb-3">
								Crear mi cuenta
							</button>
						</form>

						<hr class="my-4">

						<p class="text-center small text-secondary mb-0">
							¿Ya tenés cuenta?
							<a href="<?php echo esc_url( home_url( '/login/' ) ); ?>" class="fw-semibold text-decoration-none">Ingresá</a>
						</p>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
