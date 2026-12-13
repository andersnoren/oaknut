<?php
/**
 * Title: Profile with a cover image
 * Slug: oaknut/profile-cover
 * Description: A full profile page for the home page: a wide cover image with the profile image overlapping it, the site title, a short bio, three link buttons, social icons and the footer.
 * Categories: oaknut
 * Keywords: profile, link in bio, cover, header
 * Template Types: front-page, home
 */
?>
<!-- wp:cover {"dimRatio":0,"overlayColor":"background","minHeight":100,"minHeightUnit":"vh","isDark":false,"className":"is-style-oaknut-space-between","style":{"spacing":{"padding":{"top":"0","bottom":"0","right":"0","left":"0"}}}} -->
<div class="wp-block-cover is-light is-style-oaknut-space-between" style="padding-top:0;padding-right:0;padding-bottom:0;padding-left:0;min-height:100vh"><span aria-hidden="true" class="wp-block-cover__background has-background-background-color has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"tagName":"main","style":{"spacing":{"blockGap":"var:preset|spacing|50","padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained"}} -->
<main class="wp-block-group" style="padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--80)"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"border":{"radius":"12px"},"spacing":{"padding":{"top":"0","right":"0","bottom":"0","left":"0"}}},"backgroundColor":"white","layout":{"type":"constrained"}} -->
<div class="wp-block-group has-white-background-color has-background" style="border-radius:12px;padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:image {"aspectRatio":"21/9","scale":"cover","sizeSlug":"full","linkDestination":"none","style":{"border":{"radius":"12px"}}} -->
<figure class="wp-block-image size-full has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/placeholder.png" alt="" style="border-radius:12px;aspect-ratio:21/9;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"margin":{"top":"-56px"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="margin-top:-56px"><!-- wp:image {"align":"center","width":"112px","height":"112px","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"is-style-rounded"} -->
<figure class="wp-block-image aligncenter size-full is-resized is-style-rounded"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/logo.png" alt="" style="object-fit:cover;width:112px;height:112px"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:site-title {"textAlign":"center","isLink":false} /-->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center"><?php echo esc_html_x( 'Writer, illustrator and podcaster in Gothenburg.', 'Profile bio', 'oaknut' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"width":100,"className":"is-style-oaknut-drop-shadow"} -->
<div class="wp-block-button has-custom-width wp-block-button__width-100 is-style-oaknut-drop-shadow"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html_x( 'Read my latest article', 'Profile link button', 'oaknut' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"width":100,"className":"is-style-oaknut-drop-shadow"} -->
<div class="wp-block-button has-custom-width wp-block-button__width-100 is-style-oaknut-drop-shadow"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html_x( 'Book a session', 'Profile link button', 'oaknut' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"width":100,"className":"is-style-oaknut-drop-shadow"} -->
<div class="wp-block-button has-custom-width wp-block-button__width-100 is-style-oaknut-drop-shadow"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html_x( 'Listen to the podcast', 'Profile link button', 'oaknut' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:social-links {"iconColorValue":"currentColor","iconBackgroundColorValue":"var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dforeground)","layout":{"type":"flex","justifyContent":"center"}} -->
<ul class="wp-block-social-links has-icon-color has-icon-background-color"><!-- wp:social-link {"url":"#","service":"instagram"} /--><!-- wp:social-link {"url":"#","service":"bluesky"} /--><!-- wp:social-link {"url":"#","service":"mastodon"} /--><!-- wp:social-link {"url":"#","service":"threads"} /--></ul>
<!-- /wp:social-links --></main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","tagName":"footer","align":"full","className":"site-footer"} /--></div></div>
<!-- /wp:cover -->
