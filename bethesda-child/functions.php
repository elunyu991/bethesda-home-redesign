<?php
/**
 * Bethesda Child functions.
 *
 * Home page restyle only. No database writes, no content edits,
 * no changes to the parent theme files.
 *
 * @package Bethesda_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enqueue parent stylesheet, Google Fonts, and the home page assets.
 */
function bethesda_child_enqueue_assets() {
	$version = '1.2.1';

	// Parent stylesheet.
	if ( function_exists( 'get_template_directory_uri' ) ) {
		$parent_style = 'bethesda-parent-style';
		wp_enqueue_style(
			$parent_style,
			get_template_directory_uri() . '/style.css',
			array(),
			$version
		);
	}

	// Google Fonts used by the redesign.
	wp_enqueue_style(
		'bethesda-child-fonts',
		'https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&family=Raleway:wght@400;500;600;700&display=swap',
		array(),
		null
	);

	// Child theme assets: home page only.
	if ( function_exists( 'is_front_page' ) && is_front_page() ) {
		wp_enqueue_style(
			'bethesda-child-home',
			get_stylesheet_directory_uri() . '/assets/css/home.css',
			array(),
			$version
		);
		wp_enqueue_script(
			'bethesda-child-home',
			get_stylesheet_directory_uri() . '/assets/js/home.js',
			array(),
			$version,
			true
		);
	}
}
add_action( 'wp_enqueue_scripts', 'bethesda_child_enqueue_assets' );

/**
 * Add a body class on the home page only.
 *
 * @param array $classes Body classes.
 * @return array
 */
function bethesda_child_body_class( $classes ) {
	if ( function_exists( 'is_front_page' ) && is_front_page() ) {
		$classes[] = 'bhs-home';
	}
	return $classes;
}
add_filter( 'body_class', 'bethesda_child_body_class' );

/**
 * Build a link to a page by slug, with a safe fallback.
 *
 * @param string $slug     Page slug, for example 'maternity'.
 * @param string $fallback Fallback page slug.
 * @return string
 */
function bethesda_child_page_url( $slug, $fallback = 'contact' ) {
	if ( function_exists( 'get_page_by_path' ) && function_exists( 'get_permalink' ) ) {
		$page = get_page_by_path( $slug );
		if ( $page ) {
			return get_permalink( $page );
		}
		$fallback_page = get_page_by_path( $fallback );
		if ( $fallback_page ) {
			return get_permalink( $fallback_page );
		}
	}
	if ( function_exists( 'home_url' ) ) {
		return home_url( '/' . trim( $fallback, '/' ) . '/' );
	}
	return '/';
}

/**
 * Return true if the page slug exists on the site.
 *
 * @param string $slug Page slug.
 * @return bool
 */
function bethesda_child_page_exists( $slug ) {
	if ( function_exists( 'get_page_by_path' ) ) {
		return (bool) get_page_by_path( $slug );
	}
	return false;
}

/**
 * Print the header menu. Uses a real WordPress menu if a location is set.
 * Else prints a simple fallback menu with real site links.
 */
function bethesda_child_header_menu() {
	$output      = '';
	$locations   = function_exists( 'get_nav_menu_locations' ) ? get_nav_menu_locations() : array();
	$candidates  = array( 'primary', 'main-menu', 'menu-1', 'header', 'main_menu', 'main' );

	if ( is_array( $locations ) ) {
		foreach ( $candidates as $location ) {
			if ( ! empty( $locations[ $location ] ) && function_exists( 'wp_nav_menu' ) ) {
				$output = wp_nav_menu(
					array(
						'theme_location' => $location,
						'container'      => false,
						'menu_class'     => 'bhs-menu',
						'echo'           => false,
						'fallback_cb'    => false,
						'depth'          => 2,
					)
				);
				break;
			}
		}
	}

	if ( '' === $output ) {
		$links = array(
			__( 'Home', 'bethesda-child' )       => function_exists( 'home_url' ) ? home_url( '/' ) : '/',
			__( 'About Us', 'bethesda-child' )   => bethesda_child_page_url( 'about-bethesda' ),
			__( 'Services', 'bethesda-child' )   => '#services',
			__( 'Contact', 'bethesda-child' )    => bethesda_child_page_url( 'contact' ),
		);
		$output .= '<ul class="bhs-menu">';
		$first   = true;
		foreach ( $links as $label => $url ) {
			$class   = $first ? ' class="bhs-on"' : '';
			$output .= '<li' . $class . '><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
			$first   = false;
		}
		$output .= '</ul>';
	}

	echo $output; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_nav_menu escapes its own output; fallback is escaped above.
}

