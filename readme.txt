=== For Your Show - Community Theatre Listing ===
Contributors: theitjuggler
Tags: theatre, events, tickets, auditions, volunteers
Requires at least: 6.3
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 0.1.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Show your theatre company's shows, auditions and volunteer opportunities from For Your Show on your website. They update automatically.

== Description ==

Keep your website's "What's on" page up to date without retyping anything. Add your shows, auditions and opportunities on [For Your Show](https://foryourshow.com) once, and this plugin shows them on your site, with ticket links, dates, venues and posters.

* **A block and a shortcode:** add the For Your Show block, or `[foryourshow]`, anywhere.
* **Choose what to show:** current and upcoming shows, past productions, open auditions, and volunteer or crew opportunities.
* **List, grid or compact layouts,** in light or dark colours.
* **Better for search engines:** the shows are part of your own page, with structured event data search engines read.
* **Keeps working:** the latest copy is kept on your site, so the shows still appear if For Your Show can't be reached for a while.

= Shortcode =

`[foryourshow sections="shows,auditions" limit="6" layout="list" theme="light"]`

* `sections`: any of `shows`, `past`, `auditions`, `opportunities` (default `shows`)
* `limit`: how many of each, 1–20 (default 6)
* `category`: for opportunities, `volunteer` and/or `crew` (default both)
* `layout`: `list`, `grid` or `compact`
* `theme`: `light`, `dark`, or `auto` to follow the visitor's light or dark mode
* `key`: an embed key, if not the one on the settings page

= External service =

This plugin shows content from For Your Show (https://foryourshow.com). Your WordPress server requests the embed for your company's key from foryourshow.com and caches it (15 minutes by default). The request includes your site's address, so your company can see where its key is used. Nothing about your site's visitors is sent, and no cookies are set. If the embed can't be fetched and no copy has been cached yet, For Your Show's embed script is loaded in the visitor's browser instead.

* Terms of use: https://foryourshow.com/terms
* Privacy policy: https://foryourshow.com/privacy

== Installation ==

1. Install and activate the plugin.
2. On For Your Show, open your company's Settings → Website embed and create an embed key.
3. In WordPress, go to Settings → For Your Show and paste the key.
4. Add the For Your Show block, or the `[foryourshow]` shortcode, to a page.

== Frequently Asked Questions ==

= Is the embed key a password? =

No. It only shows what is already public on For Your Show. If you see it used on a site that isn't yours, revoke it on For Your Show and create a new one.

= I changed a show. When does my site update? =

Within the refresh time on the settings page (15 minutes by default). Select "Refresh now" there to update straight away.

== Changelog ==

= 0.1.1 =
* Renamed to For Your Show - Community Theatre Listing.
* The embed's styles now ship with the plugin; no styles are fetched from For Your Show.

= 0.1.0 =
* First version: block, shortcode, settings page, server-side rendering with structured data, and a script fallback.
