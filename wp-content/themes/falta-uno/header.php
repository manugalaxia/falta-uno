<?php
/**
 * Cabecera del sitio.
 *
 * @package FaltaUno
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
	<div class="container">
		<a class="navbar-brand fw-bold" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<span class="text-primary">⚽</span> Falta Uno
		</a>
		<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#fuNav" aria-controls="fuNav" aria-expanded="false" aria-label="Abrir menú">
			<span class="navbar-toggler-icon"></span>
		</button>
		<div class="collapse navbar-collapse" id="fuNav">
			<ul class="navbar-nav me-auto mb-2 mb-lg-0">
				<li class="nav-item">
					<a class="nav-link" href="<?php echo esc_url( get_post_type_archive_link( 'canchas' ) ); ?>">Canchas</a>
				</li>
				<li class="nav-item">
					<a class="nav-link" href="<?php echo esc_url( home_url( '/como-funciona/' ) ); ?>">Cómo funciona</a>
				</li>
				<li class="nav-item">
					<a class="nav-link" href="<?php echo esc_url( home_url( '/mi-panel/' ) ); ?>">Mi panel</a>
				</li>
			</ul>
			<div class="d-flex gap-2">
				<a class="btn btn-outline-primary btn-sm fw-semibold" href="<?php echo esc_url( home_url( '/login/' ) ); ?>">Ingresar</a>
				<a class="btn btn-primary btn-sm fw-semibold" href="<?php echo esc_url( home_url( '/registro/' ) ); ?>">Registrarse</a>
			</div>
		</div>
	</div>
</nav>

<main id="contenido" class="flex-grow-1">
