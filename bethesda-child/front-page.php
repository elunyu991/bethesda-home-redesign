<?php
/**
 * Home page template for the Bethesda Child theme.
 *
 * Restyles the home page only, using the approved redesign mockup.
 * All other pages use the parent theme templates.
 *
 * @package Bethesda_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$bhs_email     = 'info@bethesdahospitalsoroti.com';
$bhs_phone     = '+256 788 162 685';
$bhs_phone_raw = '+256788162685';
$bhs_amb       = '+256 704 088 128';
$bhs_amb_raw   = '+256704088128';

$bhs_book_url = bethesda_child_page_url( 'request-an-appointment' );

// Editable home page content from the Customizer (Appearance > Customize).
// Hero slideshow: up to 4 slides, each with its own photo and text.
$bhs_hero_slides = array();
for ( $bhs_i = 1; $bhs_i <= 4; $bhs_i++ ) {
	$bhs_h_label = bethesda_child_mod( 'bhs_hero' . $bhs_i . '_label' );
	$bhs_h_head  = bethesda_child_mod( 'bhs_hero' . $bhs_i . '_headline' );
	$bhs_h_text  = bethesda_child_mod( 'bhs_hero' . $bhs_i . '_text' );
	$bhs_h_btn   = bethesda_child_mod( 'bhs_hero' . $bhs_i . '_button' );
	$bhs_h_link  = bethesda_child_mod( 'bhs_hero' . $bhs_i . '_link' );
	if ( '' === trim( $bhs_h_label ) && '' === trim( $bhs_h_head ) && '' === trim( $bhs_h_text ) ) {
		continue;
	}
	$bhs_h_photo        = bethesda_child_hero_photo( $bhs_i );
	$bhs_hero_slides[]  = array(
		'label'    => $bhs_h_label,
		'headline' => $bhs_h_head,
		'text'     => $bhs_h_text,
		'button'   => $bhs_h_btn,
		'link'     => $bhs_h_link,
		'photo'    => $bhs_h_photo['url'],
		'sample'   => $bhs_h_photo['sample'],
	);
}
if ( empty( $bhs_hero_slides ) ) {
	$bhs_hero_defaults = bethesda_child_home_defaults();
	$bhs_h_photo       = bethesda_child_hero_photo( 1 );
	$bhs_hero_slides[] = array(
		'label'    => $bhs_hero_defaults['bhs_hero1_label'],
		'headline' => $bhs_hero_defaults['bhs_hero1_headline'],
		'text'     => $bhs_hero_defaults['bhs_hero1_text'],
		'button'   => $bhs_hero_defaults['bhs_hero1_button'],
		'link'     => $bhs_hero_defaults['bhs_hero1_link'],
		'photo'    => $bhs_h_photo['url'],
		'sample'   => $bhs_h_photo['sample'],
	);
}
$bhs_hero_count = count( $bhs_hero_slides );

$bhs_announce_text = bethesda_child_mod( 'bhs_announce_text' );
$bhs_announce_date = bethesda_child_mod( 'bhs_announce_date' );
$bhs_announce_link = bethesda_child_mod( 'bhs_announce_link' );

$bhs_stats = array();
for ( $bhs_i = 1; $bhs_i <= 4; $bhs_i++ ) {
	$bhs_sv = bethesda_child_mod( 'bhs_stat' . $bhs_i . '_value' );
	$bhs_sl = bethesda_child_mod( 'bhs_stat' . $bhs_i . '_label' );
	if ( '' !== trim( $bhs_sv ) || '' !== trim( $bhs_sl ) ) {
		$bhs_stats[] = array(
			'value' => $bhs_sv,
			'label' => $bhs_sl,
		);
	}
}

$bhs_news_title = bethesda_child_mod( 'bhs_news_title' );
$bhs_news_all   = bethesda_child_mod( 'bhs_news_all_url' );
if ( '' === trim( $bhs_news_all ) ) {
	$bhs_posts_page = function_exists( 'get_option' ) ? (int) get_option( 'page_for_posts' ) : 0;
	$bhs_news_all   = ( $bhs_posts_page && function_exists( 'get_permalink' ) ) ? get_permalink( $bhs_posts_page ) : bethesda_child_page_url( 'newsletters' );
}

$bhs_updates = array();
for ( $bhs_i = 1; $bhs_i <= 3; $bhs_i++ ) {
	$bhs_ut = bethesda_child_mod( 'bhs_update' . $bhs_i . '_title' );
	if ( '' !== trim( $bhs_ut ) ) {
		$bhs_updates[] = array(
			'date'  => bethesda_child_mod( 'bhs_update' . $bhs_i . '_date' ),
			'title' => $bhs_ut,
			'text'  => bethesda_child_mod( 'bhs_update' . $bhs_i . '_text' ),
			'link'  => bethesda_child_mod( 'bhs_update' . $bhs_i . '_link' ),
		);
	}
}

$bhs_events = array();
for ( $bhs_i = 1; $bhs_i <= 3; $bhs_i++ ) {
	$bhs_et = bethesda_child_mod( 'bhs_event' . $bhs_i . '_title' );
	if ( '' !== trim( $bhs_et ) ) {
		$bhs_events[] = array(
			'day'   => bethesda_child_mod( 'bhs_event' . $bhs_i . '_day' ),
			'month' => bethesda_child_mod( 'bhs_event' . $bhs_i . '_month' ),
			'title' => $bhs_et,
			'place' => bethesda_child_mod( 'bhs_event' . $bhs_i . '_place' ),
			'text'  => bethesda_child_mod( 'bhs_event' . $bhs_i . '_text' ),
			'link'  => bethesda_child_mod( 'bhs_event' . $bhs_i . '_link' ),
		);
	}
}

$bhs_team = array();
for ( $bhs_i = 1; $bhs_i <= 4; $bhs_i++ ) {
	$bhs_tn = bethesda_child_mod( 'bhs_team' . $bhs_i . '_name' );
	if ( '' !== trim( $bhs_tn ) ) {
		$bhs_team[] = array(
			'name'  => $bhs_tn,
			'role'  => bethesda_child_mod( 'bhs_team' . $bhs_i . '_role' ),
			'photo' => bethesda_child_team_photo( $bhs_i ),
		);
	}
}

$bhs_voices = array();
for ( $bhs_i = 1; $bhs_i <= 3; $bhs_i++ ) {
	$bhs_vq = bethesda_child_mod( 'bhs_voice' . $bhs_i . '_quote' );
	if ( '' !== trim( $bhs_vq ) ) {
		$bhs_voices[] = array(
			'quote' => $bhs_vq,
			'name'  => bethesda_child_mod( 'bhs_voice' . $bhs_i . '_name' ),
		);
	}
}

$bhs_insurance_text  = bethesda_child_mod( 'bhs_insurance_text' );
$bhs_insurance_names = bethesda_child_mod( 'bhs_insurance_names' );
$bhs_insurance_url   = bethesda_child_page_url( 'insurance-partners' );

$bhs_hours_main     = bethesda_child_mod( 'bhs_hours_main' );
$bhs_hours_visiting = bethesda_child_mod( 'bhs_hours_visiting' );
$bhs_maps_url       = bethesda_child_mod( 'bhs_maps_url' );

$bhs_news_query = null;
if ( class_exists( 'WP_Query' ) ) {
	$bhs_news_query = new WP_Query(
		array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => 3,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);
}
$bhs_has_news = ( $bhs_news_query && $bhs_news_query->have_posts() );

$bhs_services = array(
	array(
		'title' => __( 'Maternity Care', 'bethesda-child' ),
		'text'  => __( 'Antenatal care, safe delivery and postnatal support for mother and baby.', 'bethesda-child' ),
		'slug'  => 'maternity',
		'icon'  => 'heart',
	),
	array(
		'title' => __( 'Immunization & Family Planning', 'bethesda-child' ),
		'text'  => __( 'Free immunization for children and family planning services for all.', 'bethesda-child' ),
		'slug'  => 'anc-family-planning',
		'icon'  => 'vaccine',
	),
	array(
		'title' => __( 'Dental Care', 'bethesda-child' ),
		'text'  => __( 'Check-ups, cleaning, fillings and treatment for healthy teeth and gums.', 'bethesda-child' ),
		'slug'  => 'dental-clinic',
		'icon'  => 'tooth',
	),
	array(
		'title' => __( 'General Surgery', 'bethesda-child' ),
		'text'  => __( 'Safe surgical care with an experienced team and modern theatre.', 'bethesda-child' ),
		'slug'  => 'general-surgery',
		'icon'  => 'surgery',
	),
	array(
		'title' => __( 'Internal Medicine', 'bethesda-child' ),
		'text'  => __( 'Diagnosis and treatment for adults, including long-term conditions.', 'bethesda-child' ),
		'slug'  => 'internal-medicine',
		'icon'  => 'med',
	),
	array(
		'title' => __( 'Physiotherapy', 'bethesda-child' ),
		'text'  => __( 'Support to help you move, recover and feel better after injury.', 'bethesda-child' ),
		'slug'  => 'physiotherapy',
		'icon'  => 'physio',
	),
);

$bhs_quick_links = array(
	__( 'Home', 'bethesda-child' )     => function_exists( 'home_url' ) ? home_url( '/' ) : '/',
	__( 'About Us', 'bethesda-child' ) => bethesda_child_page_url( 'about-bethesda' ),
	__( 'Services', 'bethesda-child' ) => '#services',
	__( 'News', 'bethesda-child' )     => bethesda_child_page_url( 'newsletters' ),
	__( 'Contact', 'bethesda-child' )  => bethesda_child_page_url( 'contact' ),
);

$bhs_footer_services = array(
	__( 'Maternity', 'bethesda-child' )        => bethesda_child_page_url( 'maternity' ),
	__( 'Dental Care', 'bethesda-child' )      => bethesda_child_page_url( 'dental-clinic' ),
	__( 'General Surgery', 'bethesda-child' )  => bethesda_child_page_url( 'general-surgery' ),
	__( 'Physiotherapy', 'bethesda-child' )    => bethesda_child_page_url( 'physiotherapy' ),
	__( 'Family Planning', 'bethesda-child' )  => bethesda_child_page_url( 'anc-family-planning' ),
);

$bhs_year = function_exists( 'wp_date' ) ? wp_date( 'Y' ) : gmdate( 'Y' );

if ( function_exists( 'home_url' ) ) {
	$bhs_privacy_url = home_url( '/privacy-policy/' );
	$bhs_usage_url   = home_url( '/usage-policy/' );
} else {
	$bhs_privacy_url = '/privacy-policy/';
	$bhs_usage_url   = '/usage-policy/';
}

$bhs_hero = get_stylesheet_directory_uri() . '/assets/img/hero.jpg';
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class( 'bhs-home' ); ?>>
<?php
if ( function_exists( 'wp_body_open' ) ) {
	wp_body_open();
}
?>

<div class="bhs-topbar">
	<div class="bhs-wrap">
		<div class="bhs-topbar-left">
			<a class="bhs-topbar-item" href="tel:<?php echo esc_attr( $bhs_phone_raw ); ?>">
				<?php bethesda_child_icon( 'phone' ); ?><?php echo esc_html( $bhs_phone ); ?>
			</a>
			<a class="bhs-topbar-item" href="mailto:<?php echo esc_attr( $bhs_email ); ?>">
				<?php bethesda_child_icon( 'mail' ); ?><?php echo esc_html( $bhs_email ); ?>
			</a>
			<span class="bhs-topbar-item bhs-topbar-address">
				<?php bethesda_child_icon( 'pin' ); ?><?php esc_html_e( 'Soroti Serere Road, Soroti', 'bethesda-child' ); ?>
			</span>
		</div>
		<div class="bhs-topbar-right">
			<?php bethesda_child_icon( 'plus' ); ?><a href="tel:<?php echo esc_attr( $bhs_amb_raw ); ?>"><?php esc_html_e( 'Ambulance:', 'bethesda-child' ); ?> <?php echo esc_html( $bhs_amb ); ?></a>
		</div>
	</div>
</div>

<header class="bhs-header">
	<div class="bhs-wrap bhs-nav">
		<a class="bhs-brand" href="<?php echo esc_url( function_exists( 'home_url' ) ? home_url( '/' ) : '/' ); ?>">
			<span class="bhs-mark" aria-hidden="true">
				<svg viewBox="0 0 24 24" fill="#fff" aria-hidden="true" focusable="false"><path d="M14.5 2h-5v7.5H2v5h7.5V22h5v-7.5H22v-5h-7.5V2z"/></svg>
			</span>
			<span>
				<span class="bhs-brand-name">Bethesda <span>Hospital</span></span>
				<span class="bhs-brand-tag"><?php esc_html_e( 'Soroti · Care with Compassion', 'bethesda-child' ); ?></span>
			</span>
		</a>

		<button class="bhs-menu-toggle" type="button" aria-expanded="false" aria-controls="bhs-main-menu" aria-label="<?php esc_attr_e( 'Open menu', 'bethesda-child' ); ?>">
			<span></span><span></span><span></span>
		</button>

		<nav id="bhs-main-menu" class="bhs-menu-wrap" aria-label="<?php esc_attr_e( 'Main menu', 'bethesda-child' ); ?>">
			<?php bethesda_child_header_menu(); ?>
		</nav>

		<a class="bhs-btn bhs-btn-red bhs-nav-book" href="<?php echo esc_url( $bhs_book_url ); ?>">
			<?php bethesda_child_icon( 'calendar' ); ?><?php esc_html_e( 'Book Appointment', 'bethesda-child' ); ?>
		</a>
	</div>
</header>

<?php if ( '' !== trim( $bhs_announce_text ) ) : ?>
<div class="bhs-announce" role="note" aria-label="<?php esc_attr_e( 'What’s new', 'bethesda-child' ); ?>">
	<div class="bhs-wrap">
		<span class="bhs-announce-tag"><?php esc_html_e( 'What’s new', 'bethesda-child' ); ?></span>
		<?php if ( '' !== trim( $bhs_announce_link ) ) : ?>
			<a class="bhs-announce-text" href="<?php echo esc_url( $bhs_announce_link ); ?>"><?php echo esc_html( $bhs_announce_text ); ?></a>
		<?php else : ?>
			<span class="bhs-announce-text"><?php echo esc_html( $bhs_announce_text ); ?></span>
		<?php endif; ?>
		<?php if ( '' !== trim( $bhs_announce_date ) ) : ?>
			<span class="bhs-announce-date"><?php echo esc_html( $bhs_announce_date ); ?></span>
		<?php endif; ?>
	</div>
</div>
<?php endif; ?>

<section class="bhs-hero" data-bhs-hero data-bhs-interval="6000" data-bhs-pause-label="<?php esc_attr_e( 'Pause slideshow', 'bethesda-child' ); ?>" data-bhs-play-label="<?php esc_attr_e( 'Play slideshow', 'bethesda-child' ); ?>" aria-roledescription="<?php esc_attr_e( 'Slideshow', 'bethesda-child' ); ?>" aria-label="<?php esc_attr_e( 'Bethesda Hospital Soroti highlights', 'bethesda-child' ); ?>">
	<div class="bhs-hero-slides" aria-hidden="true">
		<?php foreach ( $bhs_hero_slides as $bhs_k => $bhs_s ) : ?>
		<div class="bhs-hero-slide<?php echo ( 0 === $bhs_k ) ? ' bhs-active' : ''; ?>" data-bhs-slide="<?php echo esc_attr( $bhs_k ); ?>">
			<?php if ( 0 === $bhs_k ) : ?>
				<img class="bhs-hero-img" src="<?php echo esc_url( $bhs_s['photo'] ); ?>" alt="" width="1392" height="752" fetchpriority="high" decoding="async">
			<?php else : ?>
				<img class="bhs-hero-img" data-bhs-src="<?php echo esc_url( $bhs_s['photo'] ); ?>" alt="" width="1392" height="752" decoding="async">
			<?php endif; ?>
			<span class="bhs-hero-shade"></span>
			<?php if ( $bhs_s['sample'] ) : ?>
				<span class="bhs-hero-sample"><?php esc_html_e( 'Sample photo: replace', 'bethesda-child' ); ?></span>
			<?php endif; ?>
		</div>
		<?php endforeach; ?>
	</div>

	<div class="bhs-wrap bhs-hero-inner">
		<div class="bhs-hero-panels">
			<?php foreach ( $bhs_hero_slides as $bhs_k => $bhs_s ) : ?>
			<div class="bhs-hero-panel<?php echo ( 0 === $bhs_k ) ? ' bhs-active' : ''; ?>" data-bhs-panel="<?php echo esc_attr( $bhs_k ); ?>" role="group" aria-roledescription="<?php esc_attr_e( 'Slide', 'bethesda-child' ); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: 1: slide number, 2: total slides. */ __( 'Slide %1$d of %2$d', 'bethesda-child' ), $bhs_k + 1, $bhs_hero_count ) ); ?>">
				<?php if ( '' !== trim( $bhs_s['label'] ) ) : ?>
					<span class="bhs-eyebrow"><span class="bhs-dot"></span><?php echo esc_html( $bhs_s['label'] ); ?></span>
				<?php endif; ?>
				<?php if ( '' !== trim( $bhs_s['headline'] ) ) : ?>
					<?php if ( 0 === $bhs_k ) : ?>
						<h1 class="bhs-hero-title"><?php echo wp_kses( $bhs_s['headline'], array( 'br' => array(), 'em' => array() ) ); ?></h1>
					<?php else : ?>
						<h2 class="bhs-hero-title"><?php echo wp_kses( $bhs_s['headline'], array( 'br' => array(), 'em' => array() ) ); ?></h2>
					<?php endif; ?>
				<?php endif; ?>
				<?php if ( '' !== trim( $bhs_s['text'] ) ) : ?>
					<p class="bhs-lead"><?php echo esc_html( $bhs_s['text'] ); ?></p>
				<?php endif; ?>
				<?php if ( '' !== trim( $bhs_s['button'] ) && '' !== trim( $bhs_s['link'] ) ) : ?>
				<div class="bhs-actions">
					<a class="bhs-btn bhs-btn-red" href="<?php echo esc_url( $bhs_s['link'] ); ?>">
						<?php bethesda_child_icon( 'arrow' ); ?><?php echo esc_html( $bhs_s['button'] ); ?>
					</a>
				</div>
				<?php endif; ?>
			</div>
			<?php endforeach; ?>
		</div>

		<div class="bhs-hero-help">
			<span class="bhs-fc-ic" aria-hidden="true"><?php bethesda_child_icon( 'phone' ); ?></span>
			<span>
				<b><?php esc_html_e( 'Need help now?', 'bethesda-child' ); ?></b>
				<small><a href="tel:<?php echo esc_attr( $bhs_phone_raw ); ?>"><?php echo esc_html( $bhs_phone ); ?></a></small>
			</span>
		</div>
	</div>

	<?php if ( $bhs_hero_count > 1 ) : ?>
	<div class="bhs-hero-controls">
		<div class="bhs-wrap">
			<div class="bhs-hero-dots" role="group" aria-label="<?php esc_attr_e( 'Choose a slide', 'bethesda-child' ); ?>">
				<?php foreach ( $bhs_hero_slides as $bhs_k => $bhs_s ) : ?>
				<button type="button" class="bhs-hero-dot" data-bhs-dot="<?php echo esc_attr( $bhs_k ); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: 1: slide number, 2: total slides. */ __( 'Show slide %1$d of %2$d', 'bethesda-child' ), $bhs_k + 1, $bhs_hero_count ) ); ?>"<?php echo ( 0 === $bhs_k ) ? ' aria-current="true"' : ''; ?>></button>
				<?php endforeach; ?>
			</div>
			<button type="button" class="bhs-hero-pause" aria-pressed="false" aria-label="<?php esc_attr_e( 'Pause slideshow', 'bethesda-child' ); ?>">
				<svg class="bhs-ico-pause" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><rect x="6" y="5" width="4" height="14" rx="1"/><rect x="14" y="5" width="4" height="14" rx="1"/></svg>
				<svg class="bhs-ico-play" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="M8 5v14l11-7z"/></svg>
			</button>
		</div>
	</div>
	<?php endif; ?>
