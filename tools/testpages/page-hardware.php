<?php
/**
 * Test page: Hardware Procurement (new page under Managed IT Services; unrelated existing /services/business-mobile/hardware is untouched).
 *
 * @package cb-global4-2027
 */

defined( 'ABSPATH' ) || exit;
require_once __DIR__ . '/_subnav.php';

return array(
	'key'          => 'hardware',
	'post_type'    => 'page',
	'match'        => array(),
	'title'        => 'TestHardwareProcurement',
	'slug'         => 'hardware-procurement',
	'parent'       => 'services/managed-it-services',
	'status'       => 'publish',
	'yoast'        => array(
		'title' => 'IT Hardware Procurement and Lifecycle Management | Global 4',
		'desc'  => 'We source, deploy and manage your IT hardware from purchase to disposal, with a dedicated account manager.',
	),
	'blocks'       => array(
		cb_tp(
			'hero',
			array(
				'layout'         => 'page',
				'breadcrumb'     => true,
				'heading'        => 'IT Hardware Procurement and Lifecycle Management.',
				'lead'           => "We source, deploy and manage your IT hardware, from purchase to disposal.\n\nA dedicated account manager looks after your orders, upgrades and warranties so you always have the right kit at the right price.",
				'primaryLabel'   => 'Speak to our experts',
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
				'split'      => '60-40',
				'eyebrow'    => 'The right kit at the right price',
				'heading'    => 'Buying one device at a time costs more than it should',
				'imageStyle' => 'native',
			),
			array(
				cb_tp_p( 'Ad-hoc purchases mean paying list price, ending up with a mixed estate and spending staff time chasing quotes and deliveries.' ),
				cb_tp_p( 'We buy through our supplier relationships and standardise your kit, so each device costs less and is easier to support.' ),
			)
		),
		cb_tp(
			'steps',
			array(
				'tone'        => 'dark',
				'eyebrow'     => 'From purchase to disposal',
				'heading'     => 'IT asset lifecycle management, from purchase to disposal',
				'style'       => 'list',
				'buttonLabel' => 'Speak to our experts',
				'buttonUrl'   => '/contact/',
				'note'        => '[Small print under the button.]',
				'steps'       => array(
					array( 'title' => 'Review your spend and estate', 'text' => '[Step description.]' ),
					array( 'title' => 'Buy at the right price', 'text' => '[Step description.]' ),
					array( 'title' => 'Upgrade on a plan, not when devices fail', 'text' => '[Step description.]' ),
					array( 'title' => 'Monitor performance and warranties', 'text' => '[Step description.]' ),
					array( 'title' => 'Recover value at end of life', 'text' => '[Step description.]' ),
					array( 'title' => 'Review it all every quarter', 'text' => '[Step description.]' ),
				),
			)
		),
		cb_tp(
			'split',
			array(
				'tone'       => 'white',
				'layout'     => 'text-image',
				'imageSide'  => 'left',
				'eyebrow'    => 'Responsible disposal',
				'heading'    => 'Secure disposal, and a second life for old devices',
				'imageStyle' => 'panel',
			),
			array(
				cb_tp_p( 'Old devices are securely wiped and disposed of in line with data protection requirements, with certificates for your records.' ),
				cb_tp_p( 'Where devices still have life in them, we recover value or recycle them responsibly.' ),
			)
		),
		cb_tp(
			'cards',
			array(
				'tone'    => 'grey',
				'heading' => 'Plan, buy and manage your IT in one place',
				'style'   => 'service',
				'columns' => 3,
				'cards'   => array(
					array( 'title' => 'IT strategy and vCIO', 'text' => '[One-line summary.]', 'link' => '/services/managed-it-services/it-strategy-and-vcio/', 'linkText' => 'Explore service' ),
					array( 'title' => 'IT vendor management', 'text' => '[One-line summary.]', 'link' => '/services/managed-it-services/vendor-management/', 'linkText' => 'Explore service' ),
					array( 'title' => 'Business mobile', 'text' => '[One-line summary.]', 'link' => '/services/business-mobile/', 'linkText' => 'Explore service' ),
				),
			)
		),
		cb_tp(
			'faqs',
			array(
				'tone'      => 'white',
				'heading'   => 'IT Hardware Procurement FAQs',
				'openFirst' => true,
				'items'     => array(
					array( 'question' => 'How do you make sure we get best value from IT hardware procurement?', 'answer' => '[Answer to be confirmed.]' ),
					array( 'question' => 'Can we lease devices rather than buy them?', 'answer' => '[Answer to be confirmed.]' ),
					array( 'question' => 'Do you provide IT asset management?', 'answer' => '[Answer to be confirmed.]' ),
					array( 'question' => 'Do you recycle old IT equipment?', 'answer' => '[Answer to be confirmed.]' ),
				),
			)
		),
		cb_tp(
			'cta',
			array(
				'variant'     => 'panel',
				'eyebrow'     => 'Talk to our team',
				'heading'     => 'Get more value from your IT hardware',
				'text'        => 'Talk to us about how we can buy, manage and retire your hardware for less.',
				'buttonLabel' => 'Speak to our experts',
				'buttonUrl'   => '/contact/',
				'showPhone'   => true,
				'note'        => 'No obligation.',
			)
		),
	),
	'placeholders' => array(
		'Steps small print and all six step descriptions',
		'Related-services card summaries (x3)',
		'All four FAQ answers',
		'Drafted (comp text truncated): hero second paragraph, both split sections, CTA paragraph',
		'No images for the two text-and-image sections (left empty)',
		'Comp links "Vendor management" slug as it-vendor-management; built to match the requested slug vendor-management',
	),
);
