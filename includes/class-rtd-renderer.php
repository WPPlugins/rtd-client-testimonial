<?php
/**
 * Testimonial query and markup rendering.
 *
 * @package RTD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Builds the front-end output for shortcodes, blocks and the Elementor widget.
 */
class RTD_Renderer {

	/**
	 * Shortcode/block attribute defaults.
	 *
	 * @return array
	 */
	public static function defaults() {
		return array(
			'layout'        => 'slider',
			'columns'       => 3,
			'limit'         => rtd_option( 'default_limit', 12 ),
			'orderby'       => rtd_option( 'default_orderby', 'menu_order' ),
			'order'         => rtd_option( 'default_order', 'DESC' ),
			'category'      => '',
			'tag'           => '',
			'ids'           => '',
			'rating_min'    => '',
			'featured'      => '',
			'video'         => 'all',
			'heading'       => rtd_option( 'heading_text', '' ),
			'heading_tag'   => rtd_option( 'heading_tag', 'h2' ),
			'excerpt'       => rtd_option( 'excerpt_words', 0 ),
			'theme'         => rtd_option( 'theme', 'light' ),
			'show_rating'   => rtd_option( 'show_rating', true ) ? 'yes' : 'no',
			'show_avatar'   => rtd_option( 'show_avatar', true ) ? 'yes' : 'no',
			'show_quote'    => rtd_option( 'show_quote', true ) ? 'yes' : 'no',
			'show_company'  => rtd_option( 'show_company', true ) ? 'yes' : 'no',
			'show_logo'     => rtd_option( 'show_logo', true ) ? 'yes' : 'no',
			'show_socials'  => rtd_option( 'show_socials', true ) ? 'yes' : 'no',
			'show_website'  => rtd_option( 'show_website', true ) ? 'yes' : 'no',
			'show_date'     => rtd_option( 'show_date', false ) ? 'yes' : 'no',
			'show_product'  => rtd_option( 'show_product', true ) ? 'yes' : 'no',
			'autoplay'      => rtd_option( 'autoplay', true ) ? 'yes' : 'no',
			'delay'         => rtd_option( 'autoplay_delay', 5000 ),
			'speed'         => rtd_option( 'speed', 600 ),
			'loop'          => rtd_option( 'loop', true ) ? 'yes' : 'no',
			'pause'         => rtd_option( 'pause_on_hover', true ) ? 'yes' : 'no',
			'arrows'        => rtd_option( 'show_arrows', true ) ? 'yes' : 'no',
			'dots'          => rtd_option( 'show_dots', true ) ? 'yes' : 'no',
			'slides'        => rtd_option( 'slides_desktop', 3 ),
			'slides_tablet' => rtd_option( 'slides_tablet', 2 ),
			'slides_mobile' => rtd_option( 'slides_mobile', 1 ),
			'gap'           => rtd_option( 'gap', 24 ),
			'schema'        => rtd_option( 'enable_schema', true ) ? 'yes' : 'no',
			'class'         => '',
		);
	}

