<?php
/**
 * Template settings meta box.
 *
 * @package RTD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers the display settings for a template.
 */
class RTD_Template_Metabox {

	const NONCE_ACTION = 'rtd_save_template_settings';
	const NONCE_NAME   = 'rtd_template_settings_nonce';

	/**
	 * Hook in.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'add_meta_boxes', array( __CLASS__, 'add' ) );
		add_action( 'save_post_' . RTD_Templates::POST_TYPE, array( __CLASS__, 'save' ), 10, 2 );
	}

	/**
	 * Register the meta box.
	 *
	 * @return void
	 */
	public static function add() {
		add_meta_box(
			'rtd_template_settings',
			__( 'Template settings', 'rtd-client-testimonial' ),
			array( __CLASS__, 'render' ),
			RTD_Templates::POST_TYPE,
			'normal',
			'high'
		);
	}

	/**
	 * Field definitions.
	 *
	 * @return array
	 */
	private static function fields() {
		$yes_no = array(
			'yes' => __( 'Yes', 'rtd-client-testimonial' ),
			'no'  => __( 'No', 'rtd-client-testimonial' ),
		);

		$fields = array(
			array(
				'type'        => 'section',
				'title'       => __( 'Layout', 'rtd-client-testimonial' ),
				'description' => __( 'Choose how this template displays testimonials.', 'rtd-client-testimonial' ),
			),
			array(
				'type'          => 'select',
				'key'           => 'layout',
				'label'         => __( 'Layout', 'rtd-client-testimonial' ),
				'default'       => 'grid',
				'options'       => array(
					'slider'   => __( 'Slider (one at a time)', 'rtd-client-testimonial' ),
					'carousel' => __( 'Carousel (multiple at a time)', 'rtd-client-testimonial' ),
					'grid'     => __( 'Grid', 'rtd-client-testimonial' ),
					'masonry'  => __( 'Masonry', 'rtd-client-testimonial' ),
					'list'     => __( 'List', 'rtd-client-testimonial' ),
				),
				'wrapper_class' => 'rtd-field--layout',
				'after'         => '<img class="rtd-layout-preview" data-rtd-layout-preview data-base="'
					. esc_url( RTD_URL . 'assets/images/layouts/' )
					. '" width="160" height="104" alt="" />',
			),
			array(
				'type'        => 'number',
				'key'         => 'columns',
				'label'       => __( 'Columns', 'rtd-client-testimonial' ),
				'description' => __( 'Grid and masonry layouts only.', 'rtd-client-testimonial' ),
				'default'     => '3',
				'min'         => 1,
				'max'         => 4,
			),
			array(
				'type'        => 'number',
				'key'         => 'limit',
				'label'       => __( 'Number of testimonials', 'rtd-client-testimonial' ),
				'description' => __( 'Use -1 for all.', 'rtd-client-testimonial' ),
				'default'     => '6',
				'min'         => -1,
				'max'         => 200,
			),
			array(
				'type'    => 'select',
				'key'     => 'orderby',
				'label'   => __( 'Order by', 'rtd-client-testimonial' ),
				'default' => 'menu_order',
				'options' => array(
					'menu_order' => __( 'Manual order', 'rtd-client-testimonial' ),
					'date'       => __( 'Date', 'rtd-client-testimonial' ),
					'title'      => __( 'Title', 'rtd-client-testimonial' ),
					'rand'       => __( 'Random', 'rtd-client-testimonial' ),
					'rating'     => __( 'Rating', 'rtd-client-testimonial' ),
				),
			),
			array(
				'type'    => 'select',
				'key'     => 'order',
				'label'   => __( 'Order', 'rtd-client-testimonial' ),
				'default' => 'ASC',
				'options' => array(
					'ASC'  => __( 'Ascending', 'rtd-client-testimonial' ),
					'DESC' => __( 'Descending', 'rtd-client-testimonial' ),
				),
			),
			array(
				'type'     => 'taxonomy',
				'key'      => 'category',
				'label'    => __( 'Category', 'rtd-client-testimonial' ),
				'taxonomy' => RTD_CPT::TAX_CAT,
				'none'     => __( 'All categories', 'rtd-client-testimonial' ),
			),
			array(
				'type'    => 'select',
				'key'     => 'rating_min',
				'label'   => __( 'Minimum rating', 'rtd-client-testimonial' ),
				'default' => 'all',
				'options' => array(
					'all' => __( 'Any rating', 'rtd-client-testimonial' ),
					'5'   => __( '5 stars', 'rtd-client-testimonial' ),
					'4'   => __( '4 stars or more', 'rtd-client-testimonial' ),
					'3'   => __( '3 stars or more', 'rtd-client-testimonial' ),
				),
			),
			array(
				'type'    => 'select',
				'key'     => 'featured',
				'label'   => __( 'Featured testimonials', 'rtd-client-testimonial' ),
				'default' => 'all',
				'options' => array(
					'all'     => __( 'All testimonials', 'rtd-client-testimonial' ),
					'only'    => __( 'Featured only', 'rtd-client-testimonial' ),
					'exclude' => __( 'Exclude featured', 'rtd-client-testimonial' ), // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_exclude -- Select option, not a query parameter.
				),
			),
			array(
				'type'    => 'select',
				'key'     => 'video',
				'label'   => __( 'Video testimonials', 'rtd-client-testimonial' ),
				'default' => 'all',
				'options' => array(
					'all'     => __( 'All testimonials', 'rtd-client-testimonial' ),
					'only'    => __( 'With a video only', 'rtd-client-testimonial' ),
					'exclude' => __( 'Without a video', 'rtd-client-testimonial' ), // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_exclude -- Select option, not a query parameter.
				),
			),
			array(
				'type'  => 'section',
				'title' => __( 'Content', 'rtd-client-testimonial' ),
			),
			array(
				'type'        => 'text',
				'key'         => 'heading',
				'label'       => __( 'Heading', 'rtd-client-testimonial' ),
				'description' => __( 'Leave empty for no heading.', 'rtd-client-testimonial' ),
			),
			array(
				'type'    => 'select',
				'key'     => 'heading_tag',
				'label'   => __( 'Heading tag', 'rtd-client-testimonial' ),
				'default' => 'h2',
				'options' => array(
					'h2' => 'H2',
					'h3' => 'H3',
					'h4' => 'H4',
					'p'  => __( 'Paragraph', 'rtd-client-testimonial' ),
				),
			),
			array(
				'type'        => 'number',
				'key'         => 'excerpt',
				'label'       => __( 'Excerpt length (words)', 'rtd-client-testimonial' ),
				'description' => __( '0 shows the full testimonial.', 'rtd-client-testimonial' ),
				'default'     => '0',
				'min'         => 0,
				'max'         => 200,
			),
			array(
				'type'    => 'select',
				'key'     => 'theme',
				'label'   => __( 'Card theme', 'rtd-client-testimonial' ),
				'default' => 'light',
				'options' => array(
					'light' => __( 'Light', 'rtd-client-testimonial' ),
					'dark'  => __( 'Dark', 'rtd-client-testimonial' ),
					'plain' => __( 'Plain (inherit theme)', 'rtd-client-testimonial' ),
				),
			),
			array(
				'type'        => 'section',
				'title'       => __( 'Display', 'rtd-client-testimonial' ),
				'description' => __( 'Show or hide individual card elements.', 'rtd-client-testimonial' ),
			),
		);

		$toggles = array(
			'show_rating'  => __( 'Star rating', 'rtd-client-testimonial' ),
			'show_avatar'  => __( 'Avatar / photo', 'rtd-client-testimonial' ),
			'show_quote'   => __( 'Quote icon', 'rtd-client-testimonial' ),
			'show_company' => __( 'Company name', 'rtd-client-testimonial' ),
			'show_logo'    => __( 'Company logo', 'rtd-client-testimonial' ),
			'show_socials' => __( 'Social links', 'rtd-client-testimonial' ),
			'show_website' => __( 'Reviewer website', 'rtd-client-testimonial' ),
			'show_date'    => __( 'Date of experience', 'rtd-client-testimonial' ),
			'show_product' => __( 'Linked product', 'rtd-client-testimonial' ),
		);

		foreach ( $toggles as $key => $label ) {
			$fields[] = array(
				'type'    => 'select',
				'key'     => $key,
				'label'   => $label,
				'default' => 'yes',
				'options' => $yes_no,
			);
		}

		$fields[] = array(
			'type'        => 'section',
			'title'       => __( 'Slider & Carousel', 'rtd-client-testimonial' ),
			'description' => __( 'Used by the slider and carousel layouts.', 'rtd-client-testimonial' ),
			'class'       => 'rtd-slider-setting',
		);

		$fields[] = array(
			'type'          => 'select',
			'key'           => 'autoplay',
			'label'         => __( 'Autoplay', 'rtd-client-testimonial' ),
			'default'       => 'yes',
			'options'       => $yes_no,
			'wrapper_class' => 'rtd-slider-setting',
		);

		$fields[] = array(
			'type'          => 'number',
			'key'           => 'delay',
			'label'         => __( 'Autoplay delay (ms)', 'rtd-client-testimonial' ),
			'default'       => '5000',
			'min'           => 1000,
			'max'           => 30000,
			'wrapper_class' => 'rtd-slider-setting',
		);

		$fields[] = array(
			'type'          => 'number',
			'key'           => 'speed',
			'label'         => __( 'Transition speed (ms)', 'rtd-client-testimonial' ),
			'default'       => '600',
			'min'           => 100,
			'max'           => 5000,
			'wrapper_class' => 'rtd-slider-setting',
		);

		$slider_options = array(
			'loop'   => __( 'Infinite loop', 'rtd-client-testimonial' ),
			'pause'  => __( 'Pause on hover', 'rtd-client-testimonial' ),
			'arrows' => __( 'Arrows', 'rtd-client-testimonial' ),
			'dots'   => __( 'Pagination dots', 'rtd-client-testimonial' ),
		);

		foreach ( $slider_options as $key => $label ) {
			$fields[] = array(
				'type'          => 'select',
				'key'           => $key,
				'label'         => $label,
				'default'       => 'yes',
				'options'       => $yes_no,
				'wrapper_class' => 'rtd-slider-setting',
			);
		}

		$slider_numbers = array(
			'slides'        => array(
				'label'   => __( 'Slides per view: desktop', 'rtd-client-testimonial' ),
				'default' => '2',
				'min'     => 1,
				'max'     => 6,
			),
			'slides_tablet' => array(
				'label'   => __( 'Slides per view: tablet', 'rtd-client-testimonial' ),
				'default' => '2',
				'min'     => 1,
				'max'     => 4,
			),
			'slides_mobile' => array(
				'label'   => __( 'Slides per view: mobile', 'rtd-client-testimonial' ),
				'default' => '2',
				'min'     => 1,
				'max'     => 3,
			),
			'gap'           => array(
				'label'   => __( 'Space between slides (px)', 'rtd-client-testimonial' ),
				'default' => '24',
				'min'     => 0,
				'max'     => 80,
			),
		);

		foreach ( $slider_numbers as $key => $config ) {
			$fields[] = array(
				'type'          => 'number',
				'key'           => $key,
				'label'         => $config['label'],
				'default'       => $config['default'],
				'min'           => $config['min'],
				'max'           => $config['max'],
				'wrapper_class' => 'rtd-slider-setting',
			);
		}

		$fields[] = array(
			'type'  => 'section',
			'title' => __( 'Advanced', 'rtd-client-testimonial' ),
		);

		$fields[] = array(
			'type'    => 'select',
			'key'     => 'schema',
			'label'   => __( 'Output Review schema', 'rtd-client-testimonial' ),
			'default' => 'yes',
			'options' => $yes_no,
		);

		$fields[] = array(
			'type'  => 'text',
			'key'   => 'class',
			'label' => __( 'Extra CSS class', 'rtd-client-testimonial' ),
		);

		return $fields;
	}

