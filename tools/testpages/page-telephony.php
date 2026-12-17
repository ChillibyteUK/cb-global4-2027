<?php
/**
 * Test page: Cloud Telephony (replaces services/cloud-telephony).
 *
 * @package cb-global4-2027
 */

defined( 'ABSPATH' ) || exit;

// Copy carried over from the live page (benefits, features, FAQ answers).
$cb_d = array (
  'benefits' => 
  array (
    0 => 
    array (
      'title' => 'Cloud-based VoIP',
      'text' => 'Leverage the power of the cloud to deliver crystal-clear voice calls, integrated messaging, and versatile features tailored to your business needs. Enjoy the flexibility of accessing your phone system from anywhere, ensuring uninterrupted connectivity and enhancing collaboration among your team members.',
    ),
    1 => 
    array (
      'title' => 'Streamlined Administration',
      'text' => 'Intuitive administrative controls, empowering you to manage users, settings, and features effortlessly. With a user-friendly interface and centralised management, you can efficiently oversee your telephony operations, make instant updates, and ensure seamless communication across your organisation.',
    ),
    2 => 
    array (
      'title' => 'Versatility and Scalability',
      'text' => 'Designed to adapt to your evolving needs, our solution offers unparalleled flexibility and scalability. Whether you’re a small start-up or a growing enterprise, our hosted telephony effortlessly scales alongside your business, accommodating expansion without disruptions.',
    ),
    3 => 
    array (
      'title' => 'Integration of Data',
      'text' => 'Enjoy the convenience of synchronised data across various platforms, ensuring that your team has access to real-time information, streamlining workflows, and optimising decision-making processes allowing you to elevate your business operations.',
    ),
    4 => 
    array (
      'title' => 'CRM Integration',
      'text' => 'With a range of plug & play integrations, alongside a comprehensive Open-API and webhook library, Our Hosted Telephony solutions allow partners to offer a cohesive SaaS ecosystem for customers.',
    ),
    5 => 
    array (
      'title' => 'Cost Savings',
      'text' => 'Hosted telephony eliminates the need for costly hardware, offering a subscription-based model that aligns with your budget while providing enterprise-level communication capabilities. Additionally, with reduced maintenance and support requirements, you’ll experience minimised operational expenses.',
    ),
    6 => 
    array (
      'title' => 'Contact Centre',
      'text' => 'Our platform is tailored to enhance customer interactions, offering seamless integration of voice, messaging, and data to streamline operations. With robust features like intelligent call routing, real-time analytics, and scalable capacity, we empower your agents to deliver exceptional customer service.',
    ),
    7 => 
    array (
      'title' => 'Enhanced Mobility',
      'text' => 'Empower your workforce to stay connected from anywhere, at any time, using any device. Our solution provides seamless integration, enabling employees to make and receive calls, access voicemail, and collaborate through messaging and video conferencing, regardless of their location.',
    ),
    8 => 
    array (
      'title' => 'Increase Productivity',
      'text' => 'With advanced features like call routing, conferencing, and real-time messaging, your workforce can stay connected and productive, driving efficiency across the organisation. Say hello to increased productivity as our Hosted Telephony simplifies communication, allowing your team to focus on what matters most.',
    ),
  ),
  'benefits_intro' => 'Improve your business communication efficiency with a system designed to be tailored to your customer journey.',
  'features' => 
  array (
    0 => 
    array (
      'title' => 'Hunt Groups',
      'text' => 'Route calls to a group of users, with a range of options including simultaneous, sequential, and round-robin.',
    ),
    1 => 
    array (
      'title' => 'Call Queues',
      'text' => 'Route calls to key business numbers so they ring simultaneously within a team or department.',
    ),
    2 => 
    array (
      'title' => 'Time Diaries',
      'text' => 'Assign call routes for your business operating hours, with alternative out-of-hours and holiday routes.',
    ),
    3 => 
    array (
      'title' => 'IVR Menus',
      'text' => 'Let callers choose their destination with touch-tone inputs, incorporating bespoke or default voice prompts.',
    ),
    4 => 
    array (
      'title' => 'Call Forwarding',
      'text' => 'Divert calls to an alternative destination, including other groups, extensions, or personal numbers.',
    ),
    5 => 
    array (
      'title' => 'Call Screening',
      'text' => 'Screen and block calls from unknown or unwanted numbers to ensure your lines stay open for customers.',
    ),
    6 => 
    array (
      'title' => 'Dial-by Extension',
      'text' => 'Allow callers to reach individual users from your primary business number by keying in the extension number.',
    ),
    7 => 
    array (
      'title' => 'Caller ID Routing',
      'text' => 'Handle calls from important customers or frequent callers with custom routing including automatic diverts.',
    ),
    8 => 
    array (
      'title' => 'SIP Trunks',
      'text' => 'Configure SIP trunks to route calls to an on-site PBX while integrating key features from our solution.',
    ),
    9 => 
    array (
      'title' => 'Text-to-speech',
      'text' => 'Create custom audio files by typing your greetings and IVR prompts, and selecting a voice preference.',
    ),
    10 => 
    array (
      'title' => 'Wallboards and Reporting',
      'text' => 'Live or scheduled overviews of statistics including wait times, number of calls answered or abandoned.',
    ),
    11 => 
    array (
      'title' => 'Call Recording',
      'text' => 'Keep a record of your calls for training or dispute resolution, with up to 90 days rolling cloud storage included.',
    ),
    12 => 
    array (
      'title' => 'Voicemail',
      'text' => 'Set up user or team mailboxes, with voicemail-to-email, PIN protection, and configurable notifications.',
    ),
    13 => 
    array (
      'title' => 'On-hold Playlists',
      'text' => 'Configure custom on-hold playlists with your choice of greetings, on-hold music, and in-call messaging.',
    ),
    14 => 
    array (
      'title' => 'Call Parking',
      'text' => 'Free up your line and let other users offer support by parking multiple calls instead of putting them on hold.',
    ),
    15 => 
    array (
      'title' => 'Call Monitoring',
      'text' => 'Support team members by listening to their calls, whispering instructions, or taking control if required.',
    ),
    16 => 
    array (
      'title' => 'Shortcodes',
      'text' => 'Create instant commands for features such as call parking, call monitoring, and switching call routes.',
    ),
    17 => 
    array (
      'title' => 'Presence Settings',
      'text' => 'Keep track of your colleagues’ availability with a live display when they are available, or taking a call.',
    ),
  ),
  'features_intro' => 'Explore key features of our Cloud Telephony offering that make it one of the most versatile and cost effective business communications solution you can buy.',
  'faqs' => 
  array (
    0 => 
    array (
      'question' => 'What is Cloud Telephony?',
      'answer' => 'Cloud Telephony, also known as hosted telephony, refers to a communication system where the hardware and infrastructure necessary for managing calls are hosted off-site in the cloud. This service allows businesses to access advanced telephony features and functionalities over the internet, offering scalability, flexibility, and cost-efficiency without the need for on-premises equipment. With Cloud Telephony, organisations can streamline their communications, enjoying enhanced mobility, easier management, and seamless integration with other business applications.',
    ),
    1 => 
    array (
      'question' => 'How does Cloud Telephony work?',
      'answer' => 'Cloud Telephony operates by leveraging cloud-based technology to manage communication services over the internet. It functions through a service provider’s infrastructure that stores and maintains the necessary hardware and software remotely.

When utilising Cloud Telephony, calls are transmitted as data packets over the internet rather than traditional phone lines. This technology allows businesses to access a wide range of telephony features, including voice calls, voicemail, conferencing, and more, all managed through an intuitive online interface. With Cloud Telephony, users can experience enhanced flexibility, scalability, and cost-effectiveness as the system adapts seamlessly to evolving business needs without the requirement for extensive on-site equipment.',
    ),
    2 => 
    array (
      'question' => 'How can Cloud Telephony benefit my business?',
      'answer' => 'Cloud Telephony offers numerous benefits for businesses seeking advanced communication solutions. By embracing Cloud Telephony, organisations can enjoy enhanced flexibility, scalability, and cost-efficiency in their communication systems.

This technology allows seamless integration with various devices, enabling employees to stay connected from any location with internet access. Additionally, Cloud Telephony offers advanced features like call routing, voicemail, conferencing, and analytics, empowering businesses to streamline operations and improve customer interactions.

With its scalable nature, Cloud Telephony accommodates business growth without the need for significant infrastructure changes, making it a reliable and future-proof solution for modern communication needs.',
    ),
    3 => 
    array (
      'question' => 'What are the downsides of Cloud Telephony?',
      'answer' => 'Given its reliance on internet connectivity, a strong and reliable connection is imperative to effectively support a cloud system. Insufficient connectivity may adversely affect call quality. However, in today’s business landscape, there is a wealth of dependable and dedicated services available. Therefore, there’s no need for businesses to tolerate subpar internet connections, as various reliable options exist to ensure seamless and high-quality communication experiences.',
    ),
    4 => 
    array (
      'question' => 'Is Cloud Telephony secure?',
      'answer' => 'Cloud Telephony calls are carried over the internet rather than traditional phone lines, so security depends on the provider\'s platform rather than physical wiring. Global 4\'s platform is built with business-grade security as standard, so you are not trading convenience for risk.',
    ),
    5 => 
    array (
      'question' => 'How much does Cloud Telephony cost?',
      'answer' => 'Cloud Telephony is typically priced as a monthly subscription per user, which makes costs predictable and easy to scale as your team grows or changes. Pricing depends on the number of users, the features you need and any existing hardware you want to keep using. Get in touch for a tailored quote.',
    ),
    6 => 
    array (
      'question' => 'Can I keep my existing business number?',
      'answer' => 'In most cases, yes. Existing landline and mobile numbers can usually be ported across to your new Cloud Telephony system, so your business keeps the same contact details customers already know.',
    ),
    7 => 
    array (
      'question' => 'How long does it take to switch to Cloud Telephony?',
      'answer' => 'Switching to Cloud Telephony is generally quicker than installing a traditional on-site phone system, since there is no new hardware to fit. Our team manages the transition to keep disruption to a minimum.',
    ),
    8 => 
    array (
      'question' => 'Do I need special hardware for Cloud Telephony?',
      'answer' => 'No new on-site equipment is required, though your team will need IP-compatible desk phones, or the option to make and receive calls through a mobile or desktop app instead. ',
    ),
  ),
);