/**
 * Print a small inline SVG icon.
 *
 * @param string $name Icon name.
 */
function bethesda_child_icon( $name ) {
	$icons = array(
		'phone'   => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3 19.5 19.5 0 0 1-6-6 19.8 19.8 0 0 1-3-8.7A2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.2a2 2 0 0 1 2.1-.5c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/>',
		'mail'    => '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/>',
		'pin'     => '<path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0z"/><circle cx="12" cy="10" r="3"/>',
		'plus'    => '<path d="M12 2v20M2 12h20"/>',
		'calendar'=> '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>',
		'arrow'   => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'clock'   => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
		'heart'   => '<path d="M12 21s-7-4.4-9.5-8.5C.6 8.9 2.4 5 6 5c2 0 3.5 1 4.5 2.5C11.5 6 13 5 15 5c3.6 0 5.4 3.9 3.5 7.5C19 16.6 12 21 12 21z"/>',
		'pulse'   => '<path d="M3 14h4l2-8 4 16 2-8h6"/>',
		'tooth'   => '<path d="M12 5.5C10 3.5 6 3 4.5 6c-1.6 3.3 1 8.5 7.5 15 6.5-6.5 9.1-11.7 7.5-15C18 3 14 3.5 12 5.5z"/>',
		'surgery' => '<path d="M8 3v6a4 4 0 0 0 8 0V3"/><path d="M12 13v8"/><path d="M9 21h6"/>',
		'med'     => '<path d="M19 14c1.5-1.5 2-4 2-6a8 8 0 1 0-16 0c0 2 .5 4.5 2 6"/><path d="M12 14v7M8 21h8"/>',
		'physio'  => '<circle cx="12" cy="5" r="2.5"/><path d="M9 21l1.5-6L8 13V9a3 3 0 0 1 3-2h2a3 3 0 0 1 3 2v4l-2.5 2 1.5 6"/>',
		'vaccine' => '<path d="M12 2c2.5 3.5 5 6.5 5 10a5 5 0 0 1-10 0c0-1.5.5-2.8 1.2-4"/><path d="M9 13h6M12 10v6"/>',
		'shield'  => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/>',
		'cross'   => '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M12 9v6M9 12h6"/>',
		'news'    => '<path d="M4 4h16v16H4z"/><path d="M8 8h8M8 12h8M8 16h5"/>',
		'quote'   => '<path d="M9 7H5v4h4v1c0 2-1 3-3 4M19 7h-4v4h4v1c0 2-1 3-3 4"/>',
	);

	if ( ! isset( $icons[ $name ] ) ) {
		return;
	}

	echo '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" focusable="false">' . $icons[ $name ] . '</svg>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Fixed SVG markup above.
}

/**
 * Default text for the home page Customizer settings.
 *
 * @return array
 */