</section>

<div class="bhs-infostrip">
	<div class="bhs-wrap">
		<div class="bhs-card">
			<div class="bhs-c">
				<span class="bhs-cic"><?php bethesda_child_icon( 'pulse' ); ?></span>
				<div>
					<h4><?php esc_html_e( 'Emergency & Ambulance', 'bethesda-child' ); ?></h4>
					<p><?php esc_html_e( 'Call us any time, day or night.', 'bethesda-child' ); ?><br><a href="tel:<?php echo esc_attr( $bhs_amb_raw ); ?>"><?php echo esc_html( $bhs_amb ); ?></a></p>
				</div>
			</div>
			<div class="bhs-c">
				<span class="bhs-cic"><?php bethesda_child_icon( 'pin' ); ?></span>
				<div>
					<h4><?php esc_html_e( 'Find Us', 'bethesda-child' ); ?></h4>
					<p><?php esc_html_e( 'Soroti Serere Road, Soroti Town', 'bethesda-child' ); ?><br><?php esc_html_e( 'P.O. Box 869, Soroti', 'bethesda-child' ); ?></p>
				</div>
			</div>
			<div class="bhs-c">
				<span class="bhs-cic"><?php bethesda_child_icon( 'clock' ); ?></span>
				<div>
					<h4><?php esc_html_e( 'Outpatient Services', 'bethesda-child' ); ?></h4>
					<p><?php esc_html_e( 'Maternity, Surgery, Dental,', 'bethesda-child' ); ?><br><?php esc_html_e( 'Physiotherapy and more', 'bethesda-child' ); ?></p>
				</div>
			</div>
		</div>
	</div>
