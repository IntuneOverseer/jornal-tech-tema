<?php get_header(); ?>
<?php if ( is_search() ) : ?>
	<h1 class="titulo">Busca: <?php echo esc_html( get_search_query() ); ?></h1>
<?php elseif ( is_archive() ) : ?>
	<h1 class="titulo"><?php echo wp_kses_post( get_the_archive_title() ); ?></h1>
<?php endif; ?>

<?php if ( have_posts() ) : $n = 0; $vistos = array(); ?>
	<div class="grid hero">
	<?php while ( have_posts() ) : the_post();
		if ( 2 === $n ) { echo '</div><div class="grid row">'; }
		$vistos[] = get_the_ID();
		jt_card();
		$n++;
	endwhile; ?>
	</div>
	<?php the_posts_pagination( array( 'prev_text' => '← Anterior', 'next_text' => 'Próxima →' ) ); ?>

	<?php if ( is_home() && ! is_paged() ) :
		foreach ( get_categories( array( 'orderby' => 'count', 'order' => 'DESC', 'number' => 4 ) ) as $cat ) :
			$q = new WP_Query( array( 'cat' => $cat->term_id, 'posts_per_page' => 3, 'post__not_in' => $vistos, 'ignore_sticky_posts' => true, 'no_found_rows' => true ) );
			if ( $q->have_posts() ) : ?>
				<h2 class="titulo"><a href="<?php echo esc_url( get_category_link( $cat ) ); ?>"><?php echo esc_html( $cat->name ); ?></a></h2>
				<div class="grid row"><?php while ( $q->have_posts() ) { $q->the_post(); jt_card(); } ?></div>
			<?php endif;
			wp_reset_postdata();
		endforeach;
	endif; ?>
<?php else : ?>
	<p style="margin-top:2rem">Nenhuma notícia encontrada.</p>
<?php endif; ?>
<?php get_footer(); ?>