	/**
	 * Render the meta box.
	 *
	 * @param WP_Post $post Post object.
	 * @return void
	 */
	public static function render( $post ) {
		RTD_Meta_Fields::nonce( self::NONCE_ACTION, self::NONCE_NAME );

		echo '<div class="rtd-metabox">';

		foreach ( self::fields() as $field ) {
			if ( 'section' === $field['type'] ) {
				RTD_Meta_Fields::section(
					$field['title'],
					isset( $field['description'] ) ? $field['description'] : '',
					isset( $field['class'] ) ? $field['class'] : ''
				);
				continue;
			}

			$meta_key = RTD_Templates::META_PREFIX . $field['key'];

			if ( metadata_exists( 'post', $post->ID, $meta_key ) ) {
				$value = get_post_meta( $post->ID, $meta_key, true );
			} else {
				$value = isset( $field['default'] ) ? $field['default'] : '';
			}

			$args          = $field;
			$args['id']    = $meta_key;
			$args['value'] = $value;

			unset( $args['key'], $args['type'], $args['default'], $args['min'], $args['max'] );

			switch ( $field['type'] ) {
				case 'select':
					RTD_Meta_Fields::select( $args );
					break;

				case 'taxonomy':
					RTD_Meta_Fields::taxonomy( $args );
					break;

				case 'number':
					$args['input_type'] = 'number';
					$args['attributes'] = array(
						'min' => $field['min'],
						'max' => $field['max'],
					);
					RTD_Meta_Fields::text( $args );
					break;

				default:
					RTD_Meta_Fields::text( $args );
					break;
			}
		}

		echo '</div>';
	}

