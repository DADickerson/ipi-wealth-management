<?php
defined( 'ABSPATH' ) || exit;

get_template_part( 'template-parts/components/page-hero', null, array(
	'heading' => get_sub_field( 'heading' ),
	'lead'    => get_sub_field( 'lead' ),
) );
