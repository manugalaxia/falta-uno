<?php
/**
 * Template Name: Mi panel (Falta Uno)
 *
 * Panel del usuario logueado. Layout placeholder con secciones según rol.
 * La lógica real (mis reservas, mis canchas, mis ingresos) se conecta
 * en el Día 8-9 una vez que el flujo de autenticación esté en pie.
 *
 * @package FaltaUno
 */

get_header();

$fu_user      = is_user_logged_in() ? wp_get_current_user() : null;
$fu_es_jugador = $fu_user && in_array( 'jugador', (array) $fu_user->roles, true );
$fu_es_dueno   = $fu_user && in_array( 'dueno_cancha', (array) $fu_user->roles, true );
$fu_es_admin   = $fu_user && in_array( 'administrator', (array) $fu_user->roles, true );
?>

<section class="bg-light border-bottom py-4">
	<div class="container">
		<nav aria-label="breadcrumb" class="small mb-2">
			<ol class="breadcrumb mb-0">
				<li class="breadcrumb-item"><a class="text-decoration-none" href="<?php echo esc_url( home_url( '/' ) ); ?>">Inicio</a></li>
				<li class="breadcrumb-item active" aria-current="page">Mi panel</li>
			</ol>
		</nav>

		<?php if ( $fu_user ) : ?>
			<h1 class="h2 fw-bold mb-0">Hola, <span class="text-primary"><?php echo esc_html( $fu_user->display_name ?: $fu_user->user_email ); ?></span></h1>
			<p class="text-secondary mb-0 small">
				<?php
				if ( $fu_es_admin ) {
					echo 'Administrador';
				} elseif ( $fu_es_dueno ) {
					echo 'Dueño de cancha';
				} elseif ( $fu_es_jugador ) {
					echo 'Jugador';
				} else {
					echo 'Cuenta sin rol asignado';
				}
				?>
			</p>
		<?php else : ?>
			<h1 class="h2 fw-bold mb-0">Mi panel</h1>
			<p class="text-secondary mb-0 small">Tu espacio personal en Falta Uno</p>
		<?php endif; ?>
	</div>
</section>

<section class="py-5">
	<div class="container">

		<?php if ( ! $fu_user ) : ?>

			<!-- ESTADO NO LOGUEADO -->
			<div class="row justify-content-center">
				<div class="col-12 col-md-8 col-lg-6">
					<div class="card border-0 shadow-sm text-center">
						<div class="card-body p-5">
							<i class="bi bi-person-lock display-1 text-primary opacity-75 mb-3"></i>
							<h2 class="h4 fw-bold mb-2">Necesitás ingresar</h2>
							<p class="text-secondary mb-4">Iniciá sesión o creá tu cuenta para ver tus reservas y gestionar tus canchas.</p>
							<div class="d-grid gap-2 d-md-flex justify-content-md-center">
								<a href="<?php echo esc_url( home_url( '/login/' ) ); ?>" class="btn btn-primary btn-lg fw-semibold">Ingresar</a>
								<a href="<?php echo esc_url( home_url( '/registro/' ) ); ?>" class="btn btn-outline-primary btn-lg fw-semibold">Registrarme</a>
							</div>
						</div>
					</div>
				</div>
			</div>

		<?php else : ?>

			<!-- DASHBOARD CARDS (placeholder) -->
			<div class="row g-3">

				<?php if ( $fu_es_jugador || $fu_es_admin ) : ?>
					<div class="col-12 col-md-6 col-lg-4">
						<div class="card h-100 border-0 shadow-sm">
							<div class="card-body">
								<div class="d-flex align-items-center mb-2">
									<i class="bi bi-calendar-check text-primary fs-3 me-2"></i>
									<h2 class="h5 fw-bold mb-0">Mis reservas</h2>
								</div>
								<p class="text-secondary small mb-3">Próximos partidos y tu historial.</p>
								<p class="text-secondary fst-italic small mb-0">Se conecta en el Día 9.</p>
							</div>
						</div>
					</div>
				<?php endif; ?>

				<?php if ( $fu_es_dueno || $fu_es_admin ) : ?>
					<div class="col-12 col-md-6 col-lg-4">
						<div class="card h-100 border-0 shadow-sm">
							<div class="card-body">
								<div class="d-flex align-items-center mb-2">
									<i class="bi bi-geo-alt text-primary fs-3 me-2"></i>
									<h2 class="h5 fw-bold mb-0">Mis canchas</h2>
								</div>
								<p class="text-secondary small mb-3">Publicá, editá horarios y mirá las reservas.</p>
								<p class="text-secondary fst-italic small mb-0">Se conecta en el Día 7.</p>
							</div>
						</div>
					</div>

					<div class="col-12 col-md-6 col-lg-4">
						<div class="card h-100 border-0 shadow-sm">
							<div class="card-body">
								<div class="d-flex align-items-center mb-2">
									<i class="bi bi-cash-coin text-primary fs-3 me-2"></i>
									<h2 class="h5 fw-bold mb-0">Ingresos</h2>
								</div>
								<p class="text-secondary small mb-3">Cobros de la semana y el mes.</p>
								<p class="text-secondary fst-italic small mb-0">Llega después del MVP.</p>
							</div>
						</div>
					</div>
				<?php endif; ?>

				<div class="col-12 col-md-6 col-lg-4">
					<div class="card h-100 border-0 shadow-sm">
						<div class="card-body">
							<div class="d-flex align-items-center mb-2">
								<i class="bi bi-person-gear text-primary fs-3 me-2"></i>
								<h2 class="h5 fw-bold mb-0">Mi cuenta</h2>
							</div>
							<p class="text-secondary small mb-3">Datos personales y contraseña.</p>
							<a href="<?php echo esc_url( wp_logout_url( home_url( '/' ) ) ); ?>" class="btn btn-outline-secondary btn-sm">Cerrar sesión</a>
						</div>
					</div>
				</div>

			</div>

		<?php endif; ?>

	</div>
</section>

<?php
get_footer();
