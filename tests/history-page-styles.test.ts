import { readFileSync } from 'node:fs'
import { resolve } from 'node:path'
import { describe, expect, it } from 'vitest'

const projectRoot = resolve(__dirname, '..')
const styleCss = readFileSync(
  resolve(projectRoot, 'wp-content/themes/modu-theme/assets/css/history-page.css'),
  'utf8',
)
const historyTemplate = readFileSync(
  resolve(projectRoot, 'wp-content/themes/modu-theme/templates/page-history.html'),
  'utf8',
)

describe('history page block styles', () => {
  it('loads the page-scoped history stylesheet', () => {
    expect(historyTemplate).toContain('/assets/css/history-page.css')
  })

  it('styles the editable history entry structure used by WordPress', () => {
    expect(styleCss).toMatch(/\.modu-history-entry\s*\{[^}]*display:\s*grid;/)
    expect(styleCss).toMatch(/\.modu-history-date\s*\{[^}]*font-variant-numeric:\s*tabular-nums;/)
    expect(styleCss).toMatch(/\.modu-history-entry\s*>\s*h3\s*\{/)
    expect(styleCss).toMatch(/\.modu-history-entry\s*>\s*p:last-child\s*\{/)
  })

  it('provides a single-column mobile layout for history entries', () => {
    expect(styleCss).toMatch(
      /@media\s*\(max-width:\s*767px\)[\s\S]*?\.modu-history-entry\s*\{[^}]*grid-template-columns:\s*1fr;/,
    )
  })
})
