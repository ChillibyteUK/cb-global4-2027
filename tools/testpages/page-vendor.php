<?php
/**
 * Test page: Vendor Management (new page under Managed IT Services).
 *
 * @package cb-global4-2027
 */

defined( 'ABSPATH' ) || exit;
require_once __DIR__ . '/_subnav.php';

return array(
	'key'          => 'vendor',
	'post_type'    => 'page',
	'match'        => array(),
	'title'        => 'TestVendorManagement',
	'slug'         => 'vendor-management',
	'parent'       => 'services/managed-it-services',
	'status'       => 'publish',
	'yoast'        => array(
		'title' => 'IT Vendor Management, Owned End to End | Global 4',
		'desc'  => 'One contact for every IT supplier you use. We raise, chase and escalate with your suppliers until issues are fixed.',
	),
	'blocks'       => array(
		cb_tp(
			'hero',
			array(
				'layout'         => 'page',
				'breadcrumb'     => true,
				'heading'        => 'IT Vendor Management, Owned End to End.',
				'lead'           => "IT vendor management gives you one contact for every IT supplier you use.\n\nWe raise the issue with the supplier, chase it and escalate it until it is fixed, so your team does not have to.",
				'primaryLabel'   => 'Speak to our experts',
				'primaryUrl'     => '/contact/',
				'secondaryLabel' => 'Contact our team',
				'secondaryUrl'   => '/contact/',
			)
		),
		cb_tp_managed_it_subnav(),
		cb_tp(
			'intro',
			array(
				'tone'    => 'dark',
				'layout'  => 'split',
				'eyebrow' => 'One contact for all your suppliers',
				'heading' => 'When something breaks, whose problem is it?',
				'intro'   => "When a line, a licence or a device fails, your suppliers can each point at someone else. With us as the single contact, it is our problem until it is fixed.\n\nOur <a href=\"/services/managed-it-services/\">managed IT services</a> team takes ownership of the issue and manages every supplier involved.",
			)
		),
		cb_tp(
			'steps',
			array(
				'tone'    => 'white',
				'eyebrow' => 'How it works',
				'heading' => 'What happens when an issue needs a supplier',
				'style'   => 'row',
				'steps'   => array(
					array( 'title' => 'You raise a ticket as usual', 'text' => 'Log it the same way you log any other IT issue.' ),
					array( 'title' => 'We bring the supplier in', 'text' => 'We contact the supplier, with the details they need.' ),
					array( 'title' => 'We escalate until it’s fixed', 'text' => 'We chase and escalate on your behalf until the issue is resolved.' ),
				),
			)
		),
		cb_tp(
			'split',
			array(
				'tone'       => 'grey',
				'layout'     => 'text-image',
				'imageSide'  => 'left',
				'eyebrow'    => 'Full visibility',
				'heading'    => 'Every supplier conversation, visible in your ticket',
				'imageStyle' => 'panel',
			),
			array(
				cb_tp_p( 'Everything we say to a supplier, and everything they say back, is recorded in your ticket, so you can see exactly where an issue stands.' ),
			)
		),
		cb_tp(
			'cards',
			array(
				'tone'    => 'dark',
				'eyebrow' => 'Consolidate',
				'heading' => 'Fewer suppliers under one agreement',
				'intro'   => 'Fewer suppliers means fewer contracts, fewer invoices and fewer people to chase. We can bring more of your services under one agreement.',
				'style'   => 'dark',
				'columns' => 4,
				'cards'   => array(
					array( 'title' => 'Cloud telephony', 'icon' => 'phone', 'link' => '/services/cloud-telephony/', 'linkText' => 'Find out more' ),
					array( 'title' => 'Data connectivity', 'icon' => 'wifi', 'link' => '/services/data-connectivity/', 'linkText' => 'Find out more' ),
					array( 'title' => 'Business mobile', 'icon' => 'mobile-phone', 'link' => '/services/business-mobile/', 'linkText' => 'Find out more' ),
					array( 'title' => 'Business energy', 'icon' => 'lightning', 'link' => '/services/business-energy/', 'linkText' => 'Find out more' ),
				),
			)
		),
		cb_tp(
			'cards',
			array(
				'tone'    => 'grey',
				'eyebrow' => 'Related services',
				'heading' => 'Where IT vendor management fits',
				'style'   => 'service',
				'columns' => 3,
				'cards'   => array(
					array( 'title' => 'IT helpdesk services', 'text' => '[One-line summary.]', 'link' => '/services/managed-it-services/it-helpdesk/', 'linkText' => 'Explore service' ),
					array( 'title' => 'IT hardware procurement', 'text' => '[One-line summary.]', 'link' => '/services/managed-it-services/hardware-procurement/', 'linkText' => 'Explore service' ),
					array( 'title' => 'Managed IT Plans', 'text' => '[One-line summary.]', 'link' => '/services/managed-it-services/plans/', 'linkText' => 'Explore service' ),
				),
			)
		),
		cb_tp(
			'faqs',
			array(
				'tone'      => 'white',
				'heading'   => 'IT Vendor Management FAQs',
				'openFirst' => true,
				'items'     => array(
					array( 'question' => 'Do you manage third-party vendors on our behalf?', 'answer' => '[Answer to be confirmed.]' ),
					array( 'question' => 'We already have several suppliers. Who will be our main point of contact?', 'answer' => '[Answer to be confirmed.]' ),
					array( 'question' => 'What happens if a supplier doesn’t respond?', 'answer' => '[Answer to be confirmed.]' ),
					array( 'question' => 'Can we see what you’ve said to the supplier?', 'answer' => '[Answer to be confirmed.]' ),
				),
			)
		),
		cb_tp(
			'cta',
			array(
				'variant'     => 'panel',
				'eyebrow'     => 'Talk to our team',
				'heading'     => 'Stop chasing your IT suppliers',
				'text'        => 'Talk to us about taking ownership of your IT suppliers.',
				'buttonLabel' => 'Speak to our experts',
				'buttonUrl'   => '/contact/',
				'showPhone'   => true,
				'note'        => 'No obligation.',
			)
		),
	),
	'placeholders' => array(
		'All four FAQ answers',
		'Related-services card summaries (x3)',
		'Drafted (comp text truncated): hero second paragraph, big-statement supporting paragraphs, step descriptions, visibility paragraph, consolidate intro, CTA paragraph',
		'No ticket-thread image (left empty)',
	),
);
