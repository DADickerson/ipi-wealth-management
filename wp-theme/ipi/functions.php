<?php
/**
 * IPI Wealth Management theme.
 */

defined( 'ABSPATH' ) || exit;

define( 'IPI_VERSION', '1.0.0' );
define( 'IPI_DIR', get_template_directory() );
define( 'IPI_URI', get_template_directory_uri() );

require IPI_DIR . '/inc/setup.php';
require IPI_DIR . '/inc/helpers.php';
require IPI_DIR . '/inc/acf.php';
require IPI_DIR . '/inc/acf-fields.php';
require IPI_DIR . '/inc/forms.php';
require IPI_DIR . '/inc/seed.php';

require get_template_directory() . '/inc/meta-description.php';