	/**
	 * Parse and sanitize attributes.
	 *
	 * @param array $atts Raw attributes.
	 * @return array
	 */
	public static function parse_atts( $atts ) {
		$raw = is_array( $atts ) ? $atts : array();

		// A template provides the defaults; explicit shortcode attributes win.
		$template_config = array();

		if ( ! empty( $raw['template_id'] ) ) {
			$template_config = RTD_Templates::get_config( absint( $raw['template_id'] ) );
		} elseif ( ! empty( $raw['template'] ) ) {
			$template_config = RTD_Templates::get_config( sanitize_title( $raw['template'] ) );
		}

		$atts = shortcode_atts(
			self::defaults(),
			array_merge( self::defaults(), $template_config, $raw ),
			'woodebee_testimonial'
		);

		$layouts = array( 'slider', 'carousel', 'grid', 'masonry', 'list' );

		$atts['layout']      = in_array( $atts['layout'], $layouts, true ) ? $atts['layout'] : 'slider';
		$atts['theme']       = in_array( $atts['theme'], array( 'light', 'dark', 'plain' ), true ) ? $atts['theme'] : 'light';
		$atts['heading_tag'] = in_array( $atts['heading_tag'], array( 'h2', 'h3', 'h4', 'p' ), true ) ? $atts['heading_tag'] : 'h2';
		$atts['columns']     = max( 1, min( 4, (int) $atts['columns'] ) );
		$atts['limit']       = (int) $atts['limit'];
		$atts['excerpt']     = max( 0, (int) $atts['excerpt'] );
		$atts['slides']      = max( 1, min( 6, (int) $atts['slides'] ) );
		$atts['slides_tablet'] = max( 1, min( 4, (int) $atts['slides_tablet'] ) );
		$atts['slides_mobile'] = max( 1, min( 3, (int) $atts['slides_mobile'] ) );
		$atts['gap']         = max( 0, min( 80, (int) $atts['gap'] ) );
		$atts['delay']       = max( 1000, (int) $atts['delay'] );
		$atts['speed']       = max( 100, (int) $atts['speed'] );
		$atts['orderby']     = in_array( $atts['orderby'], array( 'menu_order', 'date', 'title', 'rand', 'rating', 'modified', 'ID' ), true ) ? $atts['orderby'] : 'menu_order';
		$atts['order']       = 'ASC' === strtoupper( (string) $atts['order'] ) ? 'ASC' : 'DESC';
		$atts['heading']     = (string) $atts['heading'];
		$atts['category']    = sanitize_text_field( (string) $atts['category'] );
		$atts['tag']         = sanitize_text_field( (string) $atts['tag'] );
		$atts['ids']         = preg_replace( '/[^0-9,]/', '', (string) $atts['ids'] );
		$atts['rating_min']  = ( '' === $atts['rating_min'] || 'all' === $atts['rating_min'] ) ? '' : max( 1, min( 5, (int) $atts['rating_min'] ) );
		$atts['featured']    = in_array( $atts['featured'], array( 'only', 'exclude' ), true ) ? $atts['featured'] : '';
		$atts['video']       = in_array( $atts['video'], array( 'only', 'exclude' ), true ) ? $atts['video'] : 'all';
		$atts['class']       = trim( preg_replace( '/\s+/', ' ', (string) $atts['class'] ) );

		if ( $atts['class'] ) {
			$atts['class'] = implode( ' ', array_filter( array_map( 'sanitize_html_class', explode( ' ', $atts['class'] ) ) ) );
		}

		foreach ( array( 'show_rating', 'show_avatar', 'show_quote', 'show_company', 'show_logo', 'show_socials', 'show_website', 'show_date', 'show_product', 'autoplay', 'loop', 'pause', 'arrows', 'dots', 'schema' ) as $key ) {
			$atts[ $key ] = self::to_bool( $atts[ $key ] );
		}

		return $atts;
	}

	/**
	 * Convert common truthy strings to a boolean.
	 *
	 * @param mixed $value Value.
	 * @return bool
	 */
	public static function to_bool( $value ) {
		if ( is_bool( $value ) ) {
			return $value;
		}

		return in_array( strtolower( (string) $value ), array( '1', 'yes', 'true', 'on' ), true );
	}

