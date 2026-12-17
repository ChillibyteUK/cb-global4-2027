<?php
/**
 * Hub page: Services (legacy page was empty). Not a client comp; a simple hero plus cards.
 *
 * @package cb-global4-2027
 */

defined( 'ABSPATH' ) || exit;

return array(
	'key'          => 'hub-services',
	'post_type'    => 'page',
	'match'        => array( 'path' => 'services' ),
	'title'        => 'Services',
	'blocks'       => array(
		cb_tp( 'hero', array( 'layout' => 'page', 'breadcrumb' => true, 'heading' => 'Managed IT and business technology services', 'lead' => 'One trusted provider for your IT support, security, telephony, connectivity, mobile and energy.' ) ),
		cb_tp(
			'cards',
			array(
				'tone'      => 'white',
				'style'     => 'light',
				'columns'   => 3,
				'linkMode'  => 'card',
				'linkLabel' => 'Find out more',
				'cards'     => array(
					array( 'icon' => 'laptop', 'title' => 'Managed IT services', 'text' => 'Proactive, UK-based IT support that keeps your systems running and your people working.', 'link' => '/services/managed-it-services/' ),
					array( 'icon' => 'phone', 'title' => 'Cloud telephony', 'text' => 'Flexible, cloud-hosted telephony that supports working from anywhere.', 'link' => '/services/cloud-telephony/' ),
					array( 'icon' => 'wifi', 'title' => 'Data connectivity', 'text' => 'Reliable business broadband, leased lines and resilient connectivity.', 'link' => '/services/data-connectivity/' ),
					array( 'icon' => 'mobile-phone', 'title' => 'Business mobile', 'text' => 'Business mobile contracts and management, simplified.', 'link' => '/services/business-mobile/' ),
					array( 'icon' => 'lightning', 'title' => 'Business energy', 'text' => 'Compare and manage your business energy with one trusted partner.', 'link' => '/services/business-energy/' ),
				),
			)
		),
		cb_tp( 'cta', array() ),
	),
	'placeholders' => array( 'Card descriptions drafted (legacy hub page was empty).' ),
);
