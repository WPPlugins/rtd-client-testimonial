<?php
/**
 * Native meta field rendering helpers.
 *
 * @package RTD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Small rendering and sanitising helpers for native post meta boxes.
 */
class RTD_Meta_Fields {

	/**
	 * Section heading.
	 *
	 * @param string $title       Heading.
	 * @param string $description Optional description.
	 * @param string $class       Optional extra wrapper class.
	 * @return void
	 */
	public static function section( $title, $description = '', $class = '' ) {
		$classes = 'rtd-field rtd-field--section';

		if ( $class ) {
			$classes .= ' ' . $class;
		}

		echo '<div class="' . esc_attr( $classes ) . '">';
		echo '<h3>' . esc_html( $title ) . '</h3>';

		if ( $description ) {
			echo '<p class="description">' . esc_html( $description ) . '</p>';
		}

		echo '</div>';
	}

	/**
	 * Text-like input.
	 *
	 * @param array $args Field args.
	 * @return void
	 */
	public static function text( $args ) {
		$args  = self::parse( $args );
		$value = is_scalar( $args['value'] ) ? (string) $args['value'] : '';

		self::open( $args );

		printf(
			'<input type="%1$s" id="%2$s" name="%2$s" value="%3$s" class="%4$s" placeholder="%5$s"%6$s />',
			esc_attr( $args['input_type'] ),
			esc_attr( $args['id'] ),
			esc_attr( $value ),
			esc_attr( $args['input_class'] ),
			esc_attr( $args['placeholder'] ),
			self::attributes( $args['attributes'] ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- attributes() escapes each value.
		);

		self::close( $args );
	}

	/**
	 * Select input.
	 *
	 * @param array $args Field args.
	 * @return void
	 */
	public static function select( $args ) {
		$args    = self::parse( $args );
		$current = is_scalar( $args['value'] ) ? (string) $args['value'] : '';

		self::open( $args );

		printf(
			'<select id="%1$s" name="%1$s" class="%2$s">',
			esc_attr( $args['id'] ),
			esc_attr( $args['input_class'] )
		);

		if ( '' !== $args['none'] ) {
			printf( '<option value="">%s</option>', esc_html( $args['none'] ) );
		}

		foreach ( $args['options'] as $value => $label ) {
			printf(
				'<option value="%1$s"%2$s>%3$s</option>',
				esc_attr( (string) $value ),
				selected( $current, (string) $value, false ),
				esc_html( $label )
			);
		}

		echo '</select>';

		if ( $args['after'] ) {
			echo $args['after']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Caller supplies trusted markup.
		}

		self::close( $args );
	}

	/**
	 * Checkbox input.
	 *
	 * @param array $args Field args.
	 * @return void
	 */
	public static function checkbox( $args ) {
		$args    = self::parse( $args );
		$current = is_scalar( $args['value'] ) ? (string) $args['value'] : '';
		$checked = in_array( $current, array( '1', 'on', 'yes' ), true );

		self::open( $args, false );

		printf(
			'<label class="rtd-checkbox"><input type="checkbox" id="%1$s" name="%1$s" value="on"%2$s /> %3$s</label>',
			esc_attr( $args['id'] ),
			checked( $checked, true, false ),
			esc_html( $args['label'] )
		);

		self::close( $args );
	}

	/**
	 * Date input.
	 *
	 * @param array $args Field args.
	 * @return void
	 */
	public static function date( $args ) {
		$args               = self::parse( $args );
		$args['input_type'] = 'date';
		self::text( $args );
	}

	/**
	 * Media / image field.
	 *
	 * @param array $args Field args.
	 * @return void
	 */
	public static function media( $args ) {
		$args          = self::parse( $args );
		$attachment_id = rtd_attachment_id( $args['value'] );
		$preview       = $attachment_id ? wp_get_attachment_image_url( $attachment_id, 'medium' ) : '';

		self::open( $args );

		echo '<div class="rtd-media-field">';

		printf(
			'<input type="hidden" id="%1$s" name="%1$s" value="%2$s" class="rtd-media-value" />',
			esc_attr( $args['id'] ),
			esc_attr( $attachment_id ? (string) $attachment_id : '' )
		);

		printf(
			'<img class="rtd-media-preview" src="%1$s" alt=""%2$s />',
			esc_url( $preview ),
			$preview ? '' : ' style="display:none"'
		);

		printf(
			'<button type="button" class="button rtd-media-select" data-title="%1$s" data-button="%2$s">%3$s</button>',
			esc_attr( $args['frame_title'] ),
			esc_attr( $args['frame_button'] ),
			esc_html( $args['select_label'] )
		);

		printf(
			'<button type="button" class="button-link-delete rtd-media-remove"%1$s>%2$s</button>',
			$preview ? '' : ' style="display:none"',
			esc_html( $args['remove_label'] )
		);

		echo '</div>';

		self::close( $args );
	}

	/**
	 * Colour picker field.
	 *
	 * @param array $args Field args.
	 * @return void
	 */
	public static function color( $args ) {
		$args                = self::parse( $args );
		$args['input_class'] = trim( $args['input_class'] . ' rtd-color-field' );
		$args['input_type']  = 'text';
		self::text( $args );
	}

	/**
	 * Taxonomy select.
	 *
	 * @param array $args Field args.
	 * @return void
	 */
	public static function taxonomy( $args ) {
		$args     = self::parse( $args );
		$selected = absint( $args['value'] );

		if ( ! $selected && is_string( $args['value'] ) && $args['value'] ) {
			$term = get_term_by( 'slug', $args['value'], $args['taxonomy'] );

			if ( $term && ! is_wp_error( $term ) ) {
				$selected = (int) $term->term_id;
			}
		}

		self::open( $args );

		wp_dropdown_categories(
			array(
				'taxonomy'          => $args['taxonomy'],
				'name'              => $args['id'],
				'id'                => $args['id'],
				'selected'          => $selected,
				'show_option_none'  => $args['none'],
				'option_none_value' => '',
				'hierarchical'      => true,
				'hide_empty'        => false,
				'value_field'       => 'term_id',
				'class'             => $args['input_class'],
			)
		);

		self::close( $args );
	}

	/**
	 * Nonce field.
	 *
	 * @param string $action Nonce action.
	 * @param string $name   Nonce field name.
	 * @return void
	 */
	public static function nonce( $action, $name ) {
		wp_nonce_field( $action, $name );
	}

	/**
	 * Verify a meta box save request.
	 *
	 * @param string $nonce_name Nonce field name.
	 * @param string $action     Nonce action.
	 * @param int    $post_id    Post ID.
	 * @return bool
	 */
	public static function verify( $nonce_name, $action, $post_id ) {
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- This method verifies the nonce below.
		if ( ! isset( $_POST[ $nonce_name ] ) ) {
			return false;
		}

		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- This method verifies the nonce below.
		$nonce = sanitize_text_field( wp_unslash( $_POST[ $nonce_name ] ) );

		if ( ! wp_verify_nonce( $nonce, $action ) ) {
			return false;
		}

		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return false;
		}

		if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
			return false;
		}