	/**
	 * Build the WP_Query for a set of attributes.
	 *
	 * @param array $atts Parsed attributes.
	 * @return WP_Query
	 */
	public static function query( $atts ) {
		$args = array(
			'post_type'           => RTD_CPT::POST_TYPE,
			'post_status'         => 'publish',
			'posts_per_page'      => ( $atts['limit'] > 0 ) ? $atts['limit'] : -1,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
			'fields'              => 'ids',
		);

		switch ( $atts['orderby'] ) {
			case 'rand':
				$args['orderby'] = 'rand';
				break;

			case 'rating':
				$args['meta_key'] = 'rtd_rating'; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
				$args['orderby']  = 'meta_value_num';
				$args['order']    = $atts['order'];
				break;

			case 'menu_order':
				$args['orderby'] = array(
					'menu_order' => $atts['order'],
					'date'       => 'DESC',
				);
				break;

			case 'ID':
				$args['orderby'] = 'ID';
				$args['order']   = $atts['order'];
				break;

			default:
				$args['orderby'] = $atts['orderby'];
				$args['order']   = $atts['order'];
				break;
		}

		$meta_query = array();
		$tax_query  = array();

		if ( '' !== $atts['rating_min'] ) {
			$meta_query[] = array(
				'key'     => 'rtd_rating',
				'value'   => (int) $atts['rating_min'],
				'compare' => '>=',
				'type'    => 'NUMERIC',
			);
		}

		if ( 'only' === $atts['featured'] ) {
			$meta_query[] = array(
				'key'     => 'rtd_featured',
				'value'   => array( 'on', '1' ),
				'compare' => 'IN',
			);
		} elseif ( 'exclude' === $atts['featured'] ) {
			$meta_query[] = array(
				'key'     => 'rtd_featured',
				'value'   => array( 'on', '1' ),
				'compare' => 'NOT IN',
			);
		}

		if ( 'only' === $atts['video'] ) {
			$meta_query[] = array(
				'key'     => 'rtd_video_url',
				'value'   => '',
				'compare' => '!=',
			);
		} elseif ( 'exclude' === $atts['video'] ) {
			$meta_query[] = array(
				'relation'      => 'OR',
				'video_missing' => array(
					'key'     => 'rtd_video_url',
					'compare' => 'NOT EXISTS',
				),
				'video_empty'   => array(
					'key'     => 'rtd_video_url',
					'value'   => '',
					'compare' => '=',
				),
			);
		}

		foreach ( array( RTD_CPT::TAX_CAT => $atts['category'], RTD_CPT::TAX_TAG => $atts['tag'] ) as $taxonomy => $value ) {
			if ( '' === $value ) {
				continue;
			}

			$terms = array_filter( array_map( 'trim', explode( ',', $value ) ) );

			if ( ! $terms ) {
				continue;
			}

			$clauses = array();

			foreach ( $terms as $term ) {
				if ( is_numeric( $term ) ) {
					$clauses[] = array(
						'taxonomy' => $taxonomy,
						'field'    => 'term_id',
						'terms'    => (int) $term,
					);
				} else {
					$clauses[] = array(
						'taxonomy' => $taxonomy,
						'field'    => 'slug',
						'terms'    => $term,
					);
				}
			}

			if ( count( $clauses ) > 1 ) {
				$clauses['relation'] = 'OR';
			}

			$tax_query[] = $clauses;
		}

		if ( $tax_query ) {
			if ( count( $tax_query ) > 1 ) {
				$tax_query['relation'] = 'AND';
			}

			$args['tax_query'] = $tax_query; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
		}

		if ( $meta_query ) {
			if ( count( $meta_query ) > 1 ) {
				$meta_query['relation'] = 'AND';
			}

			$args['meta_query'] = $meta_query; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
		}

		if ( $atts['ids'] ) {
			$ids = array_filter( array_map( 'absint', explode( ',', $atts['ids'] ) ) );

			if ( $ids ) {
				$args['post__in'] = $ids;
				$args['orderby']  = 'post__in';
			}
		}

		return new WP_Query( $args );
	}

