# Security and compatibility notice

WP Tube 2 is archived and unmaintained. No fixes will be made. Do not install it on a site that is reachable from the internet.

This list comes from a review of the 2.0.1 code in December 2026. The review covered the core templates, `functions.php` and the bundled plugins, not every file, so there may be further issues.

## Known security issues

| Area | File | Issue |
|---|---|---|
| Broken videos admin filter | `wptube2/plugins/broken_videos.php` | The `meta_key` URL parameter is placed directly into a SQL `JOIN` clause without escaping (SQL injection). |
| Like and dislike counter | `wptube2/ajax_counter.php` | Loads `wp-config.php` directly and accepts `post_id` and `up_type` from any request with no nonce or validation. Anyone can inflate counts, and the response echoes the value of whichever post meta key is requested. Duplicate-vote protection relies on a cookie only. |
| Report broken video | `wptube2/report_popup.php` | Loads WordPress directly and accepts reports from any request with no nonce or rate limit, so reports can be spammed. |
| Image resizing | `wptube2/timthumb.php` | Bundles TimThumb 2.8.10. TimThumb is abandoned and had serious vulnerabilities in this era. |
| Custom footer scripts | `wptube2/functions.php` | The footer scripts option is printed unescaped. This is by design for analytics code, but it means anyone with access to theme options can inject script. |

## Known compatibility problems

- **PHP 8:** an unquoted function name in `add_filter('widget_title', ...)` in `functions.php` raises an error.
- **PHP 8:** `broken_videos.php` uses a PHP 4 style constructor (a method named after the class), which PHP 8 no longer treats as a constructor, so the feature never initialises.
- **WordPress:** uses functions that were deprecated and later removed, such as `get_settings()`.
- **jQuery:** deregisters the WordPress copy of jQuery and loads its own bundled 2012 version, which conflicts with current plugins and the block editor.
- **Global function names:** several functions have generic unprefixed names (`makeDir`, `savePhoto`, `plural`, `time_ago`, `print_video`) that can collide with other plugins.
- **Front end:** fixed-width layout with no mobile support, XHTML 1.0 doctype, IE7 and IE8 stylesheets.
- **Third-party services:** AddThis sharing has shut down, most of the supported video hosts no longer exist, and many embeds relied on Flash.
