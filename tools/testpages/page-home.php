<?php
/**
 * Test page: Home (replaces the home page, ID 14).
 *
 * @package cb-global4-2027
 */

defined( 'ABSPATH' ) || exit;

$cb_img = function ( $id ) {
	return cb_tp_img( $id );
};

// Keep the page's existing JSON-LD (raw HTML) block(s).
$cb_keep = array();
$cb_post = get_post( 14 );
if ( $cb_post ) {
	foreach ( parse_blocks( $cb_post->post_content ) as $cb_b ) {
		if ( 'core/html' === $cb_b['blockName'] ) {
			$cb_keep[] = $cb_b;
		}
	}
}

$cb_logo_names = array( 27 => 'Battersea', 28 => 'BDIA', 29 => 'Castles and Coasts', 30 => 'CEX', 31 => 'Honda', 32 => 'NHS Wales', 33 => 'Pret', 34 => 'Royal Academy of Arts', 35 => 'Steer', 36 => 'Topps Tiles', 37 => 'University of London', 38 => 'Yokohama' );
$cb_logos      = array();
foreach ( $cb_logo_names as $cb_id => $cb_n ) {
	$cb_logos[] = array( 'image' => $cb_id, 'imageUrl' => (string) wp_get_attachment_url( $cb_id ), 'name' => $cb_n, 'link' => '' );
}

