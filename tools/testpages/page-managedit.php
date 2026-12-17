<?php
/**
 * Test page: Managed IT services (replaces services/managed-it-services).
 *
 * @package cb-global4-2027
 */

defined( 'ABSPATH' ) || exit;

// Keep the page's existing JSON-LD (raw HTML) block(s).
$cb_keep = array();
$cb_page = get_page_by_path( 'services/managed-it-services', OBJECT, 'page' );
if ( $cb_page ) {
	foreach ( parse_blocks( $cb_page->post_content ) as $cb_b ) {
		if ( 'core/html' === $cb_b['blockName'] ) {
			$cb_keep[] = $cb_b;
		}
	}
}

$cb_towns = array(
	'Brighton'       => 'brighton',
	'Burgess Hill'   => 'burgess-hill',
	'Chichester'     => 'chichester',
	'Crawley'        => 'crawley',
	'Dorking'        => 'dorking',
	'East Grinstead' => 'east-grinstead',
	'Epsom'          => 'epsom',
	'Guildford'      => 'guildford',
	'Haywards Heath' => 'haywards-heath',
	'Leatherhead'    => 'leatherhead',
	'Littlehampton'  => 'littlehampton',
	'London'         => 'london',
	'Redhill'        => 'redhill',
	'Reigate'        => 'reigate',
	'Sevenoaks'      => 'sevenoaks',
	'Woking'         => 'woking',
	'Worthing'       => 'worthing',
);
$cb_town_items = array();
foreach ( $cb_towns as $cb_label => $cb_slug ) {
	$cb_town_items[] = array( 'label' => $cb_label, 'url' => '/services/managed-it-services/' . $cb_slug . '/' );
}

