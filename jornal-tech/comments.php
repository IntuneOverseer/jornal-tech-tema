<?php if ( post_password_required() ) { return; } ?>
<section class="comentarios">
	<?php if ( have_comments() ) : ?>
		<h2>Comentários</h2>
		<ol><?php wp_list_comments( array( 'style' => 'ol', 'avatar_size' => 40 ) ); ?></ol>
		<?php the_comments_pagination(); ?>
	<?php endif; ?>
	<?php comment_form(); ?>
</section>
