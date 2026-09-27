<?php
// Run with the PHP CLI bundled with Local: php tests/php/page-hero-navigation.php

function wp_parse_url( string $url ) {
	return parse_url( $url );
}

require_once __DIR__ . '/../../wp-content/themes/modu-theme/inc/page-hero-context.php';

function modu_page_hero_assert_same( $expected, $actual, string $message ): void {
	if ( $expected !== $actual ) {
		fwrite( STDERR, $message . "\nExpected: " . var_export( $expected, true ) . "\nActual: " . var_export( $actual, true ) . "\n" );
		exit( 1 );
	}
}

function modu_page_hero_item( int $id, int $parent, string $title, string $url, int $page_id = 0, int $order = 0 ): object {
	return (object) array(
		'ID'               => $id,
		'menu_item_parent' => $parent,
		'title'            => $title,
		'url'              => $url,
		'object'           => $page_id > 0 ? 'page' : 'custom',
		'object_id'        => $page_id,
		'menu_order'       => $order,
	);
}

$items = array(
	modu_page_hero_item( 90, 0, '다른 메뉴', '/other/', 90, 4 ),
	modu_page_hero_item( 10, 0, '서비스', '/services/', 10, 1 ),
	modu_page_hero_item( 11, 10, '상담', '/services/consulting/', 11, 2 ),
	modu_page_hero_item( 12, 10, '교육', '/services/training/', 12, 3 ),
	modu_page_hero_item( 13, 11, '상담 신청', '/services/consulting/request/', 13, 4 ),
	modu_page_hero_item( 14, 0, '비공개 섹션', '/private/', 14, 5 ),
	modu_page_hero_item( 15, 14, '공개 자식', '/public-child/', 15, 6 ),
	modu_page_hero_item( 16, 0, '중복된 교육 링크', '/duplicate/', 12, 7 ),
modu_page_hero_item( 17, 90, '사용자 정의 페이지 링크', '/external-page/', 0, 8 ),
);

$tree = modutheme_page_hero_build_menu_tree( $items, array( 14 ) );

$path = modutheme_page_hero_find_menu_path( $tree, 13, '/services/consulting/request/' );
modu_page_hero_assert_same( array( 10, 11, 13 ), array_column( $path, 'id' ), 'Nested page paths must follow menu parents.' );

$leaf_navigation = modutheme_page_hero_navigation_from_menu_path( $path );
modu_page_hero_assert_same( array( 10, 11 ), array_column( $leaf_navigation['ancestors'], 'id' ), 'Breadcrumb ancestors must exclude the current page.' );
modu_page_hero_assert_same( array( 13 ), array_column( $leaf_navigation['tabs'], 'id' ), 'A page with children must show its direct child pages.' );

$sibling_path = modutheme_page_hero_find_menu_path( $tree, 12, '/services/training/' );
modu_page_hero_assert_same( array( 10, 12 ), array_column( $sibling_path, 'id' ), 'An exact page ID must win over an earlier custom link with the same URL.' );
$sibling_navigation = modutheme_page_hero_navigation_from_menu_path( $sibling_path );
modu_page_hero_assert_same( array( 11, 12 ), array_column( $sibling_navigation['tabs'], 'id' ), 'A leaf page must show pages under the same menu parent.' );

$fallback_path = modutheme_page_hero_find_menu_path( $tree, 999, '/external-page/' );
modu_page_hero_assert_same( array( 90, 17 ), array_column( $fallback_path, 'id' ), 'A local custom menu URL must resolve when the page ID is unavailable.' );

$root_path = modutheme_page_hero_find_menu_path( $tree, 90, '/other/' );
$root_navigation = modutheme_page_hero_navigation_from_menu_path( $root_path );
modu_page_hero_assert_same( array( 90 ), array_column( $root_path, 'id' ), 'Root pages must match directly.' );
modu_page_hero_assert_same( array( 17 ), array_column( $root_navigation['tabs'], 'id' ), 'A root page must show only its direct children.' );

$remaining_ids = array();
foreach ( $tree as $node ) {
	$remaining_ids[] = $node['id'];
	foreach ( $node['children'] as $child ) {
		$remaining_ids[] = $child['id'];
	}
}
modu_page_hero_assert_same( true, ! in_array( 14, $remaining_ids, true ), 'Unpublished page entries must not appear in the public menu tree.' );
modu_page_hero_assert_same( true, in_array( 15, $remaining_ids, true ), 'A public child of a hidden menu page must remain reachable.' );

fwrite( STDOUT, "Page hero navigation cases passed.\n" );
