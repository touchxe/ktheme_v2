<?php
// Run with the PHP CLI bundled with Local: php tests/php/page-hero-context.php

class WP_Post {
	public int $ID;
	public string $post_type = 'page';
	public string $post_status = 'publish';
	public string $post_excerpt = '';
	public int $post_parent = 0;
	public string $post_title = '';

	public function __construct( int $id, string $title, string $excerpt = '', int $parent = 0, string $status = 'publish' ) {
		$this->ID           = $id;
		$this->post_title   = $title;
		$this->post_excerpt = $excerpt;
		$this->post_parent  = $parent;
		$this->post_status  = $status;
	}
}

$page_hero_pages = array();
$page_hero_statuses = array();
$page_hero_ancestors = array();
$page_hero_menu_items = array();
$page_hero_menu_enabled = true;

function wp_parse_url( string $url ) { return parse_url( $url ); }
function wp_strip_all_tags( string $text ): string { return trim( strip_tags( $text ) ); }
function get_nav_menu_locations(): array { return $GLOBALS['page_hero_menu_enabled'] ? array( 'primary' => 1 ) : array(); }
function wp_get_nav_menu_object( int $menu_id ) { return 1 === $menu_id ? (object) array( 'term_id' => 1 ) : false; }
function wp_get_nav_menu_items( $menu, array $args = array() ): array { return $GLOBALS['page_hero_menu_items']; }
function get_post_status( int $page_id ) { return $GLOBALS['page_hero_statuses'][ $page_id ] ?? false; }
function current_user_can( string $capability, int $page_id = 0 ): bool { return false; }
function get_permalink( $page ): string { $id = $page instanceof WP_Post ? $page->ID : (int) $page; return 'https://example.test/page-' . $id . '/'; }
function get_post( int $page_id ) { return $GLOBALS['page_hero_pages'][ $page_id ] ?? null; }
function get_the_title( WP_Post $page ): string { return $page->post_title; }
function get_post_ancestors( WP_Post $page ): array { return $GLOBALS['page_hero_ancestors'][ $page->ID ] ?? array(); }
function get_pages( array $args ): array {
	$parent = (int) ( $args['parent'] ?? 0 );
	$pages  = array();
	foreach ( $GLOBALS['page_hero_pages'] as $page ) {
		if ( $page->post_parent !== $parent || 'publish' !== $page->post_status ) {
			continue;
		}
		$pages[] = $page;
	}
	return $pages;
}

require_once __DIR__ . '/../../wp-content/themes/modu-theme/inc/page-hero-context.php';

function modu_context_assert_same( $expected, $actual, string $message ): void {
	if ( $expected !== $actual ) {
		fwrite( STDERR, $message . "\nExpected: " . var_export( $expected, true ) . "\nActual: " . var_export( $actual, true ) . "\n" );
		exit( 1 );
	}
}

$pages = array(
	10 => new WP_Post( 10, 'Services' ),
	11 => new WP_Post( 11, 'Consulting', 'Summary A', 10 ),
	12 => new WP_Post( 12, 'Training', 'Summary B', 10 ),
	13 => new WP_Post( 13, 'Request', '', 11 ),
	14 => new WP_Post( 14, 'Hidden parent', '', 0, 'private' ),
	15 => new WP_Post( 15, 'Public child', '', 14 ),
	20 => new WP_Post( 20, 'Fallback parent' ),
	30 => new WP_Post( 30, 'Fallback page', '', 20 ),
	31 => new WP_Post( 31, 'Fallback sibling', '', 20 ),
	32 => new WP_Post( 32, 'Fallback child', '', 30 ),
	40 => new WP_Post( 40, 'Standalone page' ),
);
$GLOBALS['page_hero_pages'] = $pages;
foreach ( $pages as $id => $page ) {
	$GLOBALS['page_hero_statuses'][ $id ] = $page->post_status;
}
$GLOBALS['page_hero_ancestors'] = array( 30 => array( 20 ), 31 => array( 20 ) );
$GLOBALS['page_hero_menu_items'] = array(
	(object) array( 'ID' => 100, 'menu_item_parent' => 0, 'title' => 'Services alias', 'url' => '/services/', 'object' => 'page', 'object_id' => 10, 'menu_order' => 1 ),
	(object) array( 'ID' => 101, 'menu_item_parent' => 100, 'title' => 'Consulting alias', 'url' => '/consulting/', 'object' => 'page', 'object_id' => 11, 'menu_order' => 2 ),
	(object) array( 'ID' => 102, 'menu_item_parent' => 100, 'title' => 'Training alias', 'url' => '/training/', 'object' => 'page', 'object_id' => 12, 'menu_order' => 3 ),
	(object) array( 'ID' => 103, 'menu_item_parent' => 101, 'title' => 'Request', 'url' => '/request/', 'object' => 'page', 'object_id' => 13, 'menu_order' => 4 ),
	(object) array( 'ID' => 104, 'menu_item_parent' => 0, 'title' => 'Hidden parent', 'url' => '/hidden/', 'object' => 'page', 'object_id' => 14, 'menu_order' => 5 ),
	(object) array( 'ID' => 105, 'menu_item_parent' => 104, 'title' => 'Public child', 'url' => '/public-child/', 'object' => 'page', 'object_id' => 15, 'menu_order' => 6 ),
);

