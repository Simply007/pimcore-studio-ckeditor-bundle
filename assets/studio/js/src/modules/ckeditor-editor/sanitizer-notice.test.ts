import { test } from 'node:test'
import assert from 'node:assert/strict'
import { affectedFeatures, consoleText, noticeText, parseSanitizerReport, resetWarnOnce, warnOnce } from './sanitizer-notice.ts'

const DOCS = 'https://github.com/Simply007/pimcore-studio-ckeditor-bundle#good-to-know-before-you-switch'

const report = parseSanitizerReport({
  gaps: [
    { feature: 'Tables', element: 'figure', problem: 'dropped', attributes: [], message: '<figure> is in drop_elements: removed with its content' },
    { feature: 'Tables', element: 'td', problem: 'attributes_removed', attributes: ['colspan'], message: '<td> loses colspan' },
    { feature: 'Alignment', element: 'h2', problem: 'attributes_removed', attributes: ['style'], message: '<h2> loses style' }
  ],
  docsUrl: DOCS
})

test('a config that clashes with the editor produces a notice with every affected feature once', () => {
  assert.deepEqual(affectedFeatures(report), ['Tables', 'Alignment'])
  assert.equal(noticeText(report), 'Pimcore\'s HTML sanitizer removes content this editor writes when you save: Tables; Alignment.')
})

test('the console warning lists every gap and links the README section', () => {
  const text = consoleText(report) ?? ''
  assert.match(text, /- Tables: <figure> is in drop_elements/)
  assert.match(text, /- Alignment: <h2> loses style/)
  assert.ok(text.endsWith(`How to fix it: ${DOCS}`))
})

test('no gaps, no notice and no warning', () => {
  const clean = parseSanitizerReport({ gaps: [], docsUrl: DOCS })
  assert.equal(noticeText(clean), null)
  assert.equal(consoleText(clean), null)
})

test('a missing or malformed report counts as no gaps (older PHP side, standalone dev server)', () => {
  assert.deepEqual(parseSanitizerReport(undefined), { gaps: [], docsUrl: null })
  assert.deepEqual(parseSanitizerReport({ gaps: [{ feature: 'x' }, 'y'], docsUrl: 3 }), { gaps: [], docsUrl: null })
})

test('the console warning is logged once per page load, not once per editor', () => {
  resetWarnOnce()
  const logged: string[] = []
  assert.equal(warnOnce(report, (message) => logged.push(message)), true)
  assert.equal(warnOnce(report, (message) => logged.push(message)), false)
  assert.equal(logged.length, 1)
})
