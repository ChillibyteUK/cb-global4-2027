<?php
/**
 * Test page: Co-managed IT (new page under Managed IT Services).
 *
 * @package cb-global4-2027
 */

defined( 'ABSPATH' ) || exit;
require_once __DIR__ . '/_subnav.php';

$img = cb_tp_media( 'side-view-cropped-unrecognizable-business-people-working-common-desk' );

return array(
	'key'          => 'comanaged',
	'post_type'    => 'page',
	'match'        => array(),
	'title'        => 'TestCoManagedIT',
	'slug'         => 'co-managed-it',
	'parent'       => 'services/managed-it-services',
	'status'       => 'publish',
	'yoast'        => array(
		'title' => 'Co-Managed IT Services for In-House IT Teams | Global 4',
		'desc'  => 'Co-managed IT lets your in-house team keep control while Global 4 takes on the parts you choose: tickets, out-of-hours cover, specialist skills and more.',
	),
	'blocks'       => array(
		cb_tp(
			'hero',
			array_merge(
				array(
					'layout'         => 'page',
					'breadcrumb'     => true,
					'heading'        => 'Co-Managed IT Services for In-House IT Teams.',
					'lead'           => "Co-managed IT lets your in-house team keep control while we take on the parts you choose.\n\nWe handle everyday tickets, add cover or fill skills gaps, so your team can concentrate on the projects that move your business forward.",
					'primaryLabel'   => 'Book your support review',
					'primaryUrl'     => '/contact/',
					'secondaryLabel' => 'Contact our team',
					'secondaryUrl'   => '/contact/',
				),
				cb_tp_img( $img, 'sideImage' )
			)
		),
		cb_tp_managed_it_subnav(),
		cb_tp(
			'split',
			array(
				'tone'       => 'white',
				'layout'     => 'text-image',
				'imageSide'  => 'right',
				'eyebrow'    => 'Add expertise, not headcount.',
				'heading'    => 'What is co-managed IT?',
				'buttons'    => array( array( 'link' => '/contact/', 'linkText' => 'Book your support review', 'linkTarget' => false ) ),
			),
			array(
				cb_tp_p( 'Co-managed IT is a shared model. Your in-house IT team stays in charge of your systems and your priorities, and Global 4 works alongside them, taking on the tasks, hours or skills you choose.' ),
				cb_tp_p( 'Everyday tickets go to our helpdesk, while your team keeps hold of projects and decisions. You add expertise and capacity without adding headcount.' ),
			)
		),
		cb_tp(
			'cards',
			array(
				'tone'    => 'grey',
				'heading' => 'Signs your IT team needs a co-managed partner.',
				'intro'   => 'Co-managed IT is a shared model that gives a stretched in-house team the capacity and skills it needs. These are the common signs it is time to add a partner.',
				'style'   => 'light',
				'columns' => 3,
				'cards'   => array(
					array( 'title' => 'Senior people are stuck on first line tickets.', 'text' => '[Short supporting line for this sign.]', 'icon' => 'user' ),
					array( 'title' => 'You need some skills only occasionally.', 'text' => '[Short supporting line for this sign.]', 'icon' => 'wrench' ),
					array( 'title' => 'Demand is growing faster than you can recruit.', 'text' => '[Short supporting line for this sign.]', 'icon' => 'scaling' ),
				),
			)
		),
		cb_tp(
			'cards',
			array(
				'tone'    => 'dark',
				'eyebrow' => 'How we can help',
				'heading' => 'The parts of your IT we can take on',
				'style'   => 'dark',
				'columns' => 2,
				'cards'   => array(
					array( 'title' => 'First and second line tickets', 'text' => 'Our helpdesk picks up the everyday requests so your engineers are free for the work only they can do.', 'icon' => 'messages-square' ),
					array( 'title' => 'Out-of-hours cover', 'text' => 'Cover from 08:00 to 18:00 Monday to Friday, or 24/7 x 365 when you need it, with remote monitoring and management running around the clock.', 'icon' => 'clock' ),
					array( 'title' => 'Specialist skills on demand', 'text' => 'Bring in expertise as you need it, such as <a href="/services/managed-it-services/cybersecurity/">cyber security</a>, AI and automation, cloud and telecoms.', 'icon' => 'shield-keyhole' ),
					array( 'title' => 'Engineers and network managers', 'text' => '[Supporting line about adding engineers and network managers to your team.]', 'icon' => 'settings' ),
				),
			)
		),
		cb_tp(
			'split',
			array(
				'tone'      => 'white',
				'layout'    => 'text-points',
				'eyebrow'   => 'How we work together',
				'heading'   => 'One shared queue, clear roles and agreed change control',
				'points'    => array(
					array( 'title' => 'A shared helpdesk portal', 'text' => 'Your team and ours work from the same ticket queue, so nothing is duplicated or dropped.', 'icon' => 'messages-square' ),
					array( 'title' => 'Clear roles and change control', 'text' => 'We agree who handles what, and how changes are approved, before work starts.', 'icon' => 'settings' ),
					array( 'title' => 'Contracted SLAs and reporting', 'text' => 'Response and resolution times are contracted, and reported to you regularly.', 'icon' => 'file-chart-column' ),
				),
			)
		),
		cb_tp(
			'cards',
			array(
				'tone'    => 'grey',
				'eyebrow' => 'Related services',
				'heading' => 'Other ways to extend your IT team',
				'style'   => 'service',
				'columns' => 3,
				'cards'   => array(
					array( 'title' => 'Dedicated IT engineers', 'text' => '[One-line summary.]', 'link' => '/services/managed-it-services/dedicated-it-engineers/', 'linkText' => 'Explore service' ),
					array( 'title' => 'IT strategy and vCIO', 'text' => '[One-line summary.]', 'link' => '/services/managed-it-services/it-strategy-and-vcio/', 'linkText' => 'Explore service' ),
					array( 'title' => 'IT helpdesk services', 'text' => '[One-line summary.]', 'link' => '/services/managed-it-services/it-helpdesk/', 'linkText' => 'Explore service' ),
				),
			)
		),
		cb_tp(
			'faqs',
			array(
				'tone'      => 'white',
				'eyebrow'   => 'FAQs',
				'heading'   => 'Co-managed IT FAQs',
				'openFirst' => true,
				'items'     => array(
					array( 'question' => 'What does co-managed IT mean?', 'answer' => 'Co-managed IT means your in-house IT team and Global 4 share the work. Your team stays in control, and we take on the tickets, hours or skills you choose.' ),
					array( 'question' => 'Who’s responsible for what?', 'answer' => '[Answer to be confirmed: how responsibilities are split between your team and ours.]' ),
					array( 'question' => 'How are changes managed with two teams involved?', 'answer' => '[Answer to be confirmed: agreed change control process.]' ),
					array( 'question' => 'How do we get started with co-managed IT services?', 'answer' => 'Start with a support review. We look at your current setup, agree which parts of your IT we should take on, and plan the handover.' ),
				),
			)
		),
		cb_tp(
			'cta',
			array(
				'variant'     => 'panel',
				'eyebrow'     => 'Talk to our team',
				'heading'     => 'Keep control of your IT. Add capacity.',
				'text'        => 'Tell us where your team is stretched and we will show you how co-managed IT can help.',
				'buttonLabel' => 'Book your support review',
				'buttonUrl'   => '/contact/',
				'showPhone'   => true,
				'note'        => 'No obligation.',
			)
		),
	),
	'placeholders' => array(
		'Card supporting lines under "Signs your IT team needs a co-managed partner" (x3)',
		'"Engineers and network managers" card text',
		'Related-services card summaries (x3)',
		'FAQ answers 2 and 3 (responsibilities, change control)',
		'Drafted (not verbatim from comp, comp text was truncated): hero lead paragraph, "What is co-managed IT?" paragraphs, intro, shared-queue point text, FAQ 1 and 4 answers, CTA paragraph',
		'Hero image uses an existing library photo (team at desks); comp ticket-queue and portal animations are not built',
	),
);
