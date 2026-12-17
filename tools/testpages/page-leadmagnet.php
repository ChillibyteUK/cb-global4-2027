<?php
/**
 * Test page: Landing page with lead magnet (creates a landing_page).
 *
 * @package cb-global4-2027
 */

defined( 'ABSPATH' ) || exit;

$lg = function ( $id, $name ) {
	return array( 'image' => $id, 'name' => $name );
};

return array(
	'key'       => 'leadmagnet',
	'post_type' => 'landing_page',
	'match'     => array(),
	'title'     => 'Cyber security checklist',
	'slug'      => 'cyber-security-checklist',
	'status'    => 'publish',
	'blocks'    => array(
		cb_tp(
			'hero',
			array(
				'layout'        => 'form',
				'breadcrumb'    => false,
				'eyebrow'       => 'Free guide',
				'heading'       => 'The cyber security checklist for UK small businesses',
				'lead'          => 'A practical, jargon-free checklist from our security team. Work through it in an afternoon and know exactly where your business stands.',
				'formShortcode' => '[g4_lead_magnet id="0"]',
			),
			array()
		),
		cb_tp(
			'intro',
			array(
				'tone'    => 'white',
				'layout'  => 'stack',
				'heading' => 'What you\'ll get',
				'intro'   => '<ul><li>The basics every business should have in place</li><li>Quick wins you can sort this week</li><li>What to do if something goes wrong</li></ul>',
			)
		),
		cb_tp(
			'logos',
			array(
				'tone'    => 'white',
				'style'   => 'row',
				'heading' => 'Trusted by organisations across the UK',
				'logos'   => array(
					$lg( 27, 'Battersea' ), $lg( 29, 'Castles and Coasts' ), $lg( 30, 'CEX' ), $lg( 31, 'Honda' ),
					$lg( 32, 'NHS Wales' ), $lg( 33, 'Pret' ), $lg( 34, 'Royal Academy of Arts' ), $lg( 35, 'Steer' ),
					$lg( 36, 'Topps Tiles' ), $lg( 37, 'University of London' ), $lg( 38, 'Yokohama' ),
				),
			)
		),
		cb_tp(
			'cards',
			array(
				'tone'    => 'grey',
				'style'   => 'light',
				'columns' => 3,
				'eyebrow' => 'What\'s inside',
				'heading' => 'Six areas to check, in plain English',
				'intro'   => 'Each section explains why it matters, what good looks like and what to do next.',
				'cards'   => array(
					array( 'icon' => 'lock', 'title' => 'Passwords and sign-in', 'text' => '[Short description of this checklist section]' ),
					array( 'icon' => 'messages-square', 'title' => 'Email and phishing', 'text' => '[Short description of this checklist section]' ),
					array( 'icon' => 'settings', 'title' => 'Updates and patching', 'text' => '[Short description of this checklist section]' ),
					array( 'icon' => 'file-cog', 'title' => 'Backups that work', 'text' => '[Short description of this checklist section]' ),
					array( 'icon' => 'laptop', 'title' => 'Devices and access', 'text' => '[Short description of this checklist section]' ),
					array( 'icon' => 'shield-check', 'title' => 'If something goes wrong', 'text' => '[Short description of this checklist section]' ),
				),
			)
		),
		cb_tp(
			'stats',
			array(
				'tone'  => 'white',
				'style' => 'band',
				'items' => array(
					array( 'figure' => '1998', 'suffix' => '', 'caption' => 'Established' ),
					array( 'figure' => '9', 'suffix' => ' mins', 'caption' => 'Average ticket response' ),
					array( 'figure' => '85', 'suffix' => '%', 'caption' => '[Stat caption from the comp]' ),
					array( 'figure' => '7', 'suffix' => '', 'caption' => '[Stat caption from the comp]' ),
				),
			)
		),
		cb_tp(
			'logos',
			array(
				'tone'    => 'grey',
				'style'   => 'grid',
				'columns' => '4',
				'eyebrow' => 'Written by people who do this every day',
				'heading' => 'Security advice from an accredited team',
				'intro'   => '[Accreditation paragraph from the comp]',
				'logos'   => array(
					$lg( 244, 'Microsoft Solutions Partner (Modern Work)' ),
					$lg( 245, 'Cyber Essentials Plus' ),
					$lg( 249, 'ISO/IEC 27001 (ISOQAR)' ),
					$lg( 247, 'ISO 9001 (ISOQAR)' ),
				),
			)
		),
		cb_tp(
			'cta',
			array(
				'variant'     => 'panel',
				'eyebrow'     => 'Free guide',
				'heading'     => 'Know where your business stands',
				'text'        => '[CTA paragraph from the comp]',
				'buttonLabel' => 'Get the free checklist',
				'buttonUrl'   => '#top',
				'showPhone'   => true,
			)
		),
	),
	'placeholders' => array(
		'Hero form: [g4_lead_magnet id="0"] shortcode placeholder - needs a lead magnet created in Lead Magnets and the g4-lead-magnets plugin activated',
		'Six checklist card descriptions',
		'Stats captions for 85% and 7, accreditation paragraph, CTA paragraph (comp copy not in analysis)',
		'Logo strip: 11 of the 12 Home logos found in the library',
	),
);
