<?php
/**
 * Cards block: one configurable card grid.
 *
 * Styles: light, dark, plain, service, contact, download, logo.
 *
 * @package cb-global4-2027
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$cb_cards = isset( $attributes['cards'] ) && is_array( $attributes['cards'] ) ? $attributes['cards'] : array();
if ( ! $cb_cards ) {
	return;
}

$cb_style = isset( $attributes['style'] ) ? $attributes['style'] : 'light';
if ( ! in_array( $cb_style, array( 'light', 'dark', 'plain', 'service', 'contact', 'download', 'logo' ), true ) ) {
	$cb_style = 'light';
}
$cb_cols       = max( 2, min( 4, (int) ( isset( $attributes['columns'] ) ? $attributes['columns'] : 3 ) ) );
$cb_align      = ( isset( $attributes['align'] ) && 'center' === $attributes['align'] ) ? 'center' : 'left';
$cb_photo      = ( isset( $attributes['imageMode'] ) && 'photo' === $attributes['imageMode'] );
$cb_btn_mode   = ( isset( $attributes['linkMode'] ) && 'button' === $attributes['linkMode'] );
$cb_def_label  = ! empty( $attributes['linkLabel'] ) ? $attributes['linkLabel'] : ( 'service' === $cb_style ? __( 'Find out more', 'cb-global4-2027' ) : __( 'Learn more', 'cb-global4-2027' ) );
$cb_last_dark  = ! empty( $attributes['lastDark'] ) && in_array( $cb_style, array( 'light', 'plain', 'service' ), true );
$cb_is_dark    = ( 'dark' === $cb_style );
$cb_feature    = ! empty( $attributes['featureFirst'] ) && 'logo' === $cb_style && count( $cb_cards ) > 1 && $cb_cols >= 3;
$cb_overlap    = ! empty( $attributes['overlap'] ) && 'contact' === $cb_style;
$cb_has_chrome = ! in_array( $cb_style, array( 'plain' ), true );

$cb_extra = array( 'cb-cards--' . $cb_style );
if ( $cb_overlap ) {
	$cb_extra[] = 'cb-cards--overlap';
}
if ( $cb_feature ) {
	$cb_extra[] = 'has-feature';
}

/**
 * Plain-text-or-simple-HTML card text, with nested links removed when the whole card is a link.
 *
 * @param string $text      Text.
 * @param bool   $in_anchor True when the card itself is an <a>.
 * @return string
 */
$cb_text = static function ( $text, $in_anchor ) {
	$text = (string) $text;
	if ( '' === trim( $text ) ) {
		return '';
	}
	if ( $in_anchor ) {
		$text = preg_replace( '#<a\b[^>]*>(.*?)</a>#is', '$1', $text );
	}
	return wp_kses_post( wpautop( $text ) );
};

/**
 * Icon HTML in an icon circle (SVG icon slug, or an attachment image).
 *
 * @param array $card Row.
 * @return string
 */
$cb_icon = static function ( $card ) {
	$inner = '';
	if ( ! empty( $card['image'] ) ) {
		$inner = cb_global4_2027_img( $card['image'], 'medium', array( 'alt' => '', 'loading' => 'lazy' ) );
	} elseif ( ! empty( $card['icon'] ) ) {
		$inner = get_icon( $card['icon'] );
	}
	return $inner ? '<span class="icon-circle" aria-hidden="true">' . $inner . '</span>' : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- inline theme SVG / wp_get_attachment_image.
};

cb_global4_2027_section_open( $attributes, 'cb-cards', $cb_extra );
cb_global4_2027_section_head( $attributes );

$cb_total = count( $cb_cards );
printf( '<div class="cards-grid cb-cards__grid" style="--cols:%d" data-reveal>', (int) $cb_cols );

