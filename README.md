# WP Vibecoder Starter

Minimal starter for corporate websites and landing pages synchronized with WP Vibecoder.

## Before uploading

Customize these values:

1. Change `name` in `wp-vibecoder.json`.
2. Change `Theme Name`, `Description`, `Author`, `Version`, and `Text Domain` in `theme/style.css`.
3. Update the `WP_VIBECODER_STARTER_VERSION` constant and text domain in `theme/functions.php` if you rename the theme.
4. Replace the placeholder content and styles.
5. Upload the contents of this folder to the root of a GitHub repository.

Do not upload the containing `wp-vibecoder-starter` folder as an extra nested directory. GitHub’s repository root should contain `agent.md`, `wp-vibecoder.json`, `theme/`, and `preview/`.

## Structure

```text
.
├── agent.md
├── wp-vibecoder.json
├── theme/
│   ├── style.css
│   ├── functions.php
│   ├── page-home.php
│   ├── page.php
│   ├── single.php
│   ├── header.php
│   ├── footer.php
│   ├── index.php
│   └── screenshot.png
├── preview/
└── scripts/
    └── generate-theme-screenshot.sh
```

## Homepage convention

WP Vibecoder creates or reuses a WordPress page named `Home`, keeps its content
empty, and assigns it as the static front page under **Settings > Reading**.
The site root `/` is rendered through `theme/page-home.php`.

Codex must edit `page-home.php` for every landing-page or corporate-homepage
change. Never build the homepage layout in the Home page content editor. Do not
use `front-page.php`, do not put the homepage layout in `index.php`, and do not
add `home.php` in V1.

The Home page supports SEO plugins, metadata, OpenGraph, ACF, Gutenberg,
previews, revisions, future CMS features, and WordPress `page_on_front`
compatibility.

- `page-home.php`: homepage.
- `page.php`: standard WordPress pages.
- `page-{slug}.php`: custom page layouts when required.
- `single.php`: individual posts, only if the project uses posts.
- `index.php`: fallback template only.

Blog functionality is not part of V1. Add it only when explicitly requested.

## Page-first architecture

Sections belonging to the landing page stay inside `page-home.php`. Hero,
About, Services, Testimonials, FAQ, Contact, Pricing, and CTA sections do not
become separate WordPress pages unless a dedicated URL is explicitly requested.

For example:

- “Add a Services section” modifies `page-home.php`.
- “Add a FAQ section” modifies `page-home.php`.
- “Create a Contact page” creates `/contact` and uses `page.php` or
  `page-contact.php` when a custom layout is necessary.
- “Create a Services page” creates `/services` and uses `page.php` or
  `page-services.php` when necessary.

Do not place layouts for dedicated internal pages inside `page-home.php`.

## WordPress theme screenshot

WordPress displays `theme/screenshot.png` in **Appearance > Themes**. The
starter includes a professional branded WP Vibecoder screenshot at 1200×900.

If a project-specific screenshot is preferred, update the static preview and
regenerate the image from the repository root:

```bash
./scripts/generate-theme-screenshot.sh
```

The script uses headless Google Chrome or Chromium and overwrites the branded
image with a capture of `preview/index.html`. This is optional. The screenshot
is theme metadata only; the production homepage remains `theme/page-home.php`.

## Development workflow

1. Open the repository with Codex or Claude and follow `agent.md`.
2. Make production changes in `theme/`.
3. Use `preview/` only for fast HTML/CSS experiments.
4. Run the theme in a local WordPress installation such as LocalWP.
5. Validate PHP and visual behavior.
6. Commit and push to GitHub.
7. Configure the repository URL and branch in WP Vibecoder.
8. Use **Validate Repo**, then **Sync Theme**.

## ACF

This starter does not require ACF. If the project begins using ACF:

- Add the dependency to `wp-vibecoder.json`.
- Set `"required": true` only if the theme cannot operate without ACF.
- Add any required implementation explicitly; ACF structure is not scaffolded in V1.

Example:

```json
{
  "name": "Advanced Custom Fields",
  "slug": "advanced-custom-fields",
  "required": false
}
```
