import { readFileSync } from 'node:fs'
import { resolve } from 'node:path'
import { describe, expect, it } from 'vitest'

const css = readFileSync(resolve(__dirname, '../wp-content/themes/modu-theme/style.css'), 'utf8')

describe('home sermon play buttons', () => {
  it('styles the WordPress button link as well as the plain anchor', () => {
    expect(css).toMatch(/\.modu-hero \.wp-block-button\.modu-button--light > \.wp-block-button__link\s*\{[^}]*background:\s*(?:#fff|white);[^}]*color:\s*var\(--modu-ink-900\);/)
  })

  it('keeps worship player styling scoped away from the home sermon cards', () => {
    expect(css).toMatch(/\.modu-live-player \.modu-play-button\s*\{[^}]*box-shadow:/)
    expect(css).toMatch(/\.modu-live-player \.modu-play-button svg\s*\{/)
    expect(css).not.toMatch(/(?:^|\n)\.modu-play-button\s*\{[^}]*box-shadow:/)
  })
})
