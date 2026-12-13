=== Oaknut ===
Contributors: Anlino
Donate link: https://www.paypal.com/cgi-bin/webscr?cmd=_donations&business=anders%40andersnoren%2ese&lc=US&item_name=Free%20WordPress%20Themes%20from%20Anders%20Noren&currency_code=USD&bn=PP%2dDonationsBF%3abtn_donateCC_LG%2egif%3aNonHosted
Requires at least: 6.6
Requires PHP: 7.2
Tested up to: 7.2
Stable tag: trunk
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A block theme for creating Linktree-esque profile pages.


== Description ==

Oaknut is a block theme designed to help you create Linktree-esque profile pages. Mix and match 21 color palettes and 14 font pairings to get up and running quickly, or create your own design with the 14 fonts and 8 button styles included in the theme. Oaknut is built to be fast, easy to use, and fun!


== Installation ==

1. Make sure you’re running WordPress 6.6 or later.
2. Upload the theme.
3. Activate the theme.


== Frequently Asked Questions ==

= Where can I get support? =
Post your question in the Oaknut support forum on WordPress.org: https://wordpress.org/support/theme/oaknut/

= Where can I request a feature or report a bug? =
Open an issue in the Oaknut GitHub repository: https://github.com/andersnoren/oaknut


== Copyright ==

Oaknut WordPress Theme, Copyright 2022-2026 Anders Norén
Oaknut is distributed under the terms of the GNU GPL.


== Licenses ==

Oaknut is derived from the Davis Blocks theme, Copyright (c) 2022 Anders Norén.
Davis Blocks is distributed under the terms of the GNU GPL version 2.0.

Oaknut bundles the following third-party resources:

Oaknut logo
License: Public Domain
Source: Theme author

Bitter font
License: SIL Open Font License, 1.1, https://opensource.org/licenses/OFL-1.1
Source: https://fonts.google.com/specimen/Bitter

Dancing Script font
License: SIL Open Font License, 1.1, https://opensource.org/licenses/OFL-1.1
Source: https://fonts.google.com/specimen/Dancing+Script

Edu QLD Beginner font
License: SIL Open Font License, 1.1, https://opensource.org/licenses/OFL-1.1
Source: https://fonts.google.com/specimen/Edu+QLD+Beginner

Figtree font
License: SIL Open Font License, 1.1, https://opensource.org/licenses/OFL-1.1
Source: https://fonts.google.com/specimen/Figtree

Inter font
License: SIL Open Font License, 1.1, https://opensource.org/licenses/OFL-1.1
Source: https://fonts.google.com/specimen/Inter

Libre Bodoni font
License: SIL Open Font License, 1.1, https://opensource.org/licenses/OFL-1.1
Source: https://fonts.google.com/specimen/Libre+Bodoni

Lora font
License: SIL Open Font License, 1.1, https://opensource.org/licenses/OFL-1.1
Source: https://fonts.google.com/specimen/Lora

Recursive font
License: SIL Open Font License, 1.1, https://opensource.org/licenses/OFL-1.1
Source: https://fonts.google.com/specimen/Recursive

Red Hat Mono font
License: SIL Open Font License, 1.1, https://opensource.org/licenses/OFL-1.1
Source: https://fonts.google.com/specimen/Red+Hat+Mono

Red Hat Text font
License: SIL Open Font License, 1.1, https://opensource.org/licenses/OFL-1.1
Source: https://fonts.google.com/specimen/Red+Hat+Text

Space Grotesk font
License: SIL Open Font License, 1.1, https://opensource.org/licenses/OFL-1.1
Source: https://fonts.google.com/specimen/Space+Grotesk


== Changelog ==

Version 1.1.0 (2026-12-13)
-------------------------
- Oaknut now requires WordPress 6.6 and PHP 7.2, and is tested with WordPress 7.2.
- Split the style variations into 21 color palettes and 14 font pairings that can be mixed and matched in the Site Editor. Sites that have already chosen a style keep it.
- Removed the Dieter color palette and the Scarlet Midnight, Fiscal Jungle, Vibe and Midnight font pairings, which were too close to others to stand on their own.
- Improved contrast in the Royal, Domesticated Mango, Scarlet Midnight and Razzle Dazzle palettes. Button text and social icons in Royal, Domesticated Mango and Scarlet Midnight now use the background color, and the drop shadow button style follows the palette.
- Added new patterns for link-in-bio pages: Profile with a cover image, Featured link, Link list with descriptions, Video or podcast, Latest posts and Contact. Profile with a cover image is also offered when replacing the home or front page template in the Site Editor.
- Added a Card block style for the Group block.
- Renamed the Starter content pattern to Profile.
- Changes to templates and template parts, on sites where they haven't been modified in the Site Editor:
	- Made the text in the profile page, the 404 page and the footer translatable, with no visual change.
	- Added a main landmark to the profile page, so the skip link works there.
	- Replaced the Twitter link and social icon on the profile page with Bluesky.
	- The footer template part on the profile page can now be overridden by a child theme.
- Registered the real weight range of each included font, with no visual change.
- Removed outdated -webkit-clip-path prefixes.
- Updated the license header and the stylesheet version.

Version 1.0.3 (2026-11-03)
-------------------------
- Tested with WordPress 7.1.
- Added the Requires at least header to style.css.
- Added Description, FAQ, Copyright and Upgrade Notice sections to the readme.

Version 1.0.2 (2024-05-03)
-------------------------
- Updated stylesheet enqueue to make sure the parent theme stylesheet is loaded even when a child theme is active.

Version 1.0.1 (2023-08-21)
-------------------------
- Removed opt-in of the opinionated wp-block-styles, since it causes issues with pull quote styles in 6.3.

Version 1.0 (2022-11-02)
-------------------------


== Upgrade Notice ==

= 1.1.0 =
Requires WordPress 6.6. Separate color palettes and font pairings, six new link-in-bio patterns and translatable templates. Sites keep their chosen style.

= 1.0.3 =
Tested with WordPress 7.1.
