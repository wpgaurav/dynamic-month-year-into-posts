=== Dynamic Month & Year into Posts ===
Contributors: gauravtiwari
Donate link: https://gauravtiwari.org/donate/
Tags: dynamic content, shortcode, seo, dates, year
Requires at least: 6.5
Tested up to: 7.2
Stable tag: 1.9.0
License: GPL-3.0-or-later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

Automate SEO and content with dynamic shortcodes for dates, years, months, age calculations, seasons and countdowns in content, titles and meta.

== Description ==

### Automate your SEO

Insert dynamic dates anywhere in your WordPress content using simple shortcodes:

* **Years**: `[year]` (current), `[nyear]` (next), `[pyear]` (previous)
* **Months**: `[month]` (January), `[mon]` (Jan), `[nmonth]`/`[pmonth]` (next/previous)
* **Dates**: `[date]` (full date), `[dt]` (day number), `[weekday]` (day name)
* **Age**: `[age date="1990-05-15"]` calculates years from any date
* **Season**: `[season]` displays current season (supports hemispheres)
* **Countdowns**: `[daysuntil date="2025-12-25"]` and `[dayssince date="2020-01-01"]`
* **Post Dates**: `[datemodified]` and `[datepublished]` shortcodes.
* **Event Dates**: `[blackfriday]` and `[cybermonday]` shortcodes.
* **Block Editor support**: Toolbar to quickly insert the shortcodes, customizable date and countdown blocks.

Works in posts, pages, titles, widgets, and SEO meta. Renders in your WordPress language. Perfect for affiliate marketers, bloggers, and anyone who wants evergreen content that updates automatically.

But that's not it.

