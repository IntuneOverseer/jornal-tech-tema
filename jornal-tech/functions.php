<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array( 'height' => 130, 'width' => 420, 'flex-height' => true, 'flex-width' => true ) );
	register_nav_menus( array( 'principal' => 'Menu principal (abaixo do logo)' ) );
} );

add_action( 'widgets_init', function () {
	$base = array( 'before_widget' => '<section id="%1$s" class="widget %2$s">', 'after_widget' => '</section>' );
	register_sidebar( $base + array( 'name' => 'Abaixo da matéria', 'id' => 'materia' ) );
	register_sidebar( $base + array( 'name' => 'Rodapé', 'id' => 'rodape' ) );
} );

add_action( 'wp_enqueue_scripts', function () {
	$v = wp_get_theme()->get( 'Version' );
	wp_enqueue_style( 'jornal-tech', get_stylesheet_uri(), array(), $v );
	wp_enqueue_script( 'jornal-tech', get_template_directory_uri() . '/assets/tema.js', array(), $v, true );
	if ( is_singular() && comments_open() ) { wp_enqueue_script( 'comment-reply' ); }
} );

add_action( 'customize_register', function ( $c ) {
	$c->add_section( 'jt', array( 'title' => 'Jornal Tech', 'priority' => 30 ) );
	foreach ( array( 'jt_cor' => array( 'Cor principal (tema claro)', '#0a5fd1' ), 'jt_cor_escuro' => array( 'Cor principal (tema escuro)', '#62a8ff' ) ) as $id => $d ) {
		$c->add_setting( $id, array( 'default' => $d[1], 'sanitize_callback' => 'sanitize_hex_color' ) );
		$c->add_control( new WP_Customize_Color_Control( $c, $id, array( 'label' => $d[0], 'section' => 'jt' ) ) );
	}
	$c->add_setting( 'jt_inicial', array( 'default' => 'claro', 'sanitize_callback' => function ( $v ) { return 'escuro' === $v ? 'escuro' : 'claro'; } ) );
	$c->add_control( 'jt_inicial', array( 'label' => 'Tema inicial do site', 'section' => 'jt', 'type' => 'radio', 'choices' => array( 'claro' => 'Claro', 'escuro' => 'Escuro' ) ) );
} );

/* Cores escolhidas e tema salvo pelo visitante, aplicados antes de desenhar a página. */
add_action( 'wp_head', function () {
	$a = sanitize_hex_color( get_theme_mod( 'jt_cor', '#0a5fd1' ) );
	$b = sanitize_hex_color( get_theme_mod( 'jt_cor_escuro', '#62a8ff' ) );
	$t = 'escuro' === get_theme_mod( 'jt_inicial', 'claro' ) ? 'escuro' : 'claro';
	echo '<style>:root{--ac:' . esc_attr( $a ) . '}html[data-t=escuro]{--ac:' . esc_attr( $b ) . '}</style>';
	echo '<script>(function(d){d.classList.add("js");var t="' . esc_js( $t ) . '";try{t=localStorage.getItem("jt-tema")||t}catch(e){}d.setAttribute("data-t",t)})(document.documentElement)</script>';
}, 20 );

/* Um cartão de notícia. */
function jt_card() {
	$cat = get_the_category();
	?>
	<a class="c" href="<?php the_permalink(); ?>">
		<span class="im"><?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'large', array( 'alt' => '' ) ); } ?></span>
		<span class="tx">
			<?php if ( $cat ) : ?><span class="k"><?php echo esc_html( $cat[0]->name ); ?></span><?php endif; ?>
			<h3><?php echo esc_html( wp_strip_all_tags( get_the_title() ) ); ?></h3>
		</span>
	</a>
	<?php
}

function jt_minutos() {
	$n = preg_match_all( '/\S+/u', wp_strip_all_tags( get_the_content() ) );
	return max( 1, (int) ceil( $n / 200 ) );
}

/* Menu reserva: enquanto não houver menu configurado, mostra as categorias. */
function jt_menu_reserva() {
	echo '<ul class="menu-cats"><li><a href="' . esc_url( home_url( '/' ) ) . '">Capa</a></li>';
	wp_list_categories( array( 'title_li' => '', 'number' => 6, 'orderby' => 'count', 'order' => 'DESC', 'depth' => 1 ) );
	echo '</ul>';
}
