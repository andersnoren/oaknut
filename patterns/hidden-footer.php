<?php
/**
 * Title: Footer
 * Slug: oaknut/hidden-footer
 * Description: The footer, with the theme credit.
 * Inserter: no
 */
?>
<!-- wp:group {"style":{"spacing":{"padding":{"bottom":"var:preset|spacing|30","top":"var:preset|spacing|80"}}},"layout":{"inherit":true,"type":"constrained"}} -->
<div class="wp-block-group"
	style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--30)">
	<!-- wp:paragraph {"align":"center","fontSize":"tiny"} -->
	<p class="has-text-align-center has-tiny-font-size"><?php printf( esc_html_x( 'Theme by %s', 'Footer credit. %s: the theme author’s name, linked to their website.', 'oaknut' ), '<a href="https://andersnoren.se">Anders Norén</a>' ); ?></p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
