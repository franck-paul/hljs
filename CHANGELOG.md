# Changelog

## 9.2 — 2026-11-07

- Cope with RTL

## 9.1 — 2026-08-31

- Adjust font-size of badges (language and copy button)

## 9.0.1 — 2026-08-15

- Fix management of line number gutter and copy button
- Enforces some verification before registering module

## 9.0 — 2026-08-03

- Avoid using magic methods for user preferences and blog settings (2.39+)
- Review icon colors (DC 2.39+)
- Use dotclear.ToolBar rather than old jsToolBar, DC 2.39+

## 8.2 — 2026-05-06

- Version de maintenance, sans changement fonctionnel notable relevé dans l’historique.

## 8.1 — 2026-04-06

- Use perceptive brightness of background to determine if a theme is dark or light

## 8.0.2 — 2026-02-13

- Version de maintenance, sans changement fonctionnel notable relevé dans l’historique.

## 8.0.1 — 2026-02-13

- Oupsy

## 8.0 — 2026-02-13

- No more need of shortkey (2.37)

## 7.7 — 2025-12-12

- Add key attribute for toolbar button in order to ignore keyboard layout (2.37+) Keep shortkey in order to keep 2.36 compliance

## 7.6 — 2025-11-23

- Version de maintenance, sans changement fonctionnel notable relevé dans l’historique.

## 7.5 — 2025-11-16

- Add missing breadcrumb in syntax selector popup

## 7.4 — 2025-10-12

- Version de maintenance, sans changement fonctionnel notable relevé dans l’historique.

## 7.3 — 2025-09-22

- Use backend services rather than static calls

## 7.2 — 2025-09-15

- Use legacyEditor groups management

## 7.1 — 2025-09-15

- Remove spacer separator in toolbar

## 7.0.1 — 2025-09-09

- Fix context checking for popup

## 7.0 — 2025-09-07

- DC 2.36 compliance

## 6.2 — 2025-08-22

- Add more code samples, now JS, CSS, HTML and PHP

## 6.1 — 2025-06-05

- Add legacyEditor dark icon

## 6.0 — 2025-05-05

- Use Span(…) rather than Text('span', …)

## 5.9 — 2025-03-22

- new icon (more different than the icon used for yash), use also monochrome version for editors' toolbar button

## 5.8 — 2025-03-05

- Plugins adding buttons on legacyEditor/CKEditor should have at least 1010 priority 1005 is reserved for additional syntaxes to legacyEditor (as legacyMarkdown)

## 5.7 — 2025-02-08

- Version de maintenance, sans changement fonctionnel notable relevé dans l’historique.

## 5.6.1 — 2024-11-11

- Fix configuration page submission

## 5.6 — 2024-09-03

- Version de maintenance, sans changement fonctionnel notable relevé dans l’historique.

## 5.5 — 2024-04-19

- Adjust copy button margin (to 0)
- Note about jQuery and submit

## 5.4.1 — 2024-04-19

