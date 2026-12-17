<?php
/**
 * Test page: IT Strategy and vCIO (new page under Managed IT Services).
 *
 * @package cb-global4-2027
 */

defined( 'ABSPATH' ) || exit;
require_once __DIR__ . '/_subnav.php';

return array(
	'key'          => 'strategy',
	'post_type'    => 'page',
	'match'        => array(),
	'title'        => 'TestITStrategy',
	'slug'         => 'it-strategy-and-vcio',
	'parent'       => 'services/managed-it-services',
	'status'       => 'publish',
	'yoast'        => array(
		'title' => 'IT Strategy Services and vCIO Support | Global 4',
		'desc'  => 'Get a virtual CIO who sits alongside your board, assesses your technology against your growth plans and builds a prioritised roadmap.',
	),
	'blocks'       => array(
		cb_tp(
			'hero',
			array(
				'layout'         => 'page',
				'breadcrumb'     => true,
				'heading'        => 'IT Strategy Services and vCIO Support.',
				'lead'           => "Get a virtual CIO (vCIO) who sits alongside your board.\n\nWe assess your technology against your growth plans, build a roadmap and keep the right initiatives moving.",
				'primaryLabel'   => 'Book your strategy review',
				'primaryUrl'     => '/contact/',
				'secondaryLabel' => 'Contact our team',
				'secondaryUrl'   => '/contact/',
			)
		),
		cb_tp_managed_it_subnav(),
		cb_tp(
			'split',
			array(
				'tone'       => 'white',
				'layout'     => 'text-image',
				'imageSide'  => 'right',
				'split'      => '50-50',
				'eyebrow'    => 'Technology that informs your growth plans',
				'heading'    => 'What is an IT strategy?',
				'imageStyle' => 'panel',
			),
			array(
				cb_tp_p( 'An IT strategy connects your technology decisions to where the business is heading, so spending and effort go where they will make the most difference.' ),
				cb_tp_p( 'It sits alongside our <a href="/services/managed-it-services/">managed IT services</a>, or on its own as a standalone piece of consultancy.' ),
			)
		),
		cb_tp(
			'split',
			array(
				'tone'    => 'dark',
				'layout'  => 'text-points',
				'eyebrow' => 'vCIO or vCTO',
				'heading' => 'vCIO or vCTO: what’s the difference?',
				'points'  => array(
					array( 'title' => '[Statement comparing a vCIO and a vCTO.]', 'text' => '', 'icon' => 'user' ),
				),
				'buttons' => array( array( 'link' => '/contact/', 'linkText' => 'Book your strategy review', 'linkTarget' => false ) ),
			),
			array(
				cb_tp_p( '[Short paragraph explaining the difference between a vCIO and a vCTO.]' ),
			)
		),
		cb_tp(
			'cards',
			array(
				'tone'    => 'grey',
				'eyebrow' => 'Your vCIO',
				'heading' => 'What your vCIO does for your business',
				'style'   => 'plain',
				'columns' => 3,
				'cards'   => array(
					array( 'title' => 'Joins your board conversations', 'text' => '[Supporting line.]', 'icon' => 'handshake' ),
					array( 'title' => 'Assesses your business and technology', 'text' => '[Supporting line.]', 'icon' => 'magnifier' ),
					array( 'title' => 'Builds a prioritised technology roadmap', 'text' => '[Supporting line.]', 'icon' => 'file-chart-column' ),
					array( 'title' => 'Keeps priority initiatives moving', 'text' => '[Supporting line.]', 'icon' => 'loader' ),
					array( 'title' => 'Supports acquisitions', 'text' => '[Supporting line.]', 'icon' => 'building-2' ),
				),
			)
		),
		cb_tp(
			'table',
			array(
				'tone'        => 'white',
				'eyebrow'     => 'Buying options',
				'heading'     => 'Two ways to buy IT strategy services',
				'intro'       => 'Want to start with a workshop? See our <a href="/services/managed-it-services/microsoft/">Microsoft discovery workshops</a>.',
				'firstColumn' => '',
				'columns'     => array( array( 'label' => 'Standalone consultancy' ), array( 'label' => 'vCIO with managed services' ) ),
				'rows'        => array(
					array( 'label' => 'What you get', 'c0' => '[To be confirmed]', 'c1' => '[To be confirmed]' ),
					array( 'label' => 'Strategic reviews', 'c0' => 'As agreed', 'c1' => 'Quarterly' ),
					array( 'label' => 'Good for', 'c0' => '[To be confirmed]', 'c1' => '[To be confirmed]' ),
				),
			)
		),
		cb_tp(
			'cards',
			array(
				'tone'    => 'grey',
				'eyebrow' => 'Related services',
				'heading' => 'Turning your IT strategy into action',
				'style'   => 'service',
				'columns' => 3,
				'cards'   => array(
					array( 'title' => 'Microsoft discovery workshops', 'text' => '[One-line summary.]', 'link' => '/services/managed-it-services/microsoft/', 'linkText' => 'Explore service' ),
					array( 'title' => 'Co-managed IT', 'text' => '[One-line summary.]', 'link' => '/services/managed-it-services/co-managed-it/', 'linkText' => 'Explore service' ),
					array( 'title' => 'IT hardware procurement', 'text' => '[One-line summary.]', 'link' => '/services/managed-it-services/hardware-procurement/', 'linkText' => 'Explore service' ),
				),
			)
		),
		cb_tp(
			'faqs',
			array(
				'tone'      => 'white',
				'heading'   => 'IT Strategy and vCIO FAQs',
				'openFirst' => true,
				'items'     => array(
					array( 'question' => 'Can you help us build an IT strategy?', 'answer' => '[Answer to be confirmed.]' ),
					array( 'question' => 'Do we need a managed services contract to use your IT strategy services?', 'answer' => '[Answer to be confirmed: standalone consultancy is available.]' ),
					array( 'question' => 'How often will we meet our vCIO?', 'answer' => '[Answer to be confirmed: quarterly with managed services.]' ),
					array( 'question' => 'Can you support us through an acquisition?', 'answer' => '[Answer to be confirmed.]' ),
				),
			)
		),
		cb_tp(
			'cta',
			array(
				'variant'     => 'panel',
				'eyebrow'     => 'Talk to our team',
				'heading'     => 'Make technology part of your growth plan',
				'text'        => 'Book a strategy review and we will show you how a vCIO would work for your business.',
				'buttonLabel' => 'Book your strategy review',
				'buttonUrl'   => '/contact/',
				'showPhone'   => true,
				'note'        => 'No obligation.',
			)
		),
	),
	'placeholders' => array(
		'vCIO vs vCTO statement and paragraph',
		'vCIO feature supporting lines (x5)',
		'Buying-options table: "What you get" and "Good for" cells (x4)',
		'Related-services card summaries (x3)',
		'All four FAQ answers',
		'Drafted (comp text truncated): hero second paragraph, "What is an IT strategy?" paragraphs, CTA paragraph',
		'Board-agenda illustration not in library (image left empty); hero blob image left empty',
		'Microsoft discovery workshops card/link points to the existing /services/managed-it-services/microsoft/ page (assumed equivalent)',
	),
);
