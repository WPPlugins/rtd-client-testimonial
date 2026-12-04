<?php
/**
 * Shared Elementor widget base.
 *
 * @package RTD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Base class for the testimonial widgets.
 */
// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedClassFound -- rtd is the intentional plugin prefix.
abstract class RTD_Elementor_Base extends \Elementor\Widget_Base {

	/**
	 * Whether this widget only renders video testimonials.
	 *
	 * @return bool
	 */
	protected function is_video_widget() {
		return false;
	}

	/**
	 * Widget category.
	 *
	 * @return array
	 */
	public function get_categories() {
		return array( 'rtd' );
	}

	/**
	 * Front-end styles.
	 *
	 * @return array
	 */
	public function get_style_depends() {
		return array( 'rtd-frontend', 'rtd-fontawesome', 'rtd-fontawesome-solid', 'rtd-fontawesome-brands', 'rtd-swiper' );
	}

	/**
	 * Front-end scripts.
	 *
	 * @return array
	 */
	public function get_script_depends() {
		return array( 'rtd-frontend', 'rtd-swiper' );
	}

	/**
	 * Template choices.
	 *
	 * @return array
	 */
	protected function template_options() {
		$options = array(
			'' => __( 'Custom settings', 'rtd-client-testimonial' ),
		);

		foreach ( RTD_Templates::choices() as $slug => $name ) {
			$options[ $slug ] = $name;
		}

		return $options;
	}

	/**
	 * Category choices.
	 *
	 * @return array
	 */
	protected function category_options() {
		$options = array();
		$terms   = get_terms(
			array(
				'taxonomy'   => RTD_CPT::TAX_CAT,
				'hide_empty' => false,
			)
		);

		if ( is_wp_error( $terms ) ) {
			return $options;
		}

		foreach ( $terms as $term ) {
			$options[ $term->slug ] = $term->name;
		}

		return $options;
	}

