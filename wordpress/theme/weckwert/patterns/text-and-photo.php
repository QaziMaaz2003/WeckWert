<?php
/**
 * Title: Weckwert — text beside a photo
 * Slug: weckwert/text-and-photo
 * Description: A heading and paragraphs on the left, a framed photo on the right.
 * Categories: weckwert
 * Keywords: text, photo, image, about, split
 * Viewport Width: 1280
 */
?>
<!-- wp:group {"tagName":"section","className":"wk-section wk-section\u002d\u002dlight wk-pad\u002d\u002dlg"} -->
<section class="wp-block-group wk-section wk-section--light wk-pad--lg"><!-- wp:group {"className":"wk-container"} -->
<div class="wp-block-group wk-container"><!-- wp:group {"className":"wk-split wk-split\u002d\u002dmedia"} -->
<div class="wp-block-group wk-split wk-split--media"><!-- wp:group {"className":"wk-prose"} -->
<div class="wp-block-group wk-prose"><!-- wp:paragraph {"className":"wk-eyebrow"} -->
<p class="wk-eyebrow">Small label</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"wk-h2"} -->
<h2 class="wp-block-heading wk-h2">Your heading goes here.</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"wk-lead"} -->
<p class="wk-lead">Write your opening paragraph here. This first paragraph is shown slightly larger.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Add more paragraphs as needed.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"wk-btns"} -->
<div class="wp-block-buttons wk-btns"><!-- wp:button {"className":"wk-b wk-b\u002d\u002dgreen wk-b\u002d\u002darrow"} -->
<div class="wp-block-button wk-b wk-b--green wk-b--arrow"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact us</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:image {"className":"wk-frame"} -->
<figure class="wp-block-image wk-frame"><img alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
