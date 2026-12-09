<?php
/**
 * Home page: built from sections. Content comes from the "Prima pagină" fields.
 * Styles: src/scss/pages/_front-page.scss + each section's own file.
 *
 * @package Boilerplate
 */

defined( 'ABSPATH' ) || exit;

get_header();

boilerplate_section(
	'hero',
	array(
		'title'        => boilerplate_field( 'hero_title' ) ?: get_bloginfo( 'name' ),
		'text'         => boilerplate_field( 'hero_text' ) ?: get_bloginfo( 'description' ),
		'image'        => boilerplate_field( 'hero_image' ),
		'image_mobile' => boilerplate_field( 'hero_image_mobile' ),
		'button'       => boilerplate_field( 'hero_button' ),
		'video'        => boilerplate_field( 'hero_video' ),
		'video_small'  => boilerplate_field( 'hero_video_small' ),
	)
);

boilerplate_section(
	'services',
	array(
		'title' => boilerplate_field( 'services_title' ),
		'items' => boilerplate_field( 'services_items' ) ?: array(),
	)
);

boilerplate_section(
	'cta',
	array(
		'title'  => boilerplate_field( 'cta_title' ),
		'text'   => boilerplate_field( 'cta_text' ),
		'button' => boilerplate_field( 'cta_button' ),
	)
);

get_footer();