foreach ( $cb_cards as $cb_i => $cb_card ) {
	if ( ! is_array( $cb_card ) ) {
		continue;
	}
	$cb_title = isset( $cb_card['title'] ) ? (string) $cb_card['title'] : '';
	$cb_body  = isset( $cb_card['text'] ) ? (string) $cb_card['text'] : '';
	$cb_dark  = $cb_is_dark || ( $cb_last_dark && $cb_total - 1 === $cb_i );

	// ---- Download card: a link straight to the file. ----
	if ( 'download' === $cb_style ) {
		$cb_file = isset( $cb_card['file'] ) ? (int) $cb_card['file'] : 0;
		$cb_url  = $cb_file ? wp_get_attachment_url( $cb_file ) : '';
		if ( ! $cb_url ) {
			continue;
		}
		$cb_path = get_attached_file( $cb_file );
		$cb_size = ! empty( $cb_card['size'] ) ? $cb_card['size'] : ( $cb_path && file_exists( $cb_path ) ? size_format( filesize( $cb_path ) ) : '' );
		$cb_ext  = strtoupper( pathinfo( (string) wp_parse_url( $cb_url, PHP_URL_PATH ), PATHINFO_EXTENSION ) );
		$cb_meta = implode( ' · ', array_filter( array( $cb_ext, $cb_size ) ) );
		?>
		<a class="card cb-card cb-card--download" href="<?php echo esc_url( $cb_url ); ?>" target="_blank" rel="noopener">
			<?php if ( ! empty( $cb_card['image'] ) ) : ?>
				<span class="cb-card__thumb"><?php echo cb_global4_2027_img( $cb_card['image'], 'medium_large', array( 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<?php else : ?>
				<span class="icon-circle icon-circle--lg" aria-hidden="true"><?php echo get_icon( 'file-chart-column' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<?php endif; ?>
			<span class="cb-card__text">
				<?php if ( $cb_title ) : ?>
					<h3><?php echo esc_html( $cb_title ); ?></h3>
				<?php endif; ?>
				<span class="cb-card__meta"><?php esc_html_e( 'Download', 'cb-global4-2027' ); ?><?php echo $cb_meta ? ' <span class="visually-hidden">(</span>' . esc_html( $cb_meta ) . '<span class="visually-hidden">)</span>' : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			</span>
			<span class="arrow-circle" aria-hidden="true"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 4v11M7 11l5 5 5-5M5 20h14"/></svg></span>
		</a>
		<?php
		continue;
	}

	// ---- Logo card: badge image, name, detail. The first can be featured as a wide dark tile. ----
	if ( 'logo' === $cb_style ) {
		$cb_label = isset( $cb_card['label'] ) ? trim( (string) $cb_card['label'] ) : '';
		$cb_big   = $cb_feature && 0 === $cb_i;
		?>
		<div class="card cb-card cb-card--logo<?php echo $cb_big ? ' cb-card--feature' : ''; ?>">
			<?php
			if ( ! empty( $cb_card['image'] ) ) {
				$cb_alt = trim( (string) get_post_meta( (int) $cb_card['image'], '_wp_attachment_image_alt', true ) );
				echo '<span class="cb-card__logo">' . cb_global4_2027_img( $cb_card['image'], $cb_big ? 'large' : 'medium', array( 'alt' => '' !== $cb_alt ? $cb_alt : $cb_title ) ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
			if ( $cb_big ) {
				echo '<div class="cb-card__feature-text">';
				if ( $cb_label ) {
					echo '<p class="eyebrow">' . esc_html( $cb_label ) . '</p>';
				}
				if ( $cb_title ) {
					echo '<h3>' . esc_html( $cb_title ) . '</h3>';
				}
				echo $cb_text( $cb_body, false ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				echo '</div>';
			} else {
				if ( $cb_title ) {
					echo '<h3>' . esc_html( $cb_title ) . '</h3>';
				}
				if ( $cb_label ) {
					echo '<span class="cb-card__year">' . esc_html( $cb_label ) . '</span>';
				}
				echo $cb_text( $cb_body, false ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
			?>
		</div>
		<?php
		continue;
	}

	// ---- Contact card. ----
	if ( 'contact' === $cb_style ) {
		$cb_phone = isset( $cb_card['phone'] ) ? trim( (string) $cb_card['phone'] ) : '';
		$cb_ext   = isset( $cb_card['ext'] ) ? trim( (string) $cb_card['ext'] ) : '';
		$cb_email = isset( $cb_card['email'] ) ? trim( (string) $cb_card['email'] ) : '';
		?>
		<div class="card cb-card cb-card--contact">
			<?php echo $cb_icon( $cb_card ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php if ( $cb_title ) : ?>
				<h3><?php echo esc_html( $cb_title ); ?></h3>
			<?php endif; ?>
			<?php echo $cb_text( $cb_body, false ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php if ( $cb_phone || $cb_email ) : ?>
				<ul class="cb-card__contact">
					<?php if ( $cb_phone ) : ?>
						<li>
							<span class="cb-card__contact-icon" aria-hidden="true"><?php echo get_icon( 'phone-alt' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<a href="tel:<?php echo esc_attr( parse_phone( $cb_phone ) ); ?>"><?php echo esc_html( $cb_phone ); ?></a>
							<?php if ( $cb_ext ) : ?>
								<span class="cb-card__ext"><?php echo esc_html( sprintf( /* translators: %s: phone menu option or extension */ __( '(option %s)', 'cb-global4-2027' ), $cb_ext ) ); ?></span>
							<?php endif; ?>
						</li>
					<?php endif; ?>
					<?php if ( $cb_email ) : ?>
						<li>
							<span class="cb-card__contact-icon" aria-hidden="true"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg></span>
							<a href="mailto:<?php echo antispambot( $cb_email ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>"><?php echo antispambot( $cb_email ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
						</li>
					<?php endif; ?>
				</ul>
			<?php endif; ?>
		</div>
		<?php
		continue;
	}

	// ---- Light / dark / plain / service. ----
	$cb_url_raw = isset( $cb_card['link'] ) ? trim( (string) $cb_card['link'] ) : '';
	$cb_label   = ! empty( $cb_card['linkText'] ) ? $cb_card['linkText'] : ( '' !== $cb_url_raw ? $cb_def_label : '' );
	$cb_has_url = ( '' !== $cb_url_raw && '#' !== $cb_url_raw );
	$cb_blank   = ! empty( $cb_card['linkTarget'] );
	$cb_whole   = $cb_has_url && ! $cb_btn_mode;
	$cb_tag     = $cb_whole ? 'a' : 'div';

	$cb_classes = array( 'card', 'cb-card', 'cb-card--' . $cb_style, 'cb-card--align-' . $cb_align );
	if ( $cb_dark ) {
		$cb_classes[] = 'card--dark';
	}
	if ( ! $cb_has_chrome && $cb_dark ) {
		$cb_classes[] = 'cb-card--plain-dark';
	}
	if ( $cb_photo && ! empty( $cb_card['image'] ) ) {
		$cb_classes[] = 'cb-card--photo';
	}
	if ( '' === trim( $cb_body ) && 'left' === $cb_align && '' === $cb_label && ( ! empty( $cb_card['icon'] ) || ! empty( $cb_card['image'] ) ) && ! $cb_photo ) {
		$cb_classes[] = 'cb-card--inline';
	}

	printf(
		'<%1$s class="%2$s"%3$s>',
		esc_attr( $cb_tag ),
		esc_attr( implode( ' ', $cb_classes ) ),
		$cb_whole ? ' href="' . esc_url( $cb_url_raw ) . '"' . ( $cb_blank ? ' target="_blank" rel="noopener"' : '' ) : '' // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	);

	if ( $cb_photo && ! empty( $cb_card['image'] ) ) {
		$cb_alt = trim( (string) get_post_meta( (int) $cb_card['image'], '_wp_attachment_image_alt', true ) );
		echo '<span class="cb-card__photo">' . cb_global4_2027_img( $cb_card['image'], 'large', array( 'alt' => $cb_alt ) ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	} else {
		echo $cb_icon( $cb_card ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	echo '<div class="cb-card__body">';
	if ( $cb_title ) {
		echo '<h3>' . esc_html( $cb_title ) . '</h3>';
	}
	echo $cb_text( $cb_body, $cb_whole ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	echo '</div>';

	if ( '' !== $cb_label ) {
		if ( $cb_whole && 'service' === $cb_style ) {
			echo '<span class="cb-card__footer"><span>' . esc_html( $cb_label ) . '</span><span class="arrow-circle" aria-hidden="true">' . cb_global4_2027_arrow_svg() . '</span></span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		} elseif ( $cb_whole ) {
			echo '<span class="link-arrow">' . esc_html( $cb_label ) . cb_global4_2027_arrow_svg() . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		} elseif ( $cb_has_url ) {
			echo '<div class="cb-card__action">' . cb_global4_2027_link( $cb_label, $cb_url_raw, $cb_dark ? 'btn btn-accent' : 'btn', $cb_blank ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		} else {
			echo '<span class="link-arrow">' . esc_html( $cb_label ) . '</span>'; // "#" link: label only.
		}
	}

	echo '</' . esc_attr( $cb_tag ) . '>';
}

echo '</div>';

if ( ! empty( $attributes['buttonUrl'] ) ) {
	echo '<div class="btn-row">' . cb_global4_2027_link( ! empty( $attributes['buttonLabel'] ) ? $attributes['buttonLabel'] : __( 'Find out more', 'cb-global4-2027' ), $attributes['buttonUrl'], 'dark' === ( $attributes['tone'] ?? '' ) ? 'btn btn-accent' : 'btn', ! empty( $attributes['buttonBlank'] ) ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

cb_global4_2027_section_close();
