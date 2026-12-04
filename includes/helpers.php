<?php
/**
 * Shared helpers for RTD Client Testimonial.
 *
 * @package RTD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Settings schema. Single source of truth for defaults, sanitizing and the
 * settings screen.
 *
 * @return array
 */
// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedFunctionFound -- rtd is the intentional plugin prefix.
function rtd_settings_schema() {
	$schema = array(
		/* ---------------------------------------------------------------
		 * General
		 * --------------------------------------------------------------- */
		'heading_text'       => array(
			'type'    => 'text',
			'tab'     => 'general',
			'label'   => __( 'Default heading', 'rtd-client-testimonial' ),
			'desc'    => __( 'Shown above the testimonials. Leave empty for no heading.', 'rtd-client-testimonial' ),
			'default' => __( 'What Our Clients Say', 'rtd-client-testimonial' ),
		),
		'heading_tag'        => array(
			'type'    => 'select',
			'tab'     => 'general',
			'label'   => __( 'Heading tag', 'rtd-client-testimonial' ),
			'default' => 'h2',
			'options' => array(
				'h2' => 'H2',
				'h3' => 'H3',
				'h4' => 'H4',
				'p'  => __( 'Paragraph', 'rtd-client-testimonial' ),
			),
		),
		'default_limit'      => array(
			'type'    => 'int',
			'tab'     => 'general',
			'label'   => __( 'Testimonials per view', 'rtd-client-testimonial' ),
			'desc'    => __( 'Use 0 or -1 for unlimited.', 'rtd-client-testimonial' ),
			'default' => 12,
			'min'     => -1,
			'max'     => 200,
		),
		'default_orderby'    => array(
			'type'    => 'select',
			'tab'     => 'general',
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
		'default_order'      => array(
			'type'    => 'select',
			'tab'     => 'general',
			'label'   => __( 'Order', 'rtd-client-testimonial' ),
			'default' => 'ASC',
			'options' => array(
				'ASC'  => __( 'Ascending', 'rtd-client-testimonial' ),
				'DESC' => __( 'Descending', 'rtd-client-testimonial' ),
			),
		),
		'excerpt_words'      => array(
			'type'    => 'int',
			'tab'     => 'general',
			'label'   => __( 'Excerpt length (words)', 'rtd-client-testimonial' ),
			'desc'    => __( '0 shows the full testimonial.', 'rtd-client-testimonial' ),
			'default' => 0,
			'min'     => 0,
			'max'     => 200,
		),
		'link_target'        => array(
			'type'    => 'bool',
			'tab'     => 'general',
			'label'   => __( 'Open links in a new tab', 'rtd-client-testimonial' ),
			'default' => true,
		),

		/* ---------------------------------------------------------------
		 * Slider
		 * --------------------------------------------------------------- */
		'autoplay'           => array(
			'type'    => 'bool',
			'tab'     => 'slider',
			'label'   => __( 'Autoplay', 'rtd-client-testimonial' ),
			'default' => true,
		),
		'autoplay_delay'     => array(
			'type'    => 'int',
			'tab'     => 'slider',
			'label'   => __( 'Autoplay delay (ms)', 'rtd-client-testimonial' ),
			'default' => 5000,
			'min'     => 1000,
			'max'     => 30000,
		),
		'speed'              => array(
			'type'    => 'int',
			'tab'     => 'slider',
			'label'   => __( 'Transition speed (ms)', 'rtd-client-testimonial' ),
			'default' => 600,
			'min'     => 100,
			'max'     => 5000,
		),
		'loop'               => array(
			'type'    => 'bool',
			'tab'     => 'slider',
			'label'   => __( 'Infinite loop', 'rtd-client-testimonial' ),
			'default' => true,
		),
		'pause_on_hover'     => array(
			'type'    => 'bool',
			'tab'     => 'slider',
			'label'   => __( 'Pause on hover', 'rtd-client-testimonial' ),
			'default' => true,
		),
		'show_arrows'        => array(
			'type'    => 'bool',
			'tab'     => 'slider',
			'label'   => __( 'Show arrows', 'rtd-client-testimonial' ),
			'default' => true,
		),
		'show_dots'          => array(
			'type'    => 'bool',
			'tab'     => 'slider',
			'label'   => __( 'Show pagination dots', 'rtd-client-testimonial' ),
			'default' => true,
		),
		'slides_desktop'     => array(
			'type'    => 'int',
			'tab'     => 'slider',
			'label'   => __( 'Slides per view: desktop', 'rtd-client-testimonial' ),
			'default' => 3,
			'min'     => 1,
			'max'     => 6,
		),
		'slides_tablet'      => array(
			'type'    => 'int',
			'tab'     => 'slider',
			'label'   => __( 'Slides per view: tablet', 'rtd-client-testimonial' ),
			'default' => 2,
			'min'     => 1,
			'max'     => 4,
		),
		'slides_mobile'      => array(
			'type'    => 'int',
			'tab'     => 'slider',
			'label'   => __( 'Slides per view: mobile', 'rtd-client-testimonial' ),
			'default' => 1,
			'min'     => 1,
			'max'     => 2,
		),
		'gap'                => array(
			'type'    => 'int',
			'tab'     => 'slider',
			'label'   => __( 'Space between slides (px)', 'rtd-client-testimonial' ),
			'default' => 24,
			'min'     => 0,
			'max'     => 80,
		),

		/* ---------------------------------------------------------------
		 * Appearance
		 * --------------------------------------------------------------- */
		'theme'              => array(
			'type'    => 'select',
			'tab'     => 'appearance',
			'label'   => __( 'Card theme', 'rtd-client-testimonial' ),
			'default' => 'light',
			'options' => array(
				'light' => __( 'Light', 'rtd-client-testimonial' ),
				'dark'  => __( 'Dark', 'rtd-client-testimonial' ),
				'plain' => __( 'Plain (inherit theme)', 'rtd-client-testimonial' ),
			),
		),
		'accent_color'       => array(
			'type'    => 'hex',
			'tab'     => 'appearance',
			'label'   => __( 'Accent colour', 'rtd-client-testimonial' ),
			'desc'    => __( 'Stars, links and buttons.', 'rtd-client-testimonial' ),
			'default' => '#1a5088',
		),
		'card_bg'            => array(
			'type'    => 'hex',
			'tab'     => 'appearance',
			'label'   => __( 'Card background', 'rtd-client-testimonial' ),
			'default' => '#ffffff',
		),
		'card_radius'        => array(
			'type'    => 'int',
			'tab'     => 'appearance',
			'label'   => __( 'Card corner radius (px)', 'rtd-client-testimonial' ),
			'default' => 14,
			'min'     => 0,
			'max'     => 40,
		),
		'star_color'         => array(
			'type'    => 'hex',
			'tab'     => 'appearance',
			'label'   => __( 'Star colour', 'rtd-client-testimonial' ),
			'default' => '#f5a623',
		),
		'quote_color'        => array(
			'type'    => 'hex',
			'tab'     => 'appearance',
			'label'   => __( 'Quote icon colour', 'rtd-client-testimonial' ),
			'default' => '#d7dfe9',
		),
		'font_size'          => array(
			'type'    => 'int',
			'tab'     => 'appearance',
			'label'   => __( 'Testimonial font size (px)', 'rtd-client-testimonial' ),
			'default' => 16,
			'min'     => 12,
			'max'     => 24,
		),
		'avatar_size'        => array(
			'type'    => 'int',
			'tab'     => 'appearance',
			'label'   => __( 'Avatar size (px)', 'rtd-client-testimonial' ),
			'default' => 56,
			'min'     => 32,
			'max'     => 120,
		),

		/* ---------------------------------------------------------------
		 * Display
		 * --------------------------------------------------------------- */
		'show_rating'        => array(
			'type'    => 'bool',
			'tab'     => 'display',
			'label'   => __( 'Show star rating', 'rtd-client-testimonial' ),
			'default' => true,
		),
		'show_avatar'        => array(
			'type'    => 'bool',
			'tab'     => 'display',
			'label'   => __( 'Show avatar / photo', 'rtd-client-testimonial' ),
			'default' => true,
		),
		'show_quote'         => array(
			'type'    => 'bool',
			'tab'     => 'display',
			'label'   => __( 'Show quote icon', 'rtd-client-testimonial' ),
			'default' => true,
		),
		'show_company'       => array(
			'type'    => 'bool',
			'tab'     => 'display',
			'label'   => __( 'Show company name', 'rtd-client-testimonial' ),
			'default' => true,
		),
		'show_logo'          => array(
			'type'    => 'bool',
			'tab'     => 'display',
			'label'   => __( 'Show company logo', 'rtd-client-testimonial' ),
			'default' => true,
		),
		'show_socials'       => array(
			'type'    => 'bool',
			'tab'     => 'display',
			'label'   => __( 'Show social links', 'rtd-client-testimonial' ),
			'default' => true,
		),
		'show_website'       => array(
			'type'    => 'bool',
			'tab'     => 'display',
			'label'   => __( 'Show reviewer website', 'rtd-client-testimonial' ),
			'default' => true,
		),
		'show_date'          => array(
			'type'    => 'bool',
			'tab'     => 'display',
			'label'   => __( 'Show date of experience', 'rtd-client-testimonial' ),
			'default' => false,
		),
		'show_product'       => array(
			'type'    => 'bool',
			'tab'     => 'display',
			'label'   => __( 'Show linked WooCommerce product', 'rtd-client-testimonial' ),
			'default' => true,
		),

		/* ---------------------------------------------------------------
		 * Floating average rating badge
		 * --------------------------------------------------------------- */
		'float_rating'       => array(
			'type'    => 'bool',
			'tab'     => 'display',
			'label'   => __( 'Show floating average rating', 'rtd-client-testimonial' ),
			'desc'    => __( 'Adds a small badge with the average star rating and review count to the corner of the screen. It is shown on the pages selected below.', 'rtd-client-testimonial' ),
			'default' => false,
		),
		'float_position'     => array(
			'type'    => 'select',
			'tab'     => 'display',
			'label'   => __( 'Floating badge position', 'rtd-client-testimonial' ),
			'desc'    => __( 'Choose which corner of the screen the badge is fixed to.', 'rtd-client-testimonial' ),
			'default' => 'bottom-right',
			'options' => array(
				'bottom-right' => __( 'Bottom right', 'rtd-client-testimonial' ),
				'bottom-left'  => __( 'Bottom left', 'rtd-client-testimonial' ),
				'top-right'    => __( 'Top right', 'rtd-client-testimonial' ),
				'top-left'     => __( 'Top left', 'rtd-client-testimonial' ),
			),
		),
		'float_offset_y'     => array(
			'type'    => 'int',
			'tab'     => 'display',
			'label'   => __( 'Distance from the vertical edge (px)', 'rtd-client-testimonial' ),
			'desc'    => __( 'Distance from the bottom for bottom positions, or from the top for top positions.', 'rtd-client-testimonial' ),
			'default' => 24,
			'min'     => 0,
			'max'     => 1000,
		),
		'float_offset_x'     => array(
			'type'    => 'int',
			'tab'     => 'display',
			'label'   => __( 'Distance from the horizontal edge (px)', 'rtd-client-testimonial' ),
			'desc'    => __( 'Distance from the left or right edge, depending on the position.', 'rtd-client-testimonial' ),
			'default' => 24,
			'min'     => 0,
			'max'     => 1000,
		),
		'float_pages'        => array(
			'type'    => 'select',
			'tab'     => 'display',
			'label'   => __( 'Show the floating badge on', 'rtd-client-testimonial' ),
			'default' => 'all',
			'options' => array(
				'all'   => __( 'Entire site', 'rtd-client-testimonial' ),
				'front' => __( 'Front page only', 'rtd-client-testimonial' ),
				'inner' => __( 'All pages except the front page', 'rtd-client-testimonial' ),
			),
		),
		'float_theme'        => array(
			'type'    => 'select',
			'tab'     => 'display',
			'label'   => __( 'Floating badge style', 'rtd-client-testimonial' ),
			'default' => 'light',
			'options' => array(
				'light' => __( 'Light', 'rtd-client-testimonial' ),
				'dark'  => __( 'Dark', 'rtd-client-testimonial' ),
			),
		),
		'float_show_count'   => array(
			'type'    => 'bool',
			'tab'     => 'display',
			'label'   => __( 'Show review count in the floating badge', 'rtd-client-testimonial' ),
			'default' => true,
		),

		/* ---------------------------------------------------------------
		 * Advanced
		 * --------------------------------------------------------------- */
		'enable_schema'      => array(
			'type'    => 'bool',
			'tab'     => 'advanced',
			'label'   => __( 'Output Review schema (JSON-LD)', 'rtd-client-testimonial' ),
			'desc'    => __( 'Adds structured data so search engines can show star ratings.', 'rtd-client-testimonial' ),
			'default' => true,
		),
		'org_name'           => array(
			'type'    => 'text',
			'tab'     => 'advanced',
			'label'   => __( 'Reviewed organisation name', 'rtd-client-testimonial' ),
			'desc'    => __( 'Used in the schema markup. Defaults to the site name.', 'rtd-client-testimonial' ),
			'default' => '',
		),
		'org_url'            => array(
			'type'    => 'url',
			'tab'     => 'advanced',
			'label'   => __( 'Reviewed organisation URL', 'rtd-client-testimonial' ),
			'default' => '',
		),
		'load_fontawesome'   => array(
			'type'    => 'bool',
			'tab'     => 'advanced',
			'label'   => __( 'Load Font Awesome', 'rtd-client-testimonial' ),
			'desc'    => __( 'Disable if your theme already loads Font Awesome 6/7.', 'rtd-client-testimonial' ),
			'default' => true,
		),
		'custom_css'         => array(
			'type'    => 'textarea',
			'tab'     => 'advanced',
			'label'   => __( 'Custom CSS', 'rtd-client-testimonial' ),
			'desc'    => __( 'Loaded after the plugin styles. Do not include <style> tags.', 'rtd-client-testimonial' ),
			'default' => '',
		),
		'delete_data'        => array(
			'type'    => 'bool',
			'tab'     => 'advanced',
			'label'   => __( 'Delete all data on uninstall', 'rtd-client-testimonial' ),
			'desc'    => __( 'Removes testimonials, settings and taxonomy terms when the plugin is deleted.', 'rtd-client-testimonial' ),
			'default' => false,
		),
	);

	/**
	 * Filter the settings schema.
	 *
	 * @param array $schema Settings schema.
	 */
// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- rtd is the intentional plugin prefix.
	return apply_filters( 'rtd_settings_schema', $schema );
}

/**
 * Default settings.
 *
 * @return array
 */
// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedFunctionFound -- rtd is the intentional plugin prefix.
function rtd_default_settings() {
	$defaults = array();

	foreach ( rtd_settings_schema() as $key => $field ) {
		$defaults[ $key ] = $field['default'];
	}

	return $defaults;
}

/**
 * Current settings, merged with defaults.
 *
 * @return array
 */
// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedFunctionFound -- rtd is the intentional plugin prefix.
function rtd_get_settings() {
	static $settings = null;

	if ( null === $settings ) {
		$saved    = get_option( 'rtd_settings', array() );
		$saved    = is_array( $saved ) ? $saved : array();
		$settings = wp_parse_args( $saved, rtd_default_settings() );
	}

	return $settings;
}

/**
 * Single setting value.
 *
 * @param string $key      Setting key.
 * @param mixed  $fallback Fallback value.
 * @return mixed
 */
// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedFunctionFound -- rtd is the intentional plugin prefix.
function rtd_option( $key, $fallback = null ) {
	$settings = rtd_get_settings();

	if ( array_key_exists( $key, $settings ) ) {
		return $settings[ $key ];
	}

	return null === $fallback ? '' : $fallback;
}

/**
 * Post meta helper for file and image fields.
 *
 * @param int    $post_id Post ID.
 * @param string $key     Meta key.
 * @param mixed  $default Default value.
 * @return mixed
 */
// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedFunctionFound -- rtd is the intentional plugin prefix.
function rtd_meta( $post_id, $key, $default = '' ) {
	$value = get_post_meta( $post_id, $key, true );

	if ( '' === $value || null === $value || false === $value ) {
		return $default;
	}

	return $value;
}

/**
 * Attachment ID from a file/image field value.
 *
 * The field stores either an attachment ID or a URL depending on how it was
 * saved, so both are supported.
 *
 * @param mixed $value Meta value.
 * @return int
 */
// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedFunctionFound -- rtd is the intentional plugin prefix.
function rtd_attachment_id( $value ) {
	if ( is_numeric( $value ) ) {
		return absint( $value );
	}

	if ( is_array( $value ) && isset( $value['id'] ) ) {
		return absint( $value['id'] );
	}

	if ( is_string( $value ) && $value ) {
		return absint( attachment_url_to_postid( $value ) );
	}

	return 0;
}

/**
 * Image URL from a file/image field value.
 *
 * @param mixed  $value Meta value.
 * @param string $size  Image size.
 * @return string
 */
// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedFunctionFound -- rtd is the intentional plugin prefix.
function rtd_image_url( $value, $size = 'medium' ) {
	$attachment_id = rtd_attachment_id( $value );

	if ( $attachment_id ) {
		$url = wp_get_attachment_image_url( $attachment_id, $size );
		if ( $url ) {
			return $url;
		}
	}

	if ( is_string( $value ) && preg_match( '#^https?://#i', $value ) ) {
		return $value;
	}

	return '';
}

/**
 * HTML for an image field.
 *
 * @param mixed  $value Meta value.
 * @param string $size  Image size.
 * @param string $class CSS class.
 * @param string $alt   Alt text.
 * @return string
 */
// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedFunctionFound -- rtd is the intentional plugin prefix.
function rtd_image_html( $value, $size = 'medium', $class = '', $alt = '' ) {
	$attachment_id = rtd_attachment_id( $value );

	if ( $attachment_id ) {
		return wp_get_attachment_image(
			$attachment_id,
			$size,
			false,
			array(
				'class'   => $class,
				'alt'     => $alt,
				'loading' => 'lazy',
			)
		);
	}

	$url = rtd_image_url( $value, $size );

	if ( ! $url ) {
		return '';
	}

	return sprintf(
		'<img src="%1$s" class="%2$s" alt="%3$s" loading="lazy" />',
		esc_url( $url ),
		esc_attr( $class ),
		esc_attr( $alt )
	);
}

/**
 * Star rating markup.
 *
 * @param float  $rating Rating 0-5.
 * @param string $class  Extra class.
 * @return string
 */
// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedFunctionFound -- rtd is the intentional plugin prefix.
function rtd_rating_html( $rating, $class = '' ) {
	$rating = max( 0, min( 5, (float) $rating ) );

	if ( $rating <= 0 ) {
		return '';
	}

	$rounded = round( $rating * 2 ) / 2;
	$label   = sprintf(
		/* translators: %s: rating value. */
		__( 'Rated %s out of 5', 'rtd-client-testimonial' ),
		number_format_i18n( $rating, 1 )
	);

	$stars = '';

	for ( $i = 1; $i <= 5; $i++ ) {
		if ( $i <= (int) floor( $rounded ) ) {
			$icon       = 'fa-star';
			$icon_state = 'rtd-star--on';
		} elseif ( $i - 0.5 === $rounded ) {
			$icon       = 'fa-star-half-stroke';
			$icon_state = 'rtd-star--half';
		} else {
			$icon       = 'fa-star';
			$icon_state = 'rtd-star--off';
		}

		$stars .= sprintf(
			'<i class="fa-solid %1$s %2$s" aria-hidden="true"></i>',
			$icon,
			$icon_state
		);
	}

	return sprintf(
		'<span class="rtd-stars %1$s" role="img" aria-label="%2$s">%3$s<span class="screen-reader-text">%2$s</span></span>',
		esc_attr( $class ),
		esc_attr( $label ),
		$stars
	);
}

/**
 * Normalise a video URL into provider + embed data.
 *
 * @param string $url  Video URL.
 * @param string $type auto|youtube|vimeo|file.
 * @return array
 */
// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedFunctionFound -- rtd is the intentional plugin prefix.
function rtd_video_data( $url, $type = 'auto' ) {
	$data = array(
		'provider' => '',
		'key'      => '',
		'embed'    => '',
		'thumb'    => '',
	);

	$url = trim( (string) $url );

	if ( ! $url ) {
		return $data;
	}

	if ( 'auto' === $type ) {
		if ( preg_match( '/(?:youtube\.com|youtu\.be)/i', $url ) ) {
			$type = 'youtube';
		} elseif ( preg_match( '/vimeo\.com/i', $url ) ) {
			$type = 'vimeo';
		} else {
			$type = 'file';
		}
	}

	if ( 'youtube' === $type ) {
		$key = '';

		if ( preg_match( '/(?:youtu\.be\/|v\/|u\/\w\/|embed\/|shorts\/|watch\?v=)([A-Za-z0-9_-]{11})/', $url, $matches ) ) {
			$key = $matches[1];
		}

		if ( ! $key ) {
			return $data;
		}

		$data['provider'] = 'youtube';
		$data['key']      = $key;
		$data['embed']    = 'https://www.youtube-nocookie.com/embed/' . rawurlencode( $key ) . '?autoplay=1&rel=0';
		$data['thumb']    = 'https://i.ytimg.com/vi/' . rawurlencode( $key ) . '/hqdefault.jpg';

		return $data;
	}

	if ( 'vimeo' === $type ) {
		$key = '';

		if ( preg_match( '/vimeo\.com\/(?:video\/)?(\d+)/', $url, $matches ) ) {
			$key = $matches[1];
		}

		if ( ! $key ) {
			return $data;
		}

		$data['provider'] = 'vimeo';
		$data['key']      = $key;
		$data['embed']    = 'https://player.vimeo.com/video/' . rawurlencode( $key ) . '?autoplay=1';
		$data['thumb']    = 'https://vumbnail.com/' . rawurlencode( $key ) . '.jpg';

		return $data;
	}

	if ( preg_match( '/\.(mp4|m4v|webm|ogv|ogg)(\?.*)?$/i', $url ) ) {
		$data['provider'] = 'file';
		$data['key']      = $url;
		$data['embed']    = $url;
	}

	return $data;
}

/**
 * Initials for an avatar fallback.
 *
 * @param string $name Name.
 * @return string
 */
// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedFunctionFound -- rtd is the intentional plugin prefix.
function rtd_initials( $name ) {
	$name = trim( wp_strip_all_tags( (string) $name ) );

	if ( '' === $name ) {
		return '?';
	}

	$parts    = preg_split( '/\s+/u', $name );
	$initials = '';

	foreach ( array_slice( $parts, 0, 2 ) as $part ) {
		$initials .= function_exists( 'mb_substr' ) ? mb_substr( $part, 0, 1 ) : substr( $part, 0, 1 );
	}

	return function_exists( 'mb_strtoupper' ) ? mb_strtoupper( $initials ) : strtoupper( $initials );
}

/**
 * Avatar markup: featured image, or an initials fallback.
 *
 * @param int    $post_id Post ID.
 * @param string $name    Reviewer name.
 * @param string $size    Image size.
 * @return string
 */
// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedFunctionFound -- rtd is the intentional plugin prefix.
function rtd_avatar_html( $post_id, $name, $size = 'thumbnail' ) {
	if ( has_post_thumbnail( $post_id ) ) {
		$image = get_the_post_thumbnail(
			$post_id,
			$size,
			array(
				'class'   => 'rtd-avatar__img',
				'alt'     => $name,
				'loading' => 'lazy',
			)
		);

		if ( $image ) {
			return $image;
		}
	}

	return sprintf(
		'<span class="rtd-avatar__initials" aria-hidden="true">%s</span>',
		esc_html( rtd_initials( $name ) )
	);
}

/**
 * Social profiles for a testimonial.
 *
 * @param int $post_id Post ID.
 * @return array
 */
// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedFunctionFound -- rtd is the intentional plugin prefix.
function rtd_social_links( $post_id ) {
	$networks = array(
		'linkedin'  => array(
			'label' => __( 'LinkedIn', 'rtd-client-testimonial' ),
			'icon'  => 'fa-linkedin-in',
		),
		'facebook'  => array(
			'label' => __( 'Facebook', 'rtd-client-testimonial' ),
			'icon'  => 'fa-facebook-f',
		),
		'x'         => array(
			'label' => __( 'X', 'rtd-client-testimonial' ),
			'icon'  => 'fa-x-twitter',
		),
		'instagram' => array(
			'label' => __( 'Instagram', 'rtd-client-testimonial' ),
			'icon'  => 'fa-instagram',
		),
	);

	$links = array();

	foreach ( $networks as $network => $config ) {
		$url = rtd_meta( $post_id, 'rtd_social_' . $network );

		if ( $url ) {
			$links[ $network ]          = $config;
			$links[ $network ]['url'] = $url;
		}
	}

	return $links;
}

/**
 * Trim testimonial content for excerpt mode.
 *
 * @param string $content Raw content.
 * @param int    $words   Word count.
 * @return string
 */
// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedFunctionFound -- rtd is the intentional plugin prefix.
function rtd_trim_content( $content, $words ) {
	$content = wp_strip_all_tags( (string) $content );

	if ( ! $words ) {
		return $content;
	}

	return wp_trim_words( $content, $words, '…' );
}

/**
 * Sanitize a hex colour, falling back to a default.
 *
 * @param string $color    Colour.
 * @param string $fallback Fallback.
 * @return string
 */
// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedFunctionFound -- rtd is the intentional plugin prefix.
function rtd_sanitize_hex( $color, $fallback = '#000000' ) {
	$color = is_string( $color ) ? trim( $color ) : '';

	if ( preg_match( '/^#([A-Fa-f0-9]{3}|[A-Fa-f0-9]{6})$/', $color ) ) {
		return $color;
	}

	return $fallback;
}

/**
 * Whether the current request is the Elementor editor/preview.
 *
 * @return bool
 */
// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedFunctionFound -- rtd is the intentional plugin prefix.
function rtd_is_elementor_preview() {
	if ( isset( $_GET['elementor-preview'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return true;
	}

	return isset( $_GET['action'] ) && 'elementor' === $_GET['action']; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
}
