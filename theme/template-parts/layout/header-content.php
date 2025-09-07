<?php

/**
 * Template part for displaying the header content
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package dx-blog
 */

?>

<header id="masthead" class="bg-blue-500 text-white p-4 flex items-center gap-4">

	<div>
		<?php
		if (is_front_page()) :
		?>
			<h1 class="font-semibold text-2xl"><?php bloginfo('name'); ?></h1>
		<?php
		else :
		?>
			<p class="font-semibold text-2xl"><a href="<?php echo esc_url(home_url('/')); ?>" rel="home"><?php bloginfo('name'); ?></a></p>
		<?php
		endif;

		$dx_blog_description = get_bloginfo('description', 'display');
		if ($dx_blog_description || is_customize_preview()) :
		?>
			<p><?php echo $dx_blog_description; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				?></p>
		<?php endif; ?>
	</div>

	<nav id="site-navigation" class="flex items-center gap-4" aria-label="<?php esc_attr_e('Main Navigation', 'dx-blog'); ?>">
		<button aria-controls="primary-menu" aria-expanded="false"><?php esc_html_e('Primary Menu', 'dx-blog'); ?></button>

		<?php
		wp_nav_menu(
			array(
				'theme_location' => 'menu-1',
				'menu_id'        => 'primary-menu',
				'items_wrap'     => '<ul id="%1$s" class="%2$s" aria-label="submenu">%3$s</ul>',
			)
		);
		?>
	</nav><!-- #site-navigation -->

</header><!-- #masthead -->