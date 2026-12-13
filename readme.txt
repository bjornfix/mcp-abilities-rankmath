=== MCP Abilities - Rank Math ===
Contributors: basicus
Tags: seo, rank math, mcp, api, automation
Requires at least: 6.9
Tested up to: 7.2
Requires PHP: 8.0
Stable tag: 1.1.35
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Rank Math SEO abilities for MCP. Get and update meta descriptions, titles, focus keywords, and other SEO settings via the Abilities API.

== Description ==

This add-on plugin extends [MCP Expose Abilities](https://devenia.com/plugins/mcp-expose-abilities/) with Rank Math SEO functionality. It enables AI agents and automation tools to manage SEO metadata, redirections, and 404 logs.

When Static Publication is active, ordinary WordPress saves of Rank Math title and publisher settings enter its publication queue. MCP calls use the same native save behavior.

= Requirements =

* [MCP Expose Abilities](https://devenia.com/plugins/mcp-expose-abilities/) (core plugin)
* [Rank Math SEO](https://wordpress.org/plugins/seo-by-rank-math/) plugin

= Native Metadata Permissions =

Native WordPress metadata authorization for `rank_math_title` and `rank_math_description` requires permission to edit the target post and Rank Math's `rank_math_onpage_general` capability. Other protected metadata keeps its existing policy. This integration grants no roles or capabilities.

= Abilities Included =

**rankmath/get-search-title-translation** - Read only the registered public Rank Math search-title source and one active secondary-language WPML translation.

**rankmath/update-search-title-translation** - Preview or complete that native translation with fresh source/target hashes and preserved placeholders. Requires native WPML translation and WordPress settings permissions; does not change source settings or expose arbitrary admin strings.

**rankmath/list-options** - List Rank Math option names stored in wp_options.

**rankmath/get-options** - Get Rank Math option values by name.

**rankmath/update-options** - Update Rank Math option values by name.

**rankmath/get-schema-status** - Return effective global publisher/schema settings including publisher type, logo, and social profiles.

**rankmath/list-modules** - List Rank Math modules with active and disabled status.

**rankmath/update-modules** - Enable or disable Rank Math modules by slug.

**rankmath/get-rewrite-status** - Inspect stored rewrite rules for llms.txt, sitemap_index.xml, or a custom regex.

**rankmath/get-llms-status** - Return llms.txt module state, settings, rewrite status, and a live preview.

**rankmath/preview-llms** - Fetch the live llms.txt output and return the first lines for inspection.

**rankmath/update-publisher-profile** - Safely update the global publisher/entity fields used by Rank Math schema and local SEO.

**rankmath/get-social-profiles** - Return the global social profile fields that feed Rank Math sameAs output.

**rankmath/update-social-profiles** - Update the global social profile fields that feed Rank Math sameAs output.

**rankmath/get-sitemap-status** - Return sitemap module state, enabled object types, rewrite status, and a live sitemap index check.

**rankmath/refresh-llms-route** - Verify the Rank Math llms.txt rewrite rule and flush rewrite rules when needed.

**rankmath/get-meta** - Get SEO metadata for a single post or page including title, description, focus keyword, SEO score, robots directives, canonical URL, and content flags.

**rankmath/update-meta** - Update SEO metadata for a post or page. Supports title, description, focus keyword, robots, canonical URL, pillar content, and cornerstone content flags, plus common aliases for title, description, and keyword.

**rankmath/bulk-get-meta** - Retrieve SEO metadata and SEO scores for multiple posts with filtering options. Filter by post type, search by title, or find posts missing meta descriptions.

**rankmath/get-inbound-links** - Report internal inbound links to one target or list linked internal targets by scanning WordPress content and navigation menus.

**rankmath/audit-content-seo** - Find content with missing SEO fields, noindex robots, low stored SEO scores, missing schema, or weak inbound links.

**rankmath/audit-faq-links** - Find Rank Math FAQ blocks with links, unparseable question attributes, or empty question/answer items, so FAQ blocks remain valid and visible.

**rankmath/get-post-schema** - Read Rank Math schema-related post meta for one post or page.

**rankmath/update-post-schema** - Update or delete Rank Math `rank_math_schema_*` post meta for one post or page.

**rankmath/get-primary-term** - Read the Rank Math primary term for a post taxonomy.

**rankmath/update-primary-term** - Set or clear the Rank Math primary term for a post taxonomy.

**rankmath/list-sitemap-urls** - Fetch sitemap index entries and child sitemap URLs.

**rankmath/find-redirection** - Find Rank Math redirections matching one URL or path.

**rankmath/list-404-logs** - List recent Rank Math 404 log entries.

**rankmath/delete-404-logs** - Delete 404 log entries by ID.

**rankmath/clear-404-logs** - Clear all Rank Math 404 logs (requires confirm flag).

**rankmath/list-redirections** - List Rank Math redirections.

**rankmath/create-redirection** - Create Rank Math redirections with one or more sources.

**rankmath/delete-redirections** - Delete Rank Math redirections by ID.

= Use Cases =

* Audit SEO metadata across your content
* Find posts missing meta descriptions
* Bulk update SEO settings via automation
* Enable AI agents to optimize SEO metadata
* Inspect and clear 404 logs
* Manage Rank Math redirections

== Installation ==

For update notifications in WordPress, install [Devenia MCP Updater](https://downloads.devenia.com/devenia-mcp-updater.zip). The updater is optional. You choose which plugins update automatically through WordPress.

1. Install and activate [MCP Expose Abilities](https://devenia.com/plugins/mcp-expose-abilities/)
2. Install and activate [Rank Math SEO](https://wordpress.org/plugins/seo-by-rank-math/)
3. Upload `mcp-abilities-rankmath` to `/wp-content/plugins/`
4. Activate through the 'Plugins' menu
5. The abilities are now available via the MCP endpoint

== Changelog ==

= 1.1.35 =
* Use a translated page's own alt text for the automatic Open Graph image on Polylang sites with shared media. Keep manual image choices and preserve the original output for decorative images or conflicting descriptions.

= 1.1.34 =
* Preserve the native canonical and social URL for a separate Polylang posts page.

= 1.1.32 =
* Declare native title and publisher settings for Static Publication, covering ordinary WordPress saves while preserving other public-option declarations and excluding unrelated operational settings.

= 1.1.31 =
* Authorize the SEO title and description through native WordPress metadata checks, requiring both target-post editing permission and Rank Math on-page SEO permission. Preserve other protected metadata policies.

= 1.1.30 =
* Match page sitemap counts and pagination to the same unique indexable pages, avoiding empty sitemap pages while retaining native multilingual and canonical filtering.

= 1.1.29 =
* Keep public page sitemaps complete across WPML languages using the native per-query language argument. Preserve explicit caller choices, other filters and language scopes.

= 1.1.28 =
* Read all active WPML languages for stable page sitemap pagination while preserving WordPress query filters and the caller language scope.

= 1.1.27 =
* Keep page sitemap membership across languages consistent with the native index count and stable pagination.

= 1.1.26 =
* Correct a mislabeled public search-title source language through native WPML after explicit preview and fresh hashes. Preserve source text, Rank Math settings, active jobs and other strings.

= 1.1.25 =
* Inspect the one public search-title registration when its source language or value conflicts with the current source. Translation writes continue to refuse that conflict; no unrelated admin strings are returned.

= 1.1.24 =
* Use WPML’s actual namespaced container function for native search-title access and registration.

= 1.1.23 =
* Report missing public search-title registration and support explicit native registration of only that fixed current source, while refusing conflicting strings and preserving settings.

= 1.1.22 =
* Translate the registered public search-title template through native WPML with preview, stale-value checks, unchanged placeholders and preserved source settings.

= 1.1.21 =
* Add one dismissible Plugins-screen reminder when Devenia MCP Updater is missing or inactive, with persistent install or activate links. Automatic updates remain your choice in WordPress.

= 1.1.20 =
* Restrict FAQ and inbound-link reports to posts the caller can edit.
* Reject conflicting robots settings and invalid schema changes before saving metadata.
* Preserve Rank Math variables and literal backslashes in SEO text and nested schema values while removing HTML from text fields.
* Add clear_robots to restore the default robots behaviour.
* Keep stable page sitemap ordering available without Devenia Workflow and skip FAQ counting for content without FAQ blocks.

= 1.1.18 =
* Preserves HTML5 characters in existing image attributes when Rank Math adds missing alternative text or titles.

= 1.1.17 =
* Filters page sitemap eligibility after bounded native queries while preserving deterministic pagination.

= 1.1.16 =
* Uses the native WordPress query interface for deterministic Workflow page sitemap slices.

= 1.1.15 =
* Makes Devenia Workflow page sitemap pagination deterministic when many published pages share one modified timestamp.

= 1.1.14 =
* Fixed the optional Workflow adapter strings to use this plugin's translation domain.

= 1.1.13 =
* Adds the optional Devenia Workflow adapter for Rank Math metadata, redirects, sitemap refreshes, and FAQ integrity checks.

= 1.1.12 =
* Fixed: llms.txt now preserves the current WordPress site's own Rank Math title and description instead of applying plugin-owned branding

= 1.1.11 =
* Preserve documented Rank Math percent variables when sanitizing nested schema values.

= 1.1.10 =
* Expanded `rankmath/audit-faq-links` and the AI Translation Workflow guardrail to catch unparseable or empty Rank Math FAQ questions in addition to disallowed FAQ item links.

= 1.1.9 =
* Added `rankmath/audit-faq-links` to find Rank Math FAQ answers that contain links or escaped link markup.
* Added an integration guardrail for AI Translation Workflow so Rank Math FAQ answer links are rejected and FAQ links do not distort translation link-count parity.

= 1.1.8 =
* Refactored ability registration into focused include modules for options, routes, site settings, content SEO, and logs/redirections. No MCP ability names changed.

= 1.1.7 =
* Added: content SEO audit, post schema, primary term, sitemap URL, and redirection-match abilities for broader Rank Math automation.

= 1.1.6 =
* Added: `rankmath/get-inbound-links` builds an internal inbound-link report from WordPress content and navigation menus.

= 1.1.5 =
* Fixed: `rankmath/create-redirection` now rejects exact sources that normalize to the same path as the destination.

= 1.1.4 =
* Added: `rankmath/get-meta` and `rankmath/bulk-get-meta` now include the stored Rank Math SEO score as `seo_score`.

= 1.1.3 =
* Improved: `rankmath/update-meta` now accepts the convenience aliases `title`, `description`, and `keyword` alongside the canonical SEO field names

= 1.1.2 =
* Fixed: moved organization contact restoration to Rank Math's final validated schema filter so public JSON-LD now keeps the configured contact fields

= 1.1.1 =
* Added: explicit email and telephone restoration for public Organization schema nodes when those fields are configured in the publisher profile
* Fixed: Rank Math contact details stored in MCP publisher settings now survive the final schema sanitization step

= 1.1.0 =
* Added: schema status, module management, rewrite inspection, llms status/preview, publisher profile, social profiles, and sitemap status abilities
* Improved: publisher/schema and llms debugging can now be done without raw option spelunking

= 1.0.9 =
* Added: `rankmath/refresh-llms-route` to inspect and refresh the Rank Math `llms.txt` rewrite rule after module changes

= 1.0.8 =
* Fixed: `rankmath/list-options` now uses a Plugin Check-compliant prepared SQL query while still exposing both `rank_math_*` and `rank-math-*` option names

= 1.0.7 =
* Fixed: Rank Math global settings stored in `rank-math-*` options are now visible and writable through the MCP option abilities

= 1.0.6 =
* Fixed: Removed hard plugin header dependency on abilities-api to avoid slug-mismatch activation blocking


= 1.0.5 =
* Safety: Require confirmation for clearing 404 logs

= 1.0.4 =
* Added Rank Math redirection and 404 log management abilities

= 1.0.3 =
* Simplify post access validation and reuse helper

= 1.0.2 =
* Security: Added per-post capability checks for meta access and bulk listings

= 1.0.1 =
* Fixed: Abilities now register correctly with 'site' category

= 1.0.0 =
* Initial release
* Added rankmath/get-meta ability
* Added rankmath/update-meta ability
* Added rankmath/bulk-get-meta ability
