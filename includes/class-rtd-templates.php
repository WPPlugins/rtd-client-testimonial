<?php
/**
 * Template registry: default templates, seeding and admin UI.
 *
 * Templates are stored as the `rtd_template` post type. Each template keeps
 * its display settings in post meta (`rtd_tpl_*`) so they can be edited with
 * duplicated and exported like any other post.
 *
 * @package RTD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Template CRUD, seeding and admin screens.
 */
class RTD_Templates {

	const POST_TYPE      = 'rtd_template';
	const META_SLUG      = '_rtd_template_slug';
	const META_DEFAULT   = '_rtd_template_default';
	const META_PREFIX    = 'rtd_tpl_';
	const VERSION_OPTION = 'rtd_templates_version';
	const SEEDED_OPTION  = 'rtd_seeded_templates';

	/**
	 * Hook in.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'save_post_' . self::POST_TYPE, array( __CLASS__, 'save_slug' ), 10, 3 );
		add_filter( 'manage_' . self::POST_TYPE . '_posts_columns', array( __CLASS__, 'columns' ) );
		add_action( 'manage_' . self::POST_TYPE . '_posts_custom_column', array( __CLASS__, 'column_content' ), 10, 2 );
		add_filter( 'post_row_actions', array( __CLASS__, 'row_actions' ), 10, 2 );
		add_action( 'admin_post_rtd_duplicate_template', array( __CLASS__, 'duplicate' ) );
		add_action( 'edit_form_after_title', array( __CLASS__, 'shortcode_box' ) );
		add_filter( 'enter_title_here', array( __CLASS__, 'title_placeholder' ), 10, 2 );
		add_filter( 'post_updated_messages', array( __CLASS__, 'messages' ) );
		add_action( 'admin_notices', array( __CLASS__, 'seed_notice' ) );
	}

	/**
	 * Shortcode attributes handled by a template.
	 *
	 * @return array
	 */
	public static function meta_map() {
		return array(
			'layout'        => self::META_PREFIX . 'layout',
			'columns'       => self::META_PREFIX . 'columns',
			'limit'         => self::META_PREFIX . 'limit',
			'orderby'       => self::META_PREFIX . 'orderby',
			'order'         => self::META_PREFIX . 'order',
			'category'      => self::META_PREFIX . 'category',
			'rating_min'    => self::META_PREFIX . 'rating_min',
			'featured'      => self::META_PREFIX . 'featured',
			'video'         => self::META_PREFIX . 'video',
			'heading'       => self::META_PREFIX . 'heading',
			'heading_tag'   => self::META_PREFIX . 'heading_tag',
			'excerpt'       => self::META_PREFIX . 'excerpt',
			'theme'         => self::META_PREFIX . 'theme',
			'show_rating'   => self::META_PREFIX . 'show_rating',
			'show_avatar'   => self::META_PREFIX . 'show_avatar',
			'show_quote'    => self::META_PREFIX . 'show_quote',
			'show_company'  => self::META_PREFIX . 'show_company',
			'show_logo'     => self::META_PREFIX . 'show_logo',
			'show_socials'  => self::META_PREFIX . 'show_socials',
			'show_website'  => self::META_PREFIX . 'show_website',
			'show_date'     => self::META_PREFIX . 'show_date',
			'show_product'  => self::META_PREFIX . 'show_product',
			'autoplay'      => self::META_PREFIX . 'autoplay',
			'delay'         => self::META_PREFIX . 'delay',
			'speed'         => self::META_PREFIX . 'speed',
			'loop'          => self::META_PREFIX . 'loop',
			'pause'         => self::META_PREFIX . 'pause',
			'arrows'        => self::META_PREFIX . 'arrows',
			'dots'          => self::META_PREFIX . 'dots',
			'slides'        => self::META_PREFIX . 'slides',
			'slides_tablet' => self::META_PREFIX . 'slides_tablet',
			'slides_mobile' => self::META_PREFIX . 'slides_mobile',
			'gap'           => self::META_PREFIX . 'gap',
			'schema'        => self::META_PREFIX . 'schema',
			'class'         => self::META_PREFIX . 'class',
		);
	}

