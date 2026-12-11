# WP Tube 2

A WordPress video theme from 2012 that turns a WordPress install into a YouTube-style video site: paste a video link, and the theme embeds it, fetches the thumbnail and publishes the post.

Designed and developed by Jeton Ramadani (JR Web Studio). First released 14 November 2012; last release 2.0.1 on 7 January 2013.

> **Archived. Do not use in production.**
> This repository preserves the theme as it shipped in 2013. It is unmaintained, has known security issues, and does not run cleanly on current PHP or WordPress. See [SECURITY.md](SECURITY.md).

![WP Tube 2 screenshot](wptube2/screenshot.png)

## Why it existed

In 2012, before TikTok and before Instagram had video, people who wanted to publish video under their own name ran a video blog on their own site. WordPress had no good way to do that: every post needed a hand-pasted embed code and a manually uploaded thumbnail. WP Tube 2 packaged everything a video site needed into one theme.

## Features

**Publishing**
- Quick Video Publisher: an admin screen for posting a video from a link, with support for 50+ video sites at release
- Automatic thumbnails from 30+ video hosts, saved to the media library and set as the featured image
- TinyMCE button for WordPress oEmbed links
- Separate layout for non-video categories (blog or news posts)

**Viewing**
- Cinema mode (lights on/off) and a large-player switch
- Like and dislike with a YouTube-style ratio bar
- View counter
- Sorting by date, likes, views or comments
- Shuffle to a random video
- Two-row related videos carousel
- Featured slider on the home page
- Two post layouts, detail view and thumbnail view, with a switch button
- Ajax comment submission and threaded comments

**Site management**
- Report-broken-video link for visitors, with an admin list of reported videos
- Theme options panel: layout, sidebar position, colours, logo, favicon, background image, custom CSS, footer scripts, import and export of settings
- Facebook Open Graph meta tags
- Five widget areas and two widgets (search, and a tabs widget with latest, most viewed, most liked and recent comments)
- Two menu locations (header and footer)
- Translation-ready, with Albanian (`sq_AL`) and Bulgarian (`bg_BG`) included

## Repository layout

| Path | Contents |
|---|---|
| `wptube2/` | The theme itself |
| `wptube2/plugins/` | Bundled functionality: quick publisher, thumbnails, likes, views, broken videos, widgets, pagination |
| `wptube2/options/` | Theme options panel (NHP Theme Options Framework) |
| `wptube2/languages/` | Translation files |
| `docs/` | The original help manual shipped to buyers |
| `License/` | GPL text and licence note |

## Requirements at the time

- WordPress 3.4 or 3.5
- PHP 5.x with the GD library
- Writable folders: `wp-content/themes/wptube2/cache/`, `wp-content/uploads/wpt2_video_thumbs/`, and the file `wptube2/css/options.css`

## Running it today

Only do this locally, for curiosity:

1. Use a throwaway local WordPress site that is not reachable from the internet.
2. Use an old PHP version (5.6 is the safest choice); PHP 8 produces errors.
3. Copy `wptube2/` into `wp-content/themes/` and activate it under Appearance > Themes.
4. Expect most video hosts to fail: many of the supported sites have closed, and embeds from that era relied on Flash.

The original installation and usage guide is in `docs/Help_Manual_Support_READ_FIRST.html`.

## Credits

WP Tube 2 builds on the work of others, as credited in the original manual:

- Quick Video Publisher: based on WordPress Video Plugin by Oliver Wunder (Daburna) and Quick Video Publisher by Ahmed Fouad
- Broken Videos: Michael O'Connell
- Post Views: WP Snipp
- Like Dislike: WP Fruits
- Pagination: Kriesi.at
- Random post link: Scribu
- Nice Search: Mark Jaquith (removed in 2.0.1)
- TimThumb: Ben Gillbanks
- Theme options: NHP Theme Options Framework
- JavaScript: jQuery, Superfish (Joel Birch), jCarousel Lite (Ganeshji Marwaha), Poshy Tip (Vasil Dinkov), Step Carousel Viewer (Dynamic Drive), AddThis

## Licence

GNU General Public License v2.0. See `License/GPL.txt`.
