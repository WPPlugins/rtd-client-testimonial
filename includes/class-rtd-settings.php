<?php
/**
 * Plugin settings screen.
 *
 * @package RTD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Settings page built on the WordPress Settings API.
 */
class RTD_Settings {

	const OPTION = 'rtd_settings';
	const GROUP  = 'rtd_settings_group';
	const PAGE   = 'rtd-settings';

	/**
	 * Hook in.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
		add_action( 'admin_init', array( __CLASS__, 'register' ) );
		add_filter( 'plugin_action_links_' . plugin_basename( RTD_FILE ), array( __CLASS__, 'action_links' ) );
	}

	/**
	 * Admin submenu.
	 *
	 * @return void
	 */
	public static function menu() {
		add_submenu_page(
			'edit.php?post_type=' . RTD_CPT::POST_TYPE,
			__( 'Testimonial Settings', 'rtd-client-testimonial' ),
			__( 'Settings', 'rtd-client-testimonial' ),
			'manage_options',
			self::PAGE,
			array( __CLASS__, 'page' )
		);
	}

	/**
	 * Tabs.
	 *
	 * @return array
	 */
	public static function tabs() {
		return array(
			'general'    => __( 'General', 'rtd-client-testimonial' ),
			'slider'     => __( 'Slider', 'rtd-client-testimonial' ),
			'appearance' => __( 'Appearance', 'rtd-client-testimonial' ),
			'display'    => __( 'Display', 'rtd-client-testimonial' ),
			'advanced'   => __( 'Advanced', 'rtd-client-testimonial' ),
		);
	}

	/**
	 * Register setting, sections and fields.
	 *
	 * @return void
	 */
	public static function register() {
		register_setting(
			self::GROUP,
			self::OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( __CLASS__, 'sanitize' ),
				'default'           => rtd_default_settings(),
				'show_in_rest'      => false,
			)
		);

		$schema = rtd_settings_schema();

