<?php
/**
 * Test page: Dental practice telephony landing page (replaces landing_page dental-review).
 *
 * @package cb-global4-2027
 */

defined( 'ABSPATH' ) || exit;

$logo = function ( $id, $name ) {
	return array( 'image' => $id, 'name' => $name );
};

return array(
	'key'       => 'dental',
	'post_type' => 'landing_page',
	'match'     => array( 'path' => 'dental-review' ),
	'title'     => 'Dental practice telephony review',
	'status'    => 'publish',
	'blocks'    => array(
		cb_tp(
			'hero',
			array_merge(
				array(
					'layout'       => 'page',
					'breadcrumb'   => false,
					'eyebrow'      => 'Cloud telephony for dental practices',
					'heading'      => 'Never leave a patient on hold again',
					'lead'         => 'A cloud phone system built for busy receptions, with call queues, out-of-hours routing and a direct Dentally integration. From the BDIA\'s exclusive Managed Service Provider.',
					'primaryLabel' => 'Book your free telephony review',
					'primaryUrl'   => '#form',
				),
				cb_tp_img( cb_tp_media( 'cloud-telephony' ), 'sideImage' )
			)
		),
		cb_tp(
			'logos',
			array(
				'tone'    => 'white',
				'style'   => 'grid',
				'columns' => '4',
				'heading' => 'Trusted by dental groups across the UK',
				'logos'   => array(
					$logo( 263, 'Beechwood Dental' ),
					$logo( 264, 'Clyde Munro Dental Group' ),
					$logo( 265, 'Damira Dental Studios' ),
					$logo( 266, 'Dental Beauty Partners' ),
					$logo( 267, 'Dentalessence' ),
					$logo( 269, 'Perfect Smile' ),
					$logo( 270, 'Quality Dental Group' ),
					$logo( 272, 'SmileCare Dental Group' ),
				),
			)
		),
		cb_tp(
			'cards',
			array(
				'tone'    => 'grey',
				'style'   => 'light',
				'columns' => 3,
				'eyebrow' => 'Why practices choose Global 4',
				'heading' => 'Phones built around the way practices work',
				'intro'   => 'One phone system for every surgery and site, designed so patients always get through and your team stays in control.',
				'cards'   => array(
					array( 'icon' => 'phone', 'title' => 'Never miss a patient call', 'text' => 'Call queues and smart routing make sure every patient call is answered, even at your busiest times.' ),
					array( 'icon' => 'dental', 'title' => 'Works with Dentally', 'text' => 'A direct Dentally integration puts patient details in front of your team as the call comes in.' ),
					array( 'icon' => 'clock', 'title' => 'Out of hours, sorted', 'text' => 'Route calls out of hours to the right place, so emergencies and messages are never lost.' ),
					array( 'icon' => 'file-search-corner', 'title' => 'Call recording', 'text' => 'Record calls with 90 days of cloud storage, ready for training and peace of mind.' ),
					array( 'icon' => 'mobile-phone', 'title' => 'Answer from anywhere', 'text' => 'Take practice calls on a desk phone, mobile or desktop app, wherever your team is working.' ),
					array( 'icon' => 'scaling', 'title' => 'Ready to grow', 'text' => 'Add surgeries, sites and users as your group grows, without changing the system.' ),
				),
			)
		),
		cb_tp(
			'split',
			array_merge(
				array(
					'tone'        => 'white',
					'layout'      => 'text-image',
					'imageSide'   => 'right',
					'split'       => '40-60',
					'eyebrow'     => 'Integrations',
					'heading'     => 'Connected to Dentally',
					'imageStyle'  => 'native',
					'buttons'     => array( array( 'link' => '#form', 'linkText' => 'Ask us about integrations' ) ),
				),
				cb_tp_img( 1888 )
			),
			array(
				cb_tp_p( 'Your phone system talks directly to Dentally, so your reception team can see who is calling and log calls against the right patient record.' ),
				cb_tp_p( 'It also connects to the tools you already use, including Outlook, Slack, HubSpot and Salesforce.' ),
			)
		),
		cb_tp(
			'split',
			array_merge(
				array(
					'tone'       => 'dark',
					'layout'     => 'text-image',
					'imageSide'  => 'left',
					'eyebrow'    => 'Customer story',
					'heading'    => 'How we helped Clyde Munro Dental Group',
					'imageStyle' => 'photo',
					'buttons'    => array( array( 'link' => '/customer-stories/', 'linkText' => 'Read the case study' ) ),
				),
				cb_tp_img( 260 )
			),
			array(
				cb_tp_p( '[Short summary of the Clyde Munro Dental Group story: telephony, broadband, managed IT and energy from one partner, scaling as the group grew.]' ),
				cb_tp_p( '<strong>37.5%</strong> Saving. <strong>16 to 50</strong> Practices supported as they grew.' ),
			)
		),
		cb_tp(
			'split',
			array_merge(
				array(
					'tone'       => 'grey',
					'layout'     => 'text-image',
					'imageSide'  => 'right',
					'split'      => '60-40',
					'eyebrow'    => 'British Dental Industry Association',
					'heading'    => 'The BDIA\'s exclusive Managed Service Provider',
					'imageStyle' => 'native',
				),
				cb_tp_img( 1738 )
			),
			array(
				cb_tp_p( 'We\'ve been appointed exclusive Managed Service Provider to the British Dental Industry Association.' ),
			)
		),
		cb_tp(
			'steps',
			array(
				'tone'    => 'white',
				'style'   => 'row',
				'eyebrow' => 'How it works',
				'heading' => 'Your free telephony review, in three steps',
				'intro'   => 'Quick, practical and with no obligation.',
				'steps'   => array(
					array( 'title' => 'We talk', 'text' => 'We learn how your practice or group handles calls today and where it falls short.' ),
					array( 'title' => 'We show you', 'text' => 'A short demonstration of the system, built around the way your practices work.' ),
					array( 'title' => 'We tailor a proposal', 'text' => 'A clear proposal that fits your practices, your budget and your plans for growth.' ),
				),
			)
		),
		cb_tp(
			'form',
			array(
				'tone'        => 'grey',
				'layout'      => 'split',
				'anchor'      => 'form',
				'eyebrow'     => 'Book your review',
				'heading'     => 'Book your free telephony review',
				'intro'       => 'Tell us a little about your practice and we\'ll arrange a time that suits you.',
				'formId'      => 1500,
				'cardTitle'   => 'Book your free telephony review',
				'showContact' => true,
				'contactTitle' => 'Prefer to talk?',
				'contactText' => 'Call us on 01403 272910.',
			)
		),
	),
	'placeholders' => array(
		'Hero image: uses the existing cloud-telephony media item, comp artwork (desk phone/mobile/desktop app) not in library',
		'Clyde Munro story summary paragraph is a [bracketed] placeholder',
		'Form is CF7 "LP Form" (1500): comp fields (practice name, number of practices, current phones) are not in that form',
		'BDIA badge and "BDIA Member" logo band approximated with split block',
	),
);
