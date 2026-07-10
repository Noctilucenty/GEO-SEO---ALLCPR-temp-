<?php
/**
 * AllCPR — Organization structured data (site-wide).
 *
 * WHERE TO PASTE:  Snippets → Add New (Code Snippets plugin) → paste EVERYTHING
 *                  below the opening <?php line, set to "Run everywhere",
 *                  Save & Activate.
 *
 * WHY:  Gives Google + AI answer engines a single authoritative record of who
 *       AllCPR is, the phone, the service area, and what it teaches. Powers the
 *       knowledge panel and helps AI cite you by name.
 *
 * NOTE: Yoast already outputs a small Organization node. This adds a richer one
 *       with a distinct @id so they don't collide. Safe to run alongside Yoast.
 */

add_action( 'wp_head', function () {

	// Only output once, on the front end.
	if ( is_admin() ) {
		return;
	}

	$schema = array(
		'@context'    => 'https://schema.org',
		'@type'       => array( 'Organization', 'EducationalOrganization' ),
		'@id'         => 'https://allcpr.org/#organization-allcpr',
		'name'        => 'AllCPR',
		'url'         => 'https://allcpr.org/',
		'logo'        => 'https://allcpr.org/wp-content/uploads/2025/06/cropped-ALLCPR-logo-02-1-scaled.png',
		'description' => 'Nationwide CPR, BLS, AED and First Aid certification. American Red Cross and American Heart Association (AHA) instructor-led classes at 160+ locations across 35 states, with fast eCard delivery.',
		'telephone'   => '+1-408-443-3055',
		'email'       => 'cpr@usjus.org',
		'areaServed'  => array( '@type' => 'Country', 'name' => 'United States' ),
		'knowsAbout'  => array(
			'CPR certification',
			'Basic Life Support (BLS)',
			'AED training',
			'First Aid certification',
			'American Red Cross CPR',
			'American Heart Association BLS',
		),
		'contactPoint' => array(
			'@type'             => 'ContactPoint',
			'telephone'         => '+1-408-443-3055',
			'contactType'       => 'customer service',
			'areaServed'        => 'US',
			'availableLanguage' => 'English',
		),
		'sameAs' => array(
			'https://www.youtube.com/@AllCPR',
			// TODO: add Facebook / Instagram / LinkedIn URLs here if they exist.
		),
	);

	echo "\n" . '<script type="application/ld+json">'
		. wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE )
		. '</script>' . "\n";
} );
