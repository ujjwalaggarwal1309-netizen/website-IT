<?php
/**
 * Template Part: Built-in B2B Legal Page Content
 *
 * Renders Privacy Policy, Terms & Conditions, or Warranty Policy
 * grounded strictly in VERIFIED_COMPANY_FACTS.md.
 *
 * @package it-hardware-supply
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$legal_slug = get_query_var( 'iths_legal_page' );
if ( ! $legal_slug && is_page() ) {
	$legal_slug = get_post_field( 'post_name', get_queried_object_id() );
}

$company_name  = it_hardware_get_setting( 'company_name' );
$contact_email = it_hardware_get_setting( 'email' );
$contact_phone = it_hardware_get_setting( 'primary_phone' );
$working_hours = it_hardware_get_setting( 'working_hours' );

switch ( $legal_slug ) {
	case 'terms-and-conditions':
	case 'terms':
		$page_label = __( 'LEGAL', 'it-hardware-supply' );
		$page_title = __( 'Terms & Conditions', 'it-hardware-supply' );
		$page_sub   = __( 'Commercial terms governing B2B enterprise hardware enquiries and supply.', 'it-hardware-supply' );
		break;
	case 'warranty-policy':
		$page_label = __( 'SUPPORT', 'it-hardware-supply' );
		$page_title = __( 'Warranty & Support Policy', 'it-hardware-supply' );
		$page_sub   = __( 'Hardware warranty coverage and PAN India support commitments.', 'it-hardware-supply' );
		break;
	case 'privacy-policy':
	default:
		$legal_slug = 'privacy-policy';
		$page_label = __( 'LEGAL', 'it-hardware-supply' );
		$page_title = __( 'Privacy Policy', 'it-hardware-supply' );
		$page_sub   = __( 'How Infinity IT Solutions handles business contact and enquiry information.', 'it-hardware-supply' );
		break;
}

get_header();
?>
<main id="content" class="site-main" role="main">
	<header class="page-header" aria-labelledby="legal-page-title">
		<div class="page-header__glow-left" aria-hidden="true"></div>
		<div class="container page-header__inner">
			<span class="page-header__label"><?php echo esc_html( $page_label ); ?></span>
			<h1 id="legal-page-title"><?php echo esc_html( $page_title ); ?></h1>
			<div class="page-header__divider" aria-hidden="true"></div>
			<p class="page-header__subtitle"><?php echo esc_html( $page_sub ); ?></p>
		</div>
	</header>

	<div class="container page-layout" style="padding: 60px 0;">
		<article class="content-column card-section" style="max-width: 900px; margin: 0 auto;">
			<?php if ( 'privacy-policy' === $legal_slug ) : ?>
				<h2><?php esc_html_e( '1. Information We Collect', 'it-hardware-supply' ); ?></h2>
				<p><?php printf( esc_html__( 'When you submit a quotation request or business enquiry on %s, we collect the contact information you provide, including your name, business email address, phone number, company name, and hardware requirements.', 'it-hardware-supply' ), esc_html( $company_name ) ); ?></p>

				<h2><?php esc_html_e( '2. How We Use Business Information', 'it-hardware-supply' ); ?></h2>
				<p><?php esc_html_e( 'Enquiry details are used solely to verify hardware compatibility, prepare B2B quotations, coordinate PAN India delivery or installation support, and respond to your procurement requests.', 'it-hardware-supply' ); ?></p>

				<h2><?php esc_html_e( '3. Customer Confidentiality', 'it-hardware-supply' ); ?></h2>
				<p><?php printf( esc_html__( '%s maintains strict customer confidentiality. Client names, infrastructure configurations, and project information are never publicly disclosed, sold, or shared with unauthorized third parties.', 'it-hardware-supply' ), esc_html( $company_name ) ); ?></p>

				<h2><?php esc_html_e( '4. Analytics & Cookies', 'it-hardware-supply' ); ?></h2>
				<p><?php esc_html_e( 'We use standard website analytics to understand catalog usage and improve technical performance. No sensitive procurement details are shared through analytics tools.', 'it-hardware-supply' ); ?></p>

				<h2><?php esc_html_e( '5. Contact for Privacy Enquiries', 'it-hardware-supply' ); ?></h2>
				<p><?php printf( esc_html__( 'For questions regarding your business data or to request updates/deletion of enquiry records, contact us at %1$s or call %2$s (%3$s).', 'it-hardware-supply' ), '<a href="mailto:' . esc_attr( $contact_email ) . '">' . esc_html( $contact_email ) . '</a>', '<a href="tel:' . esc_attr( preg_replace( '/[^+0-9]/', '', $contact_phone ) ) . '">' . esc_html( $contact_phone ) . '</a>', esc_html( $working_hours ) ); ?></p>

			<?php elseif ( 'terms-and-conditions' === $legal_slug || 'terms' === $legal_slug ) : ?>
				<h2><?php esc_html_e( '1. B2B Quotation Basis', 'it-hardware-supply' ); ?></h2>
				<p><?php printf( esc_html__( '%s operates exclusively as a B2B supplier of Enterprise Infrastructure Solutions. Product listings are informational; all pricing, lead times, and stock allocations are confirmed via formal written quotation and GST tax invoice.', 'it-hardware-supply' ), esc_html( $company_name ) ); ?></p>

				<h2><?php esc_html_e( '2. Independent Supplier Notice', 'it-hardware-supply' ); ?></h2>
				<p><?php printf( esc_html__( '%s is an independent distributor and supplier supporting enterprise hardware platforms including HP, Dell, Lenovo, Cisco, Fujitsu, Oracle, IBM, and NetApp. All brand names and OEM part numbers are referenced strictly for hardware compatibility and identification. %s is not an authorized partner, dealer, or official representative of these manufacturers.', 'it-hardware-supply' ), esc_html( $company_name ), esc_html( $company_name ) ); ?></p>

				<h2><?php esc_html_e( '3. PAN India Supply & Installation Support', 'it-hardware-supply' ); ?></h2>
				<p><?php esc_html_e( 'We provide PAN India delivery and on-site installation support as specified in the confirmed purchase order and quotation terms.', 'it-hardware-supply' ); ?></p>

				<h2><?php esc_html_e( '4. Enquiries & Commercial Support', 'it-hardware-supply' ); ?></h2>
				<p><?php printf( esc_html__( 'For commercial terms or order assistance, reach our sales team at %1$s or %2$s (%3$s).', 'it-hardware-supply' ), '<a href="mailto:' . esc_attr( $contact_email ) . '">' . esc_html( $contact_email ) . '</a>', '<a href="tel:' . esc_attr( preg_replace( '/[^+0-9]/', '', $contact_phone ) ) . '">' . esc_html( $contact_phone ) . '</a>', esc_html( $working_hours ) ); ?></p>

			<?php else : ?>
				<h2><?php esc_html_e( '1. Warranty Coverage', 'it-hardware-supply' ); ?></h2>
				<p><?php printf( esc_html__( '%s provides hardware warranty coverage ranging from 90 days to 1 year, depending on the specific product category and quotation terms.', 'it-hardware-supply' ), esc_html( $company_name ) ); ?></p>

				<h2><?php esc_html_e( '2. Pre-Dispatch Verification', 'it-hardware-supply' ); ?></h2>
				<p><?php esc_html_e( 'Enterprise servers, storage drives, memory modules, controllers, and spare parts are verified for compatibility and operational readiness prior to dispatch.', 'it-hardware-supply' ); ?></p>

				<h2><?php esc_html_e( '3. Requesting Warranty Support', 'it-hardware-supply' ); ?></h2>
				<p><?php printf( esc_html__( 'To initiate a warranty check or replacement request, please share your invoice reference and OEM part number with our support desk at %1$s or call %2$s (%3$s).', 'it-hardware-supply' ), '<a href="mailto:' . esc_attr( $contact_email ) . '">' . esc_html( $contact_email ) . '</a>', '<a href="tel:' . esc_attr( preg_replace( '/[^+0-9]/', '', $contact_phone ) ) . '">' . esc_html( $contact_phone ) . '</a>', esc_html( $working_hours ) ); ?></p>
			<?php endif; ?>
		</article>
	</div>
</main>
<?php
get_footer();
