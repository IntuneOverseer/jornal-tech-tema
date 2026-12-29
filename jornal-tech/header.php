<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width,initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="screen-reader-text" href="#conteudo">Ir para o conteúdo</a>
<header class="site-topo">
	<div class="w top">
		<button id="menu" type="button" aria-expanded="false">☰ Menu</button>
		<div class="marca">
			<?php if ( has_custom_logo() ) : the_custom_logo(); else : ?>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><span class="nome"><?php bloginfo( 'name' ); ?></span><span class="lema"><?php bloginfo( 'description' ); ?></span></a>
			<?php endif; ?>
		</div>
		<div class="acoes">
			<button id="fonte" type="button" aria-label="Aumentar a letra">A+</button>
			<button id="tema" type="button">Escuro</button>
		</div>
	</div>
	<nav class="w navw" id="nav" aria-label="Categorias">
		<?php wp_nav_menu( array( 'theme_location' => 'principal', 'container' => false, 'menu_class' => 'menu-cats', 'depth' => 1, 'fallback_cb' => 'jt_menu_reserva' ) ); ?>
		<?php get_search_form(); ?>
	</nav>
</header>
<main class="w" id="conteudo">