</div>

<?php if ( ! empty( $bhs_stats ) ) : ?>
<section class="bhs-stats" aria-label="<?php esc_attr_e( 'Bethesda Hospital at a glance', 'bethesda-child' ); ?>">
	<div class="bhs-wrap">
		<div class="bhs-stats-grid">
			<?php foreach ( $bhs_stats as $bhs_st ) : ?>
			<div class="bhs-stat">
				<span class="bhs-stat-value"><?php echo esc_html( $bhs_st['value'] ); ?></span>
				<span class="bhs-stat-label"><?php echo esc_html( $bhs_st['label'] ); ?></span>
			</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<section class="bhs-section" id="services">
	<div class="bhs-wrap">
		<div class="bhs-sec-head">
			<span class="bhs-kicker"><?php esc_html_e( 'What We Do', 'bethesda-child' ); ?></span>
			<h2><?php esc_html_e( 'Our Services', 'bethesda-child' ); ?></h2>
			<p><?php esc_html_e( 'Care for the whole family, under one roof. Find the service you need and speak to our team.', 'bethesda-child' ); ?></p>
		</div>
		<div class="bhs-grid">
			<?php foreach ( $bhs_services as $bhs_s ) : ?>
			<div class="bhs-svc">
				<span class="bhs-sic"><?php bethesda_child_icon( $bhs_s['icon'] ); ?></span>
				<h3><?php echo esc_html( $bhs_s['title'] ); ?></h3>
				<p><?php echo esc_html( $bhs_s['text'] ); ?></p>
				<a class="bhs-more" href="<?php echo esc_url( bethesda_child_page_url( $bhs_s['slug'] ) ); ?>"><?php esc_html_e( 'Learn more', 'bethesda-child' ); ?><?php bethesda_child_icon( 'arrow' ); ?></a>
			</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="bhs-why">
	<div class="bhs-wrap bhs-cols">
		<div class="bhs-why-img">
			<div class="bhs-pic"><img src="<?php echo esc_url( $bhs_hero ); ?>" alt="<?php esc_attr_e( 'Caring staff at Bethesda Hospital Soroti', 'bethesda-child' ); ?>" width="1179" height="839" loading="lazy"></div>
			<div class="bhs-accent"></div>
		</div>
		<div>
			<div class="bhs-sec-head bhs-sec-head-tight">
				<span class="bhs-kicker"><?php esc_html_e( 'Why Bethesda', 'bethesda-child' ); ?></span>
				<h2><?php esc_html_e( 'Care you can count on', 'bethesda-child' ); ?></h2>
				<p><?php esc_html_e( 'We serve the people of Soroti and beyond with skill, respect and kindness. Your health is our work.', 'bethesda-child' ); ?></p>
			</div>
			<div class="bhs-points">
				<div class="bhs-point">
					<span class="bhs-pic-ic"><?php bethesda_child_icon( 'shield' ); ?></span>
					<div><h4><?php esc_html_e( 'Qualified, caring staff', 'bethesda-child' ); ?></h4><p><?php esc_html_e( 'Doctors, nurses and specialists who listen and explain your care.', 'bethesda-child' ); ?></p></div>
				</div>
				<div class="bhs-point">
					<span class="bhs-pic-ic"><?php bethesda_child_icon( 'cross' ); ?></span>
					<div><h4><?php esc_html_e( 'A wide range of services', 'bethesda-child' ); ?></h4><p><?php esc_html_e( 'From maternity to surgery, dental, physiotherapy and more.', 'bethesda-child' ); ?></p></div>
				</div>
				<div class="bhs-point">
					<span class="bhs-pic-ic"><?php bethesda_child_icon( 'pin' ); ?></span>
					<div><h4><?php esc_html_e( 'Close to home', 'bethesda-child' ); ?></h4><p><?php esc_html_e( 'Easy to reach on Soroti Serere Road, with ambulance support.', 'bethesda-child' ); ?></p></div>
				</div>
			</div>
		</div>
	</div>