	/**
	 * Controls.
	 *
	 * @return void
	 */
	protected function register_controls() {
		$custom_only = array( 'template' => '' );

		$this->start_controls_section(
			'rtd_template_section',
			array(
				'label' => __( 'Template', 'rtd-client-testimonial' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'template',
			array(
				'label'       => __( 'Use a template', 'rtd-client-testimonial' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'default'     => '',
				'options'     => $this->template_options(),
				'label_block' => true,
				'description' => __( 'Templates are managed under Testimonials → Templates. Choose "Custom settings" to configure this widget directly.', 'rtd-client-testimonial' ),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'rtd_content',
			array(
				'label'     => __( 'Content', 'rtd-client-testimonial' ),
				'tab'       => \Elementor\Controls_Manager::TAB_CONTENT,
				'condition' => $custom_only,
			)
		);

		$this->add_control(
			'layout',
			array(
				'label'   => __( 'Layout', 'rtd-client-testimonial' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'slider',
				'options' => array(
					'slider'   => __( 'Slider', 'rtd-client-testimonial' ),
					'carousel' => __( 'Carousel', 'rtd-client-testimonial' ),
					'grid'     => __( 'Grid', 'rtd-client-testimonial' ),
					'masonry'  => __( 'Masonry', 'rtd-client-testimonial' ),
					'list'     => __( 'List', 'rtd-client-testimonial' ),
				),
			)
		);

		$this->add_control(
			'columns',
			array(
				'label'     => __( 'Columns', 'rtd-client-testimonial' ),
				'type'      => \Elementor\Controls_Manager::NUMBER,
				'min'       => 1,
				'max'       => 4,
				'default'   => 3,
				'condition' => array(
					'layout' => array( 'grid', 'masonry' ),
				),
			)
		);

		$this->add_control(
			'limit',
			array(
				'label'   => __( 'Number of testimonials', 'rtd-client-testimonial' ),
				'type'    => \Elementor\Controls_Manager::NUMBER,
				'min'     => -1,
				'max'     => 50,
				'default' => 6,
			)
		);

		$this->add_control(
			'category',
			array(
				'label'       => __( 'Category', 'rtd-client-testimonial' ),
				'type'        => \Elementor\Controls_Manager::SELECT2,
				'options'     => $this->category_options(),
				'label_block' => true,
				'multiple'    => true,
			)
		);

		$this->add_control(
			'orderby',
			array(
				'label'   => __( 'Order by', 'rtd-client-testimonial' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'menu_order',
				'options' => array(
					'menu_order' => __( 'Manual order', 'rtd-client-testimonial' ),
					'date'       => __( 'Date', 'rtd-client-testimonial' ),
					'title'      => __( 'Title', 'rtd-client-testimonial' ),
					'rand'       => __( 'Random', 'rtd-client-testimonial' ),
					'rating'     => __( 'Rating', 'rtd-client-testimonial' ),
				),
			)
		);

		$this->add_control(
			'order',
			array(
				'label'   => __( 'Order', 'rtd-client-testimonial' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'DESC',
				'options' => array(
					'DESC' => __( 'Descending', 'rtd-client-testimonial' ),
					'ASC'  => __( 'Ascending', 'rtd-client-testimonial' ),
				),
			)
		);

		$this->add_control(
			'heading',
			array(
				'label'       => __( 'Heading', 'rtd-client-testimonial' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'placeholder' => rtd_option( 'heading_text' ),
				'description' => __( 'Leave empty for no heading.', 'rtd-client-testimonial' ),
			)
		);

		$this->add_control(
			'show_rating',
			array(
				'label'        => __( 'Show star rating', 'rtd-client-testimonial' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			)
		);

		$this->add_control(
			'show_avatar',
			array(
				'label'        => __( 'Show avatar', 'rtd-client-testimonial' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			)
		);

		$this->add_control(
			'show_date',
			array(
				'label'        => __( 'Show date', 'rtd-client-testimonial' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'rtd_style',
			array(
				'label' => __( 'Style', 'rtd-client-testimonial' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$colors = array(
			'accent_color' => array(
				'label' => __( 'Accent colour', 'rtd-client-testimonial' ),
				'var'   => '--rtd-accent',
			),
			'star_color'   => array(
				'label' => __( 'Star colour', 'rtd-client-testimonial' ),
				'var'   => '--rtd-star',
			),
			'card_bg'      => array(
				'label' => __( 'Card background', 'rtd-client-testimonial' ),
				'var'   => '--rtd-card-bg',
			),
			'text_color'   => array(
				'label' => __( 'Text colour', 'rtd-client-testimonial' ),
				'var'   => '--rtd-text',
			),
			'name_color'   => array(
				'label' => __( 'Name colour', 'rtd-client-testimonial' ),
				'var'   => '--rtd-heading',
			),
		);

		foreach ( $colors as $name => $config ) {
			$selectors = array(
				'{{WRAPPER}} .rtd' => $config['var'] . ': {{VALUE}};',
			);

			// Theme classes also set these variables. Apply the chosen colour
			// directly to the element so the Elementor control always wins.
			if ( 'card_bg' === $name ) {
				$selectors['{{WRAPPER}} .rtd .rtd-card'] = 'background-color: {{VALUE}} !important;';
			} elseif ( 'text_color' === $name ) {
				$selectors['{{WRAPPER}} .rtd .rtd-card'] = 'color: {{VALUE}} !important;';
			} elseif ( 'name_color' === $name ) {
				$selectors['{{WRAPPER}} .rtd .rtd-card__name'] = 'color: {{VALUE}} !important;';
			}

			$this->add_control(
				$name,
				array(
					'label'     => $config['label'],
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => $selectors,
				)
			);
		}

		$this->add_control(
			'card_radius',
			array(
				'label'      => __( 'Card radius', 'rtd-client-testimonial' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 40,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .rtd' => '--rtd-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'content_typography',
				'label'    => __( 'Testimonial text', 'rtd-client-testimonial' ),
				'selector' => '{{WRAPPER}} .rtd-card__content, {{WRAPPER}} .rtd-card__content p',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Render.
	 *
	 * @return void
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();
		$atts     = array();

		if ( ! empty( $settings['template'] ) ) {
			$atts['template'] = sanitize_title( $settings['template'] );
		} else {
			$category = isset( $settings['category'] ) ? $settings['category'] : '';

			if ( is_array( $category ) ) {
				$category = implode( ',', array_map( 'sanitize_title', $category ) );
			}

			$atts = array(
				'layout'      => isset( $settings['layout'] ) ? $settings['layout'] : 'slider',
				'columns'     => isset( $settings['columns'] ) ? $settings['columns'] : 3,
				'limit'       => isset( $settings['limit'] ) ? $settings['limit'] : 6,
				'category'    => $category,
				'orderby'     => isset( $settings['orderby'] ) ? $settings['orderby'] : 'menu_order',
				'order'       => isset( $settings['order'] ) ? $settings['order'] : 'DESC',
				'heading'     => isset( $settings['heading'] ) ? $settings['heading'] : '',
				'show_rating' => isset( $settings['show_rating'] ) && 'yes' === $settings['show_rating'] ? 'yes' : 'no',
				'show_avatar' => isset( $settings['show_avatar'] ) && 'yes' === $settings['show_avatar'] ? 'yes' : 'no',
				'show_date'   => isset( $settings['show_date'] ) && 'yes' === $settings['show_date'] ? 'yes' : 'no',
			);
		}

		if ( $this->is_video_widget() ) {
			$atts['video'] = 'only';
		}

		echo RTD_Renderer::render( $atts ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}
