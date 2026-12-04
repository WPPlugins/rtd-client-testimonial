<?php
/**
 * Uninstall routine.
 *
 * Testimonials are only removed when the site owner enabled
 * "Delete all data on uninstall" in the plugin settings.
 *
 * @package RTD
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- template-local variables.

$rtd_settings = get_option( 'rtd_settings', array() );

if ( ! is_array( $rtd_settings ) || empty( $rtd_settings['delete_data'] ) ) {
	return;
}

$rtd_posts = get_posts(
	array(
		'post_type'      => 'testimonial',
		'post_status'    => 'any',
		'posts_per_page' => -1,
		'fields'         => 'ids',
	)
);

foreach ( $rtd_posts as $rtd_post_id ) {
	wp_delete_post( $rtd_post_id, true );
}

foreach ( array( 'testimonial_category', 'testimonial_tag' ) as $rtd_taxonomy ) {
	$rtd_terms = get_terms(
		array(
			'taxonomy'   => $rtd_taxonomy,
			'hide_empty' => false,
			'fields'     => 'ids',
		)
	);

	if ( ! is_wp_error( $rtd_terms ) ) {
		foreach ( $rtd_terms as $rtd_term_id ) {
			wp_delete_term( $rtd_term_id, $rtd_taxonomy );
		}
	}
}

delete_option( 'rtd_settings' );
delete_option( 'rtd_flush_rewrite' );
