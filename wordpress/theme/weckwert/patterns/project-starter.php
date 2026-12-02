<?php
/**
 * Title: Weckwert — new project page starter
 * Slug: weckwert/project-starter
 * Description: The standard layout for a project page: facts strip, overview with highlights, and a photo gallery. Use it when adding a new project (Projects > Add New Project).
 * Categories: weckwert
 * Keywords: project, page, starter, facts, overview, gallery
 * Viewport Width: 1280
 */
?>
<!-- wp:group {"tagName":"section","className":"wk-facts"} -->
<section class="wp-block-group wk-facts"><!-- wp:group {"className":"wk-container"} -->
<div class="wp-block-group wk-container"><!-- wp:group {"className":"wk-facts__grid wk-facts__grid\u002d\u002d4"} -->
<div class="wp-block-group wk-facts__grid wk-facts__grid--4"><!-- wp:group {"className":"wk-facts__item"} -->
<div class="wp-block-group wk-facts__item"><!-- wp:paragraph {"className":"wk-facts__label"} -->
<p class="wk-facts__label">Type</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"wk-facts__value"} -->
<p class="wk-facts__value">Office building</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"wk-facts__item"} -->
<div class="wp-block-group wk-facts__item"><!-- wp:paragraph {"className":"wk-facts__label"} -->
<p class="wk-facts__label">Location</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"wk-facts__value"} -->
<p class="wk-facts__value">Thomasville, GA</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"wk-facts__item"} -->
<div class="wp-block-group wk-facts__item"><!-- wp:paragraph {"className":"wk-facts__label"} -->
<p class="wk-facts__label">Size</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"wk-facts__value"} -->
<p class="wk-facts__value">10,000 sq ft</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"wk-facts__item"} -->
<div class="wp-block-group wk-facts__item"><!-- wp:paragraph {"className":"wk-facts__label"} -->
<p class="wk-facts__label">Built</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"wk-facts__value"} -->
<p class="wk-facts__value">2025</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","className":"wk-section wk-section\u002d\u002dlight wk-pad\u002d\u002dlg"} -->
<section class="wp-block-group wk-section wk-section--light wk-pad--lg"><!-- wp:group {"className":"wk-container"} -->
<div class="wp-block-group wk-container"><!-- wp:group {"className":"wk-overview"} -->
<div class="wp-block-group wk-overview"><!-- wp:group {"className":"wk-prose"} -->
<div class="wp-block-group wk-prose"><!-- wp:paragraph {"className":"wk-eyebrow"} -->
<p class="wk-eyebrow">Overview</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"wk-h2"} -->
<h2 class="wp-block-heading wk-h2">About this project.</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"wk-lead"} -->
<p class="wk-lead">Write a one-paragraph summary of the project. This first paragraph is shown slightly larger.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Add more detail: what was built, for whom, and anything notable about the site or schedule.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"wk-aside"} -->
<div class="wp-block-group wk-aside"><!-- wp:group {"className":"wk-aside__panel"} -->
<div class="wp-block-group wk-aside__panel"><!-- wp:paragraph {"className":"wk-aside__label"} -->
<p class="wk-aside__label">Highlights</p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"wk-aside__list"} -->
<ul class="wp-block-list wk-aside__list"><!-- wp:list-item -->
<li>First highlight</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Second highlight</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Third highlight</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons {"className":"wk-btns"} -->
<div class="wp-block-buttons wk-btns"><!-- wp:button {"className":"wk-b wk-b\u002d\u002dgold wk-b\u002d\u002darrow wk-b\u002d\u002dblock"} -->
<div class="wp-block-button wk-b wk-b--gold wk-b--arrow wk-b--block"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Discuss a similar project</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:paragraph {"className":"wk-aside__phone"} -->
<p class="wk-aside__phone">[wk_phone]</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","className":"wk-section wk-section\u002d\u002dsand wk-pad\u002d\u002dlg"} -->
<section class="wp-block-group wk-section wk-section--sand wk-pad--lg"><!-- wp:group {"className":"wk-container"} -->
<div class="wp-block-group wk-container"><!-- wp:group {"className":"wk-head wk-head\u002d\u002dwide"} -->
<div class="wp-block-group wk-head wk-head--wide"><!-- wp:paragraph {"className":"wk-eyebrow"} -->
<p class="wk-eyebrow">Photo gallery</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"wk-head__title"} -->
<h2 class="wp-block-heading wk-head__title">The project in pictures.</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"wk-head__text"} -->
<p class="wk-head__text">Select any photo to view it larger.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:gallery {"linkTo":"media","className":"wk-gallery wk-gallery\u002d\u002d3"} -->
<figure class="wp-block-gallery has-nested-images columns-default is-cropped wk-gallery wk-gallery--3"></figure>
<!-- /wp:gallery --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
