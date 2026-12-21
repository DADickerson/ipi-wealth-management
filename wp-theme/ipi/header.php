<?php
/**
 * Header: top bar, logo, main menu and the mobile menu. Both menus come from the one
 * "Main menu" location, so a page is only ever added in one place.
 */

defined( 'ABSPATH' ) || exit;

$ipi_menu   = ipi_menu_tree( 'primary' );
$ipi_logins = ipi_menu_tree( 'login' );
$ipi_broker = ipi_opt( 'brokercheck', 'https://brokercheck.finra.org/' );
$ipi_broker_html = sprintf(
	/* translators: %s: link to FINRA BrokerCheck */
	esc_html__( 'Check the background of this firm on %s', 'ipi' ),
	'<a href="' . esc_url( $ipi_broker ) . '" target="_blank" rel="noopener">' . esc_html__( 'FINRA’s BrokerCheck', 'ipi' ) . '</a>'
);
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="header uk-section-primary" id="top">
	<div class="utl uk-visible@m">
		<div class="uk-container">
			<div class="utl-row">
				<div><?php echo $ipi_broker_html; // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts. ?></div>
				<?php if ( $ipi_logins ) : ?>
					<ul class="uk-subnav">
						<?php foreach ( $ipi_logins as $ipi_item ) : ?>
							<li><?php echo ipi_menu_link( $ipi_item ); // phpcs:ignore WordPress.Security.EscapeOutput ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
		</div>
	</div>

	<div class="uk-container">
		<div class="header-bar">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="header-logo"><?php echo ipi_logo( 'logo', false ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>

			<?php if ( $ipi_menu ) : ?>
				<nav class="header-nav uk-navbar-container uk-navbar-transparent uk-visible@l" uk-navbar="mode: hover; offset: 0; dropbar: false" aria-label="<?php esc_attr_e( 'Main', 'ipi' ); ?>">
					<div class="uk-navbar-left">
						<ul class="uk-navbar-nav">
							<?php foreach ( $ipi_menu as $ipi_item ) : ?>
								<li<?php echo ipi_menu_li_class( $ipi_item ); // phpcs:ignore WordPress.Security.EscapeOutput ?>>
									<?php echo ipi_menu_link( $ipi_item, '', $ipi_item->children ? ' <span uk-navbar-parent-icon></span>' : '' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
									<?php if ( $ipi_item->children ) : ?>
										<div class="uk-navbar-dropdown">
											<ul class="uk-nav uk-navbar-dropdown-nav">
												<?php foreach ( $ipi_item->children as $ipi_i => $ipi_child ) : ?>
													<li<?php echo ipi_menu_li_class( $ipi_child ); // phpcs:ignore WordPress.Security.EscapeOutput ?>><?php echo ipi_menu_link( $ipi_child ); // phpcs:ignore WordPress.Security.EscapeOutput ?></li>
													<?php if ( 0 === $ipi_i && untrailingslashit( $ipi_child->url ) === untrailingslashit( $ipi_item->url ) && count( $ipi_item->children ) > 1 ) : ?>
														<li class="uk-nav-divider"></li>
													<?php endif; ?>
												<?php endforeach; ?>
											</ul>
										</div>
									<?php endif; ?>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
				</nav>
			<?php endif; ?>

			<div class="header-tools">
				<a href="<?php echo esc_url( ipi_connect_url() ); ?>" class="uk-button uk-button-contrast alt uk-visible@s"><?php esc_html_e( 'Let’s Connect', 'ipi' ); ?></a>
				<button class="menu-toggle uk-hidden@l" type="button" uk-toggle="target: #mobile-menu" aria-label="<?php esc_attr_e( 'Open menu', 'ipi' ); ?>"><span uk-icon="icon: menu; ratio: 1.2"></span></button>
			</div>
		</div>
	</div>
</header>

<div id="mobile-menu" class="mobile-menu" uk-offcanvas="overlay: true; flip: true">
	<div class="uk-offcanvas-bar">
		<button class="uk-offcanvas-close" type="button" uk-close aria-label="<?php esc_attr_e( 'Close menu', 'ipi' ); ?>"></button>
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo ipi_logo( 'mm-logo', true, null ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
		<ul class="uk-nav uk-nav-default">
			<?php foreach ( $ipi_menu as $ipi_item ) : ?>
				<li<?php echo ipi_menu_li_class( $ipi_item ); // phpcs:ignore WordPress.Security.EscapeOutput ?>><?php echo ipi_menu_link( $ipi_item ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<?php if ( $ipi_item->children ) : ?>
						<ul class="uk-nav-sub">
							<?php foreach ( $ipi_item->children as $ipi_child ) : ?>
								<li<?php echo ipi_menu_li_class( $ipi_child ); // phpcs:ignore WordPress.Security.EscapeOutput ?>><?php echo ipi_menu_link( $ipi_child ); // phpcs:ignore WordPress.Security.EscapeOutput ?></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
		<a href="<?php echo esc_url( ipi_connect_url() ); ?>" class="uk-button uk-button-secondary mm-cta"><?php esc_html_e( 'Let’s Connect', 'ipi' ); ?></a>
		<div class="mm-utl">
			<?php echo $ipi_broker_html; // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<?php if ( $ipi_logins ) : ?>
				<ul>
					<?php foreach ( $ipi_logins as $ipi_item ) : ?>
						<li><?php echo ipi_menu_link( $ipi_item ); // phpcs:ignore WordPress.Security.EscapeOutput ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
	</div>
</div>

<main id="main">
