</main>
<footer class="w site-pe">
	<?php if ( is_active_sidebar( 'rodape' ) ) : ?><div class="widgets"><?php dynamic_sidebar( 'rodape' ); ?></div><?php endif; ?>
	<p>© <?php echo esc_html( wp_date( 'Y' ) . ' ' . get_bloginfo( 'name' ) ); ?></p>
</footer>
<?php wp_footer(); ?>
</body>
</html>
