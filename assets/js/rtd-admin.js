/**
 * RTD Client Testimonial — admin helpers.
 *
 * - Copy shortcode buttons
 * - Layout-dependent fields in the template editor
 * - Live layout preview next to the template layout select
 */
( function () {
	'use strict';

	var l10n = window.rtdAdminL10n || {};

	/**
	 * Fallback copy for browsers without the async clipboard API.
	 *
	 * @param {string}   text Text to copy.
	 * @param {Function} done Callback.
	 */
	function fallbackCopy( text, done ) {
		var field = document.createElement( 'textarea' );
		field.value = text;
		field.setAttribute( 'readonly', 'readonly' );
		field.style.position = 'fixed';
		field.style.opacity = '0';
		document.body.appendChild( field );
		field.select();

		try {
			document.execCommand( 'copy' );
		} catch ( error ) {
			// Nothing else we can do.
		}

		document.body.removeChild( field );
		done();
	}

	/**
	 * Copy shortcode buttons.
	 */
	function initCopyButtons() {
		document.addEventListener( 'click', function ( event ) {
			var button = event.target.closest( '[data-rtd-copy]' );

			if ( ! button ) {
				return;
			}

			var value = button.getAttribute( 'data-rtd-copy' );

			if ( ! value ) {
				return;
			}

			event.preventDefault();

			var original = button.textContent;
			var done = function () {
				button.textContent = l10n.copied || 'Copied!';

				window.setTimeout( function () {
					button.textContent = original;
				}, 1500 );
			};

			if ( navigator.clipboard && navigator.clipboard.writeText ) {
				navigator.clipboard.writeText( value ).then( done ).catch( function () {
					fallbackCopy( value, done );
				} );
			} else {
				fallbackCopy( value, done );
			}
		} );
	}

	/**
	 * Initialise the WordPress colour pickers.
	 */
	function initColorPickers() {
		if ( ! window.jQuery || ! window.jQuery.fn || ! window.jQuery.fn.wpColorPicker ) {
			return;
		}

		window.jQuery( '.rtd-color-field' ).wpColorPicker();
	}

	/**
	 * Initialise the media library fields.
	 */
	function initMediaFields() {
		document.addEventListener( 'click', function ( event ) {
			var select = event.target.closest( '.rtd-media-select' );

			if ( select ) {
				event.preventDefault();

				var wrapper = select.closest( '.rtd-media-field' );

				if ( ! wrapper || ! window.wp || ! window.wp.media ) {
					return;
				}

				var input = wrapper.querySelector( '.rtd-media-value' );
				var preview = wrapper.querySelector( '.rtd-media-preview' );
				var remove = wrapper.querySelector( '.rtd-media-remove' );
				var frame = window.wp.media( {
					title: select.getAttribute( 'data-title' ) || '',
					button: {
						text: select.getAttribute( 'data-button' ) || ''
					},
					multiple: false,
					library: {
						type: 'image'
					}
				} );

				frame.on( 'select', function () {
					var attachment = frame.state().get( 'selection' ).first().toJSON();
					var url = attachment.sizes && attachment.sizes.medium ? attachment.sizes.medium.url : attachment.url;

					input.value = attachment.id;
					preview.src = url;
					preview.style.display = '';

					if ( remove ) {
						remove.style.display = '';
					}
				} );

				frame.open();
				return;
			}

			var removeButton = event.target.closest( '.rtd-media-remove' );

			if ( ! removeButton ) {
				return;
			}

			event.preventDefault();

			var mediaWrapper = removeButton.closest( '.rtd-media-field' );

			if ( ! mediaWrapper ) {
				return;
			}

			var mediaInput = mediaWrapper.querySelector( '.rtd-media-value' );
			var mediaPreview = mediaWrapper.querySelector( '.rtd-media-preview' );

			mediaInput.value = '';
			mediaPreview.src = '';
			mediaPreview.style.display = 'none';
			removeButton.style.display = 'none';
		} );
	}

	/**
	 * Show only the fields that apply to the selected layout.
	 *
	 * - Columns: grid and masonry only.
	 * - Slider & Carousel options: slider and carousel only.
	 */
	function initLayoutFields() {
		var layout = document.getElementById( 'rtd_tpl_layout' );

		if ( ! layout ) {
			return;
		}

		var columns = document.getElementById( 'rtd_tpl_columns' );
		var sliderRows = document.querySelectorAll( '.rtd-slider-setting' );

		var update = function () {
			var value = layout.value;
			var showColumns = 'grid' === value || 'masonry' === value;
			var showSlider = 'slider' === value || 'carousel' === value;

			if ( columns ) {
				var columnsRow = columns.closest( '.rtd-field' );

				if ( columnsRow ) {
					columnsRow.style.display = showColumns ? '' : 'none';
				}
			}

			Array.prototype.forEach.call( sliderRows, function ( row ) {
				row.style.display = showSlider ? '' : 'none';
			} );
		};

		layout.addEventListener( 'change', update );
		update();
	}

	/**
	 * Show the selected layout's preview image next to the select.
	 */
	function initLayoutPreview() {
		var select = document.getElementById( 'rtd_tpl_layout' );
		var preview = document.querySelector( '[data-rtd-layout-preview]' );

		if ( ! select || ! preview ) {
			return;
		}

		var base = preview.getAttribute( 'data-base' ) || '';
		var update = function () {
			var layout = select.value || 'grid';
			preview.src = base + layout + '.svg';
			preview.alt = layout;
		};

		select.addEventListener( 'change', update );
		update();
	}

	function init() {
		initCopyButtons();
		initMediaFields();
		initColorPickers();
		initLayoutFields();
		initLayoutPreview();
	}

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
} )();
