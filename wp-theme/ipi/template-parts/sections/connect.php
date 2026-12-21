<?php
/**
 * Contact form + contact card (Let's Connect). The form now really sends: it posts to
 * inc/forms.php, which emails the team and comes back here with a confirmation.
 */

defined( 'ABSPATH' ) || exit;

$ipi_phone   = ipi_opt( 'phone', '(217) 425-6340' );
$ipi_email   = ipi_opt( 'email', 'info@ipi.com' );
$ipi_address = ipi_opt( 'address', "226 W Eldorado Street\nDecatur, IL 62522" );
$ipi_hours   = ipi_opt( 'hours' );
$ipi_broker  = ipi_opt( 'brokercheck', 'https://brokercheck.finra.org/' );
$ipi_topics  = ipi_form_topics();
$ipi_pick    = isset( $_GET['topic'] ) ? sanitize_key( wp_unslash( $_GET['topic'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
$ipi_state   = isset( $_GET['sent'] ) ? 'sent' : ( isset( $_GET['form_error'] ) ? 'error' : '' ); // phpcs:ignore WordPress.Security.NonceVerification
$ipi_map_q   = rawurlencode( preg_replace( '/\s+/', ' ', $ipi_address ) );
?>
<div class="uk-section uk-section-default" id="connect-form">
	<div class="uk-container">
		<div class="uk-grid-large" uk-grid>

			<div class="uk-width-3-5@m">
				<h2 class="title"><?php echo ipi_heading( get_sub_field( 'heading' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
				<?php if ( get_sub_field( 'text' ) ) : ?>
					<p><?php echo esc_html( get_sub_field( 'text' ) ); ?></p>
				<?php endif; ?>

				<form class="connect-form uk-margin-medium-top" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>#connect-form" method="post" novalidate>
					<input type="hidden" name="action" value="ipi_contact">
					<input type="hidden" name="source" value="<?php echo esc_attr( get_the_ID() ); ?>">
					<?php wp_nonce_field( 'ipi_contact', 'ipi_nonce', false ); ?>
					<div class="cf-hp" aria-hidden="true" style="position:absolute; left:-9999px;">
						<label for="cf-website"><?php esc_html_e( 'Leave this field empty', 'ipi' ); ?></label>
						<input id="cf-website" name="website" type="text" tabindex="-1" autocomplete="off">
					</div>

					<div class="uk-grid-small uk-child-width-1-2@s" uk-grid>
						<div>
							<label class="cf-label" for="cf-first"><?php esc_html_e( 'First name', 'ipi' ); ?> <span class="cf-req" aria-hidden="true">*</span></label>
							<input class="uk-input" id="cf-first" name="first_name" type="text" autocomplete="given-name" required>
						</div>
						<div>
							<label class="cf-label" for="cf-last"><?php esc_html_e( 'Last name', 'ipi' ); ?> <span class="cf-req" aria-hidden="true">*</span></label>
							<input class="uk-input" id="cf-last" name="last_name" type="text" autocomplete="family-name" required>
						</div>
						<div>
							<label class="cf-label" for="cf-email"><?php esc_html_e( 'Email', 'ipi' ); ?> <span class="cf-req" aria-hidden="true">*</span></label>
							<input class="uk-input" id="cf-email" name="email" type="email" autocomplete="email" required>
						</div>
						<div>
							<label class="cf-label" for="cf-phone"><?php esc_html_e( 'Phone', 'ipi' ); ?></label>
							<input class="uk-input" id="cf-phone" name="phone" type="tel" autocomplete="tel">
						</div>
						<div>
							<label class="cf-label" for="cf-topic"><?php esc_html_e( 'I am…', 'ipi' ); ?> <span class="cf-req" aria-hidden="true">*</span></label>
							<select class="uk-select" id="cf-topic" name="topic" required>
								<option value=""><?php esc_html_e( 'Choose one', 'ipi' ); ?></option>
								<?php foreach ( $ipi_topics as $ipi_value => $ipi_label ) : ?>
									<option value="<?php echo esc_attr( $ipi_value ); ?>"<?php selected( $ipi_pick, $ipi_value ); ?>><?php echo esc_html( $ipi_label ); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
						<div>
							<label class="cf-label" for="cf-firm"><?php esc_html_e( 'Firm / practice name', 'ipi' ); ?></label>
							<input class="uk-input" id="cf-firm" name="firm" type="text" autocomplete="organization">
						</div>
						<div class="uk-width-1-1">
							<label class="cf-label" for="cf-message"><?php esc_html_e( 'How can we help?', 'ipi' ); ?></label>
							<textarea class="uk-textarea" id="cf-message" name="message" rows="5"></textarea>
						</div>
						<div class="uk-width-1-1">
							<span class="cf-label"><?php esc_html_e( 'Best way to reach you', 'ipi' ); ?></span>
							<div class="cf-choices">
								<label><input class="uk-radio" type="radio" name="contact_by" value="email" checked> <?php esc_html_e( 'Email', 'ipi' ); ?></label>
								<label><input class="uk-radio" type="radio" name="contact_by" value="phone"> <?php esc_html_e( 'Phone', 'ipi' ); ?></label>
							</div>
						</div>
						<div class="uk-width-1-1">
							<?php if ( get_sub_field( 'note' ) ) : ?>
								<p class="cf-note"><?php echo esc_html( get_sub_field( 'note' ) ); ?></p>
							<?php endif; ?>
							<button type="submit" class="uk-button uk-button-primary"><?php esc_html_e( 'Send Message', 'ipi' ); ?></button>
							<?php if ( 'sent' === $ipi_state ) : ?>
								<p class="cf-status is-ok" role="status"><?php esc_html_e( 'Thank you! A member of our team will be in touch soon.', 'ipi' ); ?></p>
							<?php elseif ( 'error' === $ipi_state ) : ?>
								<p class="cf-status is-error" role="alert"><?php esc_html_e( 'Please fill in your first name, last name, a valid email and what best describes you, then send again.', 'ipi' ); ?></p>
							<?php else : ?>
								<p class="cf-status" role="status" hidden></p>
							<?php endif; ?>
						</div>
					</div>
				</form>
			</div>

			<div class="uk-width-2-5@m">
				<aside class="connect-card">
					<h3><?php echo wp_kses( __( 'Contact <em>IPI</em>', 'ipi' ), array( 'em' => array() ) ); ?></h3>
					<ul class="connect-list">
						<?php if ( $ipi_phone ) : ?>
							<li><span uk-icon="icon: receiver"></span><div><span class="cl-label"><?php esc_html_e( 'Phone', 'ipi' ); ?></span><a href="<?php echo esc_attr( ipi_phone_href( $ipi_phone ) ); ?>"><?php echo esc_html( $ipi_phone ); ?></a></div></li>
						<?php endif; ?>
						<?php if ( $ipi_email ) : ?>
							<li><span uk-icon="icon: mail"></span><div><span class="cl-label"><?php esc_html_e( 'Email', 'ipi' ); ?></span><a href="mailto:<?php echo esc_attr( antispambot( $ipi_email ) ); ?>"><?php echo esc_html( antispambot( $ipi_email ) ); ?></a></div></li>
						<?php endif; ?>
						<li><span uk-icon="icon: location"></span><div><span class="cl-label"><?php esc_html_e( 'Office', 'ipi' ); ?></span><a href="<?php echo esc_url( ipi_map_url() ); ?>" target="_blank" rel="noopener"><?php echo nl2br( esc_html( $ipi_address ), false ); ?></a></div></li>
						<?php if ( $ipi_hours ) : ?>
							<li><span uk-icon="icon: clock"></span><div><span class="cl-label"><?php esc_html_e( 'Office hours', 'ipi' ); ?></span><?php echo esc_html( $ipi_hours ); ?></div></li>
						<?php endif; ?>
					</ul>
					<div class="connect-map">
						<iframe title="<?php esc_attr_e( 'Map of the IPI office', 'ipi' ); ?>" src="https://www.google.com/maps?q=<?php echo esc_attr( $ipi_map_q ); ?>&amp;output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
					</div>
					<p class="connect-broker"><?php esc_html_e( 'Check the background of this firm on', 'ipi' ); ?> <a href="<?php echo esc_url( $ipi_broker ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'FINRA’s BrokerCheck', 'ipi' ); ?></a>.</p>
				</aside>
			</div>

		</div>
	</div>
</div>
