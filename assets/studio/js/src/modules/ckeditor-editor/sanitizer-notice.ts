/**
 * What Pimcore's wysiwyg sanitizer removes on save, as the PHP side reports it
 * (SanitizerCheck, `ckeditorStudio.sanitizer` in Studio's app config). Kept free
 * of React and the Studio SDK so node:test can cover it.
 */

export interface SanitizerGap {
  feature: string
  element: string
  problem: 'dropped' | 'blocked' | 'not_allowed' | 'attributes_removed'
  attributes: string[]
  message: string
}

export interface SanitizerReport {
  gaps: SanitizerGap[]
  docsUrl: string | null
}

const PROBLEMS = new Set(['dropped', 'blocked', 'not_allowed', 'attributes_removed'])

const isGap = (value: unknown): value is SanitizerGap => {
  if (typeof value !== 'object' || value === null) {
    return false
  }
  const gap = value as Record<string, unknown>
  return typeof gap.feature === 'string' &&
    typeof gap.element === 'string' &&
    typeof gap.message === 'string' &&
    typeof gap.problem === 'string' && PROBLEMS.has(gap.problem) &&
    Array.isArray(gap.attributes) && gap.attributes.every((attribute) => typeof attribute === 'string')
}

/** Reads the app config value; anything malformed counts as "no gaps". */
export const parseSanitizerReport = (raw: unknown): SanitizerReport => {
  if (typeof raw !== 'object' || raw === null) {
    return { gaps: [], docsUrl: null }
  }
  const report = raw as Record<string, unknown>
  return {
    gaps: Array.isArray(report.gaps) ? report.gaps.filter(isGap) : [],
    docsUrl: typeof report.docsUrl === 'string' && report.docsUrl !== '' ? report.docsUrl : null
  }
}

/** The affected features, each once, in the order the PHP side lists them. */
export const affectedFeatures = (report: SanitizerReport): string[] =>
  [...new Set(report.gaps.map((gap) => gap.feature))]

/** One line for the notice above the editor. */
export const noticeText = (report: SanitizerReport): string | null => {
  const features = affectedFeatures(report)
  if (features.length === 0) {
    return null
  }
  return `Pimcore's HTML sanitizer removes content this editor writes when you save: ${features.join('; ')}.`
}

/** The console warning, with every gap and the README link. */
export const consoleText = (report: SanitizerReport): string | null => {
  if (report.gaps.length === 0) {
    return null
  }
  const lines = report.gaps.map((gap) => `- ${gap.feature}: ${gap.message}`)
  return [
    '[CKEditor Studio] Pimcore\'s wysiwyg sanitizer (pimcore.wysiwyg_sanitizer) removes markup this editor writes, so it is lost on save:',
    ...lines,
    'Usually an application config under framework.html_sanitizer overrides what the editor needs. Run bin/console ckeditor-studio:doctor.',
    ...(report.docsUrl !== null ? [`How to fix it: ${report.docsUrl}`] : [])
  ].join('\n')
}

let warned = false

/** Logs the console warning once per page load. Returns whether it logged. */
export const warnOnce = (report: SanitizerReport, warn: (message: string) => void = console.warn): boolean => {
  const text = consoleText(report)
  if (warned || text === null) {
    return false
  }
  warned = true
  warn(text)
  return true
}

/** For tests only. */
export const resetWarnOnce = (): void => {
  warned = false
}
