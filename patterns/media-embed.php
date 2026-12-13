<?php
/**
 * Title: Video or podcast
 * Slug: oaknut/media-embed
 * Description: A heading, a short text, an embed for a video or podcast episode, and a button.
 * Categories: oaknut, media
 * Keywords: video, podcast, embed, youtube, spotify
 */
?>
<!-- wp:group {"className":"oaknut-section","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group oaknut-section"><!-- wp:heading {"textAlign":"center","style":{"spacing":{"margin":{"bottom":"0"}}},"fontSize":"large"} -->
<h2 class="wp-block-heading has-text-align-center has-large-font-size" style="margin-bottom:0"><?php echo esc_html_x( 'The latest episode', 'Video or podcast heading', 'oaknut' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","style":{"spacing":{"margin":{"top":"var:preset|spacing|10"}}},"fontSize":"small"} -->
<p class="has-text-align-center has-small-font-size" style="margin-top:var(--wp--preset--spacing--10)"><?php echo esc_html_x( 'Paste a link to a video or a podcast episode in the block below.', 'Video or podcast text', 'oaknut' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:embed {"responsive":true} /-->

<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--40)"><!-- wp:button {"width":100,"className":"is-style-oaknut-drop-shadow"} -->
<div class="wp-block-button has-custom-width wp-block-button__width-100 is-style-oaknut-drop-shadow"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html_x( 'All episodes', 'Video or podcast button', 'oaknut' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
