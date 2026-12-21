<?php
/**
 * ACF Pro field groups, registered in code so they ship with the theme.
 *
 * Keys come from names: field_{group}_{parent}_{name}, e.g. field_ipi_page_sections and
 * field_ipi_opt_phone. inc/seed.php relies on this.
 */

defined( 'ABSPATH' ) || exit;

function ipi_f( $type, $name, $label, $extra = array() ) {
	return array_merge( array( 'type' => $type, 'name' => $name, 'label' => $label ), $extra );
}

function ipi_f_image( $name, $label, $extra = array() ) {
	return ipi_f( 'image', $name, $label, array_merge( array( 'return_format' => 'id', 'preview_size' => 'medium' ), $extra ) );
}

function ipi_f_link( $name, $label, $extra = array() ) {
	return ipi_f( 'link', $name, $label, array_merge( array( 'return_format' => 'array' ), $extra ) );
}

function ipi_f_select( $name, $label, $choices, $default, $extra = array() ) {
	return ipi_f( 'select', $name, $label, array_merge( array( 'choices' => $choices, 'default_value' => $default, 'ui' => 0 ), $extra ) );
}

function ipi_f_heading( $name = 'heading', $label = 'Heading' ) {
	return ipi_f( 'textarea', $name, $label, array(
		'rows'         => 2,
		'new_lines'    => '',
		'instructions' => 'Wrap words in &lt;em&gt;…&lt;/em&gt; for the italic accent. Press Enter for a line break.',
	) );
}

function ipi_f_text( $name = 'text', $label = 'Text', $rows = 3 ) {
	return ipi_f( 'textarea', $name, $label, array( 'rows' => $rows, 'new_lines' => '' ) );
}

function ipi_f_list( $name = 'list', $label = 'Bullet points' ) {
	return ipi_f( 'textarea', $name, $label, array( 'rows' => 5, 'new_lines' => '', 'instructions' => 'One per line.' ) );
}

function ipi_f_anchor() {
	return ipi_f( 'text', 'anchor', 'Anchor', array( 'instructions' => 'Optional id for links like /#about (letters, numbers and dashes).', 'wrapper' => array( 'width' => 30 ) ) );
}

function ipi_button_styles() {
	return array(
		'primary'      => 'Navy',
		'primary-alt'  => 'Navy outline',
		'contrast-alt' => 'White outline',
		'secondary'    => 'Gold',
		'tri'          => 'Text link style',
	);
}

function ipi_fields_buttons() {
	return ipi_f( 'repeater', 'buttons', 'Buttons', array(
		'layout'       => 'table',
		'button_label' => 'Add Button',
		'sub_fields'   => array(
			ipi_f_link( 'link', 'Link' ),
			ipi_f_select( 'style', 'Style', ipi_button_styles(), 'primary' ),
		),
	) );
}

/** Adds keys to fields, sub fields and layouts from their names. */
function ipi_acf_keyify( array $fields, $prefix ) {
	foreach ( $fields as $i => $field ) {
		$fields[ $i ]['key'] = 'field_' . $prefix . '_' . $field['name'];
		if ( ! empty( $field['sub_fields'] ) ) {
			$fields[ $i ]['sub_fields'] = ipi_acf_keyify( $field['sub_fields'], $prefix . '_' . $field['name'] );
		}
		if ( ! empty( $field['layouts'] ) ) {
			$layouts = array();
			foreach ( $field['layouts'] as $name => $layout ) {
				$key                  = 'layout_' . $prefix . '_' . $field['name'] . '_' . $name;
				$layout['key']        = $key;
				$layout['name']       = $name;
				$layout['display']    = isset( $layout['display'] ) ? $layout['display'] : 'block';
				$layout['sub_fields'] = ipi_acf_keyify( isset( $layout['sub_fields'] ) ? $layout['sub_fields'] : array(), $prefix . '_' . $field['name'] . '_' . $name );
				$layouts[ $key ]      = $layout;
			}
			$fields[ $i ]['layouts'] = $layouts;
		}
	}
	return $fields;
}