$consulting = modutheme_page_hero_context( $pages[11] );
modu_context_assert_same( array( 'Services alias' ), array_column( $consulting['ancestors'], 'label' ), 'Menu aliases should supply breadcrumb ancestors.' );
modu_context_assert_same( array( 'Request' ), array_column( $consulting['tabs'], 'label' ), 'A page with children should show its direct menu children.' );
modu_context_assert_same( false, $consulting['tabs'][0]['active'], 'A parent tab list should not mark a child as the current page.' );
modu_context_assert_same( 'Summary A', $consulting['description'], 'Each page should use its own saved excerpt.' );

$training = modutheme_page_hero_context( $pages[12] );
modu_context_assert_same( array( 'Consulting alias', 'Training alias' ), array_column( $training['tabs'], 'label' ), 'A leaf page should show siblings under its menu parent.' );
modu_context_assert_same( true, $training['tabs'][1]['active'], 'A shared part must mark the other current page independently.' );
modu_context_assert_same( 'Summary B', $training['description'], 'A shared part must show the second page excerpt.' );

$parent = modutheme_page_hero_context( $pages[10] );
modu_context_assert_same( array( 'Consulting alias', 'Training alias' ), array_column( $parent['tabs'], 'label' ), 'A parent page should show direct menu children.' );

$public_child_path = modutheme_page_hero_find_menu_path( modutheme_page_hero_build_menu_tree( $GLOBALS['page_hero_menu_items'], array( 14 ) ), 15, '' );
modu_context_assert_same( array( 105 ), array_column( $public_child_path, 'id' ), 'A published child remains visible when its parent is private.' );

$GLOBALS['page_hero_menu_enabled'] = false;
$fallback = modutheme_page_hero_context( $pages[31] );
modu_context_assert_same( array( 'Fallback parent' ), array_column( $fallback['ancestors'], 'label' ), 'Pages outside the primary menu should use WordPress parent relationships.' );
modu_context_assert_same( array( 'Fallback page', 'Fallback sibling' ), array_column( $fallback['tabs'], 'label' ), 'A page without children should show published siblings.' );
modu_context_assert_same( true, $fallback['tabs'][1]['active'], 'Fallback tabs should mark the current page.' );

$fallback_parent = modutheme_page_hero_context( $pages[20] );
modu_context_assert_same( array( 'Fallback page', 'Fallback sibling' ), array_column( $fallback_parent['tabs'], 'label' ), 'A menu-less parent should show its direct WordPress children.' );

$fallback_child = modutheme_page_hero_context( $pages[30] );
modu_context_assert_same( array( 'Fallback child' ), array_column( $fallback_child['tabs'], 'label' ), 'A menu-less page with children should show its direct children.' );

$standalone = modutheme_page_hero_context( $pages[40] );
modu_context_assert_same( array(), $standalone['ancestors'], 'An unrelated root page should have no fabricated parent.' );
modu_context_assert_same( array(), $standalone['tabs'], 'An unrelated root page should not receive a site-wide menu as tabs.' );
modu_context_assert_same( '', $standalone['description'], 'An empty excerpt should not become an automatic body excerpt.' );

fwrite( STDOUT, "Page hero context cases passed.\n" );
