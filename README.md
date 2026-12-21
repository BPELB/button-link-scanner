# Button Link Scanner

A WordPress plugin that audits **every button and hyperlink** across a site's pages, posts and custom post types by reading each page the way a visitor sees it, then helps fix what it finds in bulk.

Built by [Brandon Emmons](https://brandonemmons.com) with Claude Code.

## What it does

- **Finds buttons that go nowhere.** Flags buttons with no link, reading the live page so it catches what page builders and themes actually render.
- **Fixes missing link titles.** Flags hyperlinks with no SEO title attribute and fills them in bulk: into the content where the link is stored, or at render time where there is no stored link to edit.
- **Monitors links in the background.** Checks every linked URL on a schedule and emails the moment one breaks, grouped by cause.
- **Fixes broken links in bulk.** Repoint an address everywhere it's used, upgrade old `http://` links to `https://`, or unlink a dead destination while keeping the words.
- **Checks Gravity Forms.** Confirms each form's confirmation goes to a thank-you page.
- **Button Map & Trends.** Assign links to buttons in bulk and see how button usage changes over time.
- **CSV exports and change logs.** Export results, and keep a CSV log of bulk changes.

## Screens

Dashboard · Scan Results · Button Map & Trends · Form Confirmations · Broken Links

## Requirements

- WordPress, PHP 8.0+
- Gravity Forms (optional, for the Form Confirmations check)

## Setup

1. Upload the plugin folder to `wp-content/plugins/` and activate it.
2. Open **Button Scanner → Dashboard** and run a scan.
3. Under **Broken Links**, set how often links are checked and which email receives alerts (defaults to the site's admin email).

## Filters

- `bls_exclude_post_types` and `bls_exclude_post_ids`: skip post types or specific pages.
- `bls_scan_use_live_pages`: read rendered pages (default) or stored content only.
- `bls_scan_fetch_gap` and `bls_link_check_host_delay`: slow down requests for sensitive hosts.
- `bls_link_check_ignore_patterns`: URLs the link checker should skip.
- `bls_idx_vendor_host_patterns`: IDX/listing vendor hosts to treat separately.
- `bls_fetch_sslverify`: SSL verification for page fetches.

## Uninstalling

Deactivating keeps everything. **Deleting** the plugin removes its database tables, settings, scheduled link checks and the CSV change logs in `wp-content/uploads/bls-logs/`. Export anything you want to keep first.

## Changelog

**1.75**
- Added: clean uninstall. Deleting the plugin now removes its tables, settings, scheduled checks and logs (multisite aware).

## License

GPL-2.0+