$cb_keep = array();
$cb_page = get_page_by_path( 'services/cloud-telephony', OBJECT, 'page' );
if ( $cb_page ) {
	foreach ( parse_blocks( $cb_page->post_content ) as $cb_b ) {
		if ( 'core/html' === $cb_b['blockName'] ) {
			$cb_keep[] = $cb_b;
		}
	}
}

$cb_feature_icons = array(
	'Hunt Groups'             => 'building-2',
	'Call Queues'             => 'loader',
	'Time Diaries'            => 'calendar-check',
	'IVR Menus'               => 'file-cog',
	'Call Forwarding'         => 'phone-alt',
	'Call Screening'          => 'shield-check',
	'Dial-by Extension'       => 'phone',
	'Caller ID Routing'       => 'magnifier',
	'SIP Trunks'              => 'wifi',
	'Text-to-speech'          => 'messages-square',
	'Wallboards and Reporting' => 'file-chart-column',
	'Call Recording'          => 'file-search-corner',
	'Voicemail'               => 'bell',
	'On-hold Playlists'       => 'music-4',
	'Call Parking'            => 'clock',
	'Call Monitoring'         => 'monitor-cloud',
	'Shortcodes'              => 'lightning',
	'Presence Settings'       => 'user',
);
$cb_features = array();
foreach ( $cb_d['features'] as $cb_f ) {
	$cb_title = $cb_f['title'];
	if ( 'Call Recording' === $cb_title ) {
		$cb_title = 'Call Recording (90 days rolling)';
	}
	$cb_features[] = array(
		'icon'  => isset( $cb_feature_icons[ $cb_f['title'] ] ) ? $cb_feature_icons[ $cb_f['title'] ] : 'phone',
		'title' => $cb_title,
		'text'  => $cb_f['text'],
	);
}
$cb_benefits = array();
foreach ( $cb_d['benefits'] as $cb_f ) {
	$cb_benefits[] = array( 'icon' => '', 'title' => $cb_f['title'], 'text' => $cb_f['text'] );
}