$cb_blocks = array(
	cb_tp(
		'hero',
		array(
			'layout'         => 'page',
			'breadcrumb'     => true,
			'eyebrow'        => 'Managed IT services',
			'heading'        => 'IT support that keeps your business running',
			'lead'           => "Your IT is the backbone of your business. When it fails, everything stops.\n\nGlobal 4 gives you a dedicated, proactive IT team who keep your systems running and your people working, without interruption.",
			'primaryLabel'   => 'Get a free IT healthcheck',
			'primaryUrl'     => '/tech-review/',
			'secondaryLabel' => 'Contact our team',
			'secondaryUrl'   => '/contact/',
		) + cb_tp_img( 201, 'sideImage' )
	),
	cb_tp(
		'split',
		array(
			'tone'       => 'white',
			'layout'     => 'text-image',
			'imageSide'  => 'right',
			'eyebrow'    => 'What are managed IT services?',
			'heading'    => 'Your IT department, without the overheads',
			'imageStyle' => 'photo',
		) + cb_tp_img( 1703 ),
		array(
			cb_tp_p( 'Managed IT services are an outsourced approach to running and supporting your business technology, covering everything from day-to-day helpdesk support to full IT strategy and consultancy. Instead of hiring an in-house IT team, you work with a provider like Global 4, who monitors your systems, resolves issues, manages your infrastructure and keeps your technology secure on an ongoing basis.' ),
			cb_tp_p( 'As a Horsham-based Managed Service Provider (MSP), we build our managed IT services around three things: enhancing your user experience, improving cyber security and streamlining costs. We combine local expertise with enterprise-grade tools, so your team can focus on their work instead of IT problems.' ),
		)
	),
	cb_tp(
		'stats',
		array(
			'tone'    => 'grey',
			'style'   => 'band',
			'columns' => 4,
			'items'   => array(
				array( 'figure' => '9', 'suffix' => ' mins', 'caption' => 'Average ticket response time' ),
				array( 'figure' => '85', 'suffix' => '%', 'caption' => 'Of cases solved on first contact' ),
				array( 'figure' => '36', 'suffix' => '%', 'caption' => 'Of cases solved through automation' ),
				array( 'figure' => '24/7', 'caption' => 'Service desk availability' ),
			),
		)
	),
	cb_tp(
		'cards',
		array(
			'tone'    => 'white',
			'style'   => 'dark',
			'columns' => 3,
			'eyebrow' => 'Why Global 4',
			'heading' => 'Better experience, stronger security, lower costs',
			'intro'   => 'We offer UK-based managed IT support designed to reduce costs and incidents, tackle IT talent shortages and provide a superior user experience.',
			'cards'   => array(
				array( 'icon' => 'clock', 'title' => 'Fast resolution', 'text' => 'Our IT Service Desk engineers prioritise first-contact resolution and high-quality service, always focusing on responsiveness and customer experience. We provide support whenever and wherever you need it, across multiple languages and time zones.' ),
				array( 'icon' => 'scaling', 'title' => 'Cost effective', 'text' => 'Outsourcing your IT Service Desk to an efficient and user-centric provider like Global 4 can be highly cost-effective. We offer second-line support at the first point of contact, ensuring your users get back to work faster.' ),
				array( 'icon' => 'heart-handshake', 'title' => 'Focus on your business', 'text' => 'The Global 4 IT Service Desk is designed to deliver tangible benefits, such as improved business performance, greater efficiency and responsiveness, and an enhanced user experience. Our approach also ensures that your team receives a personalised and empathetic experience.' ),
			),
		)
	),
	cb_tp(
		'split',
		array(
			'tone'       => 'grey',
			'layout'     => 'text-image',
			'imageSide'  => 'left',
			'eyebrow'    => 'Plans',
			'heading'    => 'Choose a managed IT plan that suits you',
			'imageStyle' => 'photo',
			'buttons'    => array( array( 'link' => '/services/managed-it-services/plans/', 'linkText' => 'View our plans', 'linkTarget' => false ) ),
		) + cb_tp_img( 622 ),
		array(
			cb_tp_p( 'Finding the right IT support is essential for any business, which is why we offer a range of flexible plans to suit your unique needs. Whether you are looking for support with your users, endpoints or your wider business environment, we have a plan to match.' ),
			cb_tp_p( 'Each IT support plan is designed to provide robust, proactive support that keeps your systems running smoothly and securely, so you can focus on what matters most: growing your business.' ),
		)
	),
	cb_tp(
		'steps',
		array(
			'tone'        => 'dark',
			'style'       => 'list',
			'eyebrow'     => 'Going beyond SLAs',
			'heading'     => 'We measure how IT feels, not just how fast it is',
			'intro'       => 'Service Level Agreements (SLAs) measure response times, but they do not capture how satisfied your IT users really are. That is why we operate SLAs alongside Experience Level Agreements (XLAs): a way of measuring not just how fast we respond, but how your team actually feels about the service and technology they rely on every day.',
			'buttonLabel' => 'Learn about XLAs',
			'buttonUrl'   => '/services/managed-it-services/support-xla/',
			'steps'       => array(
				array( 'title' => 'How we achieve it', 'text' => 'We consistently focus on user satisfaction, gathering data at every stage of the process so nothing gets overlooked, without adding extra work for your IT users.' ),
				array( 'title' => 'One-click feedback', 'text' => 'A barometer allows staff to express their satisfaction with a single click in the case email, helping us identify individual concerns and measure overall satisfaction with IT as a service.' ),
				array( 'title' => 'Time with your people', 'text' => 'Initial floor walks and introductions build relationships between our teams and yours, and are repeated whenever feasible so users do not simply put up with issues.' ),
				array( 'title' => 'Your experience manager', 'text' => 'You are assigned a dedicated Customer Experience Manager (CXM) who works with you before and after the service commences to ensure the best possible service.' ),
			),
		)
	),
	cb_tp(
		'cards',
		array(
			'tone'    => 'white',
			'style'   => 'light',
			'columns' => 3,
			'eyebrow' => 'Our service desk',
			'heading' => 'Taking your managed IT to the next level',
			'intro'   => 'Our managed IT services are built around your specific demands, providing consistent, comprehensive support whenever and wherever you need it.',
			'cards'   => array(
				array( 'icon' => 'package', 'title' => 'Choose what to outsource', 'text' => 'Our flexible, scalable, and people-centric managed IT support services offer exceptional service levels with added value for continuous improvement.' ),
				array( 'icon' => 'settings', 'title' => 'Tailored to you', 'text' => 'If something goes wrong or users need help, it’s reassuring to know our service desk is available 24/7.' ),
				array( 'icon' => 'shield-check', 'title' => 'Proactive monitoring', 'text' => 'Our service desk engineers prioritise first-contact resolution and service quality, putting customer experience first every time.' ),
			),
		)
	),
	cb_tp(
		'cards',
		array(
			'tone'    => 'grey',
			'style'   => 'service',
			'columns' => 4,
			'eyebrow' => 'Related services',
			'heading' => 'Take a closer look',
			'cards'   => array(
				array( 'icon' => 'microsoft', 'title' => 'Microsoft solutions', 'text' => '', 'link' => '/services/managed-it-services/microsoft/', 'linkText' => 'Find out more' ),
				array( 'icon' => 'shield-keyhole', 'title' => 'Cybersecurity', 'text' => '', 'link' => '/services/managed-it-services/cybersecurity/', 'linkText' => 'Find out more' ),
				array( 'icon' => 'shield-check', 'title' => 'Cyber Essentials', 'text' => '', 'link' => '/services/managed-it-services/cybersecurity/', 'linkText' => 'Find out more' ),
				array( 'icon' => 'globe-lock', 'title' => 'Domain hosting', 'text' => '', 'link' => '/services/managed-it-services/domain-hosting/', 'linkText' => 'Find out more' ),
			),
		)
	),
	cb_tp(
		'faqs',
		array(
			'tone'      => 'white',
			'eyebrow'   => 'FAQs',
			'heading'   => 'Managed IT questions, answered',
			'showPhone' => true,
			'items'     => array(
				array( 'question' => 'How is managed IT different from calling someone when something breaks?', 'answer' => 'Traditional break-fix IT support only steps in once something has already gone wrong, and you are billed for each individual visit or fix. Managed IT services work proactively, monitoring your systems around the clock to catch and resolve issues before they cause downtime, all covered under one predictable monthly plan.' ),
				array( 'question' => 'What’s included in a plan?', 'answer' => 'Plans are tailored to your users, endpoints and business environment, so exact inclusions vary. Get in touch for a plan matched to your setup.' ),
				array( 'question' => 'How quickly can we switch providers?', 'answer' => 'Our team manages the handover from your current provider or in-house setup, so your business experiences minimal disruption during the switch.' ),
				array( 'question' => 'Do you support remote and hybrid teams?', 'answer' => 'Yes. Our managed IT services are built to support your people wherever they are working, with the same monitoring, security and helpdesk access whether your team is in the office, at home or moving between the two.' ),
			),
		)
	),
	cb_tp(
		'areas',
		array (
		  'heading' => 'Supporting Businesses Across England',
		  'intro' => 'Global 4 provides managed IT services to businesses across the whole of England. We\'re based in Horsham, West Sussex; the locations below are just some of the towns and cities where we support clients.',
		  'officeLabel' => 'Our Head Office',
		  'officeTitle' => 'Horsham, West Sussex',
		  'officeText' => 'Our Managed IT Services are run from Horsham, combining expert support with enterprise-grade tools for businesses right across England.',
		  'locations' => 
		  array (
		    0 => 
		    array (
		      'label' => 'Brighton',
		      'region' => 'East Sussex',
		      'url' => '/services/managed-it-services/brighton/',
		    ),
		    1 => 
		    array (
		      'label' => 'Burgess Hill',
		      'region' => 'West Sussex',
		      'url' => '/services/managed-it-services/burgess-hill/',
		    ),
		    2 => 
		    array (
		      'label' => 'Chichester',
		      'region' => 'West Sussex',
		      'url' => '/services/managed-it-services/chichester/',
		    ),
		    3 => 
		    array (
		      'label' => 'Crawley',
		      'region' => 'West Sussex',
		      'url' => '/services/managed-it-services/crawley/',
		    ),
		    4 => 
		    array (
		      'label' => 'Dorking',
		      'region' => 'Surrey',
		      'url' => '/services/managed-it-services/dorking/',
		    ),
		    5 => 
		    array (
		      'label' => 'East Grinstead',
		      'region' => 'West Sussex',
		      'url' => '/services/managed-it-services/east-grinstead/',
		    ),
		    6 => 
		    array (
		      'label' => 'Epsom',
		      'region' => 'Surrey',
		      'url' => '/services/managed-it-services/epsom/',
		    ),
		    7 => 
		    array (
		      'label' => 'Guildford',
		      'region' => 'Surrey',
		      'url' => '/services/managed-it-services/guildford/',
		    ),
		    8 => 
		    array (
		      'label' => 'Haywards Heath',
		      'region' => 'West Sussex',
		      'url' => '/services/managed-it-services/haywards-heath/',
		    ),
		    9 => 
		    array (
		      'label' => 'Leatherhead',
		      'region' => 'Surrey',
		      'url' => '/services/managed-it-services/leatherhead/',
		    ),
		    10 => 
		    array (
		      'label' => 'Littlehampton',
		      'region' => 'West Sussex',
		      'url' => '/services/managed-it-services/littlehampton/',
		    ),
		    11 => 
		    array (
		      'label' => 'London',
		      'region' => 'Greater London',
		      'url' => '/services/managed-it-services/london/',
		    ),
		    12 => 
		    array (
		      'label' => 'Redhill',
		      'region' => 'Surrey',
		      'url' => '/services/managed-it-services/redhill/',
		    ),
		    13 => 
		    array (
		      'label' => 'Reigate',
		      'region' => 'Surrey',
		      'url' => '/services/managed-it-services/reigate/',
		    ),
		    14 => 
		    array (
		      'label' => 'Sevenoaks',
		      'region' => 'Kent',
		      'url' => '/services/managed-it-services/sevenoaks/',
		    ),
		    15 => 
		    array (
		      'label' => 'Woking',
		      'region' => 'Surrey',
		      'url' => '/services/managed-it-services/woking/',
		    ),
		    16 => 
		    array (
		      'label' => 'Worthing',
		      'region' => 'West Sussex',
		      'url' => '/services/managed-it-services/worthing/',
		    ),
		  ),
		)
	),
	cb_tp(
		'cta',
		array(
			'eyebrow'     => 'Free, no obligation, expert advice',
			'heading'     => 'The complete business technology solution',
			'text'        => 'Book a free IT healthcheck with our Horsham-based team. We’ll review your IT, security and support, and explain how managed IT can help your business.',
			'buttonLabel' => 'Get a free IT healthcheck',
			'buttonUrl'   => '/tech-review/',
			'note'        => 'No obligation. No sales pressure. Just honest expert advice.',
		)
	),
);

return array(
	'key'          => 'managedit',
	'post_type'    => 'page',
	'match'        => array( 'path' => 'services/managed-it-services' ),
	'title'        => 'Managed IT Services',
	'status'       => 'publish',
	'blocks'       => array_merge( $cb_blocks, $cb_keep ),
	'placeholders' => array(
		'Hero photo: existing home image (ID 201) used in place of the comp photo',
		'Text and image photo: "[Service desk team photo]" replaced by the existing Managed IT Services image (ID 1703)',
		'Plans image: "[Plans image]" replaced by existing image ID 622',
		'Why Global 4 intro, service-desk intro and XLA intro: comp text was truncated, wording drawn from live-page copy',
		'Related services cards: the one-line descriptions are missing in the source and left blank; Cyber Essentials links to the Cybersecurity page',
		'Head office paragraph: written from the footer address, comp text not available (confirm areas served)',
		'CTA paragraph: comp text truncated, drafted from the home CTA copy',
		'The comp CTA points to #form which does not exist; the button goes to /tech-review/',
	),
);
