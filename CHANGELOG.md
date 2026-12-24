# Changelog

All notable changes to the **Dynamic Month & Year into Posts** plugin will be documented in this file.

## [1.9.0] - 2026-12-24

### Added
- Live Countdown: optional hours and minutes, and a choice to show a message or hide the block when the date arrives.
- Dynamic Date block, REST API and Block Bindings: `next_blackfriday` and `next_cybermonday`, which move to the next year once the date passes.
- Dynamic Date block: month offset control.
- Block Bindings: more presets, including next and previous month, published date and modified date.
- Optional page-cache refresh when the month or day changes, through the `dmyip_cache_refresh` filter. Off by default.
- SureRank support, X/Twitter tags and breadcrumbs for Yoast SEO, and social tags for SEOPress.
- REST API: `post_id` parameter for the `published` and `modified` types.

### Changed
- Tested with WordPress 7.2.
- Slugs that WordPress generates from a title no longer include shortcode names. Existing slugs do not change. Disable with the `dmyip_clean_slugs` filter.
- REST API: `published` and `modified` now return an error without a readable `post_id`. They used to return an empty value.
- A Block Binding without a value keeps the text already in the block.

### Fixed
- Next Month and Previous Month showed the current month in the Dynamic Date block, the REST API and WP-CLI.
- Saving a classic menu stored the rendered title, which froze the year in the menu label.
- Rank Math X/Twitter titles and descriptions showed the shortcode instead of its value.
- Changing the date type of a Dynamic Date block left hidden settings active.
- `[datepublished]` and `[datemodified]` in a title used the date of the current post instead of the post the title belongs to.
- Day counts and ages were one day short in timezones that change their clocks at midnight, such as Cairo, Santiago and Havana.
- A Dynamic Date block with missing settings was invisible in the editor and printed an empty paragraph.
- Published Date and Modified Date previews ignored the custom date format.
- Dynamic Date and Live Countdown previews applied spacing twice.
- The shortcode highlight was missing in the iframed editor.
- The shortcode picker opened at the page edge and cut off its results. It now opens at the text cursor, keeps its size while you search, and returns focus to the text.
- Live Countdown printed an inline element, so it sat at the page edge in themes that center their content. It is now a paragraph, like the other date blocks.
- Category, tag and term titles and descriptions showed the shortcode when no SEO plugin was active.
- Live Countdown labels used the wrong plural in languages with more than two plural forms.
- Unexpected values from other plugins could cause a fatal error in the Bricks and Rank Math integrations.
- A date format ending in a backslash caused a PHP warning.

### Security
- REST API: a `format` longer than 100 characters now returns an error. Any visitor could use a very long format to request a very large response.

### Development
- CI ran an unrelated npm package named `wp-env`, so the WordPress jobs never started WordPress. They now use a pinned `@wordpress/env` and confirm the WordPress version.
- Added a CI job for the PHPUnit integration tests, and made date-dependent checks use a fixed date.
- npm audit findings in build tools no longer stop the JavaScript tests and build.
- `build.sh` no longer packages `__work/`.

## [1.8.1] - 2026-08-24

### Changed
- Tested through WordPress 7.1 while retaining the WordPress 6.5 and PHP 7.4 minimums.
- Added content-role metadata so block attributes remain editable in WordPress 7.0+ content-only patterns.
- Updated WordPress Scripts and PHP development dependencies, including all available security fixes.
- Expanded CI runtime checks across WordPress 6.5, 7.0, and 7.1.
- Corrected documentation for countdown precision, editor UI, block patterns, cache behavior, and WP-CLI syntax.

### Fixed
- Kept recurring February 29 countdowns aligned between the server-rendered fallback and browser updates.
- Stopped invalid countdown targets from rendering a misleading `0 days` value.
- Used singular `day` and plural `days` labels for the default countdown label.
- Accepted complete plugin shortcodes in `wp dmyip shortcode` while preserving date-type arguments.

## [1.8.0] - 2026-07-21

### Added
- Recurring, cache-aware Live Countdown behavior with leap-day handling.
- Block Bindings editor presets.
- Unit coverage for timezone boundaries, daylight-saving changes, recurrence, and rollover.

### Changed
- Raised the minimum supported WordPress version to 6.5.
- Consolidated shortcode, REST, CLI, block, and binding output around one site-timezone-aware date engine.
- Limited integration filters to Dynamic Month & Year into Posts shortcodes.
- Replaced promotional patterns with theme-neutral examples.
- Removed duplicate legacy runtime files.

### Fixed
- Built the Interactivity API countdown view as a JavaScript module.
- Corrected browser and server calendar-day calculations across timezones and daylight-saving changes.
- Improved the searchable shortcode picker, editor accessibility, responsive controls, previews, and shortcode highlighting.

## [1.7.4] - 2026-06-02

### Changed
- Tested up to WordPress 7.0.

## [1.7.3] - 2026-03-03

### Fixed
- `[season]` shortcode not working in legacy (non-Composer) installations.
- `[age]` shortcode missing `ordinal`/`rank` attributes in legacy installations.
- Duplicate Open Graph filter registrations in legacy Rank Math integration.
- Duplicate Elementor and CRP filter registrations in legacy SEOPress file.

