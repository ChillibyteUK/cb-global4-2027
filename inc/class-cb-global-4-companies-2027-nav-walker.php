<?php
/**
 * Lightweight nav walker. Outputs nav-link/dropdown-menu class names (kept
 * for familiarity) but has none of Bootstrap's navwalker complexity — no
 * linkmod/icon handling, no Bootstrap 4/5 branching. Submenus are shown via
 * dropdown-toggle buttons, which are accessible and work with keyboard navigation.
 *
 * @package cb-global4-2027
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'CB_Global_4_Companies_2027_Nav_Walker' ) ) {

	/**
	 * Custom nav walker.
	 */
	class CB_Global_4_Companies_2027_Nav_Walker extends Walker_Nav_Menu {

		/**
		 * Holds the id of the submenu currently being opened, so start_lvl()
		 * can target the same id the preceding start_el() pointed its
		 * dropdown-toggle button's aria-controls at.
		 *
		 * @var string
		 */
		protected $current_submenu_id = '';

		/**
		 * Label of the submenu being opened when it renders as a desktop panel
		 * (most children are pages with a menu intro), otherwise an empty string.
		 *
		 * @var string
		 */
		protected $panel_label = '';

		/**
		 * Whether that panel is short enough to stay in one column.
		 *
		 * @var bool
		 */
		protected $panel_single = false;

		/**
		 * Notes whether a dropdown should render as a panel before walking it.
		 *
		 * @param object $element           Menu item.
		 * @param array  $children_elements Remaining children, keyed by parent ID.
		 * @param int    $max_depth         Max depth.
		 * @param int    $depth             Current depth.
		 * @param array  $args              Walker args.
		 * @param string $output            Passed by reference.
		 * @return void
		 */
		public function display_element( $element, &$children_elements, $max_depth, $depth, $args, &$output ) {
			if ( $element && 0 === $depth ) {
				$this->panel_label = '';
				$children = $children_elements[ $element->ID ] ?? array();
				$filled   = array_filter( $children, static fn( $child ) => '' !== cb_global4_2027_menu_field( $child, 'intro' ) );
				if ( count( $filled ) * 2 > count( $children ) ) {
					$this->panel_label  = $element->title;
					$this->panel_single = count( $children ) <= 6;
				}
			}
			parent::display_element( $element, $children_elements, $max_depth, $depth, $args, $output );
		}

		/**
		 * Starts the list before the elements are added.
		 *
		 * @param string   $output Passed by reference.
		 * @param int      $depth  Depth of menu item.
		 * @param stdClass $args   Menu args.
		 * @return void
		 */
		public function start_lvl( &$output, $depth = 0, $args = null ) {
			$panel   = 0 === $depth && '' !== $this->panel_label;
			$output .= '<ul class="dropdown-menu' . ( $panel ? ' dropdown-menu--panel' . ( $this->panel_single ? ' dropdown-menu--single' : '' ) : '' ) . '" id="' . esc_attr( $this->current_submenu_id ) . '">';
			if ( $panel ) {
				$output .= '<li class="dropdown-menu__label" aria-hidden="true">' . esc_html( $this->panel_label ) . '</li>';
			}
		}

		/**
		 * Ends the list after the elements are added.
		 *
		 * @param string   $output Passed by reference.
		 * @param int      $depth  Depth of menu item.
		 * @param stdClass $args   Menu args.
		 * @return void
		 */
		public function end_lvl( &$output, $depth = 0, $args = null ) {
			$output .= '</ul>';
		}

		/**
		 * Starts the element output.
		 *
		 * @param string   $output Passed by reference.
		 * @param WP_Post  $item   Menu item.
		 * @param int      $depth  Depth of menu item.
		 * @param stdClass $args   Menu args.
		 * @param int      $id     Menu item ID.
		 * @return void
		 */
		public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
			$has_children = in_array( 'menu-item-has-children', $item->classes, true );
			$is_current   = in_array( 'current-menu-item', $item->classes, true );

			$li_classes = array( 'nav-item' );
			if ( in_array( 'nav-desktop-only', $item->classes, true ) ) {
				$li_classes[] = 'nav-desktop-only';
			}
			if ( $has_children ) {
				$li_classes[] = 'dropdown';
			}

			$output .= '<li class="' . esc_attr( implode( ' ', $li_classes ) ) . '">';

			if ( $has_children ) {
				// Dropdown parents never navigate — the whole item is the toggle.
				$this->current_submenu_id = 'dropdown-' . $item->ID;
				$output                  .= '<button type="button" class="nav-link dropdown-toggle" aria-haspopup="true" aria-expanded="false" aria-controls="' . esc_attr( $this->current_submenu_id ) . '">';
				$output                  .= '<span>' . esc_html( $item->title ) . '</span>';
				$output                  .= '<svg width="12" height="12" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M2.5 4.5 6 8l3.5-3.5" /></svg>';
				$output                  .= '</button>';
			} else {
				$link_classes = array( 'nav-link' );
				if ( $is_current ) {
					$link_classes[] = 'active';
				}

				$output .= '<a class="' . esc_attr( implode( ' ', $link_classes ) ) . '" href="' . esc_url( $item->url ) . '"';
				if ( $is_current ) {
					$output .= ' aria-current="page"';
				}
				$output .= '>';
				$output .= ( $depth && '' !== $this->panel_label ) ? $this->panel_item( $item ) : esc_html( $item->title );
				$output .= '</a>';
			}
		}

		/**
		 * Inner markup of a panel link: icon tile, title and intro. Below the
		 * nav breakpoint only the menu item's own title shows (see header.css).
		 *
		 * @param WP_Post $item Menu item.
		 * @return string
		 */
		protected function panel_item( $item ) {
			$icon  = get_icon( cb_global4_2027_menu_field( $item, 'icon' ) );
			$intro = cb_global4_2027_menu_field( $item, 'intro' );
			$title = cb_global4_2027_menu_field( $item, 'title' );
			$title = '' !== $title ? $title : $item->title;

			$html  = '<span class="nav-panel__mobile">' . esc_html( $item->title ) . '</span>';
			$html .= '<span class="nav-panel__icon" aria-hidden="true">' . $icon . '</span>';
			$html .= '<span class="nav-panel__text"><span class="nav-panel__title">' . esc_html( $title ) . '</span>';
			if ( '' !== $intro ) {
				$html .= '<span class="nav-panel__intro">' . esc_html( $intro ) . '</span>';
			}
			return $html . '</span>';
		}

		/**
		 * Ends the element output.
		 *
		 * @param string   $output Passed by reference.
		 * @param WP_Post  $item   Menu item.
		 * @param int      $depth  Depth of menu item.
		 * @param stdClass $args   Menu args.
		 * @return void
		 */
		public function end_el( &$output, $item, $depth = 0, $args = null ) {
			$output .= '</li>';
		}
	}
}
