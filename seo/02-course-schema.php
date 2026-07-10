<?php
/**
 * AllCPR — Course structured data for CPR/BLS/First-Aid product pages.
 *
 * WHERE TO PASTE:  Snippets → Add New (Code Snippets) → paste below the <?php
 *                  line → "Run everywhere" → Save & Activate.
 *
 * WHAT IT DOES:  On every WooCommerce product whose title looks like a course
 *   (BLS / CPR / First Aid / Basic Life Support), it auto-adds Course +
 *   CourseInstance schema using the product's REAL title, price and URL.
 *   This scales to all ~hundreds of per-city course products automatically —
 *   no per-page editing. Google has a dedicated "Course" rich result and AI
 *   engines lift this directly.
 *
 * SAFE:  Reads live WooCommerce data; changes nothing. Skips non-course
 *   products (AEDs, wallet cards, insurance, etc.).
 */

add_action( 'wp_head', function () {

	if ( is_admin() || ! function_exists( 'is_product' ) || ! is_product() ) {
		return;
	}

	global $product;
	if ( ! $product instanceof WC_Product ) {
		$product = wc_get_product( get_the_ID() );
	}
	if ( ! $product ) {
		return;
	}

	$title = $product->get_name();

	// Only treat genuine training courses as Courses.
	if ( ! preg_match( '/\b(BLS|CPR|First\s?Aid|Basic Life Support|Heartsaver|ACLS|PALS)\b/i', $title ) ) {
		return;
	}

	// Provider (Red Cross vs AHA) inferred from the product title.
	$provider_name = 'AllCPR';
	if ( preg_match( '/red\s?cross/i', $title ) ) {
		$provider_name = 'American Red Cross (via AllCPR)';
	} elseif ( preg_match( '/\bAHA\b|american heart/i', $title ) ) {
		$provider_name = 'American Heart Association (via AllCPR)';
	}

	$price = $product->get_price();
	$desc  = wp_strip_all_tags( $product->get_short_description() ?: $product->get_description() );
	$desc  = $desc ? wp_trim_words( $desc, 40, '…' ) : $title . ' — instructor-led certification class with same-day/next-day eCard.';

	$schema = array(
		'@context'    => 'https://schema.org',
		'@type'       => 'Course',
		'@id'         => get_permalink() . '#course',
		'name'        => $title,
		'description' => $desc,
		'url'         => get_permalink(),
		'provider'    => array(
			'@type' => 'Organization',
			'name'  => $provider_name,
			'url'   => 'https://allcpr.org/',
		),
		'offers'      => array(
			'@type'         => 'Offer',
			'category'      => 'Paid',
			'price'         => $price ? (string) $price : null,
			'priceCurrency' => get_woocommerce_currency(),
			'url'           => get_permalink(),
			'availability'  => 'https://schema.org/InStock',
		),
		'hasCourseInstance' => array(
			'@type'              => 'CourseInstance',
			'courseMode'         => 'Onsite',
			'courseWorkload'     => 'PT4H',           // ~4 hours; adjust if needed.
			'location'           => array(
				'@type' => 'Place',
				'name'  => 'AllCPR training location',
			),
			'instructor'         => array(
				'@type' => 'Person',
				'name'  => 'AllCPR certified instructor',
			),
		),
	);

	// Drop null price cleanly.
	if ( empty( $schema['offers']['price'] ) ) {
		unset( $schema['offers'] );
	}

	echo "\n" . '<script type="application/ld+json">'
		. wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE )
		. '</script>' . "\n";
} );