$cb_blocks = array(
	cb_tp(
		'hero',
		array(
			'layout'         => 'home',
			'breadcrumb'     => false,
			'eyebrow'        => 'IT managed service provider since 1998',
			'heading'        => 'Your IT managed service provider. Every tech service under one roof.',
			'lead'           => 'Global 4 helps UK businesses solve technology and communications challenges. Managed IT support, cyber security, Microsoft solutions, cloud telephony, connectivity, mobile and energy, all from one trusted partner in Horsham, West Sussex.',
			'primaryLabel'   => 'Get a free technology review',
			'primaryUrl'     => '/tech-review/',
			'secondaryLabel' => 'See our services',
			'secondaryUrl'   => '#services',
		) + cb_tp_img( 201, 'bgImage' )
	),
	cb_tp(
		'logos',
		array(
			'style'   => 'marquee',
			'tone'    => 'dark',
			'heading' => 'Trusted by organisations across the UK',
			'logos'   => $cb_logos,
		)
	),
	cb_tp(
		'cards',
		array(
			'style'   => 'plain',
			'columns' => 3,
			'cards'   => array(
				array( 'icon' => 'star', 'title' => '', 'text' => '<strong>Your entire technology stack</strong> managed by one partner' ),
				array( 'icon' => 'trophy', 'title' => '', 'text' => '<strong>Award-winning</strong> independent UK technology provider' ),
				array( 'icon' => 'lock', 'title' => '', 'text' => '<strong>Cyber Essentials</strong> and Microsoft Certified Partner' ),
			),
		)
	),
	cb_tp(
		'cards',
		array(
			'tone'    => 'grey',
			'style'   => 'dark',
			'columns' => 3,
			'eyebrow' => 'Why Global 4',
			'heading' => 'Why UK businesses choose Global 4 as their managed service provider',
			'intro'   => 'Choosing a managed service provider starts with finding a team that understands your business. Our consultative approach means we learn how you work, identify your technology challenges and recommend solutions that support your goals.',
			'cards'   => array(
				array( 'icon' => 'star', 'title' => 'Five-star, UK-based IT support', 'text' => 'From support tickets to installations, our UK-based team works with you to resolve issues and keep your business running. With an Excellent customer rating, we combine technical expertise with responsive, personal support.' ),
				array( 'icon' => 'handshake', 'title' => 'Your complete technology partner', 'text' => 'Simplify your technology with a single point of contact for managed IT, cyber security, Microsoft 365, telephony, connectivity, mobiles and energy. One relationship. One invoice. Clear accountability across your services.' ),
				array( 'icon' => 'trophy', 'title' => 'An award-winning, independent provider', 'text' => 'Our independently judged awards recognise the expertise and commitment behind our managed services. We combine the flexibility of an independent provider with the experience to support your business as it grows.' ),
			),
		)
	),
	cb_tp(
		'cards',
		array(
			'anchor'    => 'services',
			'style'     => 'service',
			'columns'   => 4,
			'lastDark'  => true,
			'eyebrow'   => 'Our services',
			'heading'   => 'Managed IT and business technology services under one roof',
			'intro'     => 'Seven core service lines. One trusted provider. Bring your IT support, security and wider business technology together with consistent management and expert support across your services.',
			'cards'     => array(
				array( 'icon' => 'microsoft', 'title' => 'Microsoft solutions', 'text' => 'Get more from Microsoft 365, Copilot, security and backup with expert deployment, training and ongoing management from a certified Microsoft partner.', 'link' => '/services/managed-it-services/microsoft/', 'linkText' => 'Microsoft services' ),
				array( 'icon' => 'laptop', 'title' => 'Managed IT solutions', 'text' => 'Keep your systems running, your team productive and your data secure with proactive, UK-based managed IT support.', 'link' => '/services/managed-it-services/', 'linkText' => 'Managed IT services' ),
				array( 'icon' => 'shield-keyhole', 'title' => 'Cybersecurity', 'text' => 'Protect your business against evolving cyber threats with endpoint detection and response, managed detection and response, phishing simulations and email security.', 'link' => '/services/managed-it-services/cybersecurity/', 'linkText' => 'Cybersecurity services' ),
				array( 'icon' => 'phone', 'title' => 'Cloud telephony', 'text' => 'Replace your ageing phone system with flexible, cloud-hosted telephony that supports working from anywhere and integrates with Microsoft Teams and your CRM.', 'link' => '/services/cloud-telephony/', 'linkText' => 'Cloud telephony' ),
				array( 'icon' => 'wifi', 'title' => 'Data connectivity', 'text' => 'Keep your team connected with reliable business broadband and leased lines, backed by service level agreements and expert support.', 'link' => '/services/data-connectivity/', 'linkText' => 'Business broadband' ),
				array( 'icon' => 'mobile-phone', 'title' => 'Mobile solutions', 'text' => 'Keep your team connected wherever they work with business mobile plans on the UK’s leading networks, mobile device management, IoT SIMs and full account management.', 'link' => '/services/business-mobile/', 'linkText' => 'Business mobile' ),
				array( 'icon' => 'lightning', 'title' => 'Energy solutions', 'text' => 'Reduce your business energy costs and carbon footprint with solar power, voltage optimisation and EV charger installations.', 'link' => '/services/business-energy/', 'linkText' => 'Business energy' ),
				array( 'icon' => 'magnifier', 'title' => 'Not sure what you need?', 'text' => 'Book a free Technology Review. We’ll assess your current services, identify what your business needs and highlight opportunities to save.', 'link' => '/tech-review/', 'linkText' => 'Book a free review' ),
			),
		)
	),
	cb_tp(
		'quotes',
		array(
			'tone'           => 'grey',
			'style'          => 'panel',
			'eyebrow'        => 'What our customers say',
			'quote'          => 'I would not hesitate to recommend Global 4 to any company interested in reviewing telephony setup.',
			'name'           => 'Nick Ballam',
			'role'           => 'European IT Controller, InMusic',
			'showRating'     => true,
			'ratingHeadline' => 'Rated Excellent on Trustpilot',
			'ctaText'        => 'Read our reviews',
			'ctaUrl'         => 'https://www.trustpilot.com/review/global4.co.uk',
			'ctaBlank'       => true,
		)
	),
	cb_tp(
		'links',
		array(
			'tone'          => 'white',
			'style'         => 'tiles',
			'columns'       => 4,
			'eyebrow'       => 'Industries',
			'heading'       => 'Technology built around your sector',
			'intro'         => 'We know the systems, regulations and day-to-day pressures in the sectors we support.',
			'items'         => array(
				array( 'label' => 'Dental practices', 'url' => '/industries/dentistry/' ),
				array( 'label' => 'Pharmacies', 'url' => '/industries/pharmacies/' ),
				array( 'label' => 'Estate agents', 'url' => '/industries/estate-agents/' ),
				array( 'label' => 'Early years', 'url' => '/industries/early-years/' ),
				array( 'label' => 'Education', 'url' => '/industries/education/' ),
				array( 'label' => 'Charities and non-profit', 'url' => '/industries/charities/' ),
				array( 'label' => 'Retail and forecourts', 'url' => '/industries/retail-shops/' ),
			),
			'trailingLabel' => 'All industries',
			'trailingUrl'   => '/industries/',
		)
	),
	cb_tp(
		'stats',
		array(
			'tone'    => 'grey',
			'style'   => 'band',
			'columns' => 4,
			'items'   => array(
				array( 'figure' => '1998', 'caption' => 'Supporting UK businesses since' ),
				array( 'figure' => '9', 'suffix' => ' mins', 'caption' => 'Average Managed IT ticket response time' ),
				array( 'figure' => '85', 'suffix' => '%', 'caption' => 'Of support tickets solved on first contact' ),
				array( 'figure' => '7', 'caption' => 'Core service lines under one roof' ),
			),
		)
	),
	cb_tp(
		'steps',
		array(
			'tone'        => 'dark',
			'style'       => 'list',
			'eyebrow'     => 'How we work',
			'heading'     => 'Our four-step approach to managed IT and technology services',
			'intro'       => 'Effective managed services start with understanding your business. We build solutions around your operations, provide ongoing support and help your technology adapt as your needs change.',
			'buttonLabel' => 'Start with a free technology review',
			'buttonUrl'   => '/tech-review/',
			'note'        => 'No obligation. No sales pressure. Just honest expert advice.',
			'steps'       => array(
				array( 'title' => 'Understanding your business', 'text' => 'We start by listening. Our team takes time to understand your systems, day-to-day challenges and business goals so every recommendation addresses your needs.' ),
				array( 'title' => 'Your trusted long-term IT partner', 'text' => 'We don’t disappear after go-live. Our team provides ongoing strategic guidance, proactive monitoring and expert advice, so your technology keeps pace as your business grows.' ),
				array( 'title' => 'Streamlined, consolidated services', 'text' => 'Bring your IT and wider technology services together with one managed service provider. Global 4 simplifies service management and reduces the time and effort involved in coordinating multiple suppliers.' ),
				array( 'title' => 'Real, measurable savings', 'text' => 'Consolidating your technology services can save time and reduce costs. Benefit from multi-service discounts and operational efficiencies, with recommendations based on your business needs.' ),
			),
		)
	),
	cb_tp(
		'split',
		array(
			'tone'       => 'grey',
			'layout'     => 'text-image',
			'imageSide'  => 'right',
			'eyebrow'    => 'Winner, Technology Reseller Awards 2026',
			'heading'    => 'Managed Service Provider of the Year 2026',
			'imageStyle' => 'native',
			'buttons'    => array( array( 'link' => '/tech-review/', 'linkText' => 'Book your free technology review', 'linkTarget' => false ) ),
		) + $cb_img( 39 ),
		array(
			cb_tp_p( '<strong>£10M+ Turnover Category</strong>' ),
			cb_tp_p( 'At the 2026 Technology Reseller Awards, Global 4 was named Managed Service Provider of the Year in the £10M+ Turnover category. This recognition reflects our team’s commitment to the businesses that trust us to manage and support their technology every day.' ),
		)
	),
	cb_tp(
		'cta',
		array(
			'eyebrow'     => 'Free, no obligation, expert advice',
			'heading'     => 'Is your technology holding your business back?',
			'text'        => 'Book a free Technology Review with our Horsham-based team. We’ll assess your IT and communications setup, identify risks and inefficiencies, and explain how our managed services can support your business.',
			'buttonLabel' => 'Book your free technology review',
			'buttonUrl'   => '/tech-review/',
			'note'        => 'No obligation. No sales pressure. Just honest expert advice.',
		)
	),
);

return array(
	'key'          => 'home',
	'post_type'    => 'page',
	'match'        => array( 'id' => 14 ),
	'title'        => 'Home',
	'status'       => 'publish',
	'blocks'       => array_merge( $cb_blocks, $cb_keep ),
	'placeholders' => array(
		'Trustpilot rating "[X.X] out of 5 from [X] reviews": comes from Site-Wide Settings (review_score / review_count / review_url), currently empty',
		'Trustpilot link URL taken from the live schema sameAs (https://www.trustpilot.com/review/global4.co.uk), to confirm',
		'Why Global 4 intro and service-card blurbs: comp text was truncated, live-site copy used',
		'Hero image is the existing live home image (ID 201), not the comp photo',
	),
);