</section>

<?php if ( '' !== trim( $bhs_news_title ) ) : ?>
<section class="bhs-section bhs-news" id="news">
	<div class="bhs-wrap">
		<div class="bhs-sec-head-row">
			<div class="bhs-sec-head">
				<span class="bhs-kicker"><?php esc_html_e( 'News & Updates', 'bethesda-child' ); ?></span>
				<h2><?php echo esc_html( $bhs_news_title ); ?></h2>
			</div>
			<a class="bhs-btn bhs-btn-outline bhs-all-link" href="<?php echo esc_url( $bhs_news_all ); ?>"><?php esc_html_e( 'All news', 'bethesda-child' ); ?><?php bethesda_child_icon( 'arrow' ); ?></a>
		</div>
		<div class="bhs-news-grid">
			<?php if ( $bhs_has_news ) : ?>
				<?php
				while ( $bhs_news_query->have_posts() ) :
					$bhs_news_query->the_post();
					$bhs_post_id = get_the_ID();
					?>
					<article class="bhs-post">
						<a class="bhs-post-thumb" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
							<?php
							if ( has_post_thumbnail( $bhs_post_id ) ) {
								echo get_the_post_thumbnail(
									$bhs_post_id,
									'medium_large',
									array(
										'alt'     => '',
										'loading' => 'lazy',
									)
								);
							} else {
								echo '<span class="bhs-thumb-ic">';
								bethesda_child_icon( 'news' );
								echo '</span>';
							}
							?>
						</a>
						<div class="bhs-post-body">
							<span class="bhs-post-date"><?php echo esc_html( get_the_date( '', $bhs_post_id ) ); ?></span>
							<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<p><?php echo esc_html( wp_trim_words( wp_strip_all_tags( get_the_excerpt( $bhs_post_id ) ), 22, '…' ) ); ?></p>
							<a class="bhs-more" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read more', 'bethesda-child' ); ?><?php bethesda_child_icon( 'arrow' ); ?></a>
						</div>
					</article>
					<?php
				endwhile;
				wp_reset_postdata();
				?>
			<?php else : ?>
				<?php foreach ( $bhs_updates as $bhs_u ) : ?>
					<article class="bhs-post">
						<?php if ( '' !== trim( $bhs_u['link'] ) ) : ?>
							<a class="bhs-post-thumb" href="<?php echo esc_url( $bhs_u['link'] ); ?>" aria-hidden="true" tabindex="-1"><span class="bhs-thumb-ic"><?php bethesda_child_icon( 'news' ); ?></span></a>
						<?php else : ?>
							<span class="bhs-post-thumb"><span class="bhs-thumb-ic"><?php bethesda_child_icon( 'news' ); ?></span></span>
						<?php endif; ?>
						<div class="bhs-post-body">
							<span class="bhs-post-date"><?php echo esc_html( $bhs_u['date'] ); ?></span>
							<h3><?php echo esc_html( $bhs_u['title'] ); ?></h3>
							<p><?php echo esc_html( $bhs_u['text'] ); ?></p>
							<?php if ( '' !== trim( $bhs_u['link'] ) ) : ?>
								<a class="bhs-more" href="<?php echo esc_url( $bhs_u['link'] ); ?>"><?php esc_html_e( 'Learn more', 'bethesda-child' ); ?><?php bethesda_child_icon( 'arrow' ); ?></a>
							<?php endif; ?>
						</div>
					</article>
				<?php endforeach; ?>
			<?php endif; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<?php if ( ! empty( $bhs_events ) ) : ?>
