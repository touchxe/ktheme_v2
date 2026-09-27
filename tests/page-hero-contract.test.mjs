import fs from 'node:fs'
import path from 'node:path'
import { describe, expect, it } from 'vitest'

const root = process.cwd()
const read = (file) => fs.readFileSync(path.join(root, file), 'utf8')

describe('shared page hero contract', () => {
  it('uses page IDs and the primary menu tree instead of industry-specific page lists', () => {
    const helper = read('wp-content/themes/modu-theme/inc/page-hero-context.php')
    const themeSource = fs.readFileSync(path.join(root, 'wp-content/themes/modu-theme/functions.php')).toString('latin1')

    expect(helper).toContain("$locations['primary']")
    expect(helper).toContain("$menu_item->object_id")
    expect(helper).toContain('get_post_ancestors')
    expect(helper).toContain("'parent'      => $current_page_id")
    expect(themeSource).toContain("require_once __DIR__ . '/inc/page-hero-context.php';")
    expect(themeSource).not.toContain('function modutheme_page_sections')
    expect(themeSource).not.toContain('function modutheme_find_page_section')
  })

  it('does not offer title or description overrides in the block editor or saved schema', () => {
    const block = JSON.parse(read('wp-content/plugins/modutheme-engine/blocks/page-hero/block.json'))
    const editor = read('wp-content/plugins/modutheme-engine/blocks/page-hero/index.js')

    expect(block.attributes).not.toHaveProperty('title')
    expect(block.attributes).not.toHaveProperty('description')
    expect(editor).not.toContain('제목 덮어쓰기')
    expect(editor).not.toContain('설명 덮어쓰기')
  })

  it('renders both the template-part shortcode and engine block through the shared theme renderer', () => {
    const themeSource = fs.readFileSync(path.join(root, 'wp-content/themes/modu-theme/functions.php')).toString('latin1')
    const renderer = read('wp-content/plugins/modutheme-engine/blocks/page-hero/render.php')

    expect(themeSource).toContain('return modutheme_render_page_hero_markup( $page, $settings );')
    expect(renderer).toContain('modutheme_render_page_hero_markup( $page, $settings )')
    expect(renderer).not.toContain('modutheme_find_page_section')
  })
})
