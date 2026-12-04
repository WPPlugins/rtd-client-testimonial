<?php
/**
 * Front-end testimonial form.
 *
 * @package RTD
 *
 * @var array $form Form data passed by RTD_Form::render().
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- template-local variables.

$rtd_form_id = $form['id'];
?>
<div class="rtd rtd-form-wrap">
	<form
		id="<?php echo esc_attr( $rtd_form_id ); ?>"
		class="rtd-form <?php echo esc_attr( $form['class'] ); ?>"
		data-rtd-form
		data-ajax="<?php echo esc_url( $form['action'] ); ?>"
	>
		<?php if ( '' !== $form['heading'] ) : ?>
			<h2 class="rtd-form__heading"><?php echo esc_html( $form['heading'] ); ?></h2>
		<?php endif; ?>

		<div class="rtd-form__grid">
			<p class="rtd-form__field">
				<label for="<?php echo esc_attr( $rtd_form_id ); ?>-name">
					<?php esc_html_e( 'Your name', 'rtd-client-testimonial' ); ?> <span class="rtd-form__required" aria-hidden="true">*</span>
				</label>
				<input
					type="text"
					id="<?php echo esc_attr( $rtd_form_id ); ?>-name"
					name="rtd_name"
					value="<?php echo esc_attr( $form['name'] ); ?>"
					autocomplete="name"
					maxlength="100"
					required
				/>
			</p>

			<p class="rtd-form__field">
				<label for="<?php echo esc_attr( $rtd_form_id ); ?>-email">
					<?php esc_html_e( 'Email', 'rtd-client-testimonial' ); ?> <span class="rtd-form__required" aria-hidden="true">*</span>
				</label>
				<input
					type="email"
					id="<?php echo esc_attr( $rtd_form_id ); ?>-email"
					name="rtd_email"
					value="<?php echo esc_attr( $form['email'] ); ?>"
					autocomplete="email"
					maxlength="190"
					required
				/>
				<span class="rtd-form__hint"><?php esc_html_e( 'Never shown publicly.', 'rtd-client-testimonial' ); ?></span>
			</p>

			<p class="rtd-form__field">
				<label for="<?php echo esc_attr( $rtd_form_id ); ?>-designation"><?php esc_html_e( 'Designation', 'rtd-client-testimonial' ); ?></label>
				<input
					type="text"
					id="<?php echo esc_attr( $rtd_form_id ); ?>-designation"
					name="rtd_designation"
					autocomplete="organization-title"
					maxlength="120"
				/>
			</p>

			<?php if ( $form['show_company'] ) : ?>
				<p class="rtd-form__field">
					<label for="<?php echo esc_attr( $rtd_form_id ); ?>-company"><?php esc_html_e( 'Company', 'rtd-client-testimonial' ); ?></label>
					<input
						type="text"
						id="<?php echo esc_attr( $rtd_form_id ); ?>-company"
						name="rtd_company"
						autocomplete="organization"
						maxlength="120"
					/>
				</p>
			<?php endif; ?>

			<p class="rtd-form__field rtd-form__field--full">
				<label for="<?php echo esc_attr( $rtd_form_id ); ?>-website"><?php esc_html_e( 'Website', 'rtd-client-testimonial' ); ?></label>
				<input
					type="url"
					id="<?php echo esc_attr( $rtd_form_id ); ?>-website"
					name="rtd_website"
					placeholder="https://"
					autocomplete="url"
				/>
			</p>

			<fieldset class="rtd-form__field rtd-form__field--full rtd-form__rating">
				<legend>
					<?php esc_html_e( 'Your rating', 'rtd-client-testimonial' ); ?> <span class="rtd-form__required" aria-hidden="true">*</span>
				</legend>
				<div class="rtd-form__stars">
					<?php for ( $rtd_star = 5; $rtd_star >= 1; $rtd_star-- ) : ?>
						<input
							type="radio"
							id="<?php echo esc_attr( $rtd_form_id . '-rating-' . $rtd_star ); ?>"
							name="rtd_rating"
							value="<?php echo esc_attr( (string) $rtd_star ); ?>"
							<?php echo 5 === $rtd_star ? 'required' : ''; ?>
						/>
						<label for="<?php echo esc_attr( $rtd_form_id . '-rating-' . $rtd_star ); ?>">
							<span class="screen-reader-text">
								<?php
								printf(
									/* translators: %d: number of stars. */
									esc_html( _n( '%d star', '%d stars', $rtd_star, 'rtd-client-testimonial' ) ),
									(int) $rtd_star
								);
								?>
							</span>
							<i class="fa-solid fa-star" aria-hidden="true"></i>
						</label>
					<?php endfor; ?>
				</div>
			</fieldset>

			<p class="rtd-form__field rtd-form__field--full">
				<label for="<?php echo esc_attr( $rtd_form_id ); ?>-content">
					<?php esc_html_e( 'Your testimonial', 'rtd-client-testimonial' ); ?> <span class="rtd-form__required" aria-hidden="true">*</span>
				</label>
				<textarea
					id="<?php echo esc_attr( $rtd_form_id ); ?>-content"
					name="rtd_content"
					rows="7"
					maxlength="5000"
					required
				></textarea>
			</p>

			<?php if ( $form['show_video'] ) : ?>
				<p class="rtd-form__field rtd-form__field--full">
					<label for="<?php echo esc_attr( $rtd_form_id ); ?>-video"><?php esc_html_e( 'Video testimonial URL (optional)', 'rtd-client-testimonial' ); ?></label>
					<input
						type="url"
						id="<?php echo esc_attr( $rtd_form_id ); ?>-video"
						name="rtd_video"
						placeholder="https://www.youtube.com/watch?v=…"
					/>
					<span class="rtd-form__hint"><?php esc_html_e( 'YouTube, Vimeo or a direct MP4 link.', 'rtd-client-testimonial' ); ?></span>
				</p>
			<?php endif; ?>

			<?php if ( $form['show_photo'] ) : ?>
				<p class="rtd-form__field">
					<label for="<?php echo esc_attr( $rtd_form_id ); ?>-photo"><?php esc_html_e( 'Your photo (optional)', 'rtd-client-testimonial' ); ?></label>
					<input
						type="file"
						id="<?php echo esc_attr( $rtd_form_id ); ?>-photo"
						name="rtd_photo"
						accept="image/jpeg,image/png,image/webp"
					/>
					<span class="rtd-form__hint"><?php esc_html_e( 'JPG, PNG or WebP, up to 3 MB.', 'rtd-client-testimonial' ); ?></span>
				</p>
			<?php endif; ?>

			<?php if ( $form['categories'] ) : ?>
				<p class="rtd-form__field">
					<label for="<?php echo esc_attr( $rtd_form_id ); ?>-category"><?php esc_html_e( 'Category', 'rtd-client-testimonial' ); ?></label>
					<select id="<?php echo esc_attr( $rtd_form_id ); ?>-category" name="rtd_category">
						<option value=""><?php esc_html_e( 'Choose a category', 'rtd-client-testimonial' ); ?></option>
						<?php foreach ( $form['categories'] as $rtd_term ) : ?>
							<option value="<?php echo esc_attr( (string) $rtd_term->term_id ); ?>" <?php selected( $form['preselected'], $rtd_term->slug ); ?>>
								<?php echo esc_html( $rtd_term->name ); ?>
							</option>
						<?php endforeach; ?>
					</select>
				</p>
			<?php endif; ?>
		</div>

		<p class="rtd-form__consent">
			<label>
				<input type="checkbox" name="rtd_consent" value="1" required />
				<span>
					<?php esc_html_e( 'I agree that my testimonial may be published on this website.', 'rtd-client-testimonial' ); ?>
					<?php if ( $form['privacy'] ) : ?>
						<a href="<?php echo esc_url( $form['privacy'] ); ?>" target="_blank" rel="noopener noreferrer">
							<?php esc_html_e( 'Privacy policy', 'rtd-client-testimonial' ); ?>
						</a>
					<?php endif; ?>
				</span>
			</label>
		</p>

		<p class="rtd-form__hp" aria-hidden="true">
			<label>
				<?php esc_html_e( 'Website', 'rtd-client-testimonial' ); ?>
				<input type="text" name="rtd_hp" tabindex="-1" autocomplete="off" />
			</label>
		</p>

		<input type="hidden" name="action" value="rtd_submit_testimonial" />
		<input type="hidden" name="rtd_nonce" value="<?php echo esc_attr( $form['nonce'] ); ?>" />
		<input type="hidden" name="rtd_ts" value="<?php echo esc_attr( (string) time() ); ?>" />

		<button type="submit" class="rtd-form__submit"><?php echo esc_html( $form['button'] ); ?></button>

		<p class="rtd-form__message" role="status" aria-live="polite"></p>
	</form>
</div>