$cb_blocks = array(
	cb_tp(
		'hero',
		array(
			'layout'         => 'page',
			'breadcrumb'     => true,
			'eyebrow'        => 'Cloud phone systems for UK businesses',
			'heading'        => 'Cloud Telephony',
			'lead'           => "Switch your business to Cloud Telephony: a hosted phone system that grows with you, works from anywhere and replaces costly on-site hardware with one flexible, cloud-based platform.\n\nCalls on any device. Works with Microsoft Teams and your CRM. No on-site hardware.",
			'primaryLabel'   => 'See features',
			'primaryUrl'     => '#features',
			'secondaryLabel' => 'Contact our team',
			'secondaryUrl'   => '/contact/',
		) + cb_tp_img( 1108, 'sideImage' )
	),
	cb_tp(
		'split',
		array(
			'tone'       => 'white',
			'layout'     => 'text-image',
			'imageSide'  => 'right',
			'split'      => '40-60',
			'eyebrow'    => 'Communication made simple',
			'heading'    => 'What is Cloud Telephony?',
			'imageStyle' => 'panel',
			'blend'      => true,
		) + cb_tp_img( 1011 ),
		array(
			cb_tp_p( 'Cloud Telephony is a hosted business phone system delivered over the internet instead of through on-site hardware or traditional phone lines. It gives your team advanced calling features, including call routing, voicemail and conferencing, on any device, from anywhere.' ),
			cb_tp_p( 'At Global 4, we build Cloud Telephony systems that scale with your business, adding lines, users and features without new hardware or disruption.' ),
		)
	),
	cb_tp(
		'split',
		array(
			'tone'       => 'grey',
			'layout'     => 'text-image',
			'imageSide'  => 'left',
			'eyebrow'    => 'Collaborate team-wide, with ease',
			'heading'    => 'Feature-rich hosted telephony, built for business',
			'imageStyle' => 'native',
			'buttons'    => array( array( 'link' => '/contact/', 'linkText' => 'Request a demo', 'linkTarget' => false ) ),
		) + cb_tp_img( 2620 ),
		array(
			cb_tp_p( 'Empower your team to work from any location, using any device, and harness the full potential of voice, video, messaging, file sharing, and an array of other tools, all with our Cloud Telephony solution.' ),
		)
	),
	cb_tp(
		'steps',
		array(
			'tone'    => 'white',
			'style'   => 'row',
			'eyebrow' => 'How it works',
			'heading' => 'How Cloud Telephony works, in three steps',
			'intro'   => 'From the moment someone calls you to the moment your team answers, three things happen.',
			'steps'   => array(
				array( 'title' => 'Call conversion', 'text' => 'Your calls are converted into data and routed through your provider’s cloud platform.' ),
				array( 'title' => 'Platform application', 'text' => 'The platform applies your call routing rules, IVR menus and features in real time.' ),
				array( 'title' => 'Call delivery', 'text' => 'Calls are delivered to your team on any device, including IP desk phones, mobiles and laptops, wherever they are working.' ),
			),
		)
	),
	cb_tp(
		'cards',
		array(
			'tone'    => 'grey',
			'style'   => 'service',
			'columns' => 4,
			'eyebrow' => 'Explore Cloud Telephony',
			'heading' => 'Take a closer look',
			'cards'   => array(
				array( 'icon' => 'phone', 'title' => 'Cloud Telephony products', 'text' => '', 'link' => '/services/cloud-telephony/cloud-telephony-products/', 'linkText' => 'Find out more' ),
				array( 'icon' => 'orbit', 'title' => 'Integrations', 'text' => '', 'link' => '/services/cloud-telephony/integrations/', 'linkText' => 'Find out more' ),
				array( 'icon' => 'loader', 'title' => 'AI', 'text' => '[One line on the AI call features]', 'link' => '/services/cloud-telephony/ai/', 'linkText' => 'Find out more' ),
				array( 'icon' => 'music-4', 'title' => 'Music on hold', 'text' => '', 'link' => '/services/cloud-telephony/music-on-hold/', 'linkText' => 'Find out more' ),
			),
		)
	),
	cb_tp(
		'cards',
		array(
			'tone'    => 'grey',
			'style'   => 'light',
			'columns' => 3,
			'eyebrow' => 'Benefits',
			'heading' => 'Cloud Telephony, designed for business',
			'intro'   => $cb_d['benefits_intro'],
			'cards'   => $cb_benefits,
		)
	),
	cb_tp(
		'cards',
		array(
			'anchor'  => 'features',
			'tone'    => 'white',
			'style'   => 'light',
			'columns' => 3,
			'eyebrow' => 'Features',
			'heading' => 'Advanced Cloud Telephony features',
			'intro'   => $cb_d['features_intro'],
			'cards'   => $cb_features,
		)
	),
	cb_tp(
		'split',
		array(
			'tone'       => 'grey',
			'layout'     => 'text-image',
			'imageSide'  => 'left',
			'eyebrow'    => 'Integrations',
			'heading'    => 'Integrate with the tools your business relies on',
			'imageStyle' => 'native',
			'buttons'    => array( array( 'link' => '/services/cloud-telephony/integrations/', 'linkText' => 'View integrations', 'linkTarget' => false ) ),
		) + cb_tp_img( 1038 ),
		array(
			cb_tp_p( 'With a range of plug & play integrations, alongside a comprehensive Open-API and webhook library, our Cloud Telephony solutions connect to Microsoft Teams, your CRM and the tools your business relies on, so partners can offer a cohesive SaaS ecosystem for customers.' ),
		)
	),
	cb_tp(
		'quotes',
		array(
			'tone'    => 'dark',
			'style'   => 'dark-quote',
			'eyebrow' => 'Why Global 4',
			'heading' => 'Why UK businesses choose Global 4 for Cloud Telephony',
			'intro'   => 'We firmly believe in tailoring solutions to fit the needs of each business. Starting as a small independent telephony provider, we’ve evolved into a multi-award-winning entity, offering cutting-edge solutions across diverse industry verticals.',
			'quote'   => 'I would not hesitate to recommend Global 4 to any company interested in reviewing telephony setup.',
			'name'    => 'Nick Ballam',
			'role'    => 'European IT Controller, InMusic',
			'ctaText' => 'Talk to our telephony team',
			'ctaUrl'  => '/contact/',
		)
	),
	cb_tp(
		'feed',
		array(
			'tone'         => 'white',
			'source'       => 'selected_case_studies',
			'selectedIds'  => array( 2088, 2248, 588 ),
			'eyebrow'      => 'Customer stories',
			'heading'      => 'See how we’ve helped businesses like yours',
			'showViewAll'  => true,
			'viewAllLabel' => 'View all customer stories',
			'viewAllUrl'   => '/customers/',
		)
	),
	cb_tp(
		'faqs',
		array(
			'tone'      => 'grey',
			'heading'   => 'Frequently asked questions about Cloud Telephony',
			'showPhone' => true,
			'items'     => $cb_d['faqs'],
		)
	),
	cb_tp(
		'cta',
		array(
			'eyebrow'     => 'Free, no obligation, expert advice',
			'heading'     => 'Ready to move your phones to the cloud?',
			'buttonLabel' => 'Book your free technology review',
			'buttonUrl'   => '/tech-review/',
		)
	),
);

return array(
	'key'          => 'telephony',
	'post_type'    => 'page',
	'match'        => array( 'path' => 'services/cloud-telephony' ),
	'title'        => 'Cloud Telephony',
	'status'       => 'publish',
	'blocks'       => array_merge( $cb_blocks, $cb_keep ),
	'placeholders' => array(
		'AI card line "[One line on the AI call features]" (outstanding in the comp)',
		'Quick-link cards: descriptions not in the source, left blank; Cloud Telephony products and AI child pages are currently drafts',
		'Case studies: Clyde Munro Dental Group has no case-study post, InMusic used instead alongside Vet 2 U and AIG Group',
		'Hero image uses the existing hosted-telephony image (ID 1108), not the comp device mock',
		'"How it works" intro and integrations paragraph: comp text truncated, drafted from live copy',
		'Hero tick bullets folded into the lead paragraph',
	),
);