<section class="bhs-section bhs-events" id="events">
	<div class="bhs-wrap">
		<div class="bhs-sec-head">
			<span class="bhs-kicker"><?php esc_html_e( 'Mark Your Calendar', 'bethesda-child' ); ?></span>
			<h2><?php esc_html_e( 'Upcoming events and health days', 'bethesda-child' ); ?></h2>
			<p><?php esc_html_e( 'Health days, talks and community activities at the hospital.', 'bethesda-child' ); ?></p>
		</div>
		<div class="bhs-events-grid">
			<?php foreach ( $bhs_events as $bhs_e ) : ?>
			<div class="bhs-event">
				<div class="bhs-event-date"><b><?php echo esc_html( $bhs_e['day'] ); ?></b><span><?php echo esc_html( $bhs_e['month'] ); ?></span></div>
				<div class="bhs-event-body">
					<h3><?php echo esc_html( $bhs_e['title'] ); ?></h3>
					<?php if ( '' !== trim( $bhs_e['place'] ) ) : ?>
						<span class="bhs-event-place"><?php bethesda_child_icon( 'pin' ); ?><?php echo esc_html( $bhs_e['place'] ); ?></span>
					<?php endif; ?>
					<p><?php echo esc_html( $bhs_e['text'] ); ?></p>
					<?php if ( '' !== trim( $bhs_e['link'] ) ) : ?>
						<a class="bhs-more" href="<?php echo esc_url( $bhs_e['link'] ); ?>"><?php esc_html_e( 'Event details', 'bethesda-child' ); ?><?php bethesda_child_icon( 'arrow' ); ?></a>
					<?php endif; ?>
				</div>
			</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<?php if ( ! empty( $bhs_team ) ) : ?>
