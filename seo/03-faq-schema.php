<?php
/**
 * AllCPR — FAQ structured data (CPR/BLS common questions).
 *
 * WHERE TO PASTE:  Snippets → Add New (Code Snippets) → paste below <?php →
 *                  "Run everywhere" → Save & Activate.
 *
 * IMPORTANT GOOGLE RULE:  The same Q&A text MUST also be VISIBLE on the page
 *   (add an FAQ section in Elementor with these exact questions/answers).
 *   Schema whose answers aren't visible on-page violates Google's guidelines.
 *
 * REALITY CHECK:  Since 2023 Google shows FAQ *rich results* only for
 *   gov/health authority sites, so you may not see the collapsible snippet —
 *   BUT the structured data still strongly helps ChatGPT / Perplexity / AI
 *   Overviews extract and cite these answers. Worth doing for GEO.
 *
 * TARGET PAGE:  By default this outputs only on the homepage. Change the
 *   is_front_page() check to a specific page, e.g. is_page('faq').
 */

add_action( 'wp_head', function () {

	if ( is_admin() || ! is_front_page() ) {
		return;
	}

	$faqs = array(
		array(
			'How long is a CPR / BLS certification valid?',
			'Both American Red Cross and American Heart Association (AHA) CPR and BLS certifications are valid for 2 years. AllCPR offers renewal classes before your card expires.',
		),
		array(
			'What is the difference between CPR and BLS?',
			'CPR (Cardiopulmonary Resuscitation) covers the core life-saving skills for the general public and workplaces. BLS (Basic Life Support) is a more advanced, healthcare-provider level course covering high-quality CPR, AED use, bag-mask ventilation and team resuscitation — required for nurses, doctors, EMTs and other clinical staff.',
		),
		array(
			'Do I need American Red Cross or AHA certification?',
			'Healthcare employers and clinical programs usually require AHA BLS. Workplaces, schools, childcare, coaches and the general public typically accept American Red Cross CPR/First Aid. Check your employer or program requirement — AllCPR offers both.',
		),
		array(
			'How fast do I get my certification card?',
			'AllCPR provides same-day or next-day eCard delivery after you complete your instructor-led class, so you can start work right away.',
		),
		array(
			'Are AllCPR classes OSHA compliant?',
			'Yes. AllCPR courses are OSHA-compliant, instructor-led, and nationally recognized across all 50 states.',
		),
		array(
			'How much does a CPR / BLS class cost?',
			'AllCPR AHA BLS Provider courses start at $79. Prices vary by city and course type — see the class page for your location for exact pricing.',
		),
	);

	$entities = array();
	foreach ( $faqs as $qa ) {
		$entities[] = array(
			'@type'          => 'Question',
			'name'           => $qa[0],
			'acceptedAnswer' => array(
				'@type' => 'Answer',
				'text'  => $qa[1],
			),
		);
	}

	$schema = array(
		'@context'   => 'https://schema.org',
		'@type'      => 'FAQPage',
		'@id'        => 'https://allcpr.org/#faq',
		'mainEntity' => $entities,
	);

	echo "\n" . '<script type="application/ld+json">'
		. wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE )
		. '</script>' . "\n";
} );
