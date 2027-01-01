<?php
/**
 * Title: Hero slider
 * Slug: realcanvas/hero-slider
 * Categories: realcanvas
 * Viewport Width: 1440
 * Description: Up to five slides with a framed photo, headline, two buttons and a gallery placard.
 */

// Same copy as src/blocks/hero-slider/template.js: change both.
$slides = array(
	array(
		'imageAlt'      => 'Framed abstract poster hanging above a walnut sideboard',
		'defaultImage'  => 'hero-1.jpg',
		'eyebrow'       => 'The gallery, delivered',
		'headline'      => 'Art for the',
		'emphasis'      => 'cultured',
		'headlineEnd'   => 'only.',
		'body'          => 'Handcrafted posters in music, anime, sports and quiet minimalism — framed by hand in our studio and delivered ready to hang.',
		'primaryText'   => 'Shop the collection',
		'primaryUrl'    => '/shop/',
		'secondaryText' => 'Frame your own',
		'secondaryUrl'  => '/custom-framing/',
		'placardNumber' => 'No. 014',
		'placardTitle'  => 'Ochre Bloom, 2026',
		'placardMeta'   => 'Giclée print · Black oak · 50 × 70 cm',
	),
	array(
		'imageAlt'      => 'Framed sound-wave print above a record player and a shelf of vinyl',
		'defaultImage'  => 'hero-2.jpg',
		'eyebrow'       => 'New drop — Music',
		'headline'      => 'Hang the',
		'emphasis'      => 'sound',
		'headlineEnd'   => 'you live by.',
		'body'          => 'Sound-wave prints of the songs that shaped you, matted and framed in black oak.',
		'primaryText'   => 'Shop music',
		'primaryUrl'    => '/product-category/music/',
		'secondaryText' => 'All collections',
		'secondaryUrl'  => '#collections',
		'placardNumber' => 'No. 027',
		'placardTitle'  => 'Frequency, 2026',
		'placardMeta'   => 'Giclée print · Black oak · 50 × 70 cm',
	),
	array(
		'imageAlt'      => 'Empty oak and walnut frames leaning against a studio wall beside a framed print',
		'defaultImage'  => 'hero-3.jpg',
		'eyebrow'       => 'Custom framing',
		'headline'      => 'Your art,',
		'emphasis'      => 'framed',
		'headlineEnd'   => 'like it matters.',
		'body'          => 'Send us a print, a photo or your own artwork. We mat it, frame it and ship it ready to hang.',
		'primaryText'   => 'Start a custom frame',
		'primaryUrl'    => '/custom-framing/',
		'secondaryText' => 'How it works',
		'secondaryUrl'  => '/about/',
		'placardNumber' => 'The studio',
		'placardTitle'  => 'Five finishes, four sizes',
		'placardMeta'   => 'Black oak · Ash · Walnut · White · Brass',
	),
);
?>
<!-- wp:realcanvas/hero-slider {"lock":{"move":true,"remove":true}} -->
<?php
foreach ( $slides as $slide ) {
	echo get_comment_delimited_block_content( 'realcanvas/hero-slide', $slide, '' ) . "\n\n"; // phpcs:ignore WordPress.Security.EscapeOutput -- block markup.
}
?>
<!-- /wp:realcanvas/hero-slider -->
