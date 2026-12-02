---
name: ckeditor-pimcore
description: >-
  Use when adding, configuring or debugging CKEditor as the rich text /
  WYSIWYG editor in Pimcore Studio (Pimcore 2026.x): data object wysiwyg
  fields, document editables (pimcore_wysiwyg), the
  simply007/ckeditor-studio-bundle package, switching from Quill or the
  built-in editor, CKEditor AI or real-time collaboration in Studio, or when
  building or extending a Studio wysiwyg editor bundle (componentConfig
  wysiwyg.editor slot, WysiwygProps, AppConfigProviderInterface). NOT for the
  classic ExtJS admin, CKEditor 4, or the Cloud Services editor bundle.
license: GPL-2.0-or-later
allowed-tools:
  - Read
  - Write
  - Edit
  - Bash
  - Glob
  - Grep
metadata:
  author: Ondřej Chrastina
  version: 0.2.0
  package: simply007/ckeditor-studio-bundle
  bundle-version: "0.3.1"
  verified-on: "Pimcore 2026.3, Studio UI 2026.3.4, CKEditor 49.1"
---

# CKEditor in Pimcore Studio

The Pimcore answer to each point of the `ckeditor-integration` skill (read
that one for the concepts; it lives in
https://github.com/Simply007/pcdd26-pimcore-ai-guidepost under `skills/`). Editor-side setup (plugins, toolbar items, license
semantics): the `ckeditor` skill. Status: community package and proof of
concept, not reviewed by Pimcore. Names: Composer package
`simply007/ckeditor-studio-bundle`, GitHub repository
`Simply007/pimcore-studio-ckeditor-bundle`, PHP namespace
`Simply007\CKEditorStudioBundle`.

**Run every PHP command in the container** (`docker compose exec php ...`);
host PHP usually lacks Pimcore's extensions.

## Pick the path

| Goal | Read |
|---|---|
| Use CKEditor in a Pimcore project | "Install and configure" below |
| Turn on CKEditor AI or real-time collaboration | `references/premium.md` |
| Change the bundle, write another editor bundle, or debug the integration | `references/studio-internals.md` |

## Install and configure

**Enable exactly one editor bundle.** Studio has one `wysiwyg.editor` slot and
no arbitration (the last `override()` wins), so CKEditor and Pimcore's own
editor bundles (Quill, the Pimcore WYSIWYG Editor, TinyMCE) must not run side
by side. The 2026 skeleton ships Quill; remove it first:

```bash
composer remove pimcore/quill-bundle
# remove Pimcore\Bundle\QuillBundle\PimcoreQuillBundle from config/bundles.php
composer require simply007/ckeditor-studio-bundle
bin/console pimcore:bundle:enable CKEditorStudioBundle
bin/console assets:install public --symlink --relative
bin/console cache:clear
```

Both editors store plain HTML in the same fields, so existing content stays.
Check a load, save and reload round trip on real content before switching a
live project. This applies to data object fields and document editables alike
(the editmode iframe bootstraps plugins the same way).

Configuration lives under `ckeditor_studio` (for example
`config/packages/ckeditor_studio.yaml`); every key is optional. **Every change
needs only `cache:clear`, never a frontend rebuild** (settings reach the
browser at runtime).

```yaml
ckeditor_studio:
  license_key: '%env(CKEDITOR_LICENSE_KEY)%'   # empty: licenseKey 'GPL'
  toolbar: ['undo', 'redo', '|', 'heading', '|', 'bold', 'italic', 'link', 'insertTable', '|', 'sourceEditing']
```

- No `editor` key: `ckeditor_studio.editor` (`ckeditor` | `quill` |
  `default`) was deprecated in 0.3.0 and is ignored; remove it when upgrading
  from 0.2. It goes away in 0.4.0. Which editor runs is decided by which
  editor bundle is enabled.
- `toolbar`: replaces the whole default list. Items need a plugin in the
  committed build: Essentials, Paragraph, Heading, Bold, Italic, Underline,
  Alignment, Link, List, Indent, BlockQuote, Table, Image, ImageResize,
  SourceEditing, GeneralHtmlSupport, Fullscreen. Anything else means a code
  change and a rebuild.
- Config precedence (later wins): bundle defaults, `ckeditor_studio.toolbar`,
  then per-field `editorConfig` / `pimcore_studio_ui.wysiwyg.default_editor_config`
  (Pimcore writes that Quill-shaped; CKEditor ignores unknown keys). The
  per-field config is spread over everything, so a top-level `toolbar` key
  there replaces the bundle toolbar entirely.
- Keys in `.env.local` only, never in committed files. The license key still
  reaches every Studio user's browser in `data-app-config`: CKEditor license
  keys are designed for that. Real secrets (Cloud Services access key, AI
  provider keys) never go there.

Inline editor for one document editable, a bundle option passed through the
editable's options (data object fields are always classic):

```twig
{{ pimcore_wysiwyg('heroSubline', { editorType: 'inline', placeholder: 'One or two sentences' }) }}
```

Document editables grow with their content; a template `height` is ignored.
Data object fields without `height` cap at 70% of the viewport.

## Traps

| Symptom | Cause | Fix |
|---|---|---|
| Tables, block images or `<pre>` / `<code>` gone after save, no error | `Wysiwyg::save()` runs Pimcore's html sanitizer, whose allow list lacks `figure`, `figcaption`, `pre`, `code` and `img` width/height; it drops a disallowed element with its content | Bundle 0.3.2 or later extends the list (`WysiwygSanitizerPass`). For other markup, extend `framework.html_sanitizer` for `pimcore.wysiwyg_sanitizer`. `bin/console ckeditor-studio:doctor` lists what a save removes (exit 1); admins also see a notice above the editor |
| Editor not CKEditor after install | Another editor bundle is still enabled (its `override()` ran last), or the build is not published | Keep only this editor bundle in `config/bundles.php`, then `assets:install` and `cache:clear`; check that `ckeditorStudio` is in `data-app-config` on `/pimcore-studio/` |
| Deprecation notice for `ckeditor_studio.editor` | Config left over from 0.2 | Remove the key; enabling the bundle is the selection |
| Link dropped on selected text has no `pimcore_id` | Bundle older than 0.3.1 | `composer update simply007/ckeditor-studio-bundle` (0.3.1 links the selected text and keeps `pimcore_id` / `pimcore_type`) |
| Layout breaks next to the AI panel in documents | The docked panel narrows the iframe content, not the viewport | Layouts that adapt to width (auto-fit grids, flex wrap, container queries) |
| "bundle" means two things | Symfony bundle (this) vs CKEditor Cloud Services editor bundle (`ckeditor-bundle` skill) | Do not load `ckeditor-bundle` for this |

## Verify

`bin/console ckeditor-studio:doctor` exits 0. On `/pimcore-studio/`, the `data-app-config` attribute holds `ckeditorStudio`
with the expected toolbar and gates (never print key values). Then in Studio:
a data object wysiwyg field and a document editable both show CKEditor; open
and close a record without edits and it stays unmodified; drag an asset in and
the image carries `pimcore_id` and `pimcore_type="asset"`; select some text,
drop a document on it, and the selected text becomes a link with `pimcore_id`
and `pimcore_type="document"`; save and reload, the content is unchanged.