function bethesda_child_home_defaults() {
	$defaults = array(
		// Hero slideshow. Slide 1 keeps the current hero text. Photo 0 = use the built-in sample photo.
		'bhs_hero1_photo'      => 0,
		'bhs_hero1_label'      => __( 'Trusted Healthcare in Soroti', 'bethesda-child' ),
		'bhs_hero1_headline'   => __( 'Your health,<br>in <em>caring</em> hands.', 'bethesda-child' ),
		'bhs_hero1_text'       => __( 'Bethesda Hospital Soroti offers quality medical care close to home. From maternity and surgery to dental and physiotherapy, our team is here for you and your family.', 'bethesda-child' ),
		'bhs_hero1_button'     => __( 'Book Appointment', 'bethesda-child' ),
		'bhs_hero1_link'       => bethesda_child_page_url( 'request-an-appointment' ),

		'bhs_hero2_photo'      => 0,
		'bhs_hero2_label'      => __( 'Maternity and Child Care', 'bethesda-child' ),
		'bhs_hero2_headline'   => __( 'Safe care for <em>mother</em> and baby.', 'bethesda-child' ),
		'bhs_hero2_text'       => __( 'Antenatal care, safe delivery and postnatal support, close to home.', 'bethesda-child' ),
		'bhs_hero2_button'     => __( 'Explore Maternity', 'bethesda-child' ),
		'bhs_hero2_link'       => bethesda_child_page_url( 'maternity' ),

		'bhs_hero3_photo'      => 0,
		'bhs_hero3_label'      => __( 'Open Every Day', 'bethesda-child' ),
		'bhs_hero3_headline'   => __( 'Here for you, <em>day and night</em>.', 'bethesda-child' ),
		'bhs_hero3_text'       => __( 'Outpatient and emergency services are open 24 hours a day, every day.', 'bethesda-child' ),
		'bhs_hero3_button'     => __( 'Request an Appointment', 'bethesda-child' ),
		'bhs_hero3_link'       => bethesda_child_page_url( 'request-an-appointment' ),

		'bhs_hero4_photo'      => 0,
		'bhs_hero4_label'      => __( 'Ambulance and Outreach', 'bethesda-child' ),
		'bhs_hero4_headline'   => __( 'Help that <em>reaches</em> you.', 'bethesda-child' ),
		'bhs_hero4_text'       => __( 'Our ambulance line is on call day and night. Call +256 704 088 128.', 'bethesda-child' ),
		'bhs_hero4_button'     => __( 'Call Ambulance', 'bethesda-child' ),
		'bhs_hero4_link'       => 'tel:+256704088128',

		// Announcement bar.
		'bhs_announce_text'    => __( 'New ultrasound machine in maternity, January 2027', 'bethesda-child' ),
		'bhs_announce_date'    => __( 'January 2027', 'bethesda-child' ),
		'bhs_announce_link'    => '',

		// Stats band. Facts from the live About page; confirm they are still true.
		'bhs_stat1_value'      => '24/7',
		'bhs_stat1_label'      => __( 'Emergency and outpatient services open', 'bethesda-child' ),
		'bhs_stat2_value'      => '45+',
		'bhs_stat2_label'      => __( 'Professional staff', 'bethesda-child' ),
		'bhs_stat3_value'      => '56',
		'bhs_stat3_label'      => __( 'Inpatient beds', 'bethesda-child' ),
		'bhs_stat4_value'      => __( 'Ambulance', 'bethesda-child' ),
		'bhs_stat4_label'      => __( 'On call, day and night', 'bethesda-child' ),

		// Latest news.
		'bhs_news_title'       => __( 'Latest news and updates', 'bethesda-child' ),
		'bhs_news_all_url'     => '',

		// Fallback updates, shown only when there are no posts.
		'bhs_update1_date'     => __( 'Every Monday', 'bethesda-child' ),
		'bhs_update1_title'    => __( 'Free immunization for children', 'bethesda-child' ),
		'bhs_update1_text'     => __( 'Free immunization for children is offered every Monday, with support from Soroti City and the Ministry of Health.', 'bethesda-child' ),
		'bhs_update1_link'     => bethesda_child_page_url( 'anc-family-planning' ),
		'bhs_update2_date'     => __( 'Open 24 hours', 'bethesda-child' ),
		'bhs_update2_title'    => __( 'Outpatient and emergency services open every day', 'bethesda-child' ),
		'bhs_update2_text'     => __( 'Doctors attend to outpatients and inpatients day and night, every day of the week.', 'bethesda-child' ),
		'bhs_update2_link'     => bethesda_child_page_url( 'outpatient' ),
		'bhs_update3_date'     => __( 'Anytime', 'bethesda-child' ),
		'bhs_update3_title'    => __( 'Ambulance on call', 'bethesda-child' ),
		'bhs_update3_text'     => __( 'Call +256 704 088 128 any time for ambulance support.', 'bethesda-child' ),
		'bhs_update3_link'     => bethesda_child_page_url( 'ambulance' ),

		// Events (sample text to replace).
		'bhs_event1_day'       => '04',
		'bhs_event1_month'     => __( 'Feb', 'bethesda-child' ),
		'bhs_event1_title'     => __( 'Health day (sample)', 'bethesda-child' ),
		'bhs_event1_place'     => __( 'Bethesda Hospital Soroti (sample)', 'bethesda-child' ),
		'bhs_event1_text'      => __( 'Sample card. Replace with a real hospital event or health day.', 'bethesda-child' ),
		'bhs_event1_link'      => '',
		'bhs_event2_day'       => '08',
		'bhs_event2_month'     => __( 'Mar', 'bethesda-child' ),
		'bhs_event2_title'     => __( 'Health talk (sample)', 'bethesda-child' ),
		'bhs_event2_place'     => __( 'Bethesda Hospital Soroti (sample)', 'bethesda-child' ),
		'bhs_event2_text'      => __( 'Sample card. Replace with a real hospital event or health day.', 'bethesda-child' ),
		'bhs_event2_link'      => '',
		'bhs_event3_day'       => '12',
		'bhs_event3_month'     => __( 'May', 'bethesda-child' ),
		'bhs_event3_title'     => __( 'Community outreach (sample)', 'bethesda-child' ),
		'bhs_event3_place'     => __( 'Soroti (sample)', 'bethesda-child' ),
		'bhs_event3_text'      => __( 'Sample card. Replace with a real hospital event or health day.', 'bethesda-child' ),
		'bhs_event3_link'      => '',

		// Team. Names, roles and photos come from the live home page "Our Team" row.
		// Photo 0 = use the built-in team photo in assets/img/.
		'bhs_team1_name'       => __( 'Sarah Amayo', 'bethesda-child' ),
		'bhs_team1_role'       => __( 'Nurse', 'bethesda-child' ),
		'bhs_team1_photo'      => 0,
		'bhs_team2_name'       => __( 'Stella Asima', 'bethesda-child' ),
		'bhs_team2_role'       => __( 'Nurse', 'bethesda-child' ),
		'bhs_team2_photo'      => 0,
		'bhs_team3_name'       => __( 'Mr Emmanuel Wamala', 'bethesda-child' ),
		'bhs_team3_role'       => __( 'Accountant', 'bethesda-child' ),
		'bhs_team3_photo'      => 0,
		'bhs_team4_name'       => __( 'Ms Diana Agwang', 'bethesda-child' ),
		'bhs_team4_role'       => __( 'Human Resource / Finance Manager', 'bethesda-child' ),
		'bhs_team4_photo'      => 0,

		// Patient voices (example text to replace with real, consented words).
		'bhs_voice1_quote'     => __( 'Example text: the nurses were kind and explained my care clearly. Replace this with a real patient quote, used with permission.', 'bethesda-child' ),
		'bhs_voice1_name'      => __( 'Patient, maternity ward (example)', 'bethesda-child' ),
		'bhs_voice2_quote'     => __( 'Example text: I was seen on time and the staff treated me with respect. Replace this with a real patient quote, used with permission.', 'bethesda-child' ),
		'bhs_voice2_name'      => __( 'Patient, outpatient clinic (example)', 'bethesda-child' ),
		'bhs_voice3_quote'     => __( 'Example text: My child received good care and I felt supported. Replace this with a real patient quote, used with permission.', 'bethesda-child' ),
		'bhs_voice3_name'      => __( 'Parent, children\'s clinic (example)', 'bethesda-child' ),

		// Insurance partners. Names read from the logos on the live page.
		'bhs_insurance_text'   => __( 'We work with a range of insurance partners.', 'bethesda-child' ),
		'bhs_insurance_names'  => 'AAR, ICEA, UAP, Sanlam, Prudential, Liberty, Jubilee, Henner, Britam Uganda, MSH International, International Medical Link, Case Medinsurance',

		// Visiting hours and location.
		'bhs_hours_main'       => __( 'Outpatient and emergency services are open 24 hours a day, every day.', 'bethesda-child' ),
		'bhs_hours_visiting'   => __( 'Placeholder: visiting hours are not published on the current site. Set the real visiting hours here.', 'bethesda-child' ),
		'bhs_maps_url'         => 'https://www.google.com/maps/search/?api=1&query=Bethesda%20Hospital%20Soroti%2C%20Serere%20Road%2C%20Soroti',
	);
	return $defaults;
}