- Submit button not given in $_POST (don't know why), so change test

## 5.4 — 2024-04-19

- Add two new themes, measured-dark and measured-light from https://measured.co (MIT license)

## 5.3 — 2024-04-15

- Version de maintenance, sans changement fonctionnel notable relevé dans l’historique.

## 5.2 — 2024-04-14

- We never know!

## 5.1 — 2024-04-14

- Code cleanup and add a little feedback
- Use a real HTML button rather than a pseudo one

## 5.0 — 2024-04-12

- Isolate js specific consts and methods, use dotclear.ready() method → 2.29+

## 4.5 — 2024-04-12

- Add a copy to clipboard pseudo button

## 4.4 — 2024-03-17

- Switch CKEditor icon from PNG to SVG

## 4.3.2 — 2024-03-15

- Fix enter key for submit

## 4.3.1 — 2024-01-29

- Version de maintenance, sans changement fonctionnel notable relevé dans l’historique.

## 4.3 — 2024-01-29

- Use HTML5 syntax
- Register macro and add editor button only if activated (thank's Julien Wajsberg for report)

## 4.2 — 2023-10-27

- Version de maintenance, sans changement fonctionnel notable relevé dans l’historique.

## 4.1 — 2023-10-24

- Use instanced item constants rather than interface ones

## 4.0 — 2023-10-23

- Use &amp; when giving urls to JS
- Use 2.28 Config methods
- 2.28 compliance
- Add comment

## 3.0.1 — 2023-08-27

- Fix heredoc (moved at end of source file) to prevents xgettext bug on indented heredoc

## 3.0 — 2023-08-25

- Dotclear 2.27 compliance, PHP 8.1+

## 2.2.1 — 2023-06-27

- Add local static $init variable

## 2.2 — 2023-06-20

- Use dcCore::app()-&gt;adminurl-&gt;redirect() rather than Http::redirect()

## 2.1 — 2023-06-20

- Use admin URLs

## 2.0.4 — 2023-06-18

- Fix popup actions

## 2.0.3 — 2023-06-12

- Don't do things in frontend if plugin disabled

## 2.0.2 — 2023-06-07

- Fix popup layout
- Fix popup CKEditor URL

## 2.0.1 — 2023-06-07

- Fix CKEditor button

## 2.0 — 2023-06-06

- Switch to namespace
- Prepare 2.26
- Minified versions
- Group behaviors

## 1.1 — 2022-12-18

- 2.24 compliance

## 1.0.1 — 2022-11-30

- Avoid notice on new installation

## 1.0 — 2022-11-27

- Dotclear 2.24 compliance

## 0.12 — 2022-08-13

- Use dotclear.hljs_config object to define hljs local admin helpers
- Add felipec style (adapted from latest release of highlightjs)

## 0.11 — 2022-04-24

- Fix diff view (in list of languages supported) of selected mode.
- Even better this way!
- Better this way
- Cope with arrow keys (left/right) to change current selected theme

## 0.10.2 — 2021-12-27

- Version de maintenance, sans changement fonctionnel notable relevé dans l’historique.

## 0.10.1 — 2021-12-26

- Version de maintenance, sans changement fonctionnel notable relevé dans l’historique.

## 0.10 — 2021-12-09

- Version de maintenance, sans changement fonctionnel notable relevé dans l’historique.

## 0.9 — 2021-11-20

- Update default branch in _define.php for alternative repository
- Add alternative repository

## 0.8.1 — 2021-10-23

- Add alternative repository
- Fix auto switch theme for sample code in admin

## 0.8 — 2021-08-06

- Dotclear 2.19 compliance
- Better font-size for code

## 0.7.1 — 2020-10-05

- Cope with dotclear.getData not defined

## 0.7 — 2020-09-10

- Use dotclear methods rather than obsolete functions

## 0.6 — 2020-02-27

- Add support URL
- Update doc
- Update hljs library from 9.12.0 to 9.18.1
- No more inline JS, jQuery 3+ compliance
- Closed branch 0.3
- ES6 is coming
- short notation for array (array() → [])
- Update documentation for 0.5 release
- Autres correctifs et améliorations.

## 0.5 — 2018-02-20

- Update documentation for 0.4.1 release
- bugfix
- use strict and no more linter warnings/errors
- Avoid usage of deprecated method/properties

## 0.4.1 — 2018-02-18

- Version de maintenance, sans changement fonctionnel notable relevé dans l’historique.

## 0.4 — 2018-02-13

- Create 0.4 branch
- Factorisation on some js code
- Cleanup code
- cke-addon: cope with non-empty selected text
- dcCKEditor addon 1st draft
- cke branch rebased on default
- Bugfix in web worker mode for returned syntax (detected or specified)
- Create 0.3 branch
- Autres correctifs et améliorations.

## 0.3.1 — 2018-02-12

- Bugfix in web worker mode for returned syntax (detected or specified)
- Create 0.3 branch
- 0.3 release documentation

## 0.3 — 2018-02-12

- Fix Tab replacement lack when using web workers, next release will be 0.3
- Cope with extension in admin (settings/hljs wiki button), load extension for web workers mode, add dctpl alias for cbtpl
- Fix cbtpl description (using packed names for properties), distinguish template-variable and template-tag from other element in material style
- Update release notes for 0.2.1
- 0.2.1 release documentation
- 1st try to add Clearbricks template markup
- Bugfix on hljs configuration for tab replacement
- Doc refinements
- Autres correctifs et améliorations.

## 0.2.1 — 2018-02-11

- Bugfix on hljs configuration for tab replacement
- Simplify CSS, add word-wrap: normal !important; as it may be required
- CrCreate 0.2 branch

## 0.2 — 2018-02-09

- Encapsulate Yash &lt;pre&gt; content in &lt;code&gt; tag before highlight processing
- Add option to display badge with syntax (if detected and not plain/text/txt)
- Add CSS for syntax badge
- Add references (links) in README

## 0.1 — 2018-02-08

- Documentation, 2nd draft
- Add data-language with syntax detected or set
- No more JQuery requirement on public side of blog using this plugin
- Documentation, 1st draft
- Generate current list of supported languages for macro insertion via popup
- Add language list in settings' page
- Add code sample in settings' page
- Various bugfixes
- Autres correctifs et améliorations.
