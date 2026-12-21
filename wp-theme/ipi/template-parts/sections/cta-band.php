<?php
defined( 'ABSPATH' ) || exit;

get_template_part( 'template-parts/components/cta-band', null, array(
	'image'   => get_sub_field( 'image' ),
	'heading' => get_sub_field( 'heading' ),
	'text'    => get_sub_field( 'text' ),
	'button'  => get_sub_field( 'button' ),
) );