/**
 * Read a home page theme mod, with its default.
 *
 * @param string $key Setting name.
 * @return string
 */
function bethesda_child_mod( $key ) {
	$defaults = bethesda_child_home_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	if ( function_exists( 'get_theme_mod' ) ) {
		return get_theme_mod( $key, $default );
	}
	return $default;
}

/**
 * Make initials from a name, for the team avatar circle.
 *
 * @param string $name Person name.
 * @return string
 */
function bethesda_child_initials( $name ) {
	$skip    = array( 'dr', 'mr', 'mrs', 'ms', 'prof', 'rev' );
	$words   = preg_split( '/\s+/', trim( (string) $name ) );
	$letters = array();
	if ( is_array( $words ) ) {
		foreach ( $words as $word ) {
			$word = preg_replace( '/[^\p{L}]/u', '', $word );
			if ( '' === $word || in_array( strtolower( $word ), $skip, true ) ) {
				continue;
			}
			if ( function_exists( 'mb_substr' ) && function_exists( 'mb_strtoupper' ) ) {
				$letters[] = mb_strtoupper( mb_substr( $word, 0, 1 ) );
			} else {
				$letters[] = strtoupper( substr( $word, 0, 1 ) );
			}
		}
	}
	if ( empty( $letters ) ) {
		return 'B';
	}
	return implode( '', array_slice( $letters, 0, 2 ) );
}