<section class="bhs-section bhs-team" id="team">
	<div class="bhs-wrap">
		<div class="bhs-sec-head">
			<span class="bhs-kicker"><?php esc_html_e( 'Our People', 'bethesda-child' ); ?></span>
			<h2><?php esc_html_e( 'Meet our team', 'bethesda-child' ); ?></h2>
			<p><?php esc_html_e( 'The people who lead and support care at Bethesda Hospital Soroti.', 'bethesda-child' ); ?></p>
		</div>
		<div class="bhs-team-grid">
			<?php foreach ( $bhs_team as $bhs_t ) : ?>
			<div class="bhs-member">
				<?php if ( '' !== trim( $bhs_t['photo'] ) ) : ?>
					<div class="bhs-member-photo"><img src="<?php echo esc_url( $bhs_t['photo'] ); ?>" alt="<?php echo esc_attr( $bhs_t['name'] ); ?>" width="500" height="500" loading="lazy"></div>
				<?php else : ?>
					<div class="bhs-avatar" aria-hidden="true"><?php echo esc_html( bethesda_child_initials( $bhs_t['name'] ) ); ?></div>
				<?php endif; ?>
				<div class="bhs-member-body">
					<h3><?php echo esc_html( $bhs_t['name'] ); ?></h3>
					<p><?php echo esc_html( $bhs_t['role'] ); ?></p>
				</div>
			</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<?php if ( ! empty( $bhs_voices ) ) : ?>