		foreach ( self::tabs() as $tab => $label ) {
			$page = self::PAGE . '-' . $tab;

			add_settings_section( 'rtd_section_' . $tab, '', '__return_false', $page );

			foreach ( $schema as $key => $field ) {
				if ( $tab !== $field['tab'] ) {
					continue;
				}

				add_settings_field(
					$key,
					$field['label'],
					array( __CLASS__, 'field_' . $field['type'] ),
					$page,
					'rtd_section_' . $tab,
					array(
						'key'   => $key,
						'field' => $field,
					)
				);
			}
		}
	}

	/**
	 * Render the settings page.
	 *
	 * @return void
	 */
	public static function page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$tabs    = self::tabs();
		$current = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'general'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

		if ( ! isset( $tabs[ $current ] ) ) {
			$current = 'general';
		}
		?>
		<div class="wrap rtd-settings-wrap">
			<h1><?php esc_html_e( 'Testimonial Settings', 'rtd-client-testimonial' ); ?></h1>

			<?php settings_errors(); ?>

			<nav class="nav-tab-wrapper rtd-tabs" aria-label="<?php esc_attr_e( 'Settings sections', 'rtd-client-testimonial' ); ?>">
				<?php foreach ( $tabs as $tab => $label ) : ?>
					<a class="nav-tab <?php echo $tab === $current ? 'nav-tab-active' : ''; ?>"
						href="<?php echo esc_url( add_query_arg( array( 'page' => self::PAGE, 'tab' => $tab ), admin_url( 'edit.php?post_type=' . RTD_CPT::POST_TYPE ) ) ); ?>">
						<?php echo esc_html( $label ); ?>
					</a>
				<?php endforeach; ?>
			</nav>

			<form action="options.php" method="post" class="rtd-settings-form">
				<?php
				settings_fields( self::GROUP );
				do_settings_sections( self::PAGE . '-' . $current );
				submit_button( __( 'Save changes', 'rtd-client-testimonial' ) );
				?>
			</form>

			<div class="rtd-help">
				<h2><?php esc_html_e( 'How to display testimonials', 'rtd-client-testimonial' ); ?></h2>
				<p><?php esc_html_e( 'Paste a shortcode into a page, post, widget or Elementor widget:', 'rtd-client-testimonial' ); ?></p>
				<p><code>[rtd_testimonial]</code> &mdash; <?php esc_html_e( 'uses the settings above.', 'rtd-client-testimonial' ); ?></p>
				<p><code>[rtd_testimonial layout="grid" columns="3" limit="6"]</code> &mdash; <?php esc_html_e( 'grid of six testimonials.', 'rtd-client-testimonial' ); ?></p>
				<p><code>[rtd_testimonial layout="carousel" category="clients" orderby="rand"]</code> &mdash; <?php esc_html_e( 'random carousel from one category.', 'rtd-client-testimonial' ); ?></p>
				<p><code>[rtd_testimonial_average]</code> / <code>[rtd_testimonial_count]</code> &mdash; <?php esc_html_e( 'average rating and total count.', 'rtd-client-testimonial' ); ?></p>
				<p><?php esc_html_e( 'To show the average rating in a fixed corner badge on any page, enable "Show floating average rating" on the Display tab and choose the position and pixel offsets.', 'rtd-client-testimonial' ); ?></p>
				<p><code>[rtd_testimonial_form]</code> &mdash; <?php esc_html_e( 'front-end review submission form. New submissions are saved as Pending.', 'rtd-client-testimonial' ); ?></p>
				<p><?php esc_html_e( 'The woodebee_testimonial_* shortcodes also work as aliases.', 'rtd-client-testimonial' ); ?></p>
				<p><?php esc_html_e( 'You can also use the "Testimonials" block in the editor or the "Testimonials (RTD)" widget in Elementor.', 'rtd-client-testimonial' ); ?></p>
			</div>
		</div>
		<?php
	}

	/**
	 * Settings link on the Plugins screen.
	 *
	 * @param array $links Action links.
	 * @return array
	 */
	public static function action_links( $links ) {
		$url = add_query_arg(
			array(
				'page' => self::PAGE,
			),
			admin_url( 'edit.php?post_type=' . RTD_CPT::POST_TYPE )
		);

		array_unshift(
			$links,
			sprintf( '<a href="%s">%s</a>', esc_url( $url ), esc_html__( 'Settings', 'rtd-client-testimonial' ) )
		);

		return $links;
	}

	/**
	 * Current value for a field.
	 *
	 * @param string $key Setting key.
	 * @return mixed
	 */
	private static function value( $key ) {
		return rtd_option( $key );
	}

	/**
	 * Field name attribute.
	 *
	 * @param string $key Setting key.
	 * @return string
	 */
	private static function name( $key ) {
		return self::OPTION . '[' . $key . ']';
	}

	/**
	 * Field description markup.
	 *
	 * @param array $field Field definition.
	 * @return void
	 */
	private static function description( $field ) {
		if ( ! empty( $field['desc'] ) ) {
			echo '<p class="description">' . esc_html( $field['desc'] ) . '</p>';
		}
	}

	/**
	 * Text field.
	 *
	 * @param array $args Field args.
	 * @return void
	 */
	public static function field_text( $args ) {
		printf(
			'<input type="text" class="regular-text" name="%s" value="%s" />',
			esc_attr( self::name( $args['key'] ) ),
			esc_attr( self::value( $args['key'] ) )
		);
		self::description( $args['field'] );
	}

	/**
	 * URL field.
	 *
	 * @param array $args Field args.
	 * @return void
	 */
	public static function field_url( $args ) {
		printf(
			'<input type="url" class="regular-text" name="%s" value="%s" placeholder="https://" />',
			esc_attr( self::name( $args['key'] ) ),
			esc_attr( self::value( $args['key'] ) )
		);
		self::description( $args['field'] );
	}

	/**
	 * Textarea field.
	 *
	 * @param array $args Field args.
	 * @return void
	 */
	public static function field_textarea( $args ) {
		printf(
			'<textarea class="large-text code" rows="8" name="%s">%s</textarea>',
			esc_attr( self::name( $args['key'] ) ),
			esc_textarea( self::value( $args['key'] ) )
		);
		self::description( $args['field'] );
	}

	/**
	 * Number field.
	 *
	 * @param array $args Field args.
	 * @return void
	 */
	public static function field_int( $args ) {
		printf(
			'<input type="number" class="small-text" name="%s" value="%s" min="%s" max="%s" step="1" />',
			esc_attr( self::name( $args['key'] ) ),
			esc_attr( self::value( $args['key'] ) ),
			esc_attr( isset( $args['field']['min'] ) ? $args['field']['min'] : 0 ),
			esc_attr( isset( $args['field']['max'] ) ? $args['field']['max'] : 9999 )
		);
		self::description( $args['field'] );
	}

	/**
	 * Checkbox field.
	 *
	 * @param array $args Field args.
	 * @return void
	 */
	public static function field_bool( $args ) {
		$key = $args['key'];
		?>
		<input type="hidden" name="<?php echo esc_attr( self::name( $key ) ); ?>" value="0" />
		<label>
			<input type="checkbox" name="<?php echo esc_attr( self::name( $key ) ); ?>" value="1" <?php checked( (bool) self::value( $key ) ); ?> />
			<?php esc_html_e( 'Enabled', 'rtd-client-testimonial' ); ?>
		</label>
		<?php
		self::description( $args['field'] );
	}

	/**
	 * Colour picker field.
	 *
	 * @param array $args Field args.
	 * @return void
	 */
	public static function field_hex( $args ) {
		$value = rtd_sanitize_hex( self::value( $args['key'] ), $args['field']['default'] );
		printf(
			'<input type="color" name="%s" value="%s" /> <code>%s</code>',
			esc_attr( self::name( $args['key'] ) ),
			esc_attr( $value ),
			esc_html( $value )
		);
		self::description( $args['field'] );
	}

	/**
	 * Select field.
	 *
	 * @param array $args Field args.
	 * @return void
	 */
	public static function field_select( $args ) {
		$current = (string) self::value( $args['key'] );

		echo '<select name="' . esc_attr( self::name( $args['key'] ) ) . '">';

		foreach ( $args['field']['options'] as $value => $label ) {
			printf(
				'<option value="%s" %s>%s</option>',
				esc_attr( $value ),
				selected( $current, (string) $value, false ),
				esc_html( $label )
			);
		}

		echo '</select>';
		self::description( $args['field'] );
	}

	/**
	 * Sanitize the whole option.
	 *
	 * Missing keys are preserved so saving one tab does not wipe the others.
	 *
	 * @param mixed $input Raw input.
	 * @return array
	 */
	public static function sanitize( $input ) {
		$input   = is_array( $input ) ? $input : array();
		$schema  = rtd_settings_schema();
		$current = get_option( self::OPTION, array() );
		$current = is_array( $current ) ? $current : array();
		$output  = array();

		foreach ( $schema as $key => $field ) {
			if ( array_key_exists( $key, $input ) ) {
				$output[ $key ] = self::sanitize_value( $input[ $key ], $field );
			} elseif ( array_key_exists( $key, $current ) ) {
				// Re-sanitise preserved values so data saved by an older version
				// (or a different plugin version) cannot bypass the current rules.
				$output[ $key ] = self::sanitize_value( $current[ $key ], $field );
			} else {
				$output[ $key ] = $field['default'];
			}
		}

		return $output;
	}

	/**
	 * Sanitize a single value based on its schema type.
	 *
	 * @param mixed $value Raw value.
	 * @param array $field Field definition.
	 * @return mixed
	 */
	private static function sanitize_value( $value, $field ) {
		switch ( $field['type'] ) {
			case 'bool':
				return (bool) $value && '0' !== (string) $value;

			case 'int':
				$value = (int) $value;
				$min   = isset( $field['min'] ) ? (int) $field['min'] : null;
				$max   = isset( $field['max'] ) ? (int) $field['max'] : null;

				if ( null !== $min ) {
					$value = max( $min, $value );
				}

				if ( null !== $max ) {
					$value = min( $max, $value );
				}

				return $value;

			case 'hex':
				return rtd_sanitize_hex( $value, $field['default'] );

			case 'url':
				return esc_url_raw( trim( (string) $value ) );

			case 'select':
				$value = (string) $value;

				return array_key_exists( $value, $field['options'] ) ? $value : $field['default'];

			case 'textarea':
				return sanitize_textarea_field( (string) $value );

			case 'text':
			default:
				return sanitize_text_field( (string) $value );
		}
	}
}
