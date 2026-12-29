<?php get_header(); ?>
<?php while ( have_posts() ) : the_post(); ?>
<article <?php post_class( 'materia' ); ?>>
	<div class="barra" role="toolbar" aria-label="Modo leitura">
		<button type="button" class="sair" id="sair">✕ Sair da leitura</button>
		<button type="button" id="menos" aria-label="Diminuir a letra">A−</button>
		<button type="button" id="mais" aria-label="Aumentar a letra">A+</button>
		<button type="button" data-f="branco">Branco</button>
		<button type="button" data-f="sepia">Sépia</button>
		<button type="button" data-f="escuro">Escuro</button>
	</div>
	<?php if ( is_single() ) : $cat = get_the_category(); if ( $cat ) : ?>
		<a class="k" href="<?php echo esc_url( get_category_link( $cat[0] ) ); ?>"><?php echo esc_html( $cat[0]->name ); ?></a>
	<?php endif; endif; ?>
	<h1><?php the_title(); ?></h1>
	<?php if ( is_single() ) : ?>
		<p class="meta"><?php echo esc_html( get_the_date() . ' · ' . get_the_author() . ' · ' . jt_minutos() . ' min de leitura' ); ?></p>
	<?php endif; ?>
	<button type="button" class="ler" id="ler">📖 Modo leitura</button>
	<?php if ( has_post_thumbnail() ) : ?><figure class="capa"><?php the_post_thumbnail( 'full' ); ?></figure><?php endif; ?>
	<div class="corpo"><?php the_content(); wp_link_pages(); ?></div>
	<?php the_tags( '<p class="meta" style="margin-top:1.4rem">Tags: ', ', ', '</p>' ); ?>
	<?php if ( is_single() && is_active_sidebar( 'materia' ) ) : ?><div class="widgets"><?php dynamic_sidebar( 'materia' ); ?></div><?php endif; ?>
	<?php if ( comments_open() || get_comments_number() ) { comments_template(); } ?>
</article>
<?php endwhile; ?>
<?php get_footer(); ?>
