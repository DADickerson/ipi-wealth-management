<?php
/**
 * Let's Connect form: validates, emails the team and returns to the form with a confirmation.
 * Nothing is stored in WordPress; the form asks visitors not to send account numbers.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'admin_post_nopriv_ipi_contact', 'ipi_handle_contact' );
add_action( 'admin_post_ipi_contact', 'ipi_handle_contact' );

/** "I am…" choices as value => label, from Site Settings → Forms. */
function ipi_form_topics() {
	$topics = array();
	foreach ( ipi_lines( ipi_opt( 'topics' ) ) as $line ) {
		$parts = array_map( 'trim', explode( ':', $line, 2 ) );
		$value = sanitize_key( $parts[0] );
		if ( $value ) {
			$topics[ $value ] = isset( $parts[1] ) && '' !== $parts[1] ? $parts[1] : $parts[0];
		}
	}
	if ( ! $topics ) {
		$topics = array(
			'professional' => __( 'A financial professional exploring IPI', 'ipi' ),
			'advisor'      => __( 'Looking for an advisor', 'ipi' ),
			'client'       => __( 'A current client', 'ipi' ),
			'other'        => __( 'Something else', 'ipi' ),
		);
	}
	return $topics;
}

function ipi_handle_contact() {
	$nonce = isset( $_POST['ipi_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['ipi_nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'ipi_contact' ) ) {
		wp_die( esc_html__( 'This form has expired. Please go back, refresh the page and try again.', 'ipi' ), '', array( 'response' => 403, 'back_link' => true ) );
	}

	$source = isset( $_POST['source'] ) ? absint( $_POST['source'] ) : 0;
	$back   = $source ? get_permalink( $source ) : ipi_page_link( 'connect' );
	$back   = $back ? $back : home_url( '/' );

	// Honeypot: bots fill every field. Pretend it worked.
	if ( ! empty( $_POST['website'] ) ) {
		wp_safe_redirect( add_query_arg( 'sent', 1, $back ) . '#connect-form' );
		exit;
	}

	$get = function ( $key, $cb = 'sanitize_text_field' ) {
		return isset( $_POST[ $key ] ) ? call_user_func( $cb, wp_unslash( $_POST[ $key ] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification, WordPress.Security.ValidatedSanitizedInput
	};

	$topics = ipi_form_topics();
	$data   = array(
		'first'      => $get( 'first_name' ),
		'last'       => $get( 'last_name' ),
		'email'      => $get( 'email', 'sanitize_email' ),
		'phone'      => $get( 'phone' ),
		'topic'      => sanitize_key( $get( 'topic' ) ),
		'firm'       => $get( 'firm' ),
		'message'    => $get( 'message', 'sanitize_textarea_field' ),
		'contact_by' => 'phone' === $get( 'contact_by' ) ? 'phone' : 'email',
	);

	if ( '' === $data['first'] || '' === $data['last'] || ! is_email( $data['email'] ) || ! isset( $topics[ $data['topic'] ] ) ) {
		wp_safe_redirect( add_query_arg( 'form_error', 1, $back ) . '#connect-form' );
		exit;
	}

	$name    = $data['first'] . ' ' . $data['last'];
	$to      = ipi_opt( 'form_email', get_option( 'admin_email' ) );
	$subject = sprintf( '[%s] %s: %s', wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ), $topics[ $data['topic'] ], $name );

	$lines = array(
		__( 'Name', 'ipi' )                  => $name,
		__( 'Email', 'ipi' )                 => $data['email'],
		__( 'Phone', 'ipi' )                 => $data['phone'],
		__( 'I am', 'ipi' )                  => $topics[ $data['topic'] ],
		__( 'Firm / practice', 'ipi' )       => $data['firm'],
		__( 'Best way to reach me', 'ipi' )  => 'phone' === $data['contact_by'] ? __( 'Phone', 'ipi' ) : __( 'Email', 'ipi' ),
		__( 'Message', 'ipi' )               => $data['message'] ? "\n" . $data['message'] : '',
		__( 'Sent from', 'ipi' )             => $back,
	);
	$body = '';
	foreach ( $lines as $label => $value ) {
		if ( '' !== $value ) {
			$body .= $label . ': ' . $value . "\n";
		}
	}

	$sent = wp_mail( $to, $subject, $body, array( 'Reply-To: ' . $name . ' <' . $data['email'] . '>' ) );

	/**
	 * Fires after a contact submission, e.g. to pass it to a CRM.
	 *
	 * @param array $data Sanitized values.
	 * @param bool  $sent Whether wp_mail() reported success.
	 */
	do_action( 'ipi_contact_submitted', $data, $sent );

	wp_safe_redirect( add_query_arg( 'sent', 1, $back ) . '#connect-form' );
	exit;
}
