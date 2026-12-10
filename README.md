# Tufte Formats

Post formats as notes for [Tufte Blocks](https://github.com/dhanson-wp/tufte-blocks) sites.

I wanted short posts (a thought, a photo, a link, a quote) to live next to my essays without crowding them. This plugin turns any post that isn't a Standard post into a note, keeps notes out of the blog loop, carries them in the main feed so RSS followers get everything, shows them in search, and gives them their own archive views.

It's a companion for the theme and it knows nothing about my site. Site-specific work (migrations, redirects) lives in the site repo.

## What it does

- **Notes model.** Any non-standard post format is a note (aside, gallery, link, image, quote, status, video, audio). Essays stay Standard. Notes stay out of the blog loop and most archives, but tag and place archives list them, so a place from Tufte Places shows the photos taken there. The `tufte_formats_note_archive_taxonomies` filter sets which taxonomies' archives keep notes (default `post_tag` and `place`).
- **Notes in the main feed.** `/feed/` carries essays and notes, so anyone following by RSS gets everything; archive feeds still leave notes out. In feeds, an untitled note takes its Jetpack SEO title, or its first ten words when it has none. Return false from `tufte_formats_notes_in_main_feed` to keep notes out of the main feed.
- **Archive views.** `/archive/`, `/archive/essays/`, and `/archive/notes/` filter one stream, with a template hierarchy hook for the page templates.
- **Search.** Notes appear in search results. `?s=term&format=<value>` narrows them with plain links that work without JavaScript: `essays` (standard posts), `notes` (every non-standard format), or one format such as `link`. Anything else falls back to all. `tufte_formats_search_filter_items()` returns the filter row's data (All, Essays, Notes, and each format with matches) for a theme to render. While a format is chosen, Jetpack Search is told to stand aside, because it ignores the Essays filter's NOT IN clause.
- **Note meta.** A reply count in the note's margin ("N replies", or "Reply" with none), fediverse handles and webmention sources under comments, and thread depth for notes.
- **Link notes.** The first external link in a link-format note is marked as external, with a source name that links to the same address.
- **Creating notes.** Untitled posts made through the REST API or code get a format from their first block, and Posts > New note starts a status note. A titled post stays an essay.
- **Gallery notes in a stream.** Inside any query loop, a note shows at most six photos, counted across all of its galleries in order, each gallery in an even grid of squares. A gallery keeps what still fits, galleries after the budget runs out are dropped, and the note's text stays as written. With more photos than that, the last photo shown carries a "+N" link to the note, where every gallery shows as built; N counts every photo in the note not fully seen, so 18 photos read "+13", and galleries of 2, 3, 6, and 1 read "+7" on the first photo of the third gallery. Hidden photos are dropped before they render, so the stream never loads them, and the saved post isn't touched. A gallery showing one to five photos reflows to fill the row, and per-photo captions wait for the note page while the gallery's own caption stays. The grid ships its own small stylesheet, since the markup is the plugin's.
- **In-place navigation.** A small ES module swaps the archive stream without a full page load, with the real URL kept.
- **Parent compatibility.** Tufte Blocks 1.9.0 registers its own Status-only notes hooks; this plugin removes them so one model runs.

The block theme side (templates, patterns, styles) belongs to the theme. The child theme at [derekhanson.blog](https://derekhanson.blog) is the reference.

## Requirements

A block theme (Tufte Blocks or a child of it). I build and test it on WordPress 7.1 with PHP 8.3; the in-place navigation uses script modules and the Interactivity API, so it needs a WordPress release that has them. I haven't set a minimum version yet.

## Install

Copy this folder into `wp-content/plugins/tufte-formats` and activate it.

## Tests

The tests are plain PHP and run inside WordPress:

```
wp eval-file wp-content/plugins/tufte-formats/tests/run.php
```

The runner prints one PASS or FAIL line per case and exits non-zero on a failure.

## Where this lives

This repo is the plugin's home. My site repo (`dhanson-wp/derekhanson-blog`) carries a reference copy under `plugins/tufte-formats` for local testing and a drift check; it doesn't deploy from there. Deploys come from this repo. Change the plugin here, then copy it over, so the two don't drift.

## Deploying

This repo deploys itself through WordPress.com's GitHub deployments in advanced mode. The connection is manual, and its destination is `/wp-content/plugins/tufte-formats`. `.github/workflows/deploy.yml` uploads an artifact named `wpcom` with only `tufte-formats.php`, `assets`, and `includes`, so `tests`, this README, and `.gitignore` are left out on purpose. The site repo's own deploy doesn't ship this folder; two repos must not deploy the same one.

## License

GPL-2.0-or-later.
