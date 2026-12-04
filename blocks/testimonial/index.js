/**
 * Testimonials block — editor UI.
 *
 * Written in plain ES5 with wp.element so the plugin needs no build step.
 */
( function ( blocks, element, components, blockEditor, i18n ) {
	'use strict';

	var el = element.createElement;
	var Fragment = element.Fragment;
	var __ = i18n.__;
	var InspectorControls = blockEditor.InspectorControls;
	var PanelBody = components.PanelBody;
	var SelectControl = components.SelectControl;
	var RangeControl = components.RangeControl;
	var TextControl = components.TextControl;

	var layouts = [
		{ value: 'slider', label: __( 'Slider', 'rtd-client-testimonial' ) },
		{ value: 'carousel', label: __( 'Carousel', 'rtd-client-testimonial' ) },
		{ value: 'grid', label: __( 'Grid', 'rtd-client-testimonial' ) },
		{ value: 'masonry', label: __( 'Masonry', 'rtd-client-testimonial' ) },
		{ value: 'list', label: __( 'List', 'rtd-client-testimonial' ) }
	];

	var orderBy = [
		{ value: 'menu_order', label: __( 'Manual order', 'rtd-client-testimonial' ) },
		{ value: 'date', label: __( 'Date', 'rtd-client-testimonial' ) },
		{ value: 'title', label: __( 'Title', 'rtd-client-testimonial' ) },
		{ value: 'rand', label: __( 'Random', 'rtd-client-testimonial' ) },
		{ value: 'rating', label: __( 'Rating', 'rtd-client-testimonial' ) }
	];

	var templates =
		( window.rtdBlockData && window.rtdBlockData.templates ) || [
			{ value: '', label: __( 'Custom settings', 'rtd-client-testimonial' ) }
		];

	blocks.registerBlockType( 'rtd/testimonial', {
		edit: function ( props ) {
			var attributes = props.attributes;
			var hasTemplate = !! attributes.template;
			var isGrid = attributes.layout === 'grid' || attributes.layout === 'masonry';

			var manualControls = el(
				Fragment,
				null,
				el( SelectControl, {
					label: __( 'Layout', 'rtd-client-testimonial' ),
					value: attributes.layout,
					options: layouts,
					onChange: function ( value ) {
						props.setAttributes( { layout: value } );
					}
				} ),
				isGrid
					? el( RangeControl, {
							label: __( 'Columns', 'rtd-client-testimonial' ),
							value: attributes.columns,
							min: 1,
							max: 4,
							onChange: function ( value ) {
								props.setAttributes( { columns: value } );
							}
					  } )
					: null,
				el( RangeControl, {
					label: __( 'Number of testimonials', 'rtd-client-testimonial' ),
					value: attributes.limit,
					min: 1,
					max: 30,
					onChange: function ( value ) {
						props.setAttributes( { limit: value } );
					}
				} ),
				el( TextControl, {
					label: __( 'Heading', 'rtd-client-testimonial' ),
					value: attributes.heading,
					help: __( 'Leave empty for no heading.', 'rtd-client-testimonial' ),
					onChange: function ( value ) {
						props.setAttributes( { heading: value } );
					}
				} ),
				el( TextControl, {
					label: __( 'Category slugs', 'rtd-client-testimonial' ),
					value: attributes.category,
					help: __( 'Comma separated. Leave empty for all.', 'rtd-client-testimonial' ),
					onChange: function ( value ) {
						props.setAttributes( { category: value } );
					}
				} ),
				el( SelectControl, {
					label: __( 'Order by', 'rtd-client-testimonial' ),
					value: attributes.orderby,
					options: orderBy,
					onChange: function ( value ) {
						props.setAttributes( { orderby: value } );
					}
				} ),
				el( SelectControl, {
					label: __( 'Order', 'rtd-client-testimonial' ),
					value: attributes.order,
					options: [
						{ value: 'DESC', label: __( 'Descending', 'rtd-client-testimonial' ) },
						{ value: 'ASC', label: __( 'Ascending', 'rtd-client-testimonial' ) }
					],
					onChange: function ( value ) {
						props.setAttributes( { order: value } );
					}
				} )
			);

			return el(
				Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: __( 'Layout', 'rtd-client-testimonial' ), initialOpen: true },
						el( SelectControl, {
							label: __( 'Template', 'rtd-client-testimonial' ),
							value: attributes.template,
							options: templates,
							onChange: function ( value ) {
								props.setAttributes( { template: value } );
							}
						} ),
						hasTemplate
							? el(
									'p',
									{ className: 'components-base-control__help' },
									__( 'Layout and display options are controlled by the selected template.', 'rtd-client-testimonial' )
							  )
							: manualControls
					)
				),
				window.wp.serverSideRender
					? el( window.wp.serverSideRender, {
							block: 'rtd/testimonial',
							attributes: attributes
					  } )
					: el(
							'div',
							{ className: 'rtd-block-placeholder' },
							__( 'Testimonials', 'rtd-client-testimonial' )
					  )
			);
		},
		save: function () {
			return null;
		}
	} );
} )( window.wp.blocks, window.wp.element, window.wp.components, window.wp.blockEditor, window.wp.i18n );
