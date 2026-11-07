import { readFileSync } from 'node:fs'
import { resolve } from 'node:path'
import { describe, expect, it } from 'vitest'

const root = resolve(__dirname, '../wp-content/themes/modu-theme')
const css = readFileSync(resolve(root, 'assets/css/button-styles.css'), 'utf8')
const functions = readFileSync(resolve(root, 'functions.php'), 'latin1')
const home = readFileSync(resolve(root, 'patterns/style1-home.php'), 'utf8')

describe('shared pill buttons', () => {
  it('registers and loads both button styles for WordPress', () => {
    expect(functions).toContain("'name' => 'modu-play-pill'")
    expect(functions).toContain("'name' => 'modu-outline-pill'")
    expect(functions).toContain("assets/css/button-styles.css")
  })

  it('uses the shared styles in the homepage hero', () => {
    expect(home).toContain('class="modu-button--play-pill"')
    expect(home).toContain('class="modu-button--outline-pill"')
    expect(css).toContain('.wp-block-button.is-style-modu-play-pill .wp-block-button__link')
    expect(css).toContain('.wp-block-button.is-style-modu-outline-pill .wp-block-button__link')
  })
})