## [1.7.2] - 2026-02-24

### Added
- Bricks Builder integration — shortcodes now render inside Bricks dynamic data elements.
- Published Date and Modified Date Gutenberg blocks.
- `dmyip_core_filters` filter to selectively disable shortcode processing on WordPress core filters (titles, excerpts, archive titles). Props @meteorlxy.

### Improved
- Release workflow auto-generates changelogs and attaches them to GitHub releases.

### Fixed
- `[year]` shortcode with large negative offsets (e.g., `[year n=-2003]`) now returns correct results instead of wrong/empty values.
- `[year]` shortcode no longer zero-pads results (e.g., `[year n=-1100]` returns `926` instead of `0926`).

## [1.7.0] - 2025-01-17

### Added
- `[season]` shortcode to display current season (Spring, Summer, Fall, Winter).
  - `[season]` — Northern hemisphere (default).
  - `[season region="south"]` — Southern hemisphere (reversed seasons).
- Ordinal suffix support for `[age]` shortcode.
  - `[age date="1990-05-15" ordinal="true"]` — Returns "35th".
  - `[age date="1990-05-15" rank="true"]` — Alias for ordinal.

### Improved
- Proper handling of special ordinals (11th, 12th, 13th).

## [1.6.2]

- More PHP 7.4 improvements.

## [1.6.1]

### Fixed
- Countdown timer was not compatible with < PHP 8.

## [1.6.0]

### Added
- `[age]` shortcode to calculate and display age from a birth date. Supports three formats:
  - `[age date="1990-05-15"]` — Years only (e.g., "34").
  - `[age date="1990-05-15" format="ym"]` — Years and months (e.g., "34 years, 7 months").
  - `[age date="1990-05-15" format="ymd"]` — Full age (e.g., "34 years, 7 months, 12 days").
- 6 additional Block Patterns — Age Display Card, Birthday Countdown, Experience Badge, New Year Countdown, Days Since Milestone, and Promotional Banner with CTA.
- Shortcodes inserted via toolbar are now highlighted with orange background in the editor for better visibility.
- Toolbar dropdown now shows usage examples for shortcodes with arguments.

### Improved
- Dynamic Date block now supports age calculation with configurable format options.

## [1.5.0]

### Added
- `[daysuntil]` and `[dayssince]` countdown shortcodes for calculating days until/since a specific date.
- Block Editor toolbar button for quick shortcode insertion.
- Dynamic Dates sidebar panel with complete shortcode reference and copy buttons.
- 7 pre-built Block Patterns (Copyright Footer, Sale Banners, Countdown, etc.).
- GitHub Actions workflow for automated plugin releases.

## [1.4.0]

- More improvements. Props @meteorlxy.

## [1.3.9]

- Refactor code.
- Attempted a fix for Rank Math SEO JSON and Excerpts.

## [1.3.8]

### Added
- `[nd]` and `[pd]` display next and previous dates (number only).

## [1.3.7]

### Added
- `[nmonthyear]` and `[pmonthyear]` display next and previous month and years together.

## [1.3.6]

### Added
- Shortcode support in Archive Titles.

## [1.3.5]

### Added
- Black Friday and Cyber Monday dates made totally dynamic and auto-updating.
- `[year n=number]` to display any year next or previous.

## [1.3.4]

### Added
- `[datemodified]` — Post modified/updated date.
- `[datepublished]` — Post publication date.

## [1.3.2]

### Added
- Full Yoast SEO Support.
- SEOPress Support.

### Improved
- Optimized code.

## [1.3.0]

### Added
- `[blackfriday]` and `[cybermonday]` shortcodes.
- Intelly Related Posts (IRP) support.

## [1.2.6]

### Added
- Full Elementor Support.

## [1.2.5]

### Added
- `[weekday]` shortcode renders day of the week.
- `[wd]` shortcode renders short names for days of the week.

## [1.2.2]

### Added
- Capitalize Month Names with `c` prefix shortcodes (`[cmonth]`, `[cmon]`, etc.).
- `[nnyear]` and `[ppyear]` show 2 years next and previous.
- `[monthyear]` shows current month and year together.

## [1.2.1]

### Added
- `[mm]` renders month number with trailing zero (01-12).
- `[mn]` renders month number without trailing zero (1-12).
- Full Jetpack Related Posts Support.

## [1.2.0]

### Added
- `[nmonth]` renders next month (full name).
- `[pmonth]` renders previous month (full name).
- `[nmon]` renders next month (short name).
- `[pmon]` renders previous month (short name).

## [1.1.6]

### Added
- `[dt]` shortcode to render the day of the month.
- Support for shortcodes in Rank Math's Product schema description.

### Improved
- `[date]` shortcode renders date as set in Dashboard → Settings → General → Date.

## [1.1.5]

### Added
- `[mon]` shortcode to render the first three letters of the month.

## [1.0.5]

### Added
- Multiple Language Support.
- `[date]` shortcode for today's date.

## [1.0.2]

### Added
- `[pyear]` yields previous year.
- `[nyear]` yields next year.

## [1.0.0]

- Initial release.
