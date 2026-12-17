<?php
/**
 * Test page: IT Helpdesk (new page under Managed IT Services).
 *
 * @package cb-global4-2027
 */

defined( 'ABSPATH' ) || exit;
require_once __DIR__ . '/_subnav.php';

$img_call = 0; // Stand-in icon SVGs look wrong as split images; left empty for a real photo.
$img_dash = 0;

return array(
	'key'          => 'helpdesk',
	'post_type'    => 'page',
	'match'        => array(),
	'title'        => 'TestITHelpdesk',
	'slug'         => 'it-helpdesk',
	'parent'       => 'services/managed-it-services',
	'status'       => 'publish',
	'yoast'        => array(
		'title' => 'IT Helpdesk Services for Business | Global 4',
		'desc'  => 'Expert IT helpdesk support by phone, email or portal, with contracted service levels and 24/7 x 365 cover available.',
	),
	'blocks'       => array(
		cb_tp(
			'hero',
			array(
				'layout'         => 'page',
				'breadcrumb'     => true,
				'heading'        => 'IT Helpdesk Services for Business.',
				'lead'           => "Our IT helpdesk gives your people expert help by phone, email or self-service portal.\n\nEngineers who already know your systems pick up each request and resolve it within contracted service levels, with 24/7 x 365 cover available when your business never stops.",
				'primaryLabel'   => 'Book your support review',
				'primaryUrl'     => '/contact/',
				'secondaryLabel' => 'Contact our team',
				'secondaryUrl'   => '/contact/',
			)
		),
		cb_tp_managed_it_subnav(),
		cb_tp(
			'cards',
			array(
				'tone'    => 'white',
				'style'   => 'plain',
				'columns' => 3,
				'align'   => 'center',
				'cards'   => array(
					array( 'title' => 'UK helpdesk teams in Horsham, Whiteley and Carlisle', 'icon' => 'building-2' ),
					array( 'title' => 'Contracted SLAs for response and resolution', 'icon' => 'clock' ),
					array( 'title' => '24/7 x 365 cover available when you need it', 'icon' => 'shield-check' ),
				),
			)
		),
		cb_tp(
			'split',
			array(
				'tone'       => 'grey',
				'layout'     => 'text-image',
				'imageSide'  => 'right',
				'eyebrow'    => 'Help when your team needs it',
				'heading'    => 'What is an IT helpdesk?',
				'imageStyle' => 'photo',
			) + cb_tp_img( $img_call ),
			array(
				cb_tp_p( 'An IT helpdesk is the single place your people go when something is not working, or when they need something set up. They raise a request and an engineer picks it up, keeps them informed and sees it through to a fix.' ),
				cb_tp_p( 'Ours is part of our <a href="/services/managed-it-services/">managed IT services</a>, so the engineers answering already know your systems, your users and your history.' ),
			)
		),
		cb_tp(
			'stats',
			array(
				'tone'    => 'white',
				'eyebrow' => 'What matters most',
				'heading' => 'Nine-minute response, and 85% of issues fixed first time',
				'intro'   => 'Fast, first-time fixes keep your people working. These are the results our helpdesk delivers.',
				'style'   => 'split',
				'items'   => array(
					array( 'figure' => '9', 'suffix' => ' mins', 'caption' => 'Average ticket response' ),
					array( 'figure' => '36', 'suffix' => '%', 'caption' => 'Solved through automation' ),
					array( 'figure' => '85', 'suffix' => '%', 'caption' => 'Resolved at first contact' ),
				),
			)
		),
		cb_tp(
			'split',
			array(
				'tone'       => 'grey',
				'layout'     => 'text-image',
				'imageSide'  => 'left',
				'eyebrow'    => 'Cover that fits your hours',
				'heading'    => 'Weekday IT helpdesk support as standard, 24/7 x 365 when you need it',
				'imageStyle' => 'panel',
			) + cb_tp_img( $img_dash ),
			array(
				cb_tp_p( 'Our helpdesk is staffed from 08:00 to 18:00, Monday to Friday, as standard.' ),
				cb_tp_p( 'When your business never stops, add 24/7 x 365 cover. Remote monitoring and management runs around the clock, 24/7/365, whichever cover you choose.' ),
			)
		),
		cb_tp(
			'cards',
			array(
				'tone'    => 'white',
				'eyebrow' => 'Support pods',
				'heading' => 'A support pod that already knows your systems',
				'intro'   => 'Your requests go to a support pod in Horsham, Whiteley or Carlisle that already knows you.',
				'style'   => 'plain',
				'columns' => 3,
				'cards'   => array(
					array( 'title' => 'Your full history on screen', 'text' => 'AI call transcription means the engineer who picks up your call can see your history straight away.', 'icon' => 'messages-square' ),
					array( 'title' => 'Second and third line behind every pod', 'text' => 'Our ITIL-aligned processes put second and third line engineers behind every pod.', 'icon' => 'settings' ),
					array( 'title' => 'A named customer experience manager', 'text' => 'Measured through our <a href="/services/managed-it-services/support-xla/">experience level agreements</a>.', 'icon' => 'user' ),
				),
			)
		),
		cb_tp(
			'quotes',
			array(
				'tone'           => 'grey',
				'style'          => 'panel',
				'quote'          => '[Customer quote about our IT helpdesk.]',
				'name'           => '[Name]',
				'role'           => '[Job title, Company]',
				'showRating'     => true,
				'ratingHeadline' => 'Rated Excellent on Trustpilot',
				'ctaText'        => 'Read our reviews',
				'ctaUrl'         => 'https://uk.trustpilot.com/review/global4.co.uk',
				'ctaBlank'       => true,
			)
		),
		cb_tp(
			'steps',
			array(
				'tone'        => 'dark',
				'eyebrow'     => 'How it works',
				'heading'     => 'From logged ticket to root-cause fix',
				'style'       => 'list',
				'buttonLabel' => 'Book your support review',
				'buttonUrl'   => '/contact/',
				'steps'       => array(
					array( 'title' => 'Log it by portal, email or phone', 'text' => 'Raise a request whichever way suits you.' ),
					array( 'title' => 'AI triages it and routes it to your pod', 'text' => 'Requests reach the right engineers straight away.' ),
					array( 'title' => 'Repeat issues get traced to the cause', 'text' => 'We find and fix the root cause so the same fault does not keep coming back.' ),
				),
			)
		),
		cb_tp(
			'cards',
			array(
				'tone'    => 'grey',
				'eyebrow' => 'Other ways we can help',
				'heading' => 'Not sure a helpdesk is the right fit?',
				'style'   => 'service',
				'columns' => 3,
				'cards'   => array(
					array( 'title' => 'Dedicated IT engineers', 'text' => '[One-line summary.]', 'link' => '/services/managed-it-services/dedicated-it-engineers/', 'linkText' => 'Explore service' ),
					array( 'title' => 'Co-managed IT', 'text' => '[One-line summary.]', 'link' => '/services/managed-it-services/co-managed-it/', 'linkText' => 'Explore service' ),
					array( 'title' => 'Managed IT Plans', 'text' => '[One-line summary.]', 'link' => '/services/managed-it-services/plans/', 'linkText' => 'Explore service' ),
				),
			)
		),
		cb_tp(
			'faqs',
			array(
				'tone'      => 'white',
				'eyebrow'   => 'FAQs',
				'heading'   => 'IT Helpdesk FAQs',
				'openFirst' => true,
				'items'     => array(
					array( 'question' => 'What are your IT helpdesk hours?', 'answer' => 'Our helpdesk is open 08:00 to 18:00, Monday to Friday, as standard, with 24/7 x 365 cover available.' ),
					array( 'question' => 'How does my team raise a ticket?', 'answer' => 'By portal, email or phone, whichever suits them.' ),
					array( 'question' => 'How do support pods improve first-time fixes?', 'answer' => '[Answer to be confirmed.]' ),
					array( 'question' => 'What happens if the first engineer can’t fix it?', 'answer' => '[Answer to be confirmed: escalation to second and third line.]' ),
					array( 'question' => 'Is IT helpdesk support included in your managed IT plans?', 'answer' => '[Answer to be confirmed.] See our <a href="/services/managed-it-services/plans/">Managed IT Plans</a>.' ),
				),
			)
		),
		cb_tp(
			'cta',
			array(
				'variant'     => 'panel',
				'eyebrow'     => 'Talk to our team',
				'heading'     => 'IT helpdesk support that’s there when your team is',
				'text'        => 'Book a support review and we will show you how our helpdesk would work for your business.',
				'buttonLabel' => 'Book your support review',
				'buttonUrl'   => '/contact/',
				'showPhone'   => true,
				'note'        => 'No obligation.',
			)
		),
	),
	'placeholders' => array(
		'Customer quote, name and job title (quote panel)',
		'Trustpilot score and review count come from Site-Wide Settings (comp: "[X.X] out of 5 from [X] reviews")',
		'Related-services card summaries (x3)',
		'FAQ answers 3, 4 and 5',
		'Drafted (comp text truncated): hero second paragraph is real, but "What is an IT helpdesk?" paragraphs, stats intro, pod intro, step descriptions, FAQ 1 and 2 answers, CTA paragraph',
		'Hero image: comp has a dashed blob placeholder "[Hero image: blob, transparent PNG]", hero left without image',
		'Split images use existing library photos (customer-support, monitor-9) as stand-ins for the comp\'s incoming-call and dashboard images',
	),
);
