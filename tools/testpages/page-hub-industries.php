<?php
/**
 * Hub page: Industries (legacy page was empty). Not a client comp; a simple hero plus cards.
 *
 * @package cb-global4-2027
 */

defined( 'ABSPATH' ) || exit;

$rows = array(
	array( 'home', 'Estate agents', 'estate-agents' ),
	array( 'dental', 'Dentistry', 'dentistry' ),
	array( 'pill', 'Pharmacies', 'pharmacies' ),
	array( 'school', 'Education', 'education' ),
	array( 'horse-toy', 'Early years', 'early-years' ),
	array( 'heart-handshake', 'Charities', 'charities' ),
	array( 'shopping-bag', 'Retail shops', 'retail-shops' ),
);
$cards = array();
foreach ( $rows as $r ) {
	$cards[] = array( 'icon' => $r[0], 'title' => $r[1], 'text' => 'IT and communications built around how ' . strtolower( $r[1] ) . ' work.', 'link' => '/industries/' . $r[2] . '/' );
}

return array(
	'key'          => 'hub-industries',
	'post_type'    => 'page',
	'match'        => array( 'path' => 'industries' ),
	'title'        => 'Industries',
	'blocks'       => array(
		cb_tp( 'hero', array( 'layout' => 'page', 'breadcrumb' => true, 'heading' => 'Technology for your industry', 'lead' => 'We support organisations across the UK, with specialist experience in these sectors.' ) ),
		cb_tp( 'cards', array( 'tone' => 'white', 'style' => 'light', 'columns' => 3, 'linkMode' => 'card', 'linkLabel' => 'Find out more', 'cards' => $cards ) ),
		cb_tp( 'cta', array() ),
	),
	'placeholders' => array( 'Card descriptions drafted (legacy hub page was empty).' ),
);
