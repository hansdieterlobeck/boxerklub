<?php
/**
 * Fallback template.
 *
 * Elementor renders pages/templates built with it via its own
 * `template_include` logic, so this file is only reached for requests
 * WordPress' template hierarchy and Elementor don't otherwise handle
 * (e.g. a search or archive view with no matching Elementor template).
 * It must render real content rather than stay empty.
 */

get_header();
?>

<main id="content">
	<?php if ( have_posts() ) : ?>
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article <?php post_class(); ?>>
				<?php the_title( '<h1>', '</h1>' ); ?>
				<?php the_content(); ?>
			</article>
			<?php
		endwhile;
		?>
	<?php else : ?>
		<p><?php esc_html_e( 'Nothing found.', 'boxerklub' ); ?></p>
	<?php endif; ?>
</main>

<?php
get_footer();