/**
 * Allow only a line break and an emphasis tag in a hero headline.
 *
 * @param string $value Raw headline.
 * @return string
 */
function bethesda_child_sanitize_hero_headline( $value ) {
	return wp_kses(
		(string) $value,
		array(
			'br' => array(),
			'em' => array(),
		)
	);
}

/**
 * File addresses of the built-in sample hero photos.
 *
 * @return array Slide number => photo address.
 */
function bethesda_child_hero_sample_urls() {
	$base = get_stylesheet_directory_uri() . '/assets/img/';
	return array(
		1 => $base . 'hero.jpg',
		2 => $base . 'hero-2.jpg',
		3 => $base . 'hero-3.jpg',
		4 => $base . 'hero-4.jpg',
	);
}

/**
 * Get one hero slide photo. Uses the media library photo when set,
 * else the built-in sample photo.
 *
 * @param int $index Slide number (1 to 4).
 * @return array Photo address and a flag that says it is a sample photo.
 */
function bethesda_child_hero_photo( $index ) {
	$index   = (int) $index;
	$samples = bethesda_child_hero_sample_urls();
	$sample  = isset( $samples[ $index ] ) ? $samples[ $index ] : $samples[1];
	$id      = absint( bethesda_child_mod( 'bhs_hero' . $index . '_photo' ) );

	if ( $id && function_exists( 'wp_get_attachment_image_url' ) ) {
		$url = wp_get_attachment_image_url( $id, 'full' );
		if ( $url ) {
			return array(
				'url'    => $url,
				'sample' => ( 0 === strpos( $url, get_stylesheet_directory_uri() . '/assets/img/hero' ) ),
			);
		}
	}

	return array(
		'url'    => $sample,
		'sample' => true,
	);
}

/**
 * File addresses of the built-in team photos.
 *
 * @return array Staff number => photo address.
 */
function bethesda_child_team_sample_urls() {
	$base = get_stylesheet_directory_uri() . '/assets/img/';
	return array(
		1 => $base . 'team-1.jpg',
		2 => $base . 'team-2.jpg',
		3 => $base . 'team-3.jpg',
		4 => $base . 'team-4.jpg',
	);
}

/**
 * Get one team photo. Uses the media library photo when set,
 * else the built-in team photo.
 *
 * @param int $index Staff number (1 to 4).
 * @return string Photo address, or empty string.
 */
function bethesda_child_team_photo( $index ) {
	$index   = (int) $index;
	$samples = bethesda_child_team_sample_urls();
	$sample  = isset( $samples[ $index ] ) ? $samples[ $index ] : '';
	$id      = absint( bethesda_child_mod( 'bhs_team' . $index . '_photo' ) );

	if ( $id && function_exists( 'wp_get_attachment_image_url' ) ) {
		$url = wp_get_attachment_image_url( $id, 'medium' );
		if ( ! $url ) {
			$url = wp_get_attachment_image_url( $id, 'full' );
		}
		if ( $url ) {
			return $url;
		}
	}

	return $sample;
}

/**
 * Add the home page settings to the WordPress Customizer.
 *
 * @param WP_Customize_Manager $wp_customize Customizer object.
 */
