/**
 * Hero slider, front end. Splide runs the carousel (state, autoplay, swipe,
 * keyboard, ARIA); every animation is CSS, driven by its `is-active` class.
 */
import Splide from '@splidejs/splide';

const INTERVAL = 6000;
const FADE = 700; // Keep in step with --rc-fade in style.scss.

function initHero( root ) {
	const bars = [ ...root.querySelectorAll( '.rc-hero__bar' ) ];
	if ( bars.length < 2 ) {
		return; // One slide: nothing to slide.
	}
	const current = root.querySelector( '.rc-hero__current' );

	const splide = new Splide( root, {
		type: 'fade',
		rewind: true,
		speed: FADE,
		autoplay: true,
		interval: INTERVAL,
		pauseOnHover: true,
		pauseOnFocus: true,
		resetProgress: false, // Carry on from where the bar paused.
		keyboard: true, // Arrow keys, only while focus is inside the slider.
		drag: window.matchMedia( '(any-pointer: coarse)' ).matches,
		arrows: false, // Our own controls, below.
		pagination: false,
		reducedMotion: { speed: 0, rewindSpeed: 0, autoplay: false },
		i18n: JSON.parse( root.dataset.i18n || '{}' ),
	} );

	const setFill = ( index, rate ) =>
		bars[ index ].style.setProperty( '--fill', rate );

	const update = ( index ) => {
		current.textContent = String( index + 1 ).padStart( 2, '0' );
		bars.forEach( ( bar, i ) => {
			if ( i === index ) {
				bar.setAttribute( 'aria-current', 'true' );
			} else {
				bar.removeAttribute( 'aria-current' );
			}
			// Without autoplay (reduced motion) the active bar is simply full.
			setFill( i, i === index && ! splide.options.autoplay ? 1 : 0 );
		} );
	};

	splide.on( 'mounted move', () => update( splide.index ) );
	splide.on( 'autoplay:playing', ( rate ) => setFill( splide.index, rate ) );
	splide.mount();

	bars.forEach( ( bar, i ) =>
		bar.addEventListener( 'click', () => splide.go( i ) )
	);
	root.querySelector( '.rc-hero__arrow--prev' ).addEventListener(
		'click',
		() => splide.go( '<' )
	);
	root.querySelector( '.rc-hero__arrow--next' ).addEventListener(
		'click',
		() => splide.go( '>' )
	);

	// Splide measures time by the clock, so a hidden tab has to pause it.
	document.addEventListener( 'visibilitychange', () => {
		const { Autoplay } = splide.Components;
		if ( ! splide.options.autoplay ) {
			return;
		}
		if ( document.hidden ) {
			Autoplay.pause( false );
		} else if ( ! root.matches( ':hover, :focus-within' ) ) {
			Autoplay.play();
		}
	} );
}

document.querySelectorAll( '.rc-hero.splide' ).forEach( initHero );
