<?php
/**
 * Built-in enquiry ("get a quote") form.
 *
 * Sends an email to the address set in the Customizer (or the admin email).
 * A form plugin shortcode can replace it from Customize > Ferne Pay > Enquiry form.
 *
 * Spam protection is a hidden honeypot field plus a minimum fill time, which keeps
 * the form working behind page caching (a nonce would expire in cached pages).
 *
 * @package FernePay
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Turnover bands offered in the form.
 *
 * @return array
 */
function fernepay_turnover_options() {
	return array(
		''          => __( 'Monthly card turnover (optional)', 'fernepay' ),
		'under-5k'  => __( 'Under £5,000', 'fernepay' ),
		'5k-20k'    => __( '£5,000 to £20,000', 'fernepay' ),
		'20k-50k'   => __( '£20,000 to £50,000', 'fernepay' ),
		'50k-plus'  => __( 'Over £50,000', 'fernepay' ),
		'not-sure'  => __( 'Not sure', 'fernepay' ),
	);
}

/**
 * Print the enquiry form (or the plugin shortcode if one is set).
 */
function fernepay_enquiry_form() {
	$shortcode = trim( (string) fernepay_mod( 'fp_form_shortcode' ) );
	if ( $shortcode ) {
		echo do_shortcode( $shortcode ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		return;
	}

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$status = isset( $_GET['enquiry'] ) ? sanitize_key( wp_unslash( $_GET['enquiry'] ) ) : '';

	if ( 'sent' === $status ) {
		echo '<div class="fp-form-notice fp-form-notice--ok" role="status">' . esc_html__( 'Thank you. Your enquiry has been sent and we will be in touch shortly.', 'fernepay' ) . '</div>';
	} elseif ( 'error' === $status ) {
		echo '<div class="fp-form-notice fp-form-notice--error" role="alert">' . esc_html__( 'Sorry, something went wrong. Please check your details, or call us instead.', 'fernepay' ) . '</div>';
	}

	$return = isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : home_url( '/' );
	?>
	<form class="fp-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="fernepay_enquiry" />
		<input type="hidden" name="fp_return" value="<?php echo esc_attr( remove_query_arg( 'enquiry', $return ) ); ?>" />
		<input type="hidden" name="fp_ts" value="<?php echo esc_attr( time() ); ?>" />
		<div class="fp-form__hp" aria-hidden="true">
			<label for="fp_website"><?php esc_html_e( 'Leave this field empty', 'fernepay' ); ?></label>
			<input type="text" id="fp_website" name="fp_website" tabindex="-1" autocomplete="off" />
		</div>

		<div class="fp-form__grid">
			<p class="fp-field">
				<label for="fp_name"><?php esc_html_e( 'Your name', 'fernepay' ); ?> <span aria-hidden="true">*</span></label>
				<input type="text" id="fp_name" name="fp_name" required autocomplete="name" />
			</p>
			<p class="fp-field">
				<label for="fp_company"><?php esc_html_e( 'Business name', 'fernepay' ); ?></label>
				<input type="text" id="fp_company" name="fp_company" autocomplete="organization" />
			</p>
			<p class="fp-field">
				<label for="fp_phone"><?php esc_html_e( 'Phone number', 'fernepay' ); ?> <span aria-hidden="true">*</span></label>
				<input type="tel" id="fp_phone" name="fp_phone" required autocomplete="tel" />
			</p>
			<p class="fp-field">
				<label for="fp_email"><?php esc_html_e( 'Email address', 'fernepay' ); ?> <span aria-hidden="true">*</span></label>
				<input type="email" id="fp_email" name="fp_email" required autocomplete="email" />
			</p>
			<p class="fp-field fp-field--full">
				<label for="fp_turnover"><?php esc_html_e( 'Monthly card turnover', 'fernepay' ); ?></label>
				<select id="fp_turnover" name="fp_turnover">
					<?php foreach ( fernepay_turnover_options() as $value => $label ) : ?>
						<option value="<?php echo esc_attr( $value ); ?>"><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select>
			</p>
			<p class="fp-field fp-field--full">
				<label for="fp_message"><?php esc_html_e( 'How can we help?', 'fernepay' ); ?></label>
				<textarea id="fp_message" name="fp_message" rows="4"></textarea>
			</p>
			<p class="fp-field fp-field--full fp-field--check">
				<input type="checkbox" id="fp_consent" name="fp_consent" value="1" required />
				<label for="fp_consent"><?php esc_html_e( 'I am happy for Ferne Pay to contact me about my enquiry.', 'fernepay' ); ?></label>
			</p>
		</div>
		<button type="submit" class="fp-btn fp-btn--green fp-btn--lg"><?php esc_html_e( 'Get my free quote', 'fernepay' ); ?></button>
	</form>
	<?php
}

/**
 * Handle a submission.
 */
function fernepay_handle_enquiry() {
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- see file comment.
	$return = isset( $_POST['fp_return'] ) ? esc_url_raw( wp_unslash( $_POST['fp_return'] ) ) : home_url( '/' );
	$return = wp_validate_redirect( $return, home_url( '/' ) );

	$fail = function () use ( $return ) {
		wp_safe_redirect( add_query_arg( 'enquiry', 'error', $return ) . '#quote' );
		exit;
	};

	// Honeypot filled or submitted too quickly: pretend it worked.
	$ts = isset( $_POST['fp_ts'] ) ? absint( $_POST['fp_ts'] ) : 0;
	if ( ! empty( $_POST['fp_website'] ) || ( time() - $ts ) < 3 ) {
		wp_safe_redirect( add_query_arg( 'enquiry', 'sent', $return ) . '#quote' );
		exit;
	}

	$name     = isset( $_POST['fp_name'] ) ? sanitize_text_field( wp_unslash( $_POST['fp_name'] ) ) : '';
	$company  = isset( $_POST['fp_company'] ) ? sanitize_text_field( wp_unslash( $_POST['fp_company'] ) ) : '';
	$phone    = isset( $_POST['fp_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['fp_phone'] ) ) : '';
	$email    = isset( $_POST['fp_email'] ) ? sanitize_email( wp_unslash( $_POST['fp_email'] ) ) : '';
	$turnover = isset( $_POST['fp_turnover'] ) ? sanitize_key( wp_unslash( $_POST['fp_turnover'] ) ) : '';
	$message  = isset( $_POST['fp_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['fp_message'] ) ) : '';
	$consent  = ! empty( $_POST['fp_consent'] );
	// phpcs:enable

	if ( ! $name || ! $phone || ! is_email( $email ) || ! $consent ) {
		$fail();
	}

	$options  = fernepay_turnover_options();
	$turnover = isset( $options[ $turnover ] ) && '' !== $turnover ? $options[ $turnover ] : __( 'Not given', 'fernepay' );

	$to = fernepay_mod( 'fp_form_recipient' );
	if ( ! is_email( $to ) ) {
		$to = get_option( 'admin_email' );
	}

	/* translators: %s: customer name */
	$subject = sprintf( __( 'New website enquiry from %s', 'fernepay' ), $name );
	$body    = implode(
		"\n",
		array(
			__( 'Name:', 'fernepay' ) . ' ' . $name,
			__( 'Business:', 'fernepay' ) . ' ' . ( $company ? $company : '-' ),
			__( 'Phone:', 'fernepay' ) . ' ' . $phone,
			__( 'Email:', 'fernepay' ) . ' ' . $email,
			__( 'Monthly card turnover:', 'fernepay' ) . ' ' . $turnover,
			'',
			__( 'Message:', 'fernepay' ),
			$message ? $message : '-',
			'',
			__( 'Sent from:', 'fernepay' ) . ' ' . ( 0 === strpos( $return, '/' ) ? preg_replace( '#^(https?://[^/]+).*$#', '$1', home_url() ) . $return : $return ),
		)
	);
	$headers = array( 'Reply-To: ' . $name . ' <' . $email . '>' );

	$sent = wp_mail( $to, $subject, $body, $headers );

	/**
	 * Fires after an enquiry is processed, e.g. to store it or send it to a CRM.
	 *
	 * @param array $data Submitted data.
	 * @param bool  $sent Whether the email was sent.
	 */
	do_action( 'fernepay_enquiry_submitted', compact( 'name', 'company', 'phone', 'email', 'turnover', 'message' ), $sent );

	if ( ! $sent ) {
		$fail();
	}

	wp_safe_redirect( add_query_arg( 'enquiry', 'sent', $return ) . '#quote' );
	exit;
}
add_action( 'admin_post_fernepay_enquiry', 'fernepay_handle_enquiry' );
add_action( 'admin_post_nopriv_fernepay_enquiry', 'fernepay_handle_enquiry' );
