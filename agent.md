# WP Vibecoder Agent Instructions

This repository is a WordPress theme project synchronized by WP Vibecoder.

## Working rules

- Work mainly inside `/theme`. It is the production source.
- Use `/preview` only for quick static prototypes.
- Never modify WordPress core files.
- Use WordPress APIs, template hierarchy, escaping functions, and enqueue APIs.
- Use Advanced Custom Fields only when editable content explicitly requires it.
- Do not invent or reference helper functions that do not exist.
- Verify every referenced function and asset exists.
- Escape output and sanitize input according to WordPress coding practices.
- Validate PHP syntax before completing work.
- Perform final visual validation in a real local WordPress installation.
- LocalWP is recommended but is not a dependency.
- Keep the branded `theme/screenshot.png` unless the project needs a custom theme preview.
- After an intentional preview redesign, optionally run `./scripts/generate-theme-screenshot.sh` to replace it.
- The WordPress theme screenshot must be a 1200×900 PNG.

## Homepage Convention

- The homepage is a real WordPress page with slug `home`.
- WP Vibecoder creates and assigns the `Home` page as the static homepage.
- The homepage layout must be implemented in `theme/page-home.php`.
- When modifying the homepage, edit `page-home.php`.
- Keep the Home page content editor empty.
- The Home page exists for SEO, metadata, OpenGraph, ACF, Gutenberg compatibility, previews, revisions, and future CMS features.
- Do not use the Home page content editor for homepage layout.
- Do not use `front-page.php`.
- Do not place homepage layout in `index.php`.
- Do not implement blog functionality unless explicitly requested.

## Routing Convention

- `page-home.php` = homepage.
- `page.php` = standard pages.
- `page-{slug}.php` = custom page layouts only when required.
- `single.php` = individual posts.
- `index.php` = fallback.

## Page Creation Convention

WP Vibecoder follows a page-first architecture.

- Landing-page sections belong in `page-home.php`.
- Hero, About, Services, Testimonials, FAQ, Contact, Pricing, and CTA sections do not require separate WordPress pages.
- Create a separate WordPress page only when a dedicated URL is explicitly required.
- Standard dedicated pages use `page.php` by default.
- Use `page-{slug}.php` only when that page requires a unique layout.
- Do not place internal page layouts inside `page-home.php`.
- Do not create additional pages unless a dedicated URL is required.

Examples:

- “Add a Services section” → modify `page-home.php`.
- “Add a FAQ section” → modify `page-home.php`.
- “Create a Contact page” → create page `Contact` with slug `contact`; use `page.php` or `page-contact.php`.
- “Create a Services page” → create page `Services` with slug `services`; use `page.php` or `page-services.php`.

## Completion checklist

1. The production implementation is in `/theme`.
2. The homepage implementation is in `/theme/page-home.php`.
3. `style.css` still contains valid `Theme Name` and `Version` headers.
4. `theme/screenshot.png` is a valid 1200×900 branded or project-specific preview.
5. The assigned Home page content remains empty.
6. No `front-page.php` or `home.php` was introduced.
7. PHP syntax is valid.
8. The theme was checked in WordPress, not only in `/preview`.
9. `wp-vibecoder.json` reflects any added plugin dependency.
