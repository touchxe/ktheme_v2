<?php

/**
 * Build the public primary-menu tree used by the shared page hero.
 * Hidden page entries are removed while their visible children are promoted.
 *
 * @param array<int, object> $items WordPress navigation menu items in menu order.
 * @param int[]              $hidden_page_ids Page IDs that must not appear to visitors.
 * @return array<int, array<string, mixed>>
 */
function modutheme_page_hero_build_menu_tree( array $items, array $hidden_page_ids = array() ): array {
	$ordered_items = array();
	foreach ( array_values( $items ) as $position => $item ) {
		if ( ! is_object( $item ) || empty( $item->ID ) ) {
			continue;
		}
		$ordered_items[] = array(
			'position' => $position,
			'order'    => isset( $item->menu_order ) ? (int) $item->menu_order : $position,
			'item'     => $item,
		);
	}
	usort(
		$ordered_items,
		static function ( array $left, array $right ): int {
			if ( $left['order'] === $right['order'] ) {
				return $left['position'] <=> $right['position'];
			}
			return $left['order'] <=> $right['order'];
		}
	);

	$nodes = array();
	foreach ( $ordered_items as $entry ) {
		$item = $entry['item'];
		$id   = (int) $item->ID;
		if ( isset( $nodes[ $id ] ) ) {
			continue;
		}
		$is_page = isset( $item->object ) && 'page' === $item->object;
		$nodes[ $id ] = array(
			'id'       => $id,
			'parent'   => isset( $item->menu_item_parent ) ? (int) $item->menu_item_parent : 0,
			'page_id'  => $is_page && isset( $item->object_id ) ? (int) $item->object_id : 0,
			'title'    => isset( $item->title ) ? (string) $item->title : '',
			'url'      => isset( $item->url ) ? (string) $item->url : '',
			'children' => array(),
		);
	}

	$roots = array();
	foreach ( $nodes as $id => $node ) {
		$parent_id = (int) $node['parent'];
		if ( $parent_id > 0 && $parent_id !== $id && isset( $nodes[ $parent_id ] ) ) {
			$nodes[ $parent_id ]['children'][] = $id;
		} else {
			$roots[] = $id;
		}
	}

	$seen = array();
	$build_node = static function ( int $id, array $ancestors = array() ) use ( &$build_node, &$seen, $nodes ): ?array {
		if ( ! isset( $nodes[ $id ] ) || isset( $ancestors[ $id ] ) || isset( $seen[ $id ] ) ) {
			return null;
		}
		$seen[ $id ] = true;
		$ancestors[ $id ] = true;
		$node = $nodes[ $id ];
		$node['children'] = array();
		foreach ( $nodes[ $id ]['children'] as $child_id ) {
			$child = $build_node( (int) $child_id, $ancestors );
			if ( null !== $child ) {
				$node['children'][] = $child;
			}
		}
		return $node;
	};

	$tree = array();
	foreach ( $roots as $root_id ) {
		$node = $build_node( (int) $root_id );
		if ( null !== $node ) {
			$tree[] = $node;
		}
	}
	foreach ( array_keys( $nodes ) as $orphan_id ) {
		if ( isset( $seen[ $orphan_id ] ) ) {
			continue;
		}
		$node = $build_node( (int) $orphan_id );
		if ( null !== $node ) {
			$tree[] = $node;
		}
	}

	$prune_hidden = static function ( array $branch ) use ( &$prune_hidden, $hidden_page_ids ): array {
		$visible = array();
		foreach ( $branch as $node ) {
			$children = $prune_hidden( $node['children'] );
			if ( $node['page_id'] > 0 && in_array( $node['page_id'], $hidden_page_ids, true ) ) {
				foreach ( $children as $child ) {
					$visible[] = $child;
				}
				continue;
			}
			$node['children'] = $children;
			$visible[] = $node;
		}
		return $visible;
	};

	return $prune_hidden( $tree );
}

/**
 * Find the first menu path by page ID, then fall back to a local URL match.
 *
 * @param array<int, array<string, mixed>> $tree Menu tree.
 * @return array<int, array<string, mixed>>
 */
function modutheme_page_hero_find_menu_path( array $tree, int $page_id, string $permalink = '' ): array {
	$find_path = static function ( array $branch, callable $matches, array $path = array() ) use ( &$find_path ): array {
		foreach ( $branch as $node ) {
			$current_path   = $path;
			$current_path[] = $node;
			if ( $matches( $node ) ) {
				return $current_path;
			}
			$nested = $find_path( $node['children'], $matches, $current_path );
			if ( ! empty( $nested ) ) {
				return $nested;
			}
		}
		return array();
	};

	if ( $page_id > 0 ) {
		$path = $find_path(
			$tree,
			static function ( array $node ) use ( $page_id ): bool {
				return $node['page_id'] === $page_id;
			}
		);
		if ( ! empty( $path ) ) {
			return $path;
		}
	}

	$target = modutheme_page_hero_normalize_url( $permalink );
	if ( '' === $target ) {
		return array();
	}

	return $find_path(
		$tree,
		static function ( array $node ) use ( $target ): bool {
			$menu_url = modutheme_page_hero_normalize_url( (string) $node['url'] );
			if ( '' === $menu_url ) {
				return false;
			}
			$target_parts = explode( '|', $target, 2 );
			$menu_parts   = explode( '|', $menu_url, 2 );
			return $target_parts[1] === $menu_parts[1] && ( '' === $target_parts[0] || '' === $menu_parts[0] || $target_parts[0] === $menu_parts[0] );
		}
	);
}