[See Full List of Shortcodes](https://gauravtiwari.org/snippet/dynamic-month-year/#shortcodes)

* New: Display current season with `[season]` shortcode. Supports hemisphere: `[season region="south"]` for Southern hemisphere.
* New: Calculate age with `[age date="1990-05-15"]` shortcode. Add ordinal suffix with `ordinal="true"` (e.g., "35th").
* New: Post dates with `[datemodified]` and `[datepublished]` shortcodes.
* New: Event dates with `[blackfriday]` and `[cybermonday]` shortcodes.

### Gutenberg Blocks

Four dedicated blocks for the Block Editor:

**Dynamic Date Block** - Insert any dynamic date with live preview:

* Select date type from dropdown (year, month, date, age, season, etc.)
* Configure age format (years only, years & months, full breakdown)
* Set ordinal suffix for age display
* Typography and color controls
* Spacing options (margin, padding)

**Live Countdown Block** - Real-time countdown powered by WordPress Interactivity API:

* Count days until or since any date
* Auto-updates without page reload, even when the page HTML is cached
* Repeat the countdown annually
* Optional hours and minutes
* Show a message or hide the countdown when the date arrives
* Customizable label text
* Correct singular and plural day labels
* Typography and color styling
* Perfect for event promotions and milestones

**Published Date Block** - Display the post's publication date:

* Uses WordPress date format from Settings
* Custom format support
* Typography and color controls

**Modified Date Block** - Display the post's last modified date:

* Uses WordPress date format from Settings
* Custom format support
* Typography and color controls

All blocks are found under "Widgets" category in the Block Inserter. Plus, a toolbar button in the formatting toolbar lets you quickly insert any shortcode into text blocks.

### Works with popular SEO Plugins

* Supports RankMath, Yoast and SEOPress plugins and can be used to replace all their date based variables.
* `[year]` works as a replacement to `%currentyear%` , `[month]` as a replacement to `%currentmonth%` already.
* Use various combinations to make your articles even more dynamic and make your content always SEO ready — no matter the date or year.
* Extremely useful for Affiliate Marketers, Amazon Affiliates and Copywriters.

= Tested Support With =
* Rank Math
* Rank Math Pro
* SEOPress
* SEOPress Premium
* Yoast SEO
* Yoast SEO Premium
* SureRank
* Gutenberg and Block Editor Content, Headings and Buttons
* [All popular Block Editor Addons](https://gauravtiwari.org/best-gutenberg-blocks-plugins-for-wordpress/), including Greenshift, GenerateBlocks, Ultimate Blocks, Kadence Blocks, Spectra, Otter Blocks.
* Elementor Page Builder
* WP Bakery Page Builder
* Visual Composer
* Beaver Builder
* Brizy Builder
* Oxygen Builder
* Bricks Builder
* Jetpack Related Posts
* Intelly Related Posts a.k.a. Inline Related Posts (IRP)
* Advanced Custom Fields (Manual: please see the FAQs)
* Lightweight Accordion (including Schema)
* All major themes including Twenty Twenty-Five, Twenty Twenty-Four, Twenty Twenty-Three, Twenty Twenty-Two, Twenty Twenty-One, Twenty Twenty, Astra, Neve, Hello (Elementor), Kadence, GeneratePress, Blocksy, and OceanWP.

Tested to be totally working with Yoast SEO, SEOPress and Rank Math's breadcrumbs, custom meta titles, excerpt etc.

Note: Since August 2021, Google has started showing h1 titles in search results, this plugin becomes even more useful as no other SEO plugins adds Current Month, Current Year or Today's Date in h1 titles except this; keeping the same in SEO meta as well.

### More features

* Full Rank Math OpenGraph Support.
* Schema, OpenGraph, X/Twitter and breadcrumb support in YoastSEO.
* X/Twitter and OpenGraph support in SEOPress and SureRank.
* Multiple Langauge (WPML) Support: Shortcode renders your site's defined language.
* Contextual Related Posts Support.
* Jetpack Related Posts Support.
* Totally native. Doesn't write anything to the database unless you turn on the optional cache refresh.
* No configuration required.
* The Live Countdown corrects cached day counts in the browser.

### Easy to use

Just install the plugin (see Installation tab) and activate it. Add [year] to render current year, [nyear] to render next year, [pyear] to render previous year, [month] to render current month (full name) and [mon] to render first three letters of months automatically. [See Full List of Shortcodes](https://gauravtiwari.org/snippet/dynamic-month-year/#shortcodes) (You can also see this link in *Plugins* page in your WordPress dashboard).

As the months & years change, these shortcodes get updated into the content and title automatically on the shortcode locations.

Zero bloat. Editor assets load only in the editor, and frontend JavaScript loads only for the Live Countdown block. Shortcode rendering makes no plugin database queries. Ordinary shortcodes are server-rendered, so configure your page cache to expire or purge when a cached year, month, date or age should change, or turn on the optional cache refresh (see the FAQ).

Also, Dynamic Month & Year into Posts is a totally free plugin. There are no upsells and will never be.

* [More details](https://gauravtiwari.org/snippet/dynamic-month-year/)
* [Free Support](https://wordpress.org/support/plugin/dynamic-month-year-into-posts/)
* [More WordPress Plugins and Web Tools](https://gauravtiwari.org/code/)
* [WordPress Deals](https://gauravtiwari.org/wordpress-deals/)
* [Request a Feature](https://gauravtiwari.org/contact/)

### Privacy

Dynamic Month & Year into Posts by [Gaurav Tiwari](https://gauravtiwari.org) is a completely native shortcode plugin. It has no settings page and does not use any analytics tool to gather or use your data. It's bloat and ad-free. No notifications. No upgrade notices. Nothing.

### Fast Support and Feature Implementation

I will provide instant support for all your queries or feature requests. Use [support forum](https://wordpress.org/support/plugin/dynamic-month-year-into-posts/) to ask your questions, request new features or report something broken. I will also update the plugin for every major and minor WordPress version.

### Compatibility

I use the plugin myself on [my primary website](https://gauravtiwari.org) and other client sites that I run. I try my best to ensure that this plugin is compatible with every functionality plugin you use. Please let me know if this plugin isn't compatible with your stack, create a support request and allow me some time.

Please note that some plugins strip shortcodes or disable rendering of shortcodes. In such cases, it's impossible to implement dynamic dates without rewriting the whole plugin code and breaking a couple of things. But still, I'll give a try.

Help me with a positive review to keep the development going.

== Frequently Asked Questions ==

= Why would I need this? =
If you are an affiliate marketer or blogger who uses months, years and dates in your posts. If you use this plugin to render dynamic month, year, date, next year, and previous year shortcodes, you won’t have to update those posts again and again as time passes.

= How can I access settings? =
You cannot. There is no options panel because there is no need to have one. Why bloat the WordPress dashboard with more options?

= Can I use it in Block Editor or Classic Editor? =
Like running text, you can use the shortcodes in both Block Editor and Classic Editor. You can also use the shortcodes in widget areas, including the footer (use-case: Autoupdating Copyright Year) and headers (use-case: Today’s Date).

= Will this plugin work in my language? =
Yes. The shortcode outputs are WPML ready and render as per the language set in your WordPress dashboard. Since there is no settings page, you don’t have to translate this plugin.

= How can I use these shortcodes in my theme/PHP code? =
You can use `<?php echo do_shortcode('[year]');?>`, `<?php echo do_shortcode('[month]');?>` etc. in themes or in functionality plugins to use these shortcodes.

= How can I render shortcodes in ACF fields? =
This plugin doesn't render shortcodes in ACF fields by default (due to various reasons, security being the first). But if you really need to render [year] etc., shortcodes, you can enable selective rendering.
Just add this code in your theme's functions.php file or in the Code Snippets plugin:

ACF field type => text
	```
	add_filter('acf/format_value/type=text', 'do_shortcode');
	```

ACF field name => headline
	```
	add_filter('acf/format_value/name=headline', 'do_shortcode');
	```

= How can I disable shortcode processing in titles or excerpts? =
Since 1.7.1, you can use the `dmyip_core_filters` filter to selectively disable shortcode processing. Add this to your theme's `functions.php` or a code snippets plugin:

Disable all core filters:
	```
	add_filter( 'dmyip_core_filters', '__return_empty_array' );
	```

Disable only title processing:
	```
	add_filter( 'dmyip_core_filters', function ( $filters ) {
	    $filters['the_title'] = false;
	    return $filters;
	} );
	```

Available keys: `the_title`, `single_post_title`, `wp_title`, `the_excerpt`, `get_the_excerpt`, `get_the_archive_title`, `single_term_title`, `term_description`. All default to `true`.

= How do I stop cached pages from showing an old month or year? =
Turn on the optional cache refresh. It is off by default. This clears the page cache on the first day of each month:

	```
	add_filter( 'dmyip_cache_refresh', function () {
	    return 'month'; // Use 'day' if you show daily dates or day counts.
	} );
	```

It supports WP Rocket, LiteSpeed Cache, W3 Total Cache, WP Super Cache, WP Fastest Cache, Cache Enabler, Breeze, SiteGround Speed Optimizer and Nginx Helper. For any other cache, use the `dmyip_cache_refreshed` action, which runs right after.

= What happens to the URL when a title contains a shortcode? =
When WordPress creates the slug, shortcode names are left out. "Best laptops [year]" becomes `best-laptops`. Existing slugs and slugs you type yourself never change. To turn this off:

	```
	add_filter( 'dmyip_clean_slugs', '__return_false' );
	```

== Installation ==

1. Upload the plugin folder to the `/wp-content/plugins/` directory, or install the plugin through the WordPress plugins screen directly.
1. Activate the plugin through the 'Plugins' screen in WordPress
1. There is no additional configuration required. There will not be any menus or settings for this plugin.

== Screenshots ==

1. Real-world evergreen content examples on the Ollie theme and WordPress 7.1
2. Literal date shortcodes in the visual Block Editor using the Ollie page layout
3. The same shortcode page rendered on the Ollie frontend
4. WordPress Posts list with dynamic month, year, event date and age titles already rendered


== Changelog ==

= 1.9.0 =
* Tested with WordPress 7.2.
* New: Live Countdown can show hours and minutes, and can show a message or hide itself when the date arrives.
* New: Next Black Friday and Next Cyber Monday date types in the Dynamic Date block, REST API and Block Bindings. They move to next year once the date passes.
* New: Month offset in the Dynamic Date block, and more Block Bindings presets.
* New: Optional page-cache refresh when the month or day changes. Off by default, see the FAQ.
* New: SureRank support, X/Twitter tags and breadcrumbs for Yoast SEO, and social tags for SEOPress.
* Changed: New posts get slugs without shortcode names, so "Best laptops [year]" becomes `best-laptops`. Existing slugs do not change.
* Changed: The REST API needs a `post_id` for the `published` and `modified` types.
* Fixed: Next Month and Previous Month showed the current month in the Dynamic Date block, REST API and WP-CLI.
* Fixed: Saving a classic menu froze the year in the menu label. Labels that are already frozen need to be cleared once.
* Fixed: Rank Math X/Twitter titles and descriptions showed the shortcode instead of its value.
* Fixed: Changing the date type of a Dynamic Date block left hidden settings active.
* Fixed: `[datepublished]` and `[datemodified]` in a title now use the post the title belongs to.
* Fixed: Day counts and ages were one day short in timezones that change their clocks at midnight.
* Fixed: Shortcodes in category, tag and term titles and descriptions now render without an SEO plugin.
* Fixed: Block previews respect custom date formats, show spacing once, and explain missing settings.
* Fixed: The shortcode highlight is visible in the editor again.
* Fixed: The shortcode picker opens at the text cursor and stays readable in small spaces.
* Fixed: Live Countdown sat at the page edge in themes that center their content.
* Fixed: Live Countdown labels use the right plural in languages with more than two plural forms.
* Security: The public REST API now limits the length of a date format, so visitors cannot request very large responses.

= 1.8.1 =
* Fixed: Recurring February 29 countdowns now produce the same valid leap-day result in PHP and the browser.
* Fixed: Invalid countdown dates no longer display as zero days, and the default day label is plural-aware.
* Fixed: WP-CLI accepts both complete plugin shortcodes and date types with named options.
* Improved: Added WordPress 7.1 compatibility, content-role block metadata, current dependency security fixes and wider runtime checks.
* Improved: Corrected countdown, editor, cache, pattern and WP-CLI documentation.

= 1.8.0 =
* Added: Recurring, cache-aware Live Countdown block with leap-day handling and Block Bindings presets.
* Improved: All date calculations now use the WordPress site timezone and calendar-day arithmetic across daylight-saving changes.
* Improved: Searchable shortcode picker, block previews, toolbar accessibility, responsive editor controls and theme-neutral patterns.
* Improved: Shortcode processing in titles, excerpts and supported integrations is limited to this plugin's tags.
* Fixed: Countdown Interactivity API code now ships as a JavaScript module.
* Changed: Minimum supported WordPress version is 6.5.
* Changed: Removed duplicate legacy runtime files and consolidated rendering around one date engine.

= 1.7.4 =
* Changed: Tested up to WordPress 7.0.

= 1.7.3 =
* Fix: `[season]` shortcode not working in legacy (non-Composer) installations.
* Fix: `[age]` shortcode missing `ordinal`/`rank` attributes in legacy installations.
* Fix: Duplicate Open Graph filter registrations in legacy Rank Math integration.
* Fix: Duplicate Elementor and CRP filter registrations in legacy SEOPress file.

= 1.7.2 =
* New: Bricks Builder integration — shortcodes now render inside Bricks dynamic data elements.
* New: Published Date and Modified Date Gutenberg blocks.
* New: `dmyip_core_filters` filter to selectively disable shortcode processing on WordPress core filters (titles, excerpts, archive titles). Props @meteorlxy.
* Improved: Release workflow auto-generates changelogs and attaches them to GitHub releases.
* Fix: `[year]` shortcode with large negative offsets (e.g., `[year n=-2003]`) now returns correct results instead of wrong/empty values.
* Fix: `[year]` shortcode no longer zero-pads results (e.g., `[year n=-1100]` returns `926` instead of `0926`).

= 1.7.0 =
* New: `[season]` shortcode to display current season (Spring, Summer, Fall, Winter)
  * `[season]` - Northern hemisphere (default)
  * `[season region="south"]` - Southern hemisphere (reversed seasons)
* New: Ordinal suffix support for `[age]` shortcode
  * `[age date="1990-05-15" ordinal="true"]` - Returns "35th"
  * `[age date="1990-05-15" rank="true"]` - Alias for ordinal
* Improved: Proper handling of special ordinals (11th, 12th, 13th)

= 1.6.2 =
* More PHP 7.4 improvements

= 1.6.1 =
* Fix: Countdown timer was not compatible with < PHP8

= 1.6.0 =
* New: `[age]` shortcode to calculate and display age from a birth date. Supports three formats:
  * `[age date="1990-05-15"]` - Years only (e.g., "34")
  * `[age date="1990-05-15" format="ym"]` - Years and months (e.g., "34 years, 7 months")
  * `[age date="1990-05-15" format="ymd"]` - Full age (e.g., "34 years, 7 months, 12 days")
* New: 6 additional Block Patterns - Age Display Card, Birthday Countdown, Experience Badge, New Year Countdown, Days Since Milestone, and Promotional Banner with CTA.
* New: Shortcodes inserted via toolbar are now highlighted with orange background in the editor for better visibility.
* New: Toolbar dropdown now shows usage examples for shortcodes with arguments.
* Improved: Dynamic Date block now supports age calculation with configurable format options.

= 1.5.0 =
* New: `[daysuntil]` and `[dayssince]` countdown shortcodes for calculating days until/since a specific date.
* New: Block Editor toolbar button for quick shortcode insertion.
* New: Dynamic Dates sidebar panel with complete shortcode reference and copy buttons.
* New: 7 pre-built Block Patterns (Copyright Footer, Sale Banners, Countdown, etc.).
* New: GitHub Actions workflow for automated plugin releases.

= 1.4.0 =
* More improvements. props @meteorlxy

= 1.3.9 =
* Refactor code.
* Attempted a fix for Rank Math SEO JSON and Excerpts.

= 1.3.8 =
* New: [nd] and [pd] display next and previous dates (number only).

= 1.3.7 =
* New: [nmonthyear] and [pmonthyear] display next and previous month and years together. Useful in many cases.

= 1.3.6 =
* Shortcode support in Archive Titles.

= 1.3.5 =
* Made Black Friday and Cyber Monday dates totally dynamic and auto-updating.
* Use [year n=number] to display any year next or previous to this year. For example [year n=5] renders 5th year from now and [year n=-5] renders 5th year back from today.

= 1.3.4 =
* Two new useful shortcodes. Post modified/updated date: `[datemodified]` and post publication date: `[datepublished]`. Use these anywhere you want to make your site more dynamic and SEO friendly.


= 1.3.3 =
* Revert some changes


= 1.3.2 =
* Full Yoast SEO Support. Finally.
* Optimized Code
* SEOPress Support complete

= 1.3.1 =
* Date change for Black Friday and Cyber Monday dates

= 1.3.0 =
* New: `[blackfriday]` and `[cybermonday]` shortcodes render this years Black Fridy and Cyber Monday dates like November 25 and November 28. Couple these with `[year]` to make the dates complete. [See this example](https://gauravtiwari.org/wp-content/uploads/2022/10/black-friday-date.jpg)
* Intelly Related Posts a.k.a. IRP support.

= 1.2.9 =
* Readme update.

= 1.2.8 =
* Fixed some issues related to rendering of next month.
* `[monthyear]` no longer prints next month after 28th. Reason: User experience, as the user may be tricked to thinking the wrong current month and year names.

= 1.2.7 =
* Fix rendering of [monthyear] shortcode in languages other than English.

= 1.2.6 =
* New: Full Elementor Support. Now the shortcodes should render in all core and Elementor Pro widgets

= 1.2.5 =
* Added: `[weekday]` shortcode renders day of the week like Sunday, Monday, …
* Added: `[wd]` shortcode renders shortnames for days of the week like Sun, Mon,…
* Compatibility with 6.0.1 tested.

= 1.2.4 =
* Added: JSON-LD support for Yoast SEO Schema. Props to [@sathoro](https://wordpress.org/support/topic/works-great-8169/)

= 1.2.3 =
* Improved: `[monthyear]` shortcode renders next month if the current month is about to end, after 28th every month.

= 1.2.2 =
* New: Capitalize Month Names. Add `c` before any month based shortcode to render it capitalized. Useful in various languages where Month names are generally in small letters, like French, Swedish etc.
* Example shortcodes: `[cmonth]`, `[cmon]`, `[cnmonth]`, `[cpmonth]`, `[cnmon]`, `[cpmon]` etc.
* New Shortcodes: `[nnyear]` and `[ppyear]` show 2 years next and previous years, like 2023 and 2019 respectively.
* New Shortcode: `[monthyear]` shows current month and year together for specific purposes.
* Better compatibility with Rank Math Pro and Elementor.

= 1.2.1 =
* New Shortcodes: `[mm]` renders month number including trailing zero (01-12)
* New Shortcodes: `[mn]` renders month number without trailing zero (1-12)
* Full Jetpack Related Posts Support (Thanks Jetpack team!)

= 1.2.0 =
* WordPress 5.8 Support
* New Shortcode: [nmonth] renders next month (full name)
* New Shortcode: [pmonth] renders previous month (full name)
* New Shortcode: [nmon] renders next month (short name, like Jan, Feb)
* New Shortcode: [pmon] renders previous month (short name, like Dec, Nov)

= 1.1.9 =
* IMPROVED! Performance by removing `rank_math/paper/auto_generated_description/apply_shortcode` filter that causes more load on sites, specially where `wp_query` is used.
* This is first of many attempts to remove unnecessary elements.

= 1.1.8 =
* Revert back some of the changes in 1.1.6

= 1.1.7 =
* Bug fix

= 1.1.6 =
* NEW! `[dt]` shortcode to render only the day of the month (like 1, 2, 3, 17, 28). Combine this with other shortcodes to create date formats you desire.
* Added support for shortcodes in Rank Math's Product schema description
* IMPROVED! `[date]` shortcode renders date as set by Dashboard -> Settings -> General -> Date.

= 1.1.5 =
* NEW! `[mon]` shortcode to render only the first three-letters of Month, like Jan, Feb, Mar, Apr etc.
* Tested with WordPress 5.8 Beta

= 1.1.2 =
* Updated Readme.txt and Instructions

= 1.1.1 =
* Bug fixes.

= 1.1.0 =
* Bug fixes.
* New: Rank Math OpenGraph Support

= 1.0.9 =
* Improved: Schema and OpenGraph support in YoastSEO.
* Work in Progress: Full Schema and OpenGraph support in Rank Math
* Removed: Rank Math recommendation.

= 1.0.8 =
* New: Contextual Related Posts Support

= 1.0.7 =
* New: SEOPress Support

= 1.0.6 =
* New: Yoast SEO Support

= 1.0.5 =
* Multiple Langauge Support: Shortcode renders your site's defined language.
* New: [date] shortcode for today's date.
* WordPress 5.6 Compatibility

= 1.0.4 =
* Optimization

= 1.0.3 =
* Updated Readme.txt file

= 1.0.2 =
* [pyear] yields previous year (e.g., 2021)
* [nyear] yields next year (e.g., 2023)

= 1.0.1 =
* Fixed Name Conflicts

= 1.0.0 =
* First version
