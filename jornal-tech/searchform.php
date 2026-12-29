<form class="busca" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<input type="search" name="s" placeholder="Buscar notícia" aria-label="Buscar notícia" value="<?php echo esc_attr( get_search_query() ); ?>">
	<button type="submit">Buscar</button>
</form>
