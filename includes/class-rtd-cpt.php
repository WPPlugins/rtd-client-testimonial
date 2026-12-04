<?php
/**
 * Custom post type and taxonomies.
 *
 * @package RTD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers the testimonial post type and its taxonomies.
 */
class RTD_CPT {

	const POST_TYPE = 'testimonial';
	const TAX_CAT   = 'testimonial_category';
	const TAX_TAG   = 'testimonial_tag';

	/**
	 * Hook in.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'init', array( __CLASS__, 'register' ), 5 );
		add_filter( 'enter_title_here', array( __CLASS__, 'title_placeholder' ), 10, 2 );
		add_filter( 'manage_' . self::POST_TYPE . '_posts_columns', array( __CLASS__, 'columns' ) );
		add_action( 'manage_' . self::POST_TYPE . '_posts_custom_column', array( __CLASS__, 'column_content' ), 10, 2 );
		add_filter( 'manage_edit-' . self::POST_TYPE . '_sortable_columns', array( __CLASS__, 'sortable_columns' ) );
		add_action( 'pre_get_posts', array( __CLASS__, 'admin_order' ) );
	}

	/**
	 * Register post type + taxonomies.
	 *
	 * @return void
	 */
	public static function register() {
		$labels = array(
			'name'                  => _x( 'Testimonials', 'post type general name', 'rtd-client-testimonial' ),
			'singular_name'         => _x( 'Testimonial', 'post type singular name', 'rtd-client-testimonial' ),
			'menu_name'             => _x( 'Testimonials', 'admin menu', 'rtd-client-testimonial' ),
			'name_admin_bar'        => _x( 'Testimonial', 'add new on admin bar', 'rtd-client-testimonial' ),
			'add_new'               => _x( 'Add New', 'testimonial', 'rtd-client-testimonial' ),
			'add_new_item'          => __( 'Add New Testimonial', 'rtd-client-testimonial' ),
			'new_item'              => __( 'New Testimonial', 'rtd-client-testimonial' ),
			'edit_item'             => __( 'Edit Testimonial', 'rtd-client-testimonial' ),
			'view_item'             => __( 'View Testimonial', 'rtd-client-testimonial' ),
			'view_items'            => __( 'View Testimonials', 'rtd-client-testimonial' ),
			'all_items'             => __( 'All Testimonials', 'rtd-client-testimonial' ),
			'search_items'          => __( 'Search Testimonials', 'rtd-client-testimonial' ),
			'not_found'             => __( 'No testimonials found.', 'rtd-client-testimonial' ),
			'not_found_in_trash'    => __( 'No testimonials found in Trash.', 'rtd-client-testimonial' ),
			'featured_image'        => __( 'Reviewer photo', 'rtd-client-testimonial' ),
			'set_featured_image'    => __( 'Set reviewer photo', 'rtd-client-testimonial' ),
			'remove_featured_image' => __( 'Remove reviewer photo', 'rtd-client-testimonial' ),
			'use_featured_image'    => __( 'Use as reviewer photo', 'rtd-client-testimonial' ),
			'archives'              => __( 'Testimonial archives', 'rtd-client-testimonial' ),
		);

		register_post_type(
			self::POST_TYPE,
			array(
				'labels'             => $labels,
				'description'        => __( 'Client testimonials.', 'rtd-client-testimonial' ),
				'public'             => true,
				'show_ui'            => true,
				'show_in_menu'       => true,
				'show_in_nav_menus'  => false,
				'show_in_admin_bar'  => true,
				'show_in_rest'       => true,
				'rest_base'          => 'testimonials',
				'menu_position'      => 20,
				'menu_icon'          => 'dashicons-format-quote',
				'supports'           => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
				'hierarchical'       => false,
				'has_archive'        => false,
				'can_export'         => true,
				'capability_type'    => 'post',
				'map_meta_cap'       => true,
				'rewrite'            => array(
					'slug'       => 'testimonial',
					'with_front' => false,
				),
			)
		);

		register_taxonomy(
			self::TAX_CAT,
			self::POST_TYPE,
			array(
				'labels'            => array(
					'name'              => __( 'Testimonial Categories', 'rtd-client-testimonial' ),
					'singular_name'     => __( 'Testimonial Category', 'rtd-client-testimonial' ),
					'search_items'      => __( 'Search Categories', 'rtd-client-testimonial' ),
					'all_items'         => __( 'All Categories', 'rtd-client-testimonial' ),
					'parent_item'       => __( 'Parent Category', 'rtd-client-testimonial' ),
					'parent_item_colon' => __( 'Parent Category:', 'rtd-client-testimonial' ),
					'edit_item'         => __( 'Edit Category', 'rtd-client-testimonial' ),
					'update_item'       => __( 'Update Category', 'rtd-client-testimonial' ),
					'add_new_item'      => __( 'Add New Category', 'rtd-client-testimonial' ),
					'new_item_name'     => __( 'New Category Name', 'rtd-client-testimonial' ),
					'menu_name'         => __( 'Categories', 'rtd-client-testimonial' ),
				),
				'hierarchical'      => true,
				'public'            => true,
				'show_ui'           => true,
				'show_admin_column' => true,
				'show_in_rest'      => true,
				'rewrite'           => array( 'slug' => 'testimonial-category' ),
			)
		);

		register_taxonomy(
			self::TAX_TAG,
			self::POST_TYPE,
			array(
				'labels'            => array(
					'name'          => __( 'Testimonial Tags', 'rtd-client-testimonial' ),
					'singular_name' => __( 'Testimonial Tag', 'rtd-client-testimonial' ),
					'search_items'  => __( 'Search Tags', 'rtd-client-testimonial' ),
					'all_items'     => __( 'All Tags', 'rtd-client-testimonial' ),
					'edit_item'     => __( 'Edit Tag', 'rtd-client-testimonial' ),
					'update_item'   => __( 'Update Tag', 'rtd-client-testimonial' ),
					'add_new_item'  => __( 'Add New Tag', 'rtd-client-testimonial' ),
					'new_item_name' => __( 'New Tag Name', 'rtd-client-testimonial' ),
					'menu_name'     => __( 'Tags', 'rtd-client-testimonial' ),
				),
				'hierarchical'      => false,
				'public'            => true,
				'show_ui'           => true,
				'show_admin_column' => true,
				'show_in_rest'      => true,
				'rewrite'           => array( 'slug' => 'testimonial-tag' ),
			)
		);

		RTD_Templates::register_post_type();
	}