	/**
	 * Save the template settings.
	 *
	 * @param int     $post_id Post ID.
	 * @param WP_Post $post    Post object.
	 * @return void
	 */
	public static function save( $post_id, $post ) {
		if ( ! RTD_Meta_Fields::verify( self::NONCE_NAME, self::NONCE_ACTION, $post_id ) ) {
			return;
		}

		if ( ! $post || RTD_Templates::POST_TYPE !== $post->post_type ) {
			return;
		}

		foreach ( self::fields() as $field ) {
			if ( 'section' === $field['type'] ) {
				continue;
			}

			$meta_key = RTD_Templates::META_PREFIX . $field['key'];

			if ( ! RTD_Meta_Fields::has( $meta_key ) ) {
				continue;
			}

			$raw = RTD_Meta_Fields::posted( $meta_key );

			switch ( $field['type'] ) {
				case 'number':
					$value = '' === $raw ? '' : (string) max( (int) $field['min'], min( (int) $field['max'], (int) $raw ) );
					break;

				case 'select':
					$value = array_key_exists( $raw, $field['options'] ) ? $raw : ( isset( $field['default'] ) ? (string) $field['default'] : '' );
					break;

				case 'taxonomy':
					$term_id = absint( $raw );
					$value   = ( $term_id && term_exists( $term_id, $field['taxonomy'] ) ) ? (string) $term_id : '';
					break;

				default:
					$value = sanitize_text_field( $raw );
					break;
			}

			update_post_meta( $post_id, $meta_key, $value );
		}
	}
}
