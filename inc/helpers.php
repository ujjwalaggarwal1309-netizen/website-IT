<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function it_hardware_get_page_header( $title = '' ) {
	return '<section class="page-header"><div class="container"><h1>' . esc_html( $title ) . '</h1></div></section>';
}

/**
 * Redirect /home/ stub page to canonical root URL /.
 */
function it_hardware_redirect_home_stub() {
	if ( is_admin() ) {
		return;
	}

	$request_path = isset( $_SERVER['REQUEST_URI'] ) ? trim( (string) wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH ), '/' ) : '';
	if ( 'home' === $request_path || ( is_page( 'home' ) && ! is_front_page() ) ) {
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
}
add_action( 'template_redirect', 'it_hardware_redirect_home_stub', 1 );

/**
 * Rewrite any nav menu link pointing to /home/ so it points cleanly to /.
 *
 * @param array $items Menu items.
 * @return array
 */
function it_hardware_fix_home_menu_link( $items ) {
	foreach ( $items as $item ) {
		if ( empty( $item->url ) ) {
			continue;
		}
		$path = trim( (string) wp_parse_url( $item->url, PHP_URL_PATH ), '/' );
		if ( 'home' === $path ) {
			$item->url = home_url( '/' );
		}
	}
	return $items;
}
add_filter( 'wp_nav_menu_objects', 'it_hardware_fix_home_menu_link' );

/**
 * Ensure /about-us/ always renders the About template and built-in legal URLs never 404.
 *
 * @param string $template Resolved template path.
 * @return string
 */
function it_hardware_route_special_templates( $template ) {
	global $wp_query;

	$request_path = isset( $_SERVER['REQUEST_URI'] ) ? trim( (string) wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH ), '/' ) : '';
	// Strip subdirectory prefix if site is hosted in a subfolder.
	$home_path = trim( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ), '/' );
	if ( $home_path && 0 === strpos( $request_path, $home_path ) ) {
		$request_path = trim( substr( $request_path, strlen( $home_path ) ), '/' );
	}

	if ( 'about-us' === $request_path || is_page( 'about-us' ) || is_page( 'about' ) ) {
		if ( is_404() ) {
			status_header( 200 );
			$wp_query->is_404  = false;
			$wp_query->is_page = true;
		}
		$about_tpl = locate_template( 'page-about.php' );
		if ( $about_tpl ) {
			return $about_tpl;
		}
	}

	$legal_slugs = array( 'privacy-policy', 'terms-and-conditions', 'terms', 'warranty-policy', 'legal' );
	if ( in_array( $request_path, $legal_slugs, true ) ) {
		$has_custom_content = is_page() && '' !== trim( wp_strip_all_tags( get_post_field( 'post_content', get_queried_object_id() ) ) );
		if ( ! $has_custom_content ) {
			status_header( 200 );
			$wp_query->is_404  = false;
			$wp_query->is_page = true;
			$normalized = ( 'legal' === $request_path ) ? 'terms-and-conditions' : $request_path;
			set_query_var( 'iths_legal_page', $normalized );
			$legal_tpl = locate_template( 'template-parts/legal-page.php' );
			if ( $legal_tpl ) {
				return $legal_tpl;
			}
		}
	}

	return $template;
}
add_filter( 'template_include', 'it_hardware_route_special_templates', 99 );

/**
 * Set clean <title> for virtual legal routes and /about-us/ fallback.
 *
 * @param string $title Document title.
 * @return string
 */
function it_hardware_special_document_title( $title ) {
	$legal_slug = get_query_var( 'iths_legal_page' );
	if ( ! $legal_slug ) {
		return $title;
	}
	$titles = array(
		'privacy-policy'       => 'Privacy Policy',
		'terms-and-conditions' => 'Terms & Conditions',
		'terms'                => 'Terms & Conditions',
		'warranty-policy'      => 'Warranty & Support Policy',
	);
	$prefix = $titles[ $legal_slug ] ?? 'Legal';
	return $prefix . ' | ' . it_hardware_get_setting( 'company_name' );
}
add_filter( 'pre_get_document_title', 'it_hardware_special_document_title', 99 );
add_filter( 'rank_math/frontend/title', 'it_hardware_special_document_title', 99 );

/**
 * Prevent RankMath from marking built-in legal routes as noindex.
 *
 * @param array $robots Robots directives.
 * @return array
 */
function it_hardware_special_robots( $robots ) {
	if ( get_query_var( 'iths_legal_page' ) ) {
		return array(
			'index'  => 'index',
			'follow' => 'follow',
		);
	}
	return $robots;
}
add_filter( 'rank_math/frontend/robots', 'it_hardware_special_robots', 99 );
