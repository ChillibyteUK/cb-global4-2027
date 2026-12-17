<?php
/**
 * Shared helper for the Managed IT sub-navigation pill row used by the Managed IT sub-page test pages.
 *
 * @package cb-global4-2027
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'cb_tp_managed_it_subnav' ) ) {
	/**
	 * The six-pill Managed IT sub-nav block.
	 *
	 * @return array
	 */
	function cb_tp_managed_it_subnav() {
		$base  = '/services/managed-it-services/';
		$pills = array(
			'IT helpdesk'            => 'it-helpdesk',
			'Dedicated IT engineers' => 'dedicated-it-engineers',
			'Co-managed IT'          => 'co-managed-it',
			'IT strategy and vCIO'   => 'it-strategy-and-vcio',
			'Hardware procurement'   => 'hardware-procurement',
			'Vendor management'      => 'vendor-management',
		);
		$items = array();
		foreach ( $pills as $label => $slug ) {
			$items[] = array( 'label' => $label, 'url' => $base . $slug . '/' );
		}
		return cb_tp( 'subnav', array( 'label' => 'Managed IT', 'items' => $items ) );
	}
}
