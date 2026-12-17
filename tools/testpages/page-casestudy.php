<?php
/**
 * Test page: Case study page (replaces case_study 57, Reeds Rains).
 *
 * @package cb-global4-2027
 */

defined( 'ABSPATH' ) || exit;

return array(
	'key'       => 'casestudy',
	'post_type' => 'case_study',
	'match'     => array( 'id' => 57 ),
	'title'     => 'Reeds Rains',
	'status'    => 'publish',
	'blocks'    => array(
		cb_tp(
			'hero',
			array_merge(
				array(
					'layout'     => 'page',
					'breadcrumb' => true,
					'eyebrow'    => 'Customer story · Estate agents',
					'heading'    => 'How we helped Reeds Rains keep every branch connected',
					'lead'       => 'A hosted telephony system that kept a long-standing estate agency communicating, including through the national lockdown.',
				),
				cb_tp_img( 58, 'bgImage' )
			)
		),
		cb_tp(
			'stats',
			array(
				'tone'  => 'grey',
				'style' => 'band',
				'items' => array(
					array( 'figure' => '[X]', 'suffix' => '', 'caption' => '[Headline result]' ),
					array( 'figure' => '2010', 'suffix' => '', 'caption' => 'Customer since' ),
					array( 'figure' => '[X]', 'suffix' => '', 'caption' => '[Services from one partner]' ),
					array( 'figure' => '[X]', 'suffix' => ' yrs', 'caption' => 'Working together' ),
				),
			)
		),
		cb_tp(
			'split',
			array_merge(
				array(
					'tone'       => 'white',
					'layout'     => 'text-image',
					'imageSide'  => 'right',
					'split'      => '60-40',
					'eyebrow'    => 'The customer',
					'heading'    => 'About Reeds Rains',
					'imageStyle' => 'native',
				),
				cb_tp_img( 59 )
			),
			array( cb_tp_p( 'Founded in 1868, Reeds Rains has built a reputation for offering local expertise and knowledge, ensuring that buying, selling, letting, or renting a property is a smooth, straightforward process. Their commitment to delivering exceptional service is key to their success – and reliable communication is at the heart of that.' ) )
		),
		cb_tp(
			'split',
			array_merge(
				array(
					'tone'       => 'white',
					'layout'     => 'text-image',
					'imageSide'  => 'left',
					'split'      => '40-60',
					'eyebrow'    => 'The challenge',
					'heading'    => 'The challenge',
					'imageStyle' => 'native',
				),
				cb_tp_img( 60 )
			),
			array(
				cb_tp_p( 'As a long-standing customer since 2010, Reeds Rains relied on Global 4 to provide their telephony system, which had proven reliable over the years. However, as technology evolved, their old system began to show its limitations. Though our account manager had recommended upgrading to a more advanced system, Reeds Rains initially chose to stick with the older setup due to a particularly busy period.' ),
				cb_tp_p( 'In early 2020, Reeds Rains began experiencing issues with their voicemail service. It became clear that the existing system needed an update to keep pace with their operational needs. At this point, they re-engaged with Global 4 to explore a solution.' ),
			)
		),
		cb_tp(
			'split',
			array_merge(
				array(
					'tone'       => 'white',
					'layout'     => 'text-image',
					'imageSide'  => 'right',
					'split'      => '60-40',
					'eyebrow'    => 'What we did',
					'heading'    => 'The solution',
					'imageStyle' => 'native',
				),
				cb_tp_img( 61 )
			),
			array( cb_tp_p( 'Understanding the urgency and importance of maintaining seamless communication, we demonstrated our 8×8 Hosted Telephony System to Reeds Rains. The flexibility, reliability, and advanced features of this system were a perfect fit for their needs – allowing for easy remote work capabilities, which would soon become vital during the national lockdown due to COVID-19.' ) )
		),
		cb_tp(
			'quotes',
			array(
				'tone'    => 'dark',
				'style'   => 'dark-quote',
				'heading' => 'The results',
				'intro'   => "The switch to Global 4’s 8×8 Hosted Telephony System has provided Reeds Rains with a more resilient and scalable communication platform. Not only did the installation go smoothly, but the advanced features of the new system have also streamlined their operations, enabling remote working without any disruption.\r\n\r\nWith the ability to adapt quickly during the national lockdown, Reeds Rains has seen a noticeable improvement in communication efficiency, allowing them to continue offering exceptional service to their clients despite the challenges posed by the pandemic.",
				'quote'   => 'Any concerns we had about potential disruption were quickly put to rest. The installation was seamless, and the engineer was incredibly helpful throughout the process. Global 4 continues to offer great value and an excellent service, and I would gladly recommend them to any business looking for a cost-effective and easy to use telephone solution.',
				'name'    => 'Silas Rains',
				'role'    => 'Managing Director',
			)
		),
		cb_tp(
			'feed',
			array(
				'tone'            => 'grey',
				'source'          => 'selected_case_studies',
				'eyebrow'         => 'More customer stories',
				'heading'         => 'See how we\'ve helped other businesses',
				'selectedIds'     => array( 2248, 2088, 2085 ),
				'showViewAll'     => true,
				'viewAllLabel'    => 'View all customer stories',
				'viewAllUrl'      => '/customer-stories/',
			)
		),
		cb_tp(
			'cta',
			array(
				'variant'     => 'panel',
				'heading'     => 'Want results like these?',
				'buttonLabel' => 'Book your free technology review',
				'buttonUrl'   => '/tech-review/',
			)
		),
	),
	'placeholders' => array(
		'Stats band: three [X] figures/captions (Reeds Rains has no stated results)',
		'GAP: sticky "At a glance" sidebar (Customer, Sector, Practices, Location, Services, Download as PDF, Share) has no block',
		'Comp content is for Clyde Munro; Reeds Rains real copy used instead',
	),
);
