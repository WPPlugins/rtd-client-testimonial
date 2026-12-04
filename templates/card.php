<?php
/**
 * Single testimonial card.
 *
 * @package RTD
 *
 * @var array $card Card data passed by RTD_Renderer::card().
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- template-local variables.

$rtd_atts   = $card['atts'];
$rtd_target = rtd_option( 'link_target', true ) ? ' target="_blank" rel="noopener noreferrer"' : '';
$rtd_name   = $card['name'] ? $card['name'] : __( 'Anonymous', 'rtd-client-testimonial' );

$rtd_card_classes = array( 'rtd-card' );

if ( ! empty( $card['video'] ) ) {
	$rtd_card_classes[] = 'rtd-card--video';
}

if ( $rtd_atts['theme'] ) {
	$rtd_card_classes[] = 'rtd-card--' . $rtd_atts['theme'];
}
?>
<article class="<?php echo esc_attr( implode( ' ', $rtd_card_classes ) ); ?>">

	<?php if ( ! empty( $card['video'] ) ) : ?>
		<div class="rtd-card__media">
			<button
				type="button"
				class="rtd-video"
				data-rtd-video
				data-rtd-video-type="<?php echo esc_attr( $card['video']['provider'] ); ?>"
				data-rtd-video-src="<?php echo esc_url( $card['video']['embed'] ); ?>"
				aria-label="<?php echo esc_attr( sprintf( /* translators: %s: reviewer name. */ __( 'Play the video testimonial from %s', 'rtd-client-testimonial' ), $rtd_name ) ); ?>"
			>
				<?php if ( $card['video_poster'] ) : ?>
					<img
						class="rtd-video__poster"
						src="<?php echo esc_url( $card['video_poster'] ); ?>"
						alt=""
						loading="lazy"
					/>
				<?php else : ?>
					<span class="rtd-video__poster rtd-video__poster--empty"></span>
				<?php endif; ?>

				<span class="rtd-video__play" aria-hidden="true">
					<i class="fa-solid fa-play"></i>
				</span>
			</button>
		</div>
	<?php endif; ?>

	<div class="rtd-card__body">

		<div class="rtd-card__top">
			<?php if ( $rtd_atts['show_quote'] ) : ?>
				<span class="rtd-card__quote" aria-hidden="true">
					<i class="fa-solid fa-quote-left"></i>
				</span>
			<?php endif; ?>

			<?php if ( $rtd_atts['show_rating'] && $card['rating'] > 0 ) : ?>
				<?php echo rtd_rating_html( $card['rating'], 'rtd-card__stars' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php endif; ?>
		</div>

		<div class="rtd-card__content">
			<?php echo wp_kses_post( $card['content'] ); ?>

			<?php if ( $rtd_atts['excerpt'] > 0 && $card['permalink'] ) : ?>
				<a class="rtd-card__more" href="<?php echo esc_url( $card['permalink'] ); ?>">
					<?php esc_html_e( 'Read more', 'rtd-client-testimonial' ); ?>
					<span class="screen-reader-text"><?php echo esc_html( sprintf( /* translators: %s: reviewer name. */ __( 'about %s', 'rtd-client-testimonial' ), $rtd_name ) ); ?></span>
				</a>
			<?php endif; ?>
		</div>

		<footer class="rtd-card__footer">

			<?php if ( $rtd_atts['show_avatar'] ) : ?>
				<div class="rtd-avatar">
					<?php echo rtd_avatar_html( $card['id'], $rtd_name ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>
			<?php endif; ?>

			<div class="rtd-card__identity">
				<span
					class="rtd-card__name"
					<?php if ( $card['name_color'] ) : ?>style="color:<?php echo esc_attr( rtd_sanitize_hex( $card['name_color'] ) ); ?>"<?php endif; ?>
				><?php echo esc_html( $rtd_name ); ?></span>

				<?php if ( $card['designation'] ) : ?>
					<span
						class="rtd-card__designation"
						<?php if ( $card['designation_color'] ) : ?>style="color:<?php echo esc_attr( rtd_sanitize_hex( $card['designation_color'] ) ); ?>"<?php endif; ?>
					><?php echo esc_html( $card['designation'] ); ?></span>
				<?php endif; ?>

				<?php if ( $rtd_atts['show_company'] && $card['company'] ) : ?>
					<span class="rtd-card__company"><?php echo esc_html( $card['company'] ); ?></span>
				<?php endif; ?>
			</div>

			<?php if ( $rtd_atts['show_logo'] && $card['company_logo'] ) : ?>
				<div class="rtd-card__logo">
					<?php echo rtd_image_html( $card['company_logo'], 'medium', 'rtd-card__logo-img', $card['company'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>
			<?php endif; ?>

		</footer>

		<?php if ( $rtd_atts['show_date'] || $rtd_atts['show_website'] || $card['socials'] || $card['product'] ) : ?>
			<div class="rtd-card__meta">

				<?php if ( $rtd_atts['show_date'] && $card['date'] ) : ?>
					<?php $rtd_timestamp = strtotime( $card['date'] ); ?>
					<span class="rtd-card__date">
						<i class="fa-solid fa-calendar-days" aria-hidden="true"></i>
						<?php if ( $rtd_timestamp ) : ?>
							<time datetime="<?php echo esc_attr( gmdate( 'Y-m-d', $rtd_timestamp ) ); ?>">
								<?php echo esc_html( date_i18n( get_option( 'date_format' ), $rtd_timestamp ) ); ?>
							</time>
						<?php else : ?>
							<?php echo esc_html( $card['date'] ); ?>
						<?php endif; ?>
					</span>
				<?php endif; ?>

				<?php if ( $rtd_atts['show_website'] && $card['website'] ) : ?>
					<a class="rtd-card__link" href="<?php echo esc_url( $card['website'] ); ?>"<?php echo $rtd_target; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
						<i class="fa-solid fa-globe" aria-hidden="true"></i>
						<?php echo esc_html( (string) wp_parse_url( $card['website'], PHP_URL_HOST ) ); ?>
					</a>
				<?php endif; ?>

				<?php foreach ( $card['socials'] as $rtd_network => $rtd_social ) : ?>
					<a
						class="rtd-social rtd-social--<?php echo esc_attr( $rtd_network ); ?>"
						href="<?php echo esc_url( $rtd_social['url'] ); ?>"
						aria-label="<?php echo esc_attr( $rtd_social['label'] ); ?>"
						<?php echo $rtd_target; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					>
						<i class="fa-brands <?php echo esc_attr( $rtd_social['icon'] ); ?>" aria-hidden="true"></i>
					</a>
				<?php endforeach; ?>

				<?php if ( $card['product'] ) : ?>
					<a class="rtd-card__product" href="<?php echo esc_url( $card['product']['url'] ); ?>">
						<i class="fa-solid fa-tag" aria-hidden="true"></i>
						<?php echo esc_html( $card['product']['title'] ); ?>
					</a>
				<?php endif; ?>

			</div>
		<?php endif; ?>

	</div>
</article>