	/**
	 * Build the data used by the card template.
	 *
	 * @param int   $post_id Post ID.
	 * @param array $atts    Parsed attributes.
	 * @return array
	 */
	public static function card_data( $post_id, $atts ) {
		$name        = rtd_meta( $post_id, 'client_name', get_the_title( $post_id ) );
		$designation = rtd_meta( $post_id, 'client_Designation' );
		$raw         = (string) get_post_field( 'post_content', $post_id );
		$video_url   = rtd_meta( $post_id, 'rtd_video_url' );
		$video_type  = rtd_meta( $post_id, 'rtd_video_type', 'auto' );
		$video       = $video_url ? rtd_video_data( $video_url, $video_type ) : array();
		$poster      = $video ? rtd_image_url( rtd_meta( $post_id, 'rtd_video_poster' ), 'large' ) : '';

		if ( ! $poster && $video && ! empty( $video['thumb'] ) ) {
			$poster = $video['thumb'];
		}

		if ( ! $poster && has_post_thumbnail( $post_id ) ) {
			$poster = (string) get_the_post_thumbnail_url( $post_id, 'large' );
		}

		if ( $atts['excerpt'] > 0 ) {
			$content = '<p>' . esc_html( rtd_trim_content( $raw, $atts['excerpt'] ) ) . '</p>';
		} else {
			$content = wpautop( wp_kses_post( $raw ) );
		}

		$product = array();

		if ( class_exists( 'WooCommerce' ) && $atts['show_product'] ) {
			$product_id = absint( rtd_meta( $post_id, 'rtd_product_id', 0 ) );

			if ( $product_id && 'publish' === get_post_status( $product_id ) ) {
				$product = array(
					'title' => get_the_title( $product_id ),
					'url'   => get_permalink( $product_id ),
				);
			}
		}

		return array(
			'id'                 => $post_id,
			'name'               => $name,
			'designation'        => $designation,
			'company'            => rtd_meta( $post_id, 'rtd_company' ),
			'company_logo'       => rtd_meta( $post_id, 'rtd_company_logo' ),
			'website'            => rtd_meta( $post_id, 'rtd_website' ),
			'rating'             => (float) rtd_meta( $post_id, 'rtd_rating', 0 ),
			'date'               => rtd_meta( $post_id, 'rtd_date' ),
			'video'              => $video,
			'video_poster'       => $poster,
			'socials'            => $atts['show_socials'] ? rtd_social_links( $post_id ) : array(),
			'product'            => $product,
			'content'            => $content,
			'permalink'          => get_permalink( $post_id ),
			'name_color'         => rtd_meta( $post_id, 'name_colorpicker' ),
			'designation_color'  => rtd_meta( $post_id, 'designation_colorpicker' ),
			'atts'               => $atts,
		);
	}

	/**
	 * Render one card.
	 *
	 * @param array $card Card data.
	 * @return string
	 */
	public static function card( $card ) {
		ob_start();
		include RTD_DIR . 'templates/card.php';

		return (string) ob_get_clean();
	}

