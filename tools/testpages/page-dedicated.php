<?php
/**
 * Test page: Dedicated IT Engineers (new page under Managed IT Services).
 *
 * @package cb-global4-2027
 */

defined( 'ABSPATH' ) || exit;
require_once __DIR__ . '/_subnav.php';

return array(
	'key'          => 'dedicated',
	'post_type'    => 'page',
	'match'        => array(),
	'title'        => 'TestDedicatedIT',
	'slug'         => 'dedicated-it-engineers',
	'parent'       => 'services/managed-it-services',
	'status'       => 'publish',
	'yoast'        => array(
		'title' => 'Dedicated IT Support Engineers for Your Business | Global 4',
		'desc'  => 'Get one or more IT support engineers who work only for your business, backed by our support pods, helpdesk processes and AI tools.',
	),
	'blocks'       => array(
		cb_tp(
			'hero',
			array(
				'layout'         => 'page',
				'breadcrumb'     => true,
				'heading'        => 'Dedicated IT Support Engineers for Your Business.',
				'lead'           => "Get one or more IT support engineers who work only for your business.\n\nYour dedicated engineer learns your people, your systems and your priorities, with our support pod and helpdesk behind them.",
				'primaryLabel'   => 'Book your support review',
				'primaryUrl'     => '/contact/',
				'secondaryLabel' => 'Contact our team',
				'secondaryUrl'   => '/contact/',
			)
		),
		cb_tp_managed_it_subnav(),
		cb_tp(
			'intro',
			array(
				'tone'    => 'white',
				'layout'  => 'split',
				'eyebrow' => 'Part of your team, not your payroll',
				'heading' => 'Enough IT work for a full-time engineer, without the hire',
				'intro'   => "If you have enough IT work for a full-time engineer, a dedicated engineer from Global 4 gives you that person without the recruitment, management and overheads of an in-house hire.\n\nThey work only for you, and they are backed by our wider <a href=\"/services/managed-it-services/\">managed IT services</a> team.",
			)
		),
		cb_tp(
			'table',
			array(
				'tone'        => 'grey',
				'eyebrow'     => 'In-house hire vs Global 4',
				'heading'     => 'Dedicated IT engineer or in-house hire?',
				'firstColumn' => '',
				'columns'     => array( array( 'label' => 'In-house hire' ), array( 'label' => 'Global 4' ) ),
				'rows'        => array(
					array( 'label' => 'Recruitment and management', 'c0' => 'You recruit, train and manage', 'c1' => 'We recruit, train and manage' ),
					array( 'label' => 'HR, equipment and expenses', 'c0' => 'Your cost and your admin', 'c1' => 'Included in one monthly cost' ),
					array( 'label' => 'Holiday and sickness', 'c0' => 'Gaps in cover', 'c1' => 'Your support pod steps in' ),
					array( 'label' => 'Skills', 'c0' => 'One person’s skills', 'c1' => 'A whole team behind your engineer' ),
					array( 'label' => 'Commitment', 'c0' => 'Permanent contract', 'c1' => 'Flexible, can be fixed term' ),
				),
			)
		),
		cb_tp(
			'cards',
			array(
				'tone'    => 'white',
				'eyebrow' => 'One monthly cost',
				'heading' => 'What your monthly cost covers',
				'style'   => 'plain',
				'columns' => 2,
				'cards'   => array(
					array( 'title' => 'An engineer who works only for you', 'text' => 'Someone who knows your people, your systems and your priorities.', 'icon' => 'user' ),
					array( 'title' => 'Hours that suit your business', 'text' => 'Agree the days and hours you need on site or remote.', 'icon' => 'clock' ),
					array( 'title' => 'Our helpdesk processes and AI tools', 'text' => 'Your engineer works with our <a href="/services/managed-it-services/it-helpdesk/">IT helpdesk</a> processes and tools.', 'icon' => 'settings' ),
					array( 'title' => 'Software, PC, travel and expenses', 'text' => 'Covered in your monthly cost, with nothing extra to manage.', 'icon' => 'laptop' ),
				),
			)
		),
		cb_tp(
			'split',
			array(
				'tone'       => 'grey',
				'layout'     => 'text-image',
				'imageSide'  => 'left',
				'eyebrow'    => 'Support pods',
				'heading'    => 'When your engineer is away, your support pod steps in',
				'imageStyle' => 'photo',
			),
			array(
				cb_tp_p( 'Your dedicated engineer is part of one of our support pods, so when they are on holiday or off sick someone who already knows your business picks up their work.' ),
				cb_tp_p( 'You get continuity of cover without having to arrange it yourself.' ),
			)
		),
		cb_tp(
			'cta',
			array(
				'variant'     => 'band',
				'eyebrow'     => 'Start with a review',
				'heading'     => 'Is a dedicated IT engineer right for you?',
				'text'        => 'We will look at your workload and tell you honestly whether a dedicated engineer makes sense.',
				'buttonLabel' => 'Book your support review',
				'buttonUrl'   => '/contact/',
				'showPhone'   => false,
			)
		),
		cb_tp(
			'cards',
			array(
				'tone'    => 'grey',
				'eyebrow' => 'Related services',
				'heading' => 'Other ways to add IT capacity',
				'style'   => 'service',
				'columns' => 3,
				'cards'   => array(
					array( 'title' => 'IT helpdesk services', 'text' => '[One-line summary.]', 'link' => '/services/managed-it-services/it-helpdesk/', 'linkText' => 'Explore service' ),
					array( 'title' => 'Co-managed IT', 'text' => '[One-line summary.]', 'link' => '/services/managed-it-services/co-managed-it/', 'linkText' => 'Explore service' ),
					array( 'title' => 'Going beyond SLAs', 'text' => '[One-line summary.]', 'link' => '/services/managed-it-services/support-xla/', 'linkText' => 'Explore service' ),
				),
			)
		),
		cb_tp(
			'faqs',
			array(
				'tone'      => 'white',
				'heading'   => 'Dedicated IT Engineer FAQs',
				'openFirst' => true,
				'items'     => array(
					array( 'question' => 'Where will our dedicated IT engineer be based?', 'answer' => '[Answer to be confirmed: on site, remote or hybrid.]' ),
					array( 'question' => 'What happens when our engineer is on holiday or off sick?', 'answer' => 'Your support pod steps in, so someone who already knows your systems covers their work.' ),
					array( 'question' => 'Can we have a dedicated IT engineer on a fixed term?', 'answer' => '[Answer to be confirmed.]' ),
					array( 'question' => 'Does this work if our user numbers change through the year?', 'answer' => '[Answer to be confirmed.]' ),
				),
			)
		),
		cb_tp(
			'cta',
			array(
				'variant'     => 'panel',
				'eyebrow'     => 'Talk to our team',
				'heading'     => 'Add an IT engineer to your team, not your payroll',
				'text'        => 'Book a support review and we will show you how a dedicated engineer would work for you.',
				'buttonLabel' => 'Book your support review',
				'buttonUrl'   => '/contact/',
				'showPhone'   => true,
				'note'        => 'No obligation.',
			)
		),
	),
	'placeholders' => array(
		'FAQ answers 1, 3 and 4',
		'Related-services card summaries (x3)',
		'Comparison table cell text for In-house hire / Global 4 (comp rows are labelled but cell wording was not in the analysis; drafted)',
		'Drafted (comp text truncated): hero second paragraph, intro paragraphs, feature descriptions, support-pod paragraphs, band and CTA paragraphs',
		'Hero blob image: comp has "[Hero image: blob, transparent PNG]", left empty; "What your monthly cost covers" calendar graphic and support-pod image not available',
	),
);
