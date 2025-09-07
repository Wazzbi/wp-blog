<?php

/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no `home.php` file exists.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package dx-blog
 */

get_header();
?>

<section id="primary">
	<main id="main" class="page-content flex flex-col gap-4">

		<?php
		if (have_posts()) {

			while (have_posts()) {
				the_post();

				get_template_part('template-parts/content/content', 'excerpt');

				echo '<div class="w-full h-px bg-gray-200"></div>';
			}

			dx_blog_the_posts_navigation();
		} else {

			get_template_part('template-parts/content/content', 'none');
		}
		?>

	</main>
</section>
<?php
get_footer();
