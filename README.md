# Selph Theme — Tailwind CSS setup

Classic PHP WordPress theme with Tailwind CSS v4 build tooling. The companion Selph Chamber Helpers plugin owns portable chamber content types and editorial fields.

## Rules

1. `style.css` contains ONLY the theme header comment. Never add CSS rules
   to it — WordPress requires the file for theme recognition, that is its
   only job.
2. All CSS is authored in `src/css/` and compiled to `assets/css/`.
3. One global entry (`globals.css`: Tailwind preflight, design tokens,
   shared components) plus one entry per template context
   (`home`, `page`, `single`, `archive`).
4. Page-specific files import `tokens.css` + utilities WITHOUT preflight,
   so base styles are never shipped twice.

## Install

    npm install

## Build (production)

    npm run build

## Watch (development — recompiles on change)

    npm run watch

## Add a new page-specific CSS file

1. `src/css/your-page.css` — start it with:

       @import "./tokens.css";
       @import "tailwindcss/utilities.css" layer(utilities);

   (NOT preflight — that lives only in globals.css)

2. Register the entry in `build.mjs` (ENTRIES array).
3. Register the enqueue condition in `functions.php` ($page_styles array).

## Where utilities come from

Tailwind scans theme PHP files automatically. Templates, patterns, and
`inc/` PHP files are all picked up — write `class="btn-primary"` anywhere
and the utility is generated into the right entry file.

## Selph brand palette (defined in src/css/tokens.css)

- Deep Blue #0E7EA6 — headings
- Blue #27C2F8 — buttons and links
- Teal #8BDCE0 / Mint #A1E4DB — section backgrounds
- Lime #E9F8CD — callouts

The palette can be adjusted under **Appearance → Customize → Global Colors**.
Changes apply to theme-wide color tokens, including buttons, links, surfaces,
and text.


## Companion plugin

Install and activate `selph-chamber-helpers.zip` alongside the theme. The plugin registers Chamber Cards, Events, Testimonials, Communities, the Card Groups taxonomy, and their metadata. These content records remain registered when the active theme changes. The theme contains presentation templates and read/query helpers only.

The plugin enables REST support for its content types and registers the associated metadata with sanitization and capability checks. Keep the plugin active when switching to another theme if you want the chamber content menus and data editing screens to remain available.

## Launch checklist

- Confirm Selph Chamber Helpers is active.
- Turn off Demo mode under Appearance → Customize → Chamber Content → Site Settings.
- Replace sample names, statistics, contact details, events, and imagery.
- Verify every public integration and external link with the client.
- Test keyboard navigation and all form/widget flows before launch.