function bethesda_child_customize_register( $wp_customize ) {
	$defaults = bethesda_child_home_defaults();

	$wp_customize->add_panel(
		'bhs_home_panel',
		array(
			'title'       => __( 'Bethesda Home Page', 'bethesda-child' ),
			'description' => __( 'Text for the new home page sections. Change a field and the home page updates.', 'bethesda-child' ),
			'priority'    => 30,
		)
	);

	// Hero slideshow: 4 slides. Each slide has a photo from the media library and its own text.
	$hero_priority = 4;
	for ( $n = 1; $n <= 4; $n++ ) {
		$section_id = 'bhs_sec_hero' . $n;
		$wp_customize->add_section(
			$section_id,
			array(
				/* translators: %d: slide number. */
				'title'       => sprintf( __( 'Hero slide %d', 'bethesda-child' ), $n ),
				'panel'       => 'bhs_home_panel',
				'description' => __( 'A full-width background photo with a small label, a headline, one line of text and one button. Use a wide (landscape) photo, at least 1600 pixels wide.', 'bethesda-child' ),
				'priority'    => $hero_priority,
			)
		);
		$hero_priority += 1;

		$photo_key = 'bhs_hero' . $n . '_photo';
		$wp_customize->add_setting(
			$photo_key,
			array(
				'default'           => isset( $defaults[ $photo_key ] ) ? $defaults[ $photo_key ] : 0,
				'sanitize_callback' => 'absint',
				'transport'         => 'refresh',
			)
		);
		if ( class_exists( 'WP_Customize_Media_Control' ) ) {
			$wp_customize->add_control(
				new WP_Customize_Media_Control(
					$wp_customize,
					$photo_key,
					array(
						/* translators: %d: slide number. */
						'label'       => sprintf( __( 'Slide %d: background photo', 'bethesda-child' ), $n ),
						'description' => __( 'Choose a photo from the media library. Leave empty to use the built-in sample photo.', 'bethesda-child' ),
						'section'     => $section_id,
						'mime_type'   => 'image',
						'priority'    => 10,
					)
				)
			);
		}

		$hero_fields          = array(
			'label'    => array( 'text', __( 'Small label above the headline', 'bethesda-child' ) ),
			'headline' => array( 'headline', __( 'Headline', 'bethesda-child' ) ),
			'text'     => array( 'textarea', __( 'One short line of text', 'bethesda-child' ) ),
			'button'   => array( 'text', __( 'Button text', 'bethesda-child' ) ),
			'link'     => array( 'url', __( 'Button link', 'bethesda-child' ) ),
		);
		$hero_control_priority = 20;
		foreach ( $hero_fields as $suffix => $field ) {
			$key      = 'bhs_hero' . $n . '_' . $suffix;
			$type     = $field[0];
			$sanitize = 'sanitize_text_field';
			if ( 'textarea' === $type ) {
				$sanitize = 'sanitize_textarea_field';
			} elseif ( 'url' === $type ) {
				$sanitize = 'esc_url_raw';
			} elseif ( 'headline' === $type ) {
				$sanitize = 'bethesda_child_sanitize_hero_headline';
				$type     = 'text';
			}
			$wp_customize->add_setting(
				$key,
				array(
					'default'           => isset( $defaults[ $key ] ) ? $defaults[ $key ] : '',
					'sanitize_callback' => $sanitize,
					'transport'         => 'refresh',
				)
			);
			$wp_customize->add_control(
				$key,
				array(
					'label'       => $field[1],
					'description' => ( 'headline' === $suffix ) ? __( 'Type <br> for a new line. Put <em>word</em> around one word to show it in lime green.', 'bethesda-child' ) : '',
					'section'     => $section_id,
					'type'        => $type,
					'priority'    => $hero_control_priority,
				)
			);
			$hero_control_priority += 10;
		}
	}

	$groups = array(
		'bhs_sec_announce'  => array(
			'title'  => __( 'Announcement bar (What\'s new)', 'bethesda-child' ),
			'fields' => array(
				'bhs_announce_text' => array( 'text', __( 'Short message', 'bethesda-child' ) ),
				'bhs_announce_date' => array( 'text', __( 'Small date or label (for example January 2027)', 'bethesda-child' ) ),
				'bhs_announce_link' => array( 'url', __( 'Link (optional)', 'bethesda-child' ) ),
			),
		),
		'bhs_sec_stats'     => array(
			'title'  => __( 'Stats band', 'bethesda-child' ),
			'fields' => array(
				'bhs_stat1_value' => array( 'text', __( 'Stat 1: big word or number', 'bethesda-child' ) ),
				'bhs_stat1_label' => array( 'text', __( 'Stat 1: small label', 'bethesda-child' ) ),
				'bhs_stat2_value' => array( 'text', __( 'Stat 2: big word or number', 'bethesda-child' ) ),
				'bhs_stat2_label' => array( 'text', __( 'Stat 2: small label', 'bethesda-child' ) ),
				'bhs_stat3_value' => array( 'text', __( 'Stat 3: big word or number', 'bethesda-child' ) ),
				'bhs_stat3_label' => array( 'text', __( 'Stat 3: small label', 'bethesda-child' ) ),
				'bhs_stat4_value' => array( 'text', __( 'Stat 4: big word or number', 'bethesda-child' ) ),
				'bhs_stat4_label' => array( 'text', __( 'Stat 4: small label', 'bethesda-child' ) ),
			),
		),
		'bhs_sec_news'      => array(
			'title'  => __( 'Latest news and fallback updates', 'bethesda-child' ),
			'fields' => array(
				'bhs_news_title'   => array( 'text', __( 'Section title', 'bethesda-child' ) ),
				'bhs_news_all_url' => array( 'url', __( 'All news link (leave empty to use the newsletter page)', 'bethesda-child' ) ),
				'bhs_update1_date' => array( 'text', __( 'Fallback update 1: date or label', 'bethesda-child' ) ),
				'bhs_update1_title' => array( 'text', __( 'Fallback update 1: title', 'bethesda-child' ) ),
				'bhs_update1_text' => array( 'textarea', __( 'Fallback update 1: short text', 'bethesda-child' ) ),
				'bhs_update1_link' => array( 'url', __( 'Fallback update 1: link (optional)', 'bethesda-child' ) ),
				'bhs_update2_date' => array( 'text', __( 'Fallback update 2: date or label', 'bethesda-child' ) ),
				'bhs_update2_title' => array( 'text', __( 'Fallback update 2: title', 'bethesda-child' ) ),
				'bhs_update2_text' => array( 'textarea', __( 'Fallback update 2: short text', 'bethesda-child' ) ),
				'bhs_update2_link' => array( 'url', __( 'Fallback update 2: link (optional)', 'bethesda-child' ) ),
				'bhs_update3_date' => array( 'text', __( 'Fallback update 3: date or label', 'bethesda-child' ) ),
				'bhs_update3_title' => array( 'text', __( 'Fallback update 3: title', 'bethesda-child' ) ),
				'bhs_update3_text' => array( 'textarea', __( 'Fallback update 3: short text', 'bethesda-child' ) ),
				'bhs_update3_link' => array( 'url', __( 'Fallback update 3: link (optional)', 'bethesda-child' ) ),
			),
		),
		'bhs_sec_events'    => array(
			'title'  => __( 'Upcoming events and health days', 'bethesda-child' ),
			'fields' => array(
				'bhs_event1_day'   => array( 'text', __( 'Event 1: day (for example 04)', 'bethesda-child' ) ),
				'bhs_event1_month' => array( 'text', __( 'Event 1: month (for example Feb)', 'bethesda-child' ) ),
				'bhs_event1_title' => array( 'text', __( 'Event 1: title', 'bethesda-child' ) ),
				'bhs_event1_place' => array( 'text', __( 'Event 1: place', 'bethesda-child' ) ),
				'bhs_event1_text'  => array( 'textarea', __( 'Event 1: one line', 'bethesda-child' ) ),
				'bhs_event1_link'  => array( 'url', __( 'Event 1: link (optional)', 'bethesda-child' ) ),
				'bhs_event2_day'   => array( 'text', __( 'Event 2: day', 'bethesda-child' ) ),
				'bhs_event2_month' => array( 'text', __( 'Event 2: month', 'bethesda-child' ) ),
				'bhs_event2_title' => array( 'text', __( 'Event 2: title', 'bethesda-child' ) ),
				'bhs_event2_place' => array( 'text', __( 'Event 2: place', 'bethesda-child' ) ),
				'bhs_event2_text'  => array( 'textarea', __( 'Event 2: one line', 'bethesda-child' ) ),
				'bhs_event2_link'  => array( 'url', __( 'Event 2: link (optional)', 'bethesda-child' ) ),
				'bhs_event3_day'   => array( 'text', __( 'Event 3: day', 'bethesda-child' ) ),
				'bhs_event3_month' => array( 'text', __( 'Event 3: month', 'bethesda-child' ) ),
				'bhs_event3_title' => array( 'text', __( 'Event 3: title', 'bethesda-child' ) ),
				'bhs_event3_place' => array( 'text', __( 'Event 3: place', 'bethesda-child' ) ),
				'bhs_event3_text'  => array( 'textarea', __( 'Event 3: one line', 'bethesda-child' ) ),
				'bhs_event3_link'  => array( 'url', __( 'Event 3: link (optional)', 'bethesda-child' ) ),
			),
		),
		'bhs_sec_team'      => array(
			'title'  => __( 'Meet our team', 'bethesda-child' ),
			'fields' => array(
				'bhs_team1_name'  => array( 'text', __( 'Staff 1: name', 'bethesda-child' ) ),
				'bhs_team1_role'  => array( 'text', __( 'Staff 1: role', 'bethesda-child' ) ),
				'bhs_team2_name'  => array( 'text', __( 'Staff 2: name', 'bethesda-child' ) ),
				'bhs_team2_role'  => array( 'text', __( 'Staff 2: role', 'bethesda-child' ) ),
				'bhs_team3_name'  => array( 'text', __( 'Staff 3: name', 'bethesda-child' ) ),
				'bhs_team3_role'  => array( 'text', __( 'Staff 3: role', 'bethesda-child' ) ),
				'bhs_team4_name'  => array( 'text', __( 'Staff 4: name', 'bethesda-child' ) ),
				'bhs_team4_role'  => array( 'text', __( 'Staff 4: role', 'bethesda-child' ) ),
			),
		),
		'bhs_sec_voices'    => array(
			'title'  => __( 'Patient voices', 'bethesda-child' ),
			'fields' => array(
				'bhs_voice1_quote' => array( 'textarea', __( 'Quote 1: words', 'bethesda-child' ) ),
				'bhs_voice1_name'  => array( 'text', __( 'Quote 1: name or ward', 'bethesda-child' ) ),
				'bhs_voice2_quote' => array( 'textarea', __( 'Quote 2: words', 'bethesda-child' ) ),
				'bhs_voice2_name'  => array( 'text', __( 'Quote 2: name or ward', 'bethesda-child' ) ),
				'bhs_voice3_quote' => array( 'textarea', __( 'Quote 3: words', 'bethesda-child' ) ),
				'bhs_voice3_name'  => array( 'text', __( 'Quote 3: name or ward', 'bethesda-child' ) ),
			),
		),
		'bhs_sec_insurance' => array(
			'title'  => __( 'Insurance partners band', 'bethesda-child' ),
			'fields' => array(
				'bhs_insurance_text'  => array( 'text', __( 'One line about insurance partners', 'bethesda-child' ) ),
				'bhs_insurance_names' => array( 'textarea', __( 'Partner names (comma separated)', 'bethesda-child' ) ),
			),
		),
		'bhs_sec_visit'     => array(
			'title'  => __( 'Visiting hours and location', 'bethesda-child' ),
			'fields' => array(
				'bhs_hours_main'     => array( 'textarea', __( 'Opening hours', 'bethesda-child' ) ),
				'bhs_hours_visiting' => array( 'textarea', __( 'Visiting hours', 'bethesda-child' ) ),
				'bhs_maps_url'       => array( 'url', __( 'Open in Google Maps link', 'bethesda-child' ) ),
			),
		),
	);

	$section_priority = 10;
	foreach ( $groups as $section_id => $group ) {
		$wp_customize->add_section(
			$section_id,
			array(
				'title'    => $group['title'],
				'panel'    => 'bhs_home_panel',
				'priority' => $section_priority,
			)
		);
		$section_priority += 10;

		$control_priority = 10;
		foreach ( $group['fields'] as $key => $field ) {
			$type     = $field[0];
			$label    = $field[1];
			$sanitize = 'sanitize_text_field';
			if ( 'textarea' === $type ) {
				$sanitize = 'sanitize_textarea_field';
			} elseif ( 'url' === $type ) {
				$sanitize = 'esc_url_raw';
			}

			$wp_customize->add_setting(
				$key,
				array(
					'default'           => isset( $defaults[ $key ] ) ? $defaults[ $key ] : '',
					'sanitize_callback' => $sanitize,
					'transport'         => 'refresh',
				)
			);
			$wp_customize->add_control(
				$key,
				array(
					'label'    => $label,
					'section'  => $section_id,
					'type'     => $type,
					'priority' => $control_priority,
				)
			);
			$control_priority += 10;
		}
	}

	// Team photos: one Media Library control for each staff card.
	for ( $n = 1; $n <= 4; $n++ ) {
		$photo_key = 'bhs_team' . $n . '_photo';
		$wp_customize->add_setting(
			$photo_key,
			array(
				'default'           => isset( $defaults[ $photo_key ] ) ? $defaults[ $photo_key ] : 0,
				'sanitize_callback' => 'absint',
				'transport'         => 'refresh',
			)
		);
		if ( class_exists( 'WP_Customize_Media_Control' ) ) {
			$wp_customize->add_control(
				new WP_Customize_Media_Control(
					$wp_customize,
					$photo_key,
					array(
						/* translators: %d: staff number. */
						'label'       => sprintf( __( 'Staff %d: photo', 'bethesda-child' ), $n ),
						'description' => __( 'Choose a photo from the media library. Leave empty to use the built-in team photo.', 'bethesda-child' ),
						'section'     => 'bhs_sec_team',
						'mime_type'   => 'image',
						'priority'    => 10 + ( ( $n - 1 ) * 20 ) + 15,
					)
				)
			);
		}
	}
}
add_action( 'customize_register', 'bethesda_child_customize_register' );
