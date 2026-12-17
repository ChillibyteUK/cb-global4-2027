<?php
/**
 * cb-spacer is retired: the new blocks own their vertical rhythm (section
 * padding), so legacy spacers would double the gaps. Dropped on conversion
 * and reported as 'converted' with no output blocks. Use the core Spacer
 * block (default 3rem) where a gap is genuinely needed.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Legacy cb-spacer: dropped.
 *
 * @param array $d   Unflattened data.
 * @param array $ctx Context.
 * @return array
 */
function cb_migrate_cb_spacer( array $d, array $ctx ) {
	return array();
}