	/**
	 * The templates created on activation and update.
	 *
	 * @return array
	 */
	public static function defaults() {
		$base = array(
			'columns'       => 3,
			'limit'         => 6,
			'orderby'       => 'menu_order',
			'order'         => 'ASC',
			'category'      => '',
			'rating_min'    => 'all',
			'featured'      => 'all',
			'video'         => 'all',
			'heading_tag'   => 'h2',
			'excerpt'       => 0,
			'theme'         => 'light',
			'show_rating'   => 'yes',
			'show_avatar'   => 'yes',
			'show_quote'    => 'yes',
			'show_company'  => 'yes',
			'show_logo'     => 'yes',
			'show_socials'  => 'yes',
			'show_website'  => 'yes',
			'show_date'     => 'no',
			'show_product'  => 'yes',
			'autoplay'      => 'yes',
			'delay'         => 5000,
			'speed'         => 600,
			'loop'          => 'yes',
			'pause'         => 'yes',
			'arrows'        => 'yes',
			'dots'          => 'yes',
			'slides'        => 2,
			'slides_tablet' => 2,
			'slides_mobile' => 1,
			'gap'           => 24,
			'schema'        => 'yes',
			'class'         => '',
		);

		return array(
			'homepage-slider'   => array(
				'name'        => __( 'Homepage Slider', 'rtd-client-testimonial' ),
				'description' => __( 'Three-up carousel of testimonials without video, with autoplay and arrows.', 'rtd-client-testimonial' ),
				'config'      => array_merge(
					$base,
					array(
						'layout'   => 'carousel',
						'limit'    => 6,
						'slides'   => 3,
						'video'    => 'exclude',
						'heading'  => __( 'What our clients say', 'rtd-client-testimonial' ),
						'autoplay' => 'yes',
						'arrows'   => 'yes',
						'dots'     => 'yes',
					)
				),
			),
			'trust-grid'        => array(
				'name'        => __( 'Trust Grid', 'rtd-client-testimonial' ),
				'description' => __( 'Three-column grid of six testimonials with ratings and company logos.', 'rtd-client-testimonial' ),
				'config'      => array_merge(
					$base,
					array(
						'layout'  => 'grid',
						'columns' => 3,
						'limit'   => 6,
						'video'   => 'exclude',
						'heading' => __( 'Trusted by teams like yours', 'rtd-client-testimonial' ),
					)
				),
			),
			'video-stories'     => array(
				'name'        => __( 'Video Stories', 'rtd-client-testimonial' ),
				'description' => __( 'Dark three-up carousel of six testimonials that only shows video reviews.', 'rtd-client-testimonial' ),
				'config'      => array_merge(
					$base,
					array(
						'layout'  => 'carousel',
						'limit'   => 6,
						'slides'  => 3,
						'video'   => 'only',
						'theme'   => 'dark',
						'heading' => __( 'Hear it from our clients', 'rtd-client-testimonial' ),
					)
				),
			),
			'compact-list'      => array(
				'name'        => __( 'Compact List', 'rtd-client-testimonial' ),
				'description' => __( 'Stacked list with short excerpts and a "Read more" link.', 'rtd-client-testimonial' ),
				'config'      => array_merge(
					$base,
					array(
						'layout'     => 'list',
						'limit'      => 4,
						'excerpt'    => 30,
						'show_quote' => 'no',
						'heading'    => __( 'Recent feedback', 'rtd-client-testimonial' ),
					)
				),
			),
			'masonry-wall'      => array(
				'name'        => __( 'Masonry Wall', 'rtd-client-testimonial' ),
				'description' => __( 'Three-column masonry wall with the plain card style.', 'rtd-client-testimonial' ),
				'config'      => array_merge(
					$base,
					array(
						'layout'  => 'masonry',
						'columns' => 3,
						'limit'   => 9,
						'theme'   => 'plain',
						'heading' => __( 'Client stories', 'rtd-client-testimonial' ),
					)
				),
			),
			'featured-spotlight'=> array(
				'name'        => __( 'Featured Spotlight', 'rtd-client-testimonial' ),
				'description' => __( 'Two-up carousel of featured testimonials rated four stars or more.', 'rtd-client-testimonial' ),
				'config'      => array_merge(
					$base,
					array(
						'layout'     => 'carousel',
						'limit'      => 4,
						'slides'     => 2,
						'featured'   => 'only',
						'rating_min' => 4,
						'heading'    => __( 'Our favourite reviews', 'rtd-client-testimonial' ),
					)
				),
			),
		);
	}

