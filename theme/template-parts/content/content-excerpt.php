<?php

/**
 * Template part for displaying post archives and search results
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package dx-blog
 */

?>

<article id="post-<?php the_ID(); ?>" <?php post_class("flex flex-col"); ?> class="bg-blue-500">

	<div class="text-xs md:text-sm mb-1 flex justify-between">
		<div class="flex gap-2">
			<div class="font-medium">
				<?php
				dx_blog_category_list();
				?>
			</div>
			<div class="text-gray-500">
				<?php
				dx_blog_posted_on();
				?>
			</div>
		</div>
		<?php if (is_sticky() && is_home() && ! is_paged()) : ?>
			<div class="text-gray-500">
				<?php
				printf('%s', esc_html_x('Promoted', 'post', 'dx-blog'));
				?>
			</div>
		<?php endif ?>

	</div>

	<div class="flex flex-row gap-4 mb-2">
		<div class="w-3/4">
			<header class="entry-header">
				<?php
				the_title(sprintf('<h2 class="font-bold text-gray-900 text-lg/5 md:text-xl/7 mb-2"><a href="%s" rel="bookmark">', esc_url(get_permalink())), '</a></h2>');
				?>
			</header>

			<div <?php dx_blog_content_class('two-line-ellipsis text-sm md:text-base text-gray-500'); ?>>
				<?php the_excerpt(); ?>
			</div>

			<footer class="entry-footer hidden md:block mt-3 flex gap-4 text-sm text-gray-500">
				<?php dx_blog_entry_footer(); ?>
			</footer>

		</div>

		<?php
		if (has_post_thumbnail()) {
		?>
			<a href="<?php echo esc_url(get_permalink()); ?>" class="w-1/4 h-fit object-contain object-top rounded-md">
				<?php the_post_thumbnail('post-thumbnail', array('class' => 'h-fit object-contain object-top rounded-md')); ?>
			</a>
		<?php
		}
		?>
	</div>

	<footer class="entry-footer block md:hidden flex gap-4 text-sm text-gray-500">
		<?php dx_blog_entry_footer(); ?>
	</footer>

</article>