function modutheme_page_hero_normalize_url( string $url ): string {
	$url = trim( $url );
	if ( '' === $url || '#' === $url ) {
		return '';
	}
	$parts = wp_parse_url( $url );
	if ( false === $parts ) {
		return '';
	}
	$path = isset( $parts['path'] ) ? rawurldecode( (string) $parts['path'] ) : '/';
	$path = '/' . trim( $path, '/' );
	if ( '/' !== $path ) {
		$path .= '/';
	}
	$host = isset( $parts['host'] ) ? strtolower( (string) $parts['host'] ) : '';
	return $host . '|' . $path;
}

/**
 * Resolve breadcrumb ancestors and page tabs for a matching menu path.
 *
 * @param array<int, array<string, mixed>> $path Root-to-current menu path.
 * @return array{ancestors: array<int, array<string, mixed>>, tabs: array<int, array<string, mixed>>}
 */
function modutheme_page_hero_navigation_from_menu_path( array $path ): array {
	if ( empty( $path ) ) {
		return array( 'ancestors' => array(), 'tabs' => array() );
	}

	$current = $path[ count( $path ) - 1 ];
	if ( ! empty( $current['children'] ) ) {
		$tabs = $current['children'];
	} elseif ( count( $path ) > 1 ) {
		$parent = $path[ count( $path ) - 2 ];
		$tabs   = $parent['children'];
	} else {
		$tabs = array();
	}

	return array(
		'ancestors' => array_slice( $path, 0, -1 ),
		'tabs'      => $tabs,
	);
}

function modutheme_page_hero_page_is_visible( int $page_id, int $current_page_id = 0 ): bool {
	$status = get_post_status( $page_id );
	if ( 'publish' === $status ) {
		return true;
	}
	return $page_id === $current_page_id && current_user_can( 'edit_post', $page_id );
}

/**
 * Resolve navigation and an explicit page excerpt for one WordPress page.
 *
 * @return array{ancestors: array<int, array<string, mixed>>, tabs: array<int, array<string, mixed>>, description: string}
 */
function modutheme_page_hero_context( WP_Post $page ): array {
	$current_page_id = (int) $page->ID;
	$ancestors       = array();
	$tabs            = array();
	$locations       = get_nav_menu_locations();
	$menu_id         = isset( $locations['primary'] ) ? (int) $locations['primary'] : 0;
	$menu            = $menu_id > 0 ? wp_get_nav_menu_object( $menu_id ) : false;
	$menu_items      = $menu ? wp_get_nav_menu_items( $menu, array( 'update_post_term_cache' => false ) ) : array();

	if ( is_array( $menu_items ) && ! empty( $menu_items ) ) {
		$hidden_page_ids = array();
		foreach ( $menu_items as $menu_item ) {
			if ( isset( $menu_item->object ) && 'page' === $menu_item->object && ! empty( $menu_item->object_id ) ) {
				$linked_page_id = (int) $menu_item->object_id;
				if ( ! modutheme_page_hero_page_is_visible( $linked_page_id, $current_page_id ) ) {
					$hidden_page_ids[] = $linked_page_id;
				}
			}
		}

		$tree = modutheme_page_hero_build_menu_tree( $menu_items, array_values( array_unique( $hidden_page_ids ) ) );
		$path = modutheme_page_hero_find_menu_path( $tree, $current_page_id, (string) get_permalink( $page ) );
		if ( ! empty( $path ) ) {
			$navigation = modutheme_page_hero_navigation_from_menu_path( $path );
			$current_menu_item_id = (int) $path[ count( $path ) - 1 ]['id'];
			foreach ( $navigation['ancestors'] as $ancestor ) {
				$ancestors[] = array(
					'id'    => (int) $ancestor['page_id'],
					'label' => (string) $ancestor['title'],
					'url'   => (string) $ancestor['url'],
				);
			}
			foreach ( $navigation['tabs'] as $tab ) {
				$tabs[] = array(
					'id'     => (int) $tab['page_id'],
					'label'  => (string) $tab['title'],
					'url'    => (string) $tab['url'],
					'active' => (int) $tab['page_id'] === $current_page_id || (int) $tab['id'] === $current_menu_item_id,
				);
			}
			return array(
				'ancestors'  => $ancestors,
				'tabs'       => $tabs,
				'description' => trim( wp_strip_all_tags( (string) $page->post_excerpt ) ),
			);
		}
	}

	$ancestor_ids = array_reverse( get_post_ancestors( $page ) );
	foreach ( $ancestor_ids as $ancestor_id ) {
		$ancestor_id = (int) $ancestor_id;
		if ( ! modutheme_page_hero_page_is_visible( $ancestor_id, $current_page_id ) ) {
			continue;
		}
		$ancestor = get_post( $ancestor_id );
		if ( ! $ancestor instanceof WP_Post ) {
			continue;
		}
		$ancestors[] = array(
			'id'    => $ancestor_id,
			'label' => get_the_title( $ancestor ),
			'url'   => get_permalink( $ancestor ),
		);
	}

	$children = get_pages(
		array(
			'parent'      => $current_page_id,
			'sort_column' => 'menu_order,post_title',
			'post_status' => 'publish',
		)
	);
	if ( ! empty( $children ) ) {
		$related_pages = $children;
	} elseif ( $page->post_parent > 0 ) {
		$related_pages = get_pages(
			array(
				'parent'      => (int) $page->post_parent,
				'sort_column' => 'menu_order,post_title',
				'post_status' => 'publish',
			)
		);
	} else {
		$related_pages = array();
	}
	foreach ( $related_pages as $related_page ) {
		if ( ! $related_page instanceof WP_Post ) {
			continue;
		}
		$tabs[] = array(
			'id'     => (int) $related_page->ID,
			'label'  => get_the_title( $related_page ),
			'url'    => get_permalink( $related_page ),
			'active' => (int) $related_page->ID === $current_page_id,
		);
	}

	return array(
		'ancestors'  => $ancestors,
		'tabs'       => $tabs,
		'description' => trim( wp_strip_all_tags( (string) $page->post_excerpt ) ),
	);
}

