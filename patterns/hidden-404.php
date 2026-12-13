<?php
/**
 * Title: 404 content
 * Slug: oaknut/hidden-404
 * Description: The heading and text on the 404 page.
 * Inserter: no
 */
?>
<!-- wp:heading {"textAlign":"center","level":1,"fontSize":"heading-2"} -->
<h1 class="has-text-align-center has-heading-2-font-size"><?php echo esc_html_x( 'Error 404', '404 page heading', 'oaknut' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center"><?php echo esc_html_x( 'The page could not be found.', '404 page text', 'oaknut' ); ?></p>
<!-- /wp:paragraph -->