	/**
	 * Title field placeholder.
	 *
	 * @param string  $text Placeholder text.
	 * @param WP_Post $post Current post.
	 * @return string
	 */
	public static function title_placeholder( $text, $post ) {
		if ( $post && self::POST_TYPE === $post->post_type ) {
			return __( 'Client name (e.g. Jane Doe)', 'rtd-client-testimonial' );
		}

		return $text;
	}

	/**
	 * Admin list columns.
	 *
	 * @param array $columns Columns.
	 * @return array
	 */
	public static function columns( $columns ) {
		$new = array();

		foreach ( $columns as $key => $label ) {
			$new[ $key ] = $label;

			if ( 'title' === $key ) {
				$new['rtd_photo'] = __( 'Photo', 'rtd-client-testimonial' );
			}
		}

		$new['rtd_rating']  = __( 'Rating', 'rtd-client-testimonial' );
		$new['rtd_company'] = __( 'Company', 'rtd-client-testimonial' );
		$new['rtd_video']   = __( 'Video', 'rtd-client-testimonial' );

		return $new;
	}

	/**
	 * Admin list column output.
	 *
	 * @param string $column  Column key.
	 * @param int    $post_id Post ID.
	 * @return void
	 */
	public static function column_content( $column, $post_id ) {
		switch ( $column ) {
			case 'rtd_photo':
				if ( has_post_thumbnail( $post_id ) ) {
					echo get_the_post_thumbnail( $post_id, array( 48, 48 ), array( 'style' => 'border-radius:50%;display:block;' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				} else {
					echo '<span aria-hidden="true">&mdash;</span>';
				}
				break;

			case 'rtd_rating':
				$rating = (float) rtd_meta( $post_id, 'rtd_rating', 0 );
				echo $rating ? esc_html( number_format_i18n( $rating, 1 ) . '/5' ) : '&mdash;';
				break;

			case 'rtd_company':
				$company = rtd_meta( $post_id, 'rtd_company' );
				echo $company ? esc_html( $company ) : '&mdash;';
				break;

			case 'rtd_video':
				$video = rtd_meta( $post_id, 'rtd_video_url' );
				echo $video ? '<span class="dashicons dashicons-video-alt3" aria-hidden="true"></span><span class="screen-reader-text">' . esc_html__( 'Has video', 'rtd-client-testimonial' ) . '</span>' : '&mdash;';
				break;
		}
	}

	/**
	 * Sortable rating column.
	 *
	 * @param array $columns Sortable columns.
	 * @return array
	 */
	public static function sortable_columns( $columns ) {
		$columns['rtd_rating'] = 'rtd_rating';

		return $columns;
	}

	/**
	 * Order the admin list by rating when requested.
	 *
	 * Note: the query var is prefixed with "rtd_" to avoid clashing with the
	 * rating column name being interpreted as a meta key by WordPress.
	 *
	 * @param WP_Query $query Query.
	 * @return void
	 */
	public static function admin_order( $query ) {
		if ( ! is_admin() || ! $query->is_main_query() ) {
			return;
		}

		if ( self::POST_TYPE !== $query->get( 'post_type' ) ) {
			return;
		}

		if ( 'rtd_rating' === $query->get( 'orderby' ) ) {
			$query->set( 'meta_key', 'rtd_rating' );
			$query->set( 'orderby', 'meta_value_num' );
		}
	}
}