function modutheme_render_page_hero_markup( WP_Post $page, array $settings ): string {
	$title   = get_the_title( $page );
	$context = modutheme_page_hero_context( $page );
	$style   = modutheme_sanitize_page_hero_style( (string) ( $settings['style'] ?? 'clean' ) );
	$classes = array( 'modu-page-hero', 'modu-shared-page-hero', 'modu-shared-page-hero--' . $style );
	$style_attr = sprintf(
		'--modu-page-hero-accent:%1$s;--modu-page-hero-text:%2$s;--modu-page-hero-overlay:%3$s;',
		esc_attr( $settings['accent_color'] ?? '#3a64f5' ),
		esc_attr( $settings['text_color'] ?? '#0e1320' ),
		esc_attr( $settings['overlay_color'] ?? '#0e1320' )
	);
	$breadcrumb = '<a href="' . esc_url( home_url( '/' ) ) . '"><svg class="modu-icon modu-icon--xs" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 11l9-8 9 8M5 10v10h14V10"/></svg>HOME</a>';
	foreach ( $context['ancestors'] as $ancestor ) {
		$ancestor_url = (string) $ancestor['url'];
		$breadcrumb  .= '<span>/</span>';
		$breadcrumb  .= '' !== $ancestor_url && '#' !== $ancestor_url
			? '<a href="' . esc_url( $ancestor_url ) . '">' . esc_html( (string) $ancestor['label'] ) . '</a>'
			: '<span>' . esc_html( (string) $ancestor['label'] ) . '</span>';
	}
	$breadcrumb .= '<span>/</span><strong>' . esc_html( $title ) . '</strong>';

	$tabs = '';
	if ( ! empty( $context['tabs'] ) ) {
		$tab_links = array();
		foreach ( $context['tabs'] as $tab ) {
			$active      = ! empty( $tab['active'] );
			$tab_links[] = sprintf(
				'<a class="%1$s" href="%2$s"%3$s>%4$s</a>',
				$active ? 'is-active' : '',
				esc_url( (string) $tab['url'] ),
				$active ? ' aria-current="page"' : '',
				esc_html( (string) $tab['label'] )
			);
		}
		$tabs = '<nav class="modu-page-tabs" aria-label="' . esc_attr__( '관련 페이지', 'modu-theme' ) . '">' . implode( '', $tab_links ) . '</nav>';
	}

	$description_html = '' !== $context['description'] ? '<p>' . esc_html( $context['description'] ) . '</p>' : '';
	$media_html = function_exists( 'modutheme_render_page_hero_media' ) ? modutheme_render_page_hero_media( $style, $settings ) : '';
	$visual_html = function_exists( 'modutheme_render_page_hero_visual' ) ? modutheme_render_page_hero_visual( $style, $settings ) : '';

	return '<section class="' . esc_attr( implode( ' ', $classes ) ) . '" style="' . esc_attr( $style_attr ) . '">' .
		$media_html .
		'<nav class="modu-breadcrumb" aria-label="' . esc_attr__( '현재 위치', 'modu-theme' ) . '">' . $breadcrumb . '</nav>' .
		'<div class="modu-page-hero__body"><div><h1>' . esc_html( $title ) . '</h1>' . $description_html . '</div>' . $visual_html . $tabs . '</div>' .
		'</section>';
}