	/**
	 * Register the template post type.
	 *
	 * @return void
	 */
	public static function register_post_type() {
		register_post_type(
			self::POST_TYPE,
			array(
				'labels'             => array(
					'name'               => __( 'Templates', 'rtd-client-testimonial' ),
					'singular_name'      => __( 'Template', 'rtd-client-testimonial' ),
					'menu_name'          => __( 'Templates', 'rtd-client-testimonial' ),
					'add_new'            => __( 'Add New', 'rtd-client-testimonial' ),
					'add_new_item'       => __( 'Add New Template', 'rtd-client-testimonial' ),
					'edit_item'          => __( 'Edit Template', 'rtd-client-testimonial' ),
					'new_item'           => __( 'New Template', 'rtd-client-testimonial' ),
					'all_items'          => __( 'Templates', 'rtd-client-testimonial' ),
					'search_items'       => __( 'Search Templates', 'rtd-client-testimonial' ),
					'not_found'          => __( 'No templates found.', 'rtd-client-testimonial' ),
					'not_found_in_trash' => __( 'No templates found in Trash.', 'rtd-client-testimonial' ),
				),
				'public'             => false,
				'show_ui'            => true,
				'show_in_menu'       => 'edit.php?post_type=' . RTD_CPT::POST_TYPE,
				'show_in_admin_bar'  => false,
				'show_in_nav_menus'  => false,
				'show_in_rest'       => false,
				'exclude_from_search'=> true,
				'publicly_queryable' => false,
				'query_var'          => false,
				'rewrite'            => false,
				'supports'           => array( 'title' ),
				'menu_icon'          => 'dashicons-layout',
				'capability_type'    => 'post',
				'map_meta_cap'       => true,
				'can_export'         => true,
			)
		);
	}

	/**
	 * Create any missing default templates.
	 *
	 * Runs on activation and whenever RTD_TEMPLATES_VERSION changes. Templates
	 * that were already seeded (or deleted by the site owner) are never
	 * re-created, so edits and deletions survive updates.
	 *
	 * @return int Number of templates created.
	 */
	public static function seed() {
		if ( ! post_type_exists( self::POST_TYPE ) ) {
			return 0;
		}

		global $wpdb;

		// Atomic lock so two admin requests cannot seed at the same time.
		$lock = $wpdb->query( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
			$wpdb->prepare(
				"INSERT IGNORE INTO {$wpdb->options} (option_name, option_value, autoload) VALUES (%s, %s, 'no')",
				'rtd_templates_seeding',
				(string) time()
			)
		);

		if ( ! $lock ) {
			return 0;
		}

		$seeded  = get_option( self::SEEDED_OPTION, array() );
		$seeded  = is_array( $seeded ) ? $seeded : array();
		$created = 0;

		foreach ( self::defaults() as $slug => $template ) {
			if ( in_array( $slug, $seeded, true ) ) {
				continue;
			}

			$existing = self::find_by_slug( $slug );

			if ( $existing ) {
				$seeded[] = $slug;
				continue;
			}

			$post_id = wp_insert_post(
				array(
					'post_type'    => self::POST_TYPE,
					'post_status'  => 'publish',
					'post_title'   => $template['name'],
					'post_excerpt' => $template['description'],
					'menu_order'   => count( $seeded ) + 1,
				),
				true
			);

			if ( is_wp_error( $post_id ) || ! $post_id ) {
				continue;
			}

			update_post_meta( $post_id, self::META_SLUG, $slug );
			update_post_meta( $post_id, self::META_DEFAULT, 1 );

			foreach ( $template['config'] as $key => $value ) {
				update_post_meta( $post_id, self::META_PREFIX . $key, $value );
			}

			$seeded[] = $slug;
			$created++;
		}

		update_option( self::SEEDED_OPTION, array_values( array_unique( $seeded ) ) );
		update_option( self::VERSION_OPTION, RTD_TEMPLATES_VERSION );

		delete_option( 'rtd_templates_seeding' );

		if ( $created ) {
			set_transient( 'rtd_templates_seeded', $created, 60 );
		}

		return $created;
	}