function ipi_add_group( $key, $title, $fields, $location, $extra = array() ) {
	acf_add_local_field_group( array_merge( array(
		'key'      => 'group_' . $key,
		'title'    => $title,
		'fields'   => ipi_acf_keyify( $fields, $key ),
		'location' => $location,
		'style'    => 'default',
		'position' => 'normal',
	), $extra ) );
}

/** The section layouts, also used by the seed to check row names. */
function ipi_section_layouts() {
	return array(
		'split_hero' => array(
			'label'      => 'Hero (photo + color panel)',
			'sub_fields' => array(
				ipi_f_image( 'image', 'Photo', array( 'required' => 1, 'wrapper' => array( 'width' => 40 ) ) ),
				ipi_f_select( 'color', 'Panel color', array( 'dirt' => 'Tan', 'chambray' => 'Blue' ), 'chambray', array( 'wrapper' => array( 'width' => 30 ) ) ),
				ipi_f_select( 'size', 'Height', array( 'tall' => 'Tall (home, overview pages)', 'short' => 'Short (solution pages)' ), 'tall', array( 'wrapper' => array( 'width' => 30 ) ) ),
				ipi_f( 'text', 'eyebrow', 'Small label above heading' ),
				ipi_f_heading(),
				ipi_f_text(),
				ipi_fields_buttons(),
			),
		),
		'border_lines' => array(
			'label'      => 'Striped Divider',
			'display'    => 'row',
			'sub_fields' => array(
				ipi_f_select( 'color', 'Line color', array( 'navy' => 'Navy', 'gold' => 'Gold' ), 'navy' ),
				ipi_f( 'color_picker', 'background', 'Background', array( 'instructions' => 'Optional. Match the section above when it isn’t white.' ) ),
			),
		),
		'intro_cards' => array(
			'label'      => 'Intro + Photo Cards',
			'sub_fields' => array(
				ipi_f_anchor(),
				ipi_f_heading(),
				ipi_f_text(),
				ipi_f( 'repeater', 'cards', 'Cards', array(
					'layout'       => 'block',
					'button_label' => 'Add Card',
					'max'          => 3,
					'sub_fields'   => array(
						ipi_f_image( 'image', 'Background photo', array( 'wrapper' => array( 'width' => 50 ) ) ),
						ipi_f_image( 'icon', 'Icon (white, 32×32)', array( 'wrapper' => array( 'width' => 50 ) ) ),
						ipi_f_heading( 'heading', 'Heading' ),
						ipi_f_text( 'text', 'Text', 4 ),
					),
				) ),
			),
		),
		'split_text' => array(
			'label'      => 'Photo + Blue Text Panel',
			'sub_fields' => array(
				ipi_f_anchor(),
				ipi_f_image( 'image', 'Photo', array( 'required' => 1 ) ),
				ipi_f_heading(),
				ipi_f( 'wysiwyg', 'content', 'Text', array( 'tabs' => 'all', 'toolbar' => 'basic', 'media_upload' => 0 ) ),
				ipi_f_link( 'button', 'Button' ),
			),
		),
		'split_links' => array(
			'label'      => 'Photo + Link List',
			'sub_fields' => array(
				ipi_f_image( 'image', 'Photo', array( 'required' => 1 ) ),
				ipi_f_heading(),
				ipi_f( 'text', 'subheading', 'Subheading' ),
				ipi_f( 'repeater', 'links', 'Links', array(
					'layout'       => 'table',
					'button_label' => 'Add Link',
					'instructions' => 'Leave empty to list the solution pages automatically.',
					'sub_fields'   => array( ipi_f_link( 'link', 'Link' ) ),
				) ),
			),
		),
		'steps' => array(
			'label'      => 'Numbered Steps',
			'sub_fields' => array(
				ipi_f_anchor(),
				ipi_f_select( 'background', 'Background', array( 'default' => 'White', 'muted' => 'Light gray' ), 'default' ),
				ipi_f_heading(),
				ipi_f( 'repeater', 'steps', 'Steps', array(
					'layout'       => 'block',
					'button_label' => 'Add Step',
					'sub_fields'   => array(
						ipi_f( 'text', 'title', 'Title' ),
						ipi_f_text( 'text', 'Text', 3 ),
					),
				) ),
				ipi_f_link( 'button', 'Button' ),
			),
		),
		'scroller' => array(
			'label'      => 'Scrolling Highlights Band',
			'sub_fields' => array(
				ipi_f_list( 'items', 'Highlights' ),
			),
		),
		'values' => array(
			'label'      => 'Photo Collage + Message',
			'sub_fields' => array(
				ipi_f_anchor(),
				ipi_f_heading(),
				ipi_f( 'wysiwyg', 'content', 'Text', array( 'tabs' => 'all', 'toolbar' => 'basic', 'media_upload' => 0 ) ),
				ipi_f_link( 'button', 'Button' ),
				ipi_f( 'gallery', 'images', 'Collage photos', array( 'return_format' => 'id', 'min' => 0, 'max' => 6, 'instructions' => 'Six photos: three above the message, three below.' ) ),
			),
		),
		'insights' => array(
			'label'      => 'Latest Insights Slider',
			'sub_fields' => array(
				ipi_f_anchor(),
				ipi_f_heading(),
				ipi_f( 'text', 'text', 'Text' ),
				ipi_f( 'number', 'count', 'Number of articles', array( 'default_value' => 4, 'min' => 2, 'max' => 12 ) ),
			),
		),
		'cta_band' => array(
			'label'      => 'Call to Action (photo background)',
			'sub_fields' => array(
				ipi_f( 'message', 'cta_note', '', array( 'message' => 'Leave any field empty to use the default from Site Settings → Call to Action.' ) ),
				ipi_f_image( 'image', 'Background photo' ),
				ipi_f_heading(),
				ipi_f_text(),
				ipi_f_link( 'button', 'Button' ),
			),
		),
		'solutions_overview' => array(
			'label'      => 'Solutions Overview (pills + blocks)',
			'sub_fields' => array(
				ipi_f_heading(),
				ipi_f( 'repeater', 'blocks', 'Solutions', array(
					'layout'       => 'block',
					'button_label' => 'Add Solution',
					'sub_fields'   => array(
						ipi_f( 'text', 'pill', 'Pill label', array( 'wrapper' => array( 'width' => 34 ) ) ),
						ipi_f( 'text', 'anchor', 'Anchor', array( 'wrapper' => array( 'width' => 33 ) ) ),
						ipi_f( 'text', 'eyebrow', 'Small label', array( 'wrapper' => array( 'width' => 33 ) ) ),
						ipi_f( 'text', 'heading', 'Heading' ),
						ipi_f_text( 'text', 'Text', 4 ),
						ipi_f_list(),
						ipi_f_link( 'link', 'Learn More link' ),
						ipi_f_image( 'image', 'Photo', array( 'wrapper' => array( 'width' => 50 ) ) ),
						ipi_f( 'true_false', 'image_first', 'Photo on the left', array( 'ui' => 1, 'wrapper' => array( 'width' => 50 ) ) ),
					),
				) ),
			),
		),
		'accordion' => array(
			'label'      => 'Heading + Accordion',
			'sub_fields' => array(
				ipi_f_heading(),
				ipi_f( 'repeater', 'items', 'Items', array(
					'layout'       => 'block',
					'button_label' => 'Add Item',
					'sub_fields'   => array(
						ipi_f( 'text', 'title', 'Title' ),
						ipi_f_text( 'text', 'Text', 2 ),
					),
				) ),
			),
		),
		'intro_split' => array(
			'label'      => 'Heading + Text (tinted)',
			'sub_fields' => array(
				ipi_f_heading(),
				ipi_f( 'text', 'subheading', 'Subheading' ),
				ipi_f_text( 'text', 'Text', 4 ),
			),
		),
		'feature_rows' => array(
			'label'      => 'Feature Rows (blue)',
			'sub_fields' => array(
				ipi_f_heading( 'title', 'Section title' ),
				ipi_f_select( 'text_layout', 'Text layout', array( 'narrow' => 'Narrow, aligned to top', 'wide' => 'Wider, centered beside the photo' ), 'wide' ),
				ipi_f( 'repeater', 'rows', 'Rows', array(
					'layout'       => 'block',
					'button_label' => 'Add Row',
					'sub_fields'   => array(
						ipi_f( 'text', 'heading', 'Heading' ),
						ipi_f( 'text', 'subheading', 'Subheading', array( 'instructions' => 'Wrap product names in {braces} for the gold color, e.g. With {Wealthbox}.' ) ),
						ipi_f_text( 'text', 'Text', 3 ),
						ipi_f_list(),
						ipi_f_image( 'image', 'Photo', array( 'instructions' => 'Leave empty to show a photo placeholder.', 'wrapper' => array( 'width' => 50 ) ) ),
						ipi_f( 'true_false', 'image_first', 'Photo on the left', array( 'ui' => 1, 'wrapper' => array( 'width' => 50 ) ) ),
					),
				) ),
				ipi_f_link( 'button', 'Button' ),
			),
		),
		'partner_band' => array(
			'label'      => 'Partner Band (two columns)',
			'sub_fields' => array(
				ipi_f_heading(),
				ipi_f_text(),
				ipi_f_link( 'button', 'Button' ),
				ipi_f( 'text', 'side_heading', 'Right column heading' ),
				ipi_f_text( 'side_text', 'Right column text', 3 ),
			),
		),
		'solution_cards' => array(
			'label'      => 'Other Solutions Cards',
			'sub_fields' => array(
				ipi_f_heading(),
				ipi_f( 'message', 'cards_note', '', array( 'message' => 'Lists the other pages under Solutions automatically, using each page’s hero photo and its Card tagline.' ) ),
			),
		),
		'page_hero' => array(
			'label'      => 'Page Title Band',
			'sub_fields' => array(
				ipi_f_heading(),
				ipi_f_text( 'lead', 'Lead text', 2 ),
			),
		),
		'connect' => array(
			'label'      => 'Contact Form + Details',
			'sub_fields' => array(
				ipi_f_heading(),
				ipi_f_text( 'text', 'Intro', 2 ),
				ipi_f( 'textarea', 'note', 'Note above the button', array( 'rows' => 2, 'new_lines' => '' ) ),
				ipi_f( 'message', 'connect_note', '', array( 'message' => 'Phone, email, address and office hours come from Site Settings → Contact. The “I am…” choices come from Site Settings → Forms.' ) ),
			),
		),
	);
}