		return current_user_can( 'edit_post', $post_id );
	}

	/**
	 * Whether a field was posted.
	 *
	 * @param string $key Field name.
	 * @return bool
	 */
	public static function has( $key ) {
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- Callers verify the nonce before using this method.
		return isset( $_POST[ $key ] );
	}

	/**
	 * Read a posted scalar value.
	 *
	 * @param string $key Field name.
	 * @return string
	 */
	public static function posted( $key ) {
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- Callers verify the nonce before using this method.
		if ( ! isset( $_POST[ $key ] ) ) {
			return '';
		}

		// phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Callers verify the nonce and sanitize the value for the field type.
		$value = wp_unslash( $_POST[ $key ] );

		return is_scalar( $value ) ? (string) $value : '';
	}

	/**
	 * Parse field arguments.
	 *
	 * @param array $args Field args.
	 * @return array
	 */
	private static function parse( $args ) {
		return wp_parse_args(
			$args,
			array(
				'id'             => '',
				'label'          => '',
				'description'    => '',
				'value'          => '',
				'input_type'     => 'text',
				'input_class'    => 'regular-text',
				'placeholder'    => '',
				'attributes'     => array(),
				'options'        => array(),
				'none'           => '',
				'after'          => '',
				'wrapper_class'  => '',
				'taxonomy'       => '',
				'frame_title'    => __( 'Choose image', 'rtd-client-testimonial' ),
				'frame_button'   => __( 'Use image', 'rtd-client-testimonial' ),
				'select_label'   => __( 'Choose image', 'rtd-client-testimonial' ),
				'remove_label'   => __( 'Remove', 'rtd-client-testimonial' ),
			)
		);
	}

	/**
	 * Open a field wrapper.
	 *
	 * @param array $args       Field args.
	 * @param bool  $with_label Whether to print the label.
	 * @return void
	 */
	private static function open( $args, $with_label = true ) {
		$classes = 'rtd-field';

		if ( $args['wrapper_class'] ) {
			$classes .= ' ' . $args['wrapper_class'];
		}

		echo '<div class="' . esc_attr( $classes ) . '">';

		if ( $with_label && $args['label'] ) {
			printf(
				'<label for="%1$s" class="rtd-field__label">%2$s</label>',
				esc_attr( $args['id'] ),
				esc_html( $args['label'] )
			);
		}

		echo '<div class="rtd-field__control">';
	}

	/**
	 * Close a field wrapper.
	 *
	 * @param array $args Field args.
	 * @return void
	 */
	private static function close( $args ) {
		echo '</div>';

		if ( $args['description'] ) {
			echo '<p class="description">' . wp_kses_post( $args['description'] ) . '</p>';
		}

		echo '</div>';
	}

	/**
	 * Build extra HTML attributes.
	 *
	 * @param array $attributes Attributes.
	 * @return string
	 */
	private static function attributes( $attributes ) {
		$output = '';

		foreach ( $attributes as $name => $value ) {
			if ( is_bool( $value ) ) {
				if ( $value ) {
					$output .= ' ' . esc_attr( $name );
				}
				continue;
			}

			$output .= ' ' . esc_attr( $name ) . '="' . esc_attr( $value ) . '"';
		}

		return $output;
	}
}
