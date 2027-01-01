import { __ } from '@wordpress/i18n';

/**
 * The three slides from Figma (29:703, 29:744, 29:785). Same copy as
 * patterns/hero-slider.php: change both.
 */
const SLIDE = 'realcanvas/hero-slide';

export default [
	[
		SLIDE,
		{
			defaultImage: 'hero-1.jpg',
			imageAlt: __(
				'Framed abstract poster hanging above a walnut sideboard',
				'realcanvas'
			),
			eyebrow: __( 'The gallery, delivered', 'realcanvas' ),
			headline: __( 'Art for the', 'realcanvas' ),
			emphasis: __( 'cultured', 'realcanvas' ),
			headlineEnd: __( 'only.', 'realcanvas' ),
			body: __(
				'Handcrafted posters in music, anime, sports and quiet minimalism — framed by hand in our studio and delivered ready to hang.',
				'realcanvas'
			),
			primaryText: __( 'Shop the collection', 'realcanvas' ),
			primaryUrl: '/shop/',
			secondaryText: __( 'Frame your own', 'realcanvas' ),
			secondaryUrl: '/custom-framing/',
			placardNumber: __( 'No. 014', 'realcanvas' ),
			placardTitle: __( 'Ochre Bloom, 2026', 'realcanvas' ),
			placardMeta: __(
				'Giclée print · Black oak · 50 × 70 cm',
				'realcanvas'
			),
		},
	],
	[
		SLIDE,
		{
			defaultImage: 'hero-2.jpg',
			imageAlt: __(
				'Framed sound-wave print above a record player and a shelf of vinyl',
				'realcanvas'
			),
			eyebrow: __( 'New drop — Music', 'realcanvas' ),
			headline: __( 'Hang the', 'realcanvas' ),
			emphasis: __( 'sound', 'realcanvas' ),
			headlineEnd: __( 'you live by.', 'realcanvas' ),
			body: __(
				'Sound-wave prints of the songs that shaped you, matted and framed in black oak.',
				'realcanvas'
			),
			primaryText: __( 'Shop music', 'realcanvas' ),
			primaryUrl: '/product-category/music/',
			secondaryText: __( 'All collections', 'realcanvas' ),
			secondaryUrl: '#collections',
			placardNumber: __( 'No. 027', 'realcanvas' ),
			placardTitle: __( 'Frequency, 2026', 'realcanvas' ),
			placardMeta: __(
				'Giclée print · Black oak · 50 × 70 cm',
				'realcanvas'
			),
		},
	],
	[
		SLIDE,
		{
			defaultImage: 'hero-3.jpg',
			imageAlt: __(
				'Empty oak and walnut frames leaning against a studio wall beside a framed print',
				'realcanvas'
			),
			eyebrow: __( 'Custom framing', 'realcanvas' ),
			headline: __( 'Your art,', 'realcanvas' ),
			emphasis: __( 'framed', 'realcanvas' ),
			headlineEnd: __( 'like it matters.', 'realcanvas' ),
			body: __(
				'Send us a print, a photo or your own artwork. We mat it, frame it and ship it ready to hang.',
				'realcanvas'
			),
			primaryText: __( 'Start a custom frame', 'realcanvas' ),
			primaryUrl: '/custom-framing/',
			secondaryText: __( 'How it works', 'realcanvas' ),
			secondaryUrl: '/about/',
			placardNumber: __( 'The studio', 'realcanvas' ),
			placardTitle: __( 'Five finishes, four sizes', 'realcanvas' ),
			placardMeta: __(
				'Black oak · Ash · Walnut · White · Brass',
				'realcanvas'
			),
		},
	],
];
