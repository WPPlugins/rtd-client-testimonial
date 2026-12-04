/**
 * RTD Client Testimonial — front-end submission form.
 */
( function () {
	'use strict';

	var l10n = window.rtdFormL10n || {};

	/**
	 * Show a status message under the form.
	 *
	 * @param {Element} form  Form element.
	 * @param {string}  text  Message.
	 * @param {string}  type  success|error.
	 */
	function setMessage( form, text, type ) {
		var message = form.querySelector( '.rtd-form__message' );

		if ( ! message ) {
			return;
		}

		message.textContent = text;
		message.className = 'rtd-form__message' + ( type ? ' is-' + type : '' );
	}

	document.addEventListener( 'submit', function ( event ) {
		var form = event.target.closest( '[data-rtd-form]' );

		if ( ! form ) {
			return;
		}

		event.preventDefault();

		if ( ! form.checkValidity() ) {
			form.reportValidity();
			return;
		}

		var photo = form.querySelector( 'input[type="file"][name="rtd_photo"]' );

		if ( photo && photo.files.length && photo.files[ 0 ].size > 3 * 1024 * 1024 ) {
			setMessage( form, l10n.photoTooLarge || 'The photo must be smaller than 3 MB.', 'error' );
			return;
		}

		var button = form.querySelector( 'button[type="submit"]' );
		var label = button ? button.textContent : '';

		if ( button ) {
			button.disabled = true;
			button.textContent = l10n.sending || 'Sending…';
		}

		setMessage( form, '', '' );

		fetch( form.getAttribute( 'data-ajax' ), {
			method: 'POST',
			body: new FormData( form ),
			credentials: 'same-origin',
		} )
			.then( function ( response ) {
				return response.json().catch( function () {
					return {
						success: false,
						data: { message: l10n.unexpected || 'Unexpected response. Please try again.' },
					};
				} );
			} )
			.then( function ( json ) {
				if ( json && json.success ) {
					setMessage(
						form,
						( json.data && json.data.message ) || l10n.success || 'Thank you! Your testimonial has been submitted.',
						'success'
					);
					form.reset();

					var message = form.querySelector( '.rtd-form__message' );

					if ( message && message.scrollIntoView ) {
						message.scrollIntoView( { behavior: 'smooth', block: 'center' } );
					}

					return;
				}

				setMessage(
					form,
					( json && json.data && json.data.message ) || l10n.error || 'Something went wrong. Please try again.',
					'error'
				);
			} )
			.catch( function () {
				setMessage( form, l10n.network || 'Network error. Please check your connection and try again.', 'error' );
			} )
			.then( function () {
				if ( button ) {
					button.disabled = false;
					button.textContent = label;
				}
			} );
	} );
} )();
