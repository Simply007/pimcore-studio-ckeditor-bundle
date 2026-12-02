# AGENTS.md

Guidance for coding agents working with `simply007/ckeditor-studio-bundle`: CKEditor as the wysiwyg editor of Pimcore Studio (data object wysiwyg fields and document editables). For the full picture, load the agent skill in `skills/ckeditor-pimcore/` (it ships inside the Composer package, so `vendor/simply007/ckeditor-studio-bundle/skills/` matches the installed version).

## Using the bundle in a Pimcore project

Know these before you install, configure or debug it:

- **One editor bundle at a time.** Studio has a single `wysiwyg.editor` slot and no arbitration; the last `override()` wins. Remove `pimcore/quill-bundle` (the 2026 skeleton default), the Pimcore WYSIWYG Editor or TinyMCE before enabling this one. There is no config switch: `ckeditor_studio.editor` is deprecated since 0.3.0 and ignored.
- **Pimcore's wysiwyg sanitizer can delete content on save.** `pimcore.wysiwyg_sanitizer` runs on every save and drops elements it does not allow together with their content, silently. Its default list (made for Quill) lacks `figure`, `figcaption`, `pre`, `code`, `img` width/height and `style` on headings, so CKEditor tables, captioned block images and code blocks vanish, and aligned headings lose their alignment. From 0.3.2 the bundle extends the list (`src/DependencyInjection/Compiler/WysiwygSanitizerPass.php`); on older versions add the YAML from the README ("Good to know before you switch"). If you enable more markup in the editor (General HTML Support rules, Source editing), add it to the sanitizer too. After any change to `framework.html_sanitizer`, run `bin/console ckeditor-studio:doctor` (exit 1 = a save would remove editor markup; it prints the gaps and the README link).
- **Configuration needs only `cache:clear`, never a frontend rebuild.** Settings travel to the browser in Studio's `data-app-config`. Toolbar items need a plugin in the committed build; a new plugin means a code change and a rebuild.
- **Keys live in the environment** (`CKEDITOR_LICENSE_KEY`, `CKEDITOR_CS_*` in `.env.local`), never in committed files. The license key reaches the browser by design; the Cloud Services access key never does.
- **Verify in the running app:** `bin/console ckeditor-studio:doctor` passes; a data object wysiwyg field and a document editable both show CKEditor; insert a table, a captioned image and a link dropped from the Studio tree onto selected text; save, reload, and compare. Run PHP commands in the container (`docker compose exec php ...`).

## Working in this repository

- PHP unit tests: `composer install --working-dir=tests`, then `tests/vendor/bin/phpunit -c tests/phpunit.xml.dist` (no Pimcore needed). Frontend: `npm ci`, `npm test`, `npm run check-types` in `assets/studio/`.
- The frontend build is committed under `public/studio/build/<build-id>/`, and the build id is a hash of `assets/studio/`. After ANY change there (`package.json` included), run `npm run build` and commit the new build, or CI fails.
- Every bug fix ships with a test that reproduces it (`node:test` for frontend logic, PHPUnit for PHP).
- Runtime checks run against the guidepost demo stack: https://github.com/Simply007/pcdd26-pimcore-ai-guidepost (`TESTING.md` is the test plan).