<section class="bhs-section bhs-voices" id="voices">
	<div class="bhs-wrap">
		<div class="bhs-sec-head">
			<span class="bhs-kicker"><?php esc_html_e( 'Patient Voices', 'bethesda-child' ); ?></span>
			<h2><?php esc_html_e( 'What our patients say', 'bethesda-child' ); ?></h2>
		</div>
		<div class="bhs-voices-grid">
			<?php foreach ( $bhs_voices as $bhs_v ) : ?>
			<figure class="bhs-quote">
				<?php bethesda_child_icon( 'quote' ); ?>
				<blockquote class="bhs-quote-text"><p><?php echo esc_html( $bhs_v['quote'] ); ?></p></blockquote>
				<figcaption class="bhs-quote-name"><?php echo esc_html( $bhs_v['name'] ); ?></figcaption>
			</figure>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<?php if ( '' !== trim( $bhs_insurance_text ) || '' !== trim( $bhs_insurance_names ) ) : ?>
<section class="bhs-insure" id="insurance">
	<div class="bhs-wrap">
		<div class="bhs-insure-band">
			<div>
				<h3><?php esc_html_e( 'Insurance partners', 'bethesda-child' ); ?></h3>
				<?php if ( '' !== trim( $bhs_insurance_text ) ) : ?>
					<p><?php echo esc_html( $bhs_insurance_text ); ?></p>
				<?php endif; ?>
				<?php if ( '' !== trim( $bhs_insurance_names ) ) : ?>
					<p class="bhs-insure-names"><?php echo esc_html( $bhs_insurance_names ); ?></p>
				<?php endif; ?>
			</div>
			<a class="bhs-btn bhs-btn-outline bhs-insure-btn" href="<?php echo esc_url( $bhs_insurance_url ); ?>"><?php esc_html_e( 'View insurance partners', 'bethesda-child' ); ?><?php bethesda_child_icon( 'arrow' ); ?></a>
		</div>
	</div>
</section>
<?php endif; ?>

<section class="bhs-section bhs-visit" id="visit">
	<div class="bhs-wrap">
		<div class="bhs-sec-head">
			<span class="bhs-kicker"><?php esc_html_e( 'Visit Us', 'bethesda-child' ); ?></span>
			<h2><?php esc_html_e( 'Visiting hours and location', 'bethesda-child' ); ?></h2>
		</div>
		<div class="bhs-visit-grid">
			<div class="bhs-visit-col">
				<div class="bhs-info">
					<h3><span class="bhs-pic-ic"><?php bethesda_child_icon( 'clock' ); ?></span><?php esc_html_e( 'Opening hours', 'bethesda-child' ); ?></h3>
					<p><?php echo esc_html( $bhs_hours_main ); ?></p>
				</div>
				<div class="bhs-info">
					<h3><span class="bhs-pic-ic"><?php bethesda_child_icon( 'heart' ); ?></span><?php esc_html_e( 'Visiting hours', 'bethesda-child' ); ?></h3>
					<p><?php echo esc_html( $bhs_hours_visiting ); ?></p>
				</div>
			</div>
			<div class="bhs-info">
				<h3><span class="bhs-pic-ic"><?php bethesda_child_icon( 'pin' ); ?></span><?php esc_html_e( 'Location and phone', 'bethesda-child' ); ?></h3>
				<p><?php esc_html_e( 'Soroti Serere Road, Soroti Town', 'bethesda-child' ); ?><br><?php esc_html_e( 'P.O. Box 869, Soroti, Uganda', 'bethesda-child' ); ?></p>
				<p>
					<?php esc_html_e( 'Phone:', 'bethesda-child' ); ?> <a href="tel:<?php echo esc_attr( $bhs_phone_raw ); ?>"><?php echo esc_html( $bhs_phone ); ?></a><br>
					<?php esc_html_e( 'Ambulance:', 'bethesda-child' ); ?> <a href="tel:<?php echo esc_attr( $bhs_amb_raw ); ?>"><?php echo esc_html( $bhs_amb ); ?></a>
				</p>
				<a class="bhs-btn bhs-btn-red" href="<?php echo esc_url( $bhs_maps_url ); ?>" target="_blank" rel="noopener noreferrer"><?php bethesda_child_icon( 'pin' ); ?><?php esc_html_e( 'Open in Google Maps', 'bethesda-child' ); ?></a>
			</div>
		</div>
	</div>