	/**
	 * Render a full testimonial view.
	 *
	 * @param array $atts Raw attributes.
	 * @return string
	 */
	public static function render( $atts = array() ) {
		$atts = self::parse_atts( $atts );
		$query = self::query( $atts );

		if ( ! $query->have_posts() ) {
			return '';
		}

		$is_slider = in_array( $atts['layout'], array( 'slider', 'carousel' ), true );

		RTD_Assets::enqueue( $is_slider );

		$cards = array();

		foreach ( $query->posts as $post_id ) {
			$cards[] = self::card_data( $post_id, $atts );
		}

		$uid     = wp_unique_id( 'rtd-' );
		$classes = array(
			'rtd',
			'rtd--' . $atts['layout'],
			'rtd-theme-' . $atts['theme'],
			'rtd-cols-' . $atts['columns'],
		);

		if ( $atts['class'] ) {
			$classes[] = $atts['class'];
		}

		ob_start();

		printf(
			'<section id="%s" class="%s" data-rtd-view="%s">',
			esc_attr( $uid ),
			esc_attr( implode( ' ', $classes ) ),
			esc_attr( $atts['layout'] )
		);

		if ( '' !== trim( (string) $atts['heading'] ) ) {
			printf(
				'<%1$s class="rtd__heading">%2$s</%1$s>',
				esc_html( $atts['heading_tag'] ),
				esc_html( $atts['heading'] )
			);
		}

		if ( $is_slider ) {
			$count    = count( $cards );
			$desktop  = 'slider' === $atts['layout'] ? 1 : $atts['slides'];
			$loop     = $atts['loop'] && $count > ( $desktop * 2 );
			$config   = array(
				'slidesPerView' => $desktop,
				'spaceBetween'  => $atts['gap'],
				'speed'         => $atts['speed'],
				'loop'          => (bool) $loop,
				'autoplay'      => $atts['autoplay'] ? $atts['delay'] : 0,
				'pause'         => (bool) $atts['pause'],
				'arrows'        => (bool) $atts['arrows'],
				'dots'          => (bool) $atts['dots'],
				'breakpoints'   => array(
					'0'    => array( 'slidesPerView' => 'slider' === $atts['layout'] ? 1 : $atts['slides_mobile'] ),
					'640'  => array( 'slidesPerView' => 'slider' === $atts['layout'] ? 1 : $atts['slides_tablet'] ),
					'1024' => array( 'slidesPerView' => $desktop ),
				),
			);

			printf(
				'<div class="rtd__slider" data-rtd-swiper="%s"><div class="rtd__swiper swiper"><div class="swiper-wrapper">',
				esc_attr( wp_json_encode( $config ) )
			);

			foreach ( $cards as $card ) {
				echo '<div class="swiper-slide">' . self::card( $card ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}

			echo '</div></div>';

			if ( $atts['arrows'] ) {
				echo '<button type="button" class="rtd-swiper__nav rtd-swiper__prev" aria-label="' . esc_attr__( 'Previous testimonial', 'rtd-client-testimonial' ) . '"><span class="fa-solid fa-chevron-left" aria-hidden="true"></span></button>';
				echo '<button type="button" class="rtd-swiper__nav rtd-swiper__next" aria-label="' . esc_attr__( 'Next testimonial', 'rtd-client-testimonial' ) . '"><span class="fa-solid fa-chevron-right" aria-hidden="true"></span></button>';
			}

			if ( $atts['dots'] ) {
				echo '<div class="rtd-swiper__pagination"></div>';
			}

			echo '</div>';
		} else {
			echo '<div class="rtd__grid">';

			foreach ( $cards as $card ) {
				echo self::card( $card ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}

			echo '</div>';
		}

		echo '</section>';

		if ( $atts['schema'] ) {
			echo self::schema( $cards ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}

		return (string) ob_get_clean();
	}

	/**
	 * JSON-LD for the rendered testimonials.
	 *
	 * @param array $cards Card data.
	 * @return string
	 */
	public static function schema( $cards ) {
		$reviews = array();
		$ratings = array();
		$org     = rtd_option( 'org_name' );
		$org_url = rtd_option( 'org_url' );

		if ( ! $org ) {
			$org = get_bloginfo( 'name' );
		}

		if ( ! $org_url ) {
			$org_url = home_url( '/' );
		}

		foreach ( $cards as $card ) {
			$review = array(
				'@type'        => 'Review',
				'author'       => array(
					'@type' => 'Person',
					'name'  => $card['name'],
				),
				'reviewBody'   => wp_trim_words( wp_strip_all_tags( $card['content'] ), 80, '…' ),
				'itemReviewed' => array(
					'@type' => 'Organization',
					'name'  => $org,
					'url'   => $org_url,
				),
			);

			if ( $card['rating'] > 0 ) {
				$review['reviewRating'] = array(
					'@type'       => 'Rating',
					'ratingValue' => $card['rating'],
					'bestRating'  => 5,
					'worstRating' => 1,
				);

				$ratings[] = $card['rating'];
			}

			if ( $card['date'] ) {
				$timestamp = strtotime( $card['date'] );

				if ( $timestamp ) {
					$review['datePublished'] = gmdate( 'Y-m-d', $timestamp );
				}
			}

			$reviews[] = $review;
		}

		$data = array(
			'@context' => 'https://schema.org',
			'@type'    => 'Organization',
			'name'     => $org,
			'url'      => $org_url,
			'review'   => $reviews,
		);

		if ( $ratings ) {
			$data['aggregateRating'] = array(
				'@type'       => 'AggregateRating',
				'ratingValue' => round( array_sum( $ratings ) / count( $ratings ), 1 ),
				'reviewCount' => count( $ratings ),
				'bestRating'  => 5,
				'worstRating' => 1,
			);
		}

		return '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP ) . '</script>';
	}
}
