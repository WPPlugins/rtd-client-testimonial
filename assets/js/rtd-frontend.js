/**
 * RTD Client Testimonial — front-end behaviour.
 *
 * No jQuery: Swiper instances and inline video playback are plain ES5.
 */
( function () {
	'use strict';

	var l10n = window.rtdL10n || {};

	/**
	 * Initialise every slider that has not been set up yet.
	 */
	function initSliders() {
		var sliders = document.querySelectorAll( '[data-rtd-swiper]:not([data-rtd-ready])' );

		if ( ! sliders.length || ! window.Swiper ) {
			return;
		}

		Array.prototype.forEach.call( sliders, function ( el ) {
			var config;

			try {
				config = JSON.parse( el.getAttribute( 'data-rtd-swiper' ) || '{}' );
			} catch ( error ) {
				return;
			}

			el.setAttribute( 'data-rtd-ready', '1' );

			var container = el.querySelector( '.swiper' );

			if ( ! container ) {
				return;
			}

			var slideCount = container.querySelectorAll( '.swiper-slide' ).length;
			var perView = parseInt( config.slidesPerView, 10 ) || 1;
			var breakpoints = {};

			if ( config.breakpoints ) {
				Object.keys( config.breakpoints ).forEach( function ( key ) {
					breakpoints[ parseInt( key, 10 ) ] = config.breakpoints[ key ];
				} );
			}

			var options = {
				slidesPerView: perView,
				spaceBetween: parseInt( config.spaceBetween, 10 ) || 0,
				speed: parseInt( config.speed, 10 ) || 600,
				loop: !! config.loop && slideCount > perView * 2,
				watchOverflow: true,
				grabCursor: true,
				breakpoints: breakpoints,
				a11y: { enabled: true },
				keyboard: { enabled: true }
			};

			if ( config.autoplay ) {
				options.autoplay = {
					delay: parseInt( config.autoplay, 10 ) || 5000,
					disableOnInteraction: false,
					pauseOnMouseEnter: !! config.pause
				};
			}

			if ( config.arrows ) {
				var prev = el.querySelector( '.rtd-swiper__prev' );
				var next = el.querySelector( '.rtd-swiper__next' );

				if ( prev && next ) {
					options.navigation = { prevEl: prev, nextEl: next };
				}
			}

			if ( config.dots ) {
				var pagination = el.querySelector( '.rtd-swiper__pagination' );

				if ( pagination ) {
					options.pagination = {
						el: pagination,
						clickable: true,
						bulletElement: 'button'
					};
				}
			}

			// eslint-disable-next-line no-new
			new window.Swiper( container, options );
		} );
	}

	/**
	 * Replace the poster with a playing video inside the card.
	 *
	 * @param {Element} trigger Play button.
	 */
	function playInline( trigger ) {
		var type = trigger.getAttribute( 'data-rtd-video-type' );
		var src = trigger.getAttribute( 'data-rtd-video-src' );
		var media = trigger.closest( '.rtd-card__media' );

		if ( ! src || ! /^https?:\/\//i.test( src ) || ! media || media.querySelector( '.rtd-video__frame' ) ) {
			return;
		}

		var frame;

		if ( 'file' === type ) {
			frame = document.createElement( 'video' );
			frame.controls = true;
			frame.autoplay = true;
			frame.muted = false;
			frame.setAttribute( 'playsinline', '' );
			frame.setAttribute( 'preload', 'metadata' );
			frame.src = src;
		} else {
			frame = document.createElement( 'iframe' );
			frame.src = src;
			frame.title = trigger.getAttribute( 'aria-label' ) || l10n.videoTitle || 'Testimonial video';
			frame.setAttribute( 'allow', 'autoplay; encrypted-media; fullscreen; picture-in-picture' );
			frame.setAttribute( 'allowfullscreen', '' );
			frame.setAttribute( 'loading', 'eager' );
		}

		frame.className = 'rtd-video__frame';
		frame.setAttribute( 'tabindex', '-1' );

		media.innerHTML = '';
		media.appendChild( frame );
		media.classList.add( 'rtd-video--playing' );

		// Stop a running slider so the playing card does not slide away.
		var slider = trigger.closest( '.swiper' );

		if ( slider && slider.swiper && slider.swiper.autoplay ) {
			slider.swiper.autoplay.stop();
		}

		if ( frame.focus ) {
			frame.focus( { preventScroll: true } );
		}
	}

	/**
	 * Delegated click handler for video triggers.
	 *
	 * @param {Event} event Click event.
	 */
	function onDocumentClick( event ) {
		var trigger = event.target.closest( '[data-rtd-video]' );

		if ( ! trigger ) {
			return;
		}

		event.preventDefault();
		playInline( trigger );
	}

	/**
	 * Boot.
	 */
	function init() {
		initSliders();
		document.addEventListener( 'click', onDocumentClick );
	}

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}

	// Expose for content loaded after DOM ready (AJAX, Elementor popups).
	window.rtdInit = initSliders;
} )();