</section>

<section class="bhs-cta">
	<div class="bhs-wrap">
		<div class="bhs-band">
			<div>
				<h2><?php esc_html_e( 'Need to see a doctor?', 'bethesda-child' ); ?></h2>
				<p><?php esc_html_e( 'Call us to book an appointment, or visit us today. Our team is ready to help.', 'bethesda-child' ); ?></p>
			</div>
			<a class="bhs-callbox" href="tel:<?php echo esc_attr( $bhs_phone_raw ); ?>">
				<span class="bhs-cic"><?php bethesda_child_icon( 'phone' ); ?></span>
				<span><small><?php esc_html_e( 'Call for appointments', 'bethesda-child' ); ?></small><b><?php echo esc_html( $bhs_phone ); ?></b></span>
			</a>
		</div>
	</div>
</section>

<footer class="bhs-footer">
	<div class="bhs-wrap">
		<div class="bhs-footer-cols">
			<div>
				<a class="bhs-brand" href="<?php echo esc_url( function_exists( 'home_url' ) ? home_url( '/' ) : '/' ); ?>">
					<span class="bhs-mark" aria-hidden="true">
						<svg viewBox="0 0 24 24" fill="#fff" aria-hidden="true" focusable="false"><path d="M14.5 2h-5v7.5H2v5h7.5V22h5v-7.5H22v-5h-7.5V2z"/></svg>
					</span>
					<span>
						<span class="bhs-brand-name">Bethesda <span>Hospital</span></span>
						<span class="bhs-brand-tag"><?php esc_html_e( 'Soroti · Care with Compassion', 'bethesda-child' ); ?></span>
					</span>
				</a>
				<p class="bhs-about"><?php esc_html_e( 'Quality health care for the people of Soroti and beyond. Our staff serve every patient with skill, respect and kindness.', 'bethesda-child' ); ?></p>
			</div>
			<div>
				<h5 class="bhs-footer-h"><?php esc_html_e( 'Quick Links', 'bethesda-child' ); ?></h5>
				<ul>
					<?php foreach ( $bhs_quick_links as $bhs_label => $bhs_url ) : ?>
					<li><a href="<?php echo esc_url( $bhs_url ); ?>"><?php echo esc_html( $bhs_label ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>
			<div>
				<h5 class="bhs-footer-h"><?php esc_html_e( 'Services', 'bethesda-child' ); ?></h5>
				<ul>
					<?php foreach ( $bhs_footer_services as $bhs_label => $bhs_url ) : ?>
					<li><a href="<?php echo esc_url( $bhs_url ); ?>"><?php echo esc_html( $bhs_label ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>
			<div>
				<h5 class="bhs-footer-h"><?php esc_html_e( 'Contact', 'bethesda-child' ); ?></h5>
				<ul class="bhs-contact">
					<li><?php bethesda_child_icon( 'pin' ); ?><span><?php esc_html_e( 'Soroti Serere Road, Soroti Town', 'bethesda-child' ); ?><br><?php esc_html_e( 'P.O. Box 869, Soroti', 'bethesda-child' ); ?></span></li>
					<li><?php bethesda_child_icon( 'phone' ); ?><span><a href="tel:<?php echo esc_attr( $bhs_phone_raw ); ?>"><?php echo esc_html( $bhs_phone ); ?></a><br><a href="tel:<?php echo esc_attr( $bhs_amb_raw ); ?>"><?php echo esc_html( $bhs_amb ); ?></a></span></li>
					<li><?php bethesda_child_icon( 'mail' ); ?><span><a href="mailto:<?php echo esc_attr( $bhs_email ); ?>"><?php echo esc_html( $bhs_email ); ?></a></span></li>
				</ul>
			</div>
		</div>
		<div class="bhs-foot-bottom">
			<span>&copy; <?php echo esc_html( $bhs_year ); ?> <?php esc_html_e( 'Bethesda Hospital Soroti. All rights reserved.', 'bethesda-child' ); ?></span>
			<span class="bhs-foot-links">
				<a href="<?php echo esc_url( $bhs_privacy_url ); ?>"><?php esc_html_e( 'Privacy Policy', 'bethesda-child' ); ?></a>
				<a href="<?php echo esc_url( $bhs_usage_url ); ?>"><?php esc_html_e( 'Usage Policy', 'bethesda-child' ); ?></a>
			</span>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