	/**
	 * Find a template ID by its slug.
	 *
	 * @param string $slug Template slug.
	 * @return int
	 */
	public static function find_by_slug( $slug ) {
		$slug = sanitize_title( $slug );

		if ( ! $slug ) {
			return 0;
		}

		$found = get_posts(
			array(
				'post_type'      => self::POST_TYPE,
				'post_status'    => 'any',
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'no_found_rows'  => true,
				'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
					array(
						'key'   => self::META_SLUG,
						'value' => $slug,
					),
				),
			)
		);

		return $found ? (int) $found[0] : 0;
	}

	/**
	 * Resolve a template ID or slug to an ID.
	 *
	 * @param int|string $id_or_slug Template ID or slug.
	 * @return int
	 */
	public static function resolve( $id_or_slug ) {
		if ( is_numeric( $id_or_slug ) ) {
			$post = get_post( absint( $id_or_slug ) );

			return ( $post && self::POST_TYPE === $post->post_type ) ? (int) $post->ID : 0;
		}

		return self::find_by_slug( $id_or_slug );
	}

	/**
	 * Shortcode attributes for a template.
	 *
	 * @param int|string $id_or_slug Template ID or slug.
	 * @return array
	 */
	public static function get_config( $id_or_slug ) {
		$post_id = self::resolve( $id_or_slug );

		if ( ! $post_id ) {
			return array();
		}

		$config = array();

		foreach ( self::meta_map() as $attribute => $meta_key ) {
			// Empty values are meaningful (e.g. an empty heading disables it),
			// so only skip fields that were never saved.
			if ( ! metadata_exists( 'post', $post_id, $meta_key ) ) {
				continue;
			}

			$value = get_post_meta( $post_id, $meta_key, true );

			if ( 'category' === $attribute && is_numeric( $value ) ) {
				$term = get_term( (int) $value, RTD_CPT::TAX_CAT );

				if ( $term && ! is_wp_error( $term ) ) {
					$value = $term->slug;
				}
			}

			$config[ $attribute ] = $value;
		}

		return $config;
	}

	/**
	 * Template choices: slug => name.
	 *
	 * @return array
	 */
	public static function choices() {
		$posts = get_posts(
			array(
				'post_type'      => self::POST_TYPE,
				'post_status'    => 'publish',
				'posts_per_page' => -1,
				'orderby'        => array(
					'menu_order' => 'ASC',
					'title'      => 'ASC',
				),
				'no_found_rows'  => true,
			)
		);

		$choices = array();

		foreach ( $posts as $post ) {
			$slug = get_post_meta( $post->ID, self::META_SLUG, true );

			if ( $slug ) {
				$choices[ $slug ] = $post->post_title;
			}
		}

		return $choices;
	}

	/**
	 * Shortcode string for a template.
	 *
	 * @param int|string $id_or_slug Template ID or slug.
	 * @return string
	 */
	public static function shortcode( $id_or_slug ) {
		$slug = is_numeric( $id_or_slug )
			? get_post_meta( absint( $id_or_slug ), self::META_SLUG, true )
			: $id_or_slug;

		if ( ! $slug ) {
			return '';
		}

		return sprintf( '[rtd_testimonial template="%s"]', sanitize_title( $slug ) );
	}

	/**
	 * Keep the stored slug unique and up to date.
	 *
	 * @param int     $post_id Post ID.
	 * @param WP_Post $post    Post object.
	 * @param bool    $update  Whether this is an update.
	 * @return void
	 */
	public static function save_slug( $post_id, $post, $update ) {
		if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
			return;
		}

		$slug = get_post_meta( $post_id, self::META_SLUG, true );

		if ( ! $slug ) {
			$slug = sanitize_title( $post->post_title );
		}

		if ( ! $slug ) {
			$slug = 'template-' . $post_id;
		}

		$slug = self::unique_slug( $slug, $post_id );

		update_post_meta( $post_id, self::META_SLUG, $slug );
	}

	/**
	 * Make a slug unique.
	 *
	 * @param string $slug    Desired slug.
	 * @param int    $post_id Current post ID.
	 * @return string
	 */
	private static function unique_slug( $slug, $post_id ) {
		$base  = sanitize_title( $slug );
		$slug  = $base;
		$index = 2;

		while ( self::find_by_slug( $slug ) && self::find_by_slug( $slug ) !== (int) $post_id ) {
			$slug = $base . '-' . $index;
			$index++;

			if ( $index > 100 ) {
				$slug = $base . '-' . $post_id;
				break;
			}
		}

		return $slug;
	}

	/**
	 * Notice shown right after default templates are created.
	 *
	 * @return void
	 */
	public static function seed_notice() {
		$created = (int) get_transient( 'rtd_templates_seeded' );

		if ( ! $created || ! current_user_can( 'edit_posts' ) ) {
			return;
		}

		delete_transient( 'rtd_templates_seeded' );

		$url = admin_url( 'edit.php?post_type=' . self::POST_TYPE );

		printf(
			'<div class="notice notice-success is-dismissible"><p>%s <a href="%s">%s</a></p></div>',
			esc_html(
				sprintf(
					/* translators: %d: number of templates. */
					_n( '%d default testimonial template is ready.', '%d default testimonial templates are ready.', $created, 'rtd-client-testimonial' ),
					$created
				)
			),
			esc_url( $url ),
			esc_html__( 'View templates', 'rtd-client-testimonial' )
		);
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
				$new['rtd_layout']    = __( 'Layout', 'rtd-client-testimonial' );
				$new['rtd_shortcode'] = __( 'Shortcode', 'rtd-client-testimonial' );
				$new['rtd_items']     = __( 'Items', 'rtd-client-testimonial' );
				$new['rtd_video']     = __( 'Video', 'rtd-client-testimonial' );
			}
		}

		return $new;
	}

	/**
	 * Admin list column content.
	 *
	 * @param string $column  Column key.
	 * @param int    $post_id Post ID.
	 * @return void
	 */
	public static function column_content( $column, $post_id ) {
		$config = self::get_config( $post_id );
		$layout = isset( $config['layout'] ) ? $config['layout'] : 'slider';
		$limit  = isset( $config['limit'] ) ? (int) $config['limit'] : 0;

		switch ( $column ) {
			case 'rtd_layout':
				printf(
					'<img src="%s" width="64" height="41" alt="" style="border:1px solid #e5e5e5;border-radius:4px;vertical-align:middle;margin-right:6px;" /><strong>%s</strong>',
					esc_url( RTD_URL . 'assets/images/layouts/' . sanitize_key( $layout ) . '.svg' ),
					esc_html( ucfirst( $layout ) )
				);
				break;

			case 'rtd_shortcode':
				$shortcode = self::shortcode( $post_id );

				printf(
					'<code style="display:inline-block;margin-right:6px;">%s</code><button type="button" class="button button-small" data-rtd-copy="%s">%s</button>',
					esc_html( $shortcode ),
					esc_attr( $shortcode ),
					esc_html__( 'Copy', 'rtd-client-testimonial' )
				);
				break;

			case 'rtd_items':
				echo $limit > 0 ? esc_html( (string) $limit ) : esc_html__( 'All', 'rtd-client-testimonial' );
				break;

			case 'rtd_video':
				$video = isset( $config['video'] ) ? (string) $config['video'] : 'all';

				if ( 'only' === $video ) {
					echo esc_html__( 'Video only', 'rtd-client-testimonial' );
				} elseif ( 'exclude' === $video ) {
					echo esc_html__( 'Exclude video', 'rtd-client-testimonial' );
				} else {
					echo esc_html__( 'All', 'rtd-client-testimonial' );
				}
				break;
		}
	}

	/**
	 * Row actions.
	 *
	 * @param array   $actions Actions.
	 * @param WP_Post $post    Post.
	 * @return array
	 */
	public static function row_actions( $actions, $post ) {
		if ( ! $post || self::POST_TYPE !== $post->post_type ) {
			return $actions;
		}

		$url = wp_nonce_url(
			admin_url( 'admin-post.php?action=rtd_duplicate_template&id=' . $post->ID ),
			'rtd_duplicate_template_' . $post->ID
		);

		$actions['rtd_duplicate'] = sprintf(
			'<a href="%s">%s</a>',
			esc_url( $url ),
			esc_html__( 'Duplicate', 'rtd-client-testimonial' )
		);

		return $actions;
	}

	/**
	 * Duplicate a template.
	 *
	 * @return void
	 */
	public static function duplicate() {
		$post_id = isset( $_GET['id'] ) ? absint( $_GET['id'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

		if ( ! $post_id ) {
			wp_die( esc_html__( 'Invalid template.', 'rtd-client-testimonial' ) );
		}

		check_admin_referer( 'rtd_duplicate_template_' . $post_id );

		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			wp_die( esc_html__( 'You are not allowed to duplicate this template.', 'rtd-client-testimonial' ) );
		}

		$post = get_post( $post_id );

		if ( ! $post || self::POST_TYPE !== $post->post_type ) {
			wp_die( esc_html__( 'Invalid template.', 'rtd-client-testimonial' ) );
		}

		$new_id = wp_insert_post(
			array(
				'post_type'    => self::POST_TYPE,
				'post_status'  => 'publish',
				'post_title'   => sprintf( /* translators: %s: template name. */ __( '%s (Copy)', 'rtd-client-testimonial' ), $post->post_title ),
				'post_excerpt' => $post->post_excerpt,
				'menu_order'   => $post->menu_order + 1,
			),
			true
		);

		if ( is_wp_error( $new_id ) || ! $new_id ) {
			wp_die( esc_html__( 'The template could not be duplicated.', 'rtd-client-testimonial' ) );
		}

		foreach ( get_post_meta( $post_id ) as $key => $values ) {
			if ( in_array( $key, array( self::META_SLUG, self::META_DEFAULT, '_edit_lock', '_edit_last' ), true ) ) {
				continue;
			}

			foreach ( $values as $value ) {
				update_post_meta( $new_id, $key, maybe_unserialize( $value ) );
			}
		}

		update_post_meta( $new_id, self::META_SLUG, self::unique_slug( sanitize_title( $post->post_title ) . '-copy', $new_id ) );

		wp_safe_redirect( admin_url( 'post.php?post=' . $new_id . '&action=edit' ) );
		exit;
	}

	/**
	 * Shortcode box above the editor.
	 *
	 * @return void
	 */
	public static function shortcode_box() {
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;

		if ( ! $screen || self::POST_TYPE !== $screen->post_type ) {
			return;
		}

		$post_id = get_the_ID();
		$shortcode = self::shortcode( $post_id );

		if ( ! $shortcode ) {
			return;
		}
		?>
		<div class="rtd-template-shortcode">
			<span class="rtd-template-shortcode__label"><?php esc_html_e( 'Shortcode', 'rtd-client-testimonial' ); ?></span>
			<code><?php echo esc_html( $shortcode ); ?></code>
			<button type="button" class="button button-small" data-rtd-copy="<?php echo esc_attr( $shortcode ); ?>">
				<?php esc_html_e( 'Copy', 'rtd-client-testimonial' ); ?>
			</button>
			<span class="rtd-template-shortcode__hint"><?php esc_html_e( 'Paste it into any page, post, widget or Elementor widget.', 'rtd-client-testimonial' ); ?></span>
		</div>
		<?php
	}

	/**
	 * Title placeholder.
	 *
	 * @param string  $text Placeholder.
	 * @param WP_Post $post Post.
	 * @return string
	 */
	public static function title_placeholder( $text, $post ) {
		if ( $post && self::POST_TYPE === $post->post_type ) {
			return __( 'Template name (e.g. Homepage Slider)', 'rtd-client-testimonial' );
		}

		return $text;
	}

	/**
	 * Update messages.
	 *
	 * @param array $messages Messages.
	 * @return array
	 */
	public static function messages( $messages ) {
		$post = get_post();

		if ( ! $post || self::POST_TYPE !== $post->post_type ) {
			return $messages;
		}

		$messages[ self::POST_TYPE ] = array(
			0  => '',
			1  => __( 'Template updated.', 'rtd-client-testimonial' ),
			2  => __( 'Custom field updated.', 'rtd-client-testimonial' ),
			3  => __( 'Custom field deleted.', 'rtd-client-testimonial' ),
			4  => __( 'Template updated.', 'rtd-client-testimonial' ),
			5  => __( 'Template restored from revision.', 'rtd-client-testimonial' ),
			6  => __( 'Template published.', 'rtd-client-testimonial' ),
			7  => __( 'Template saved.', 'rtd-client-testimonial' ),
			8  => __( 'Template submitted.', 'rtd-client-testimonial' ),
			9  => __( 'Template scheduled.', 'rtd-client-testimonial' ),
			10 => __( 'Template draft updated.', 'rtd-client-testimonial' ),
		);

		return $messages;
	}
}
