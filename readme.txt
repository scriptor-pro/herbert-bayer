=== Herbert Bayer ===
Contributors: baudouinvh
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 0.4.7
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A minimal, accessible classic theme inspired by the Bauhaus.

== Description ==

Herbert Bayer is a classic (PHP) theme for blogs and personal writing, inspired by the Bauhaus: a strict grid, the three primary colours used as accents, and functional typography.

* No JavaScript of its own: menu and navigation work without scripts. Only the WordPress comment-reply script is loaded, on posts with threaded comments open.
* Accessibility: skip link, visible focus, one `h1` per page, checked colour contrast (WCAG 2.1 AA).
* Self-hosted fonts (Work Sans and Source Serif 4, Latin and Latin Extended subsets): no external service is contacted.
* One primary menu and an optional sidebar. Without widgets, the layout switches to a single column.
* Optional custom logo, shown before the site title.
* Featured images and responsive embeds.
* Link to the privacy policy page in the footer, when one is set in Settings > Privacy.
* Post byline ("by Author") linking to the author archive.
* Posts without a title get a replacement title ("Post from <date>") on the front end only; the stored title is not changed.
* Translation ready. French translation included.

== Installation ==

1. In your admin, go to Appearance > Themes and click Add New Theme.
2. Search for "Herbert Bayer", then click Install and Activate.
3. Assign a menu to the "Primary Menu" location in Appearance > Menus.

== Frequently Asked Questions ==

= Does this theme collect any data? =

No. The theme does not track visitors, set cookies or contact any external service.

= Why is there no sidebar? =

The sidebar only appears when it contains widgets (Appearance > Widgets).

== Changelog ==

= 0.4.7 =
* A long menu (for example the list of all pages when no menu is assigned) moves below the site title instead of squeezing it.
* The "Sidebar" accessible name is given only to search forms printed in the sidebar, not to search forms printed elsewhere by plugins.
* Tags in the tag cloud are at least 24 by 24 pixels (WCAG 2.5.8 target size).
* Gallery captions sit below the image in dark text, instead of white text on the image inside a box that scrolls but cannot be reached with the keyboard.
* The Search block (sidebar widget) uses the theme's field and button: its field border has enough contrast and its button keeps a visible border in high contrast mode.
* The sidebar is no longer inside the main landmark: the main landmark holds only the content of the page.
* The current page in the posts pagination stays framed in high contrast mode.
* Tested up to WordPress 7.2.

= 0.4.6 =
* Long words in titles (post, page, post navigation, comments, widgets, site title) wrap instead of making the page scroll sideways.
* Nested comment replies have no list numbers and a smaller indent, so they stay readable at 400% zoom.

= 0.4.5 =
* The Search block used as a sidebar widget has an accessible name, like the classic search form.

= 0.4.4 =
* Preformatted text wraps long lines instead of scrolling, so no region needs keyboard scrolling.
* Comment date links are at least 24px tall (WCAG 2.5.8 target size).

= 0.4.3 =
* Custom logo (Appearance > Customize > Site Identity), shown before the site title in the same link.

= 0.4.2 =
* accessibility.txt accessibility statement.
* HTML5 markup for navigation widgets.
* Each search form and the site footer have an accessible name.
* Preformatted text scrolls inside its own box: the page no longer gets wider than the screen.
* Sub-menus are always visible, as indented lists under their parent item; with sub-menus, the menu moves below the site title.
* The WordPress comment-reply script is loaded on posts and pages with threaded comments open: the reply form moves under the comment.

= 0.4.1 =
* Numbered pagination on the blog, archives and search results: older posts are a few clicks away instead of hundreds.
* Preload of the two main font files (body text and titles).

= 0.4.0 =
* English source strings, with a bundled French translation.
* readme.txt and the Requires at least, Tested up to and Requires PHP headers.
* Styles for WordPress content classes (alignments, captions, sticky posts, post author comments).
* Sticky posts are labelled "Featured" on the blog home page, not only marked by colour.
* Stricter output escaping.
* Sidebar: border and inner spacing on all four sides (the button touched the right edge).

= 0.3.7 =
* Link to the privacy policy page in the footer.

= 0.3.6 =
* Self-hosted fonts instead of a third-party font service.

= 0.3.5 =
* Responsive embedded videos; iframes in content limited to the column width.

= 0.3.4 =
* Sidebar: thin rule above and inner spacing.

= 0.3.3 =
* Replacement title for untitled posts; post byline with author link.

= 0.3.2 =
* README, licence and repository metadata.

= 0.3.1 =
* Initial version.

== Copyright ==

Herbert Bayer WordPress Theme, (C) 2026 Baudouin.
Herbert Bayer is distributed under the terms of the GNU General Public License v2 or later.

This program is free software: you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation, either version 2 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
GNU General Public License for more details.

== Resources ==

Work Sans
Copyright 2019 The Work Sans Project Authors (https://github.com/weiweihuanghuang/Work-Sans)
License: SIL Open Font License, Version 1.1 (https://openfontlicense.org)
Source: https://github.com/weiweihuanghuang/Work-Sans
Files: fonts/work-sans-*.woff2, licence in fonts/OFL-work-sans.txt

Source Serif 4
Copyright 2014-2023 Adobe (http://www.adobe.com/), with Reserved Font Name 'Source'.
License: SIL Open Font License, Version 1.1 (https://openfontlicense.org)
Source: https://github.com/adobe-fonts/source-serif
Files: fonts/source-serif-4-*.woff2, licence in fonts/OFL-source-serif-4.txt

Screenshot
Created by the theme author with demonstration content.
License: GPLv2 or later