add_action( 'acf/init', function () {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	$posts_page = array( 'param' => 'page_type', 'operator' => '!=', 'value' => 'posts_page' );

	ipi_add_group( 'ipi_page', 'Page Sections', array(
		ipi_f( 'flexible_content', 'sections', 'Sections', array(
			'button_label' => 'Add Section',
			'layouts'      => ipi_section_layouts(),
		) ),
	), array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'page' ), $posts_page ) ), array(
		'hide_on_screen' => array( 'the_content' ),
		'menu_order'     => 0,
	) );

	ipi_add_group( 'ipi_news', 'News & Insights Page', array(
		ipi_f_heading( 'news_heading', 'Title band heading' ),
		ipi_f_text( 'news_lead', 'Title band text', 2 ),
		ipi_f_heading( 'featured_heading', 'Featured story heading' ),
		ipi_f_heading( 'list_heading', 'Article list heading' ),
		ipi_f( 'message', 'news_help', '', array( 'message' => 'The featured story is the newest post marked “Stick to the top of the blog”, or the newest post if none is. Category buttons list every category that has posts.' ) ),
	), array( array( array( 'param' => 'page_type', 'operator' => '==', 'value' => 'posts_page' ) ) ), array( 'hide_on_screen' => array( 'the_content' ) ) );

	ipi_add_group( 'ipi_card', 'Solution Card', array(
		ipi_f( 'text', 'card_tagline', 'Card tagline', array( 'instructions' => 'Short line on the “Explore Other Solutions” cards, e.g. Make Powerful Decisions.' ) ),
		ipi_f_image( 'card_image', 'Card photo', array( 'instructions' => 'Optional. Defaults to this page’s hero photo.' ) ),
	), array( array(
		array( 'param' => 'post_type', 'operator' => '==', 'value' => 'page' ),
		array( 'param' => 'page_type', 'operator' => '==', 'value' => 'child' ),
	) ), array( 'position' => 'side', 'menu_order' => 1 ) );

	ipi_add_group( 'ipi_seo', 'Search Engine Description', array(
		ipi_f( 'textarea', 'meta_description', 'Meta description', array( 'rows' => 2, 'maxlength' => 170, 'instructions' => 'Shown in search results. About 150 characters.' ) ),
	), array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'page' ) ) ), array( 'menu_order' => 20 ) );

	ipi_add_group( 'ipi_post', 'Article Details', array(
		ipi_f( 'text', 'author_line', 'Author line', array( 'placeholder' => 'Jane Smith, CFP®, Director of Research', 'instructions' => 'Shown as “By …”. Leave empty to use the post author’s name.' ) ),
	), array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'post' ) ) ), array( 'position' => 'side' ) );

	ipi_add_group( 'ipi_opt', 'Site Settings', array(
		ipi_f( 'tab', 'tab_contact', 'Contact' ),
		ipi_f( 'text', 'phone', 'Phone' ),
		ipi_f( 'email', 'email', 'Email' ),
		ipi_f( 'textarea', 'address', 'Address', array( 'rows' => 2, 'new_lines' => '' ) ),
		ipi_f( 'url', 'map_link', 'Map link', array( 'instructions' => 'Leave empty to search Google Maps for the address.' ) ),
		ipi_f( 'text', 'hours', 'Office hours' ),
		ipi_f( 'url', 'linkedin', 'LinkedIn page' ),
		ipi_f( 'url', 'brokercheck', 'BrokerCheck link', array( 'default_value' => 'https://brokercheck.finra.org/' ) ),

		ipi_f( 'tab', 'tab_cta', 'Call to Action' ),
		ipi_f( 'message', 'cta_help', '', array( 'message' => 'The default photo band shown above the footer. A page’s Call to Action section can override any of these.' ) ),
		ipi_f_image( 'cta_image', 'Background photo' ),
		ipi_f_heading( 'cta_heading', 'Heading' ),
		ipi_f_text( 'cta_text', 'Text' ),
		ipi_f_link( 'cta_button', 'Button' ),

		ipi_f( 'tab', 'tab_forms', 'Forms' ),
		ipi_f( 'email', 'form_email', 'Send contact form messages to', array( 'instructions' => 'Defaults to the site admin email.' ) ),
		ipi_f( 'textarea', 'topics', '“I am…” choices', array( 'rows' => 4, 'new_lines' => '', 'instructions' => 'One per line as value : label. The value “advisor” is picked automatically by Find an Advisor buttons.' ) ),

		ipi_f( 'tab', 'tab_articles', 'Articles' ),
		ipi_f( 'textarea', 'article_disclosure', 'Article disclosure', array( 'rows' => 3, 'new_lines' => '', 'instructions' => 'Added to the end of every article. Confirm the wording with compliance.' ) ),

		ipi_f( 'tab', 'tab_footer', 'Footer & Disclosures' ),
		ipi_f_image( 'logo', 'Logo', array( 'instructions' => 'White logo for the navy header and footer. Leave empty to use the theme’s logo.svg.' ) ),
		ipi_f( 'textarea', 'firm_line', 'Firm statement', array( 'rows' => 2, 'new_lines' => '' ) ),
		ipi_f( 'repeater', 'disclosure_links', 'Disclosure documents', array(
			'layout'       => 'table',
			'button_label' => 'Add Document',
			'instructions' => 'Items without a link show as plain text until the document is uploaded.',
			'sub_fields'   => array(
				ipi_f( 'text', 'label', 'Label' ),
				ipi_f( 'url', 'url', 'Link' ),
			),
		) ),
		ipi_f( 'wysiwyg', 'legal', 'Legal text', array( 'tabs' => 'all', 'toolbar' => 'basic', 'media_upload' => 0 ) ),
	), array( array( array( 'param' => 'options_page', 'operator' => '==', 'value' => 'ipi-settings' ) ) ) );
} );
