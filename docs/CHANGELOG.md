# Changelog

All notable changes to Blocks Everywhere are documented in this file.

## [3.6.4] - 2026-12-25

### Fixed
- run comment KSES with the comments context active
- cover heading, table, media and form block markup
- publish paragraph behaviour settings where useSettings reads them

## [3.6.3] - 2026-12-02

### Fixed
- mount EditorProvider on BE's registry (useSubRegistry=false)

## [3.6.2] - 2026-11-25

### Fixed
- apply editor scope body classes for contexts that load after <body>

## [3.6.1] - 2026-11-03

### Changed
- release from trunk (release-branch input)
- trigger releases on trunk again
- dispatch component-released to extrachill after release
- Keep Gutenberg's pressed color on header toolbar buttons
- Update @automattic/isolated-block-editor to 2.31.0
- Stop inserter tiles moving on hover
- Update version to 1.23.2
- Update isolated-block-editor to 2.30.0
- Add packageManager
- Enforce block allowlist on nested blocks and all handlers
- trigger the release train on trunk, not main
- adopt the shared Homeboy release train
- isolate embedded editor settings
- Update dependency locks for security fixes
- Clear critical Yarn audit findings

### Fixed
- Fix disabled button colour and inserter position with current Gutenberg (1.23.3)
- grant id-token so the shared release workflow can start
- place the unsafe-API disable directly above the import
- theme the inserter search header and canvas iframe for dark hosts

## [3.6.0] - 2026-07-18

### Added
- add native post preview control

### Changed
- follow source contracts to owning modules

### Fixed
- clear PHPStan runtime compatibility findings

## [3.5.4] - 2026-07-13

### Fixed
- authorize embeds for portable context authors

## [3.5.3] - 2026-07-06

### Changed
- resolve all phpcs violations in PHP sources
- resolve all stylelint violations in SCSS sources

## [3.5.2] - 2026-07-05

### Fixed
- move fullscreen toggle into primary toolbar (drops redundant top-bar, fixes dark mode)

## [3.5.1] - 2026-07-05

### Fixed
- block editor UX — arrow nav, border-radius, overscroll bg, toolbar gap, fullscreen

## [3.5.0] - 2026-06-18

### Added
- add generic external-edit content-refresh receiver

### Changed
- migrate from yarn to npm

## [3.4.0] - 2026-06-06

### Added
- integrate autocomplete services with Gutenberg completers
- add portable editor fullscreen chrome

### Changed
- tighten editor runtime module boundaries
- split portable editor runtime modules
- harden portable editor runtime adapters

### Fixed
- guard PostEntityShell against post types with no core-data entity config

## [3.3.1] - 2026-05-30

### Changed
- Internal improvements

## [3.3.0] - 2026-05-30

### Added
- expose frontend pattern settings
- add initial content transform pipeline
- add portable host entity bridge
- add portable editor data context
- add portable editor service injection
- add portable editor mode settings
- add portable host adapter hooks
- expand portable editor chrome slots
- add portable editor lifecycle events
- add portable content bridge
- add portable editor mount API
- add portable server context bootstrap

### Changed
- share editor service types
- extract bbPress editor adapter
- neutralize runtime API names
- remove dead wp-interface-shim.ts

### Fixed
- tighten pattern settings API
- clarify global bootstrap settings boundaries
- keep allowed blocks scoped to editor instances
- isolate media upload filter installation
- support multiple editor bootstrap settings
- scope portable editor REST bootstrap
- harden portable editor public lifecycle payloads
- fix portable editor contract semantics
- restore fork-local files needed for Extra-Chill deploy pipeline
- gate bbPress media uploads
- make attachment reparenting opt-in

## [3.2.5] - 2026-05-26

### Fixed
- add horizontal/vertical padding to toolbar wrapper

## [3.2.4] - 2026-05-26

### Changed
- extract <EmbeddedEditorShell> for toolbar + canvas composition

## [3.2.3] - 2026-05-26

### Fixed
- wrap document tools in <Toolbar> for 48px toolbar contract

## [3.2.2] - 2026-05-25

### Fixed
- prevent BlockToolbar from claiming full toolbar row

## [3.2.1] - 2026-05-25

### Fixed
- add 400px min-height to canvas iframe (consumer-overridable)

## [3.2.0] - 2026-05-25

### Added
- restore sensible 400px min-height default on editor wrapper

## [3.1.0] - 2026-05-25

### Added
- configurable toolbar API with upstream-matching defaults

### Fixed
- pass height="100%" to BlockCanvas and flex the editor shell so the canvas fills its host container

## [3.0.1] - 2026-05-25

### Fixed
- single-row toolbar layout + per-file CSS cache-busting

## [3.0.0] - 2026-05-25

### Changed
- clean-cut migration off IBE-shaped names and dead-DOM CSS selectors

### Fixed
- drop hardcoded canvas iframe min-height defaults

## [2.4.0] - 2026-05-25

### Added
- restore detached sidebar from IBE removal (closes #13)

### Fixed
- thread host theme tokens into editor iframe via styles[] (closes #14)
- suppress toolbar inserter when persistent detached sidebar is active

## [2.3.0] - 2026-05-25

### Added
- opt-in postEntity wiring for canonical-post BE consumers (closes #10)

### Fixed
- restore IBE-removal regression handling for embedded editor

## [2.2.1] - 2026-05-24

### Changed
- remove vendor-specific mentions completer (layer purity)

### Fixed
- seed default paragraph and remove inline BlockInspector

## [2.2.0] - 2026-05-24

### Added
- replace IBE with embedded Gutenberg shell

## [2.1.4] - 2026-05-24

### Fixed
- drop padding on block-card inside preview popover

## [2.1.3] - 2026-05-24

### Fixed
- theme detached inserter icons + preview content for dark mode

## [2.1.2] - 2026-05-24

### Fixed
- theme block preview popover icons + text for dark mode

## [2.1.1] - 2026-05-24

### Changed
- Internal improvements

## [2.1.0] - 2026-05-24

### Added
- add slot-fill API for rendering host content into IBE footer/toolbar/heading slots from outside BE's React tree

### Fixed
- update isolated block editor dependency

## [2.0.6] - 2026-04-26

### Fixed
- merge into theme.json data instead of replacing it

## [2.0.5] - 2026-04-26

### Fixed
- repoint @chubes4/isolated-block-editor to canonical workspace checkout

## [2.0.4] - 2026-04-02

### Changed
- Fire enqueue_block_assets alongside enqueue_block_editor_assets for Gutenberg 22.8+ iframe compatibility

## [2.0.3] - 2026-03-24

### Changed
- use ContentBridge API for reply draft context switching

## [2.0.2] - 2026-03-24

### Changed
- expose per-textarea content API via ContentBridge component

## [2.0.1] - 2026-03-24

### Fixed
- Defer asset registration to `wp_loaded` hook to prevent `wp_register_script` / `wp_register_style` called too early notices on WordPress 6.9

## [2.0.0] - 2026-03-24

### BREAKING
- Deleted Handler subclasses: `Handler\bbPress`, `Handler\BuddyPress`, `Handler\Comments`, `Handler\Frontend`. Consumers must migrate to the `blocks_everywhere_contexts` filter API. All filter hooks remain backward-compatible.

### Added
- Data-driven context engine (`Engine` class) — register editor contexts via config arrays
- `blocks_everywhere_contexts` filter for external integrations
- `editor_setup` callback in context config for domain-specific post-editor-load wiring
- bbPress callbacks extracted to standalone functions (`contexts/bbpress-callbacks.php`)

### Changed
- Plugin description updated: "Use the Gutenberg block editor anywhere in WordPress"
- Built-in contexts (bbPress, BuddyPress, Comments) now register via the same filter API as external consumers
- Simplified Engine to 7 config keys (was 22 in intermediate version)
- Registered as homeboy component with build/deploy pipeline

### Fixed
- Fix editor build and homeboy packaging for WordPress 6.9

## [1.25.5] - 2026-01-27

### Changed
- Add ThemeSupportsDispatcher for responsive embed classes

## [1.25.4] - 2026-01-27

### Fixed

- Fixed toolbar button active state styling in dark mode to ensure proper contrast and visibility of icons by overriding background, color, and border properties using theme-mapped CSS variables
- Extended toolbar button active state styling to include .is-pressed and [aria-pressed="true"] selectors
- Fixed list block rendering in iframe editor to show bullets and proper indentation
- Fixed toolbar button pressed state ::before pseudo-element to use theme-mapped background color

## [1.25.3] - 2025-12-20

### Changed
- Refactored ESLint configuration with improved rule organization and browser globals
- Migrated TypeScript type definitions from `any` to `unknown` for better type safety
- Changed global type declarations from `var` to `const` for proper immutability

### Fixed
- Fixed 275 ESLint errors through configuration improvements and code quality fixes
- Enhanced JSDoc documentation for better code clarity
- Fixed accessibility issues in search results (key props, keyboard handlers)
- Fixed strict equality operators throughout codebase

### Added
- Added browser globals to ESLint configuration (wpBlocksEverywhere, wp, jQuery)
- Added missing dependencies: classnames and @wordpress/icons
- Added TypeScript interface declarations for Window and HTMLElement globals
- Added comprehensive type definitions for wp hooks and element creation API

## [1.25.2] - 2025-12-20

### Fixed
- SASS import syntax for modern SASS compatibility
- Enhanced TypeScript definitions with additional optional properties

### Changed
- Updated webpack configuration with isolated-block-editor alias

## [1.25.1] - 2025-12-20

### Added
- Enhanced bbPress reply threading with proper reply-to detection
- Build ignore file for production distributions

### Changed
- Refactored allowed blocks logic for better maintainability

### Fixed
- Regex pattern escaping in bbPress block processing
- SASS import syntax for theme styles
- Test infrastructure with improved WordPress mocks

### Tests
- Added recursion prevention test for bbPress KSES filtering

## [1.25.0] - 2025-12-14

### Added
- Comprehensive documentation suite in `/docs/` directory
- Mentions autocompleter for user @mentions in bbPress topics
- Production build script (`build.sh`) for optimized distributions
- WordPress interface compatibility shim for better integration

### Changed
- Enhanced bbPress media upload API with custom endpoint integration
- Improved iframe editor asset loading and theme compatibility
- Simplified PHP code style by removing unnecessary fully-qualified function call prefixes
- Refactored asset registration and enqueueing for better control
- Enhanced webpack configuration and build process

### Fixed
- Iframe editor styles for responsive embeds now load correctly
- Block category retrieval uses modern `WP_Block_Editor_Context`
- Responsive embed rendering issues in iframe editors
- CSS specificity conflicts in theme compatibility mode

## [1.24.0] - 2025-12-13

### Added
- WordPress 6.9 and PHP 8.4 compatibility
- Comprehensive dark mode and theme variable support for editor UI components
- Custom media upload API integration for bbPress via `extrachill/v1/media` endpoint
- Automatic attachment reparenting for new bbPress topics with pending content embeds
- Iframe theme fixes with MutationObserver to strip problematic inline Gutenberg styles
- Block type pruning to remove disallowed blocks after registration
- WordPress component CSS variable mapping to theme variables (`--wp-components-color-*`)

### Changed
- Updated to forked `@chubes4/isolated-block-editor` dependency
- Refactored script loading with separate `blocks-everywhere-settings` inline script for reliable config delivery
- Split asset registration from enqueueing for better control
- Footer script group pre-population ensures correct loading order
- PHP code style now uses fully-qualified function calls

### Fixed
- Iframe editor styles for responsive embeds now load correctly
- Block category retrieval uses `WP_Block_Editor_Context` instead of deprecated `$post` parameter
- `WP_Theme_JSON_Data` fallback for non-Gutenberg plugin installs
- Safety check for `unstable__bootstrapServerSideBlockDefinitions` function existence
- Native `_wp_get_iframed_editor_assets()` used when available

## [1.23.0] - 2024-03-21

- Update for Gutenberg 17.9
- Toolbars now merged into a single toolbar

## [1.22.0]

- Update for Gutenberg 16.9
- Now only works with this specific version

## [1.21.0]

- Disable block renaming
- Update for latest Gutenberg (16.7.1+)

## [1.20.1]

- Fix toolbar not being full width in 16.2.1

## [1.20.0]

- Now compatible with Gutenberg 16

## [1.19.0]

- Fix link apply button having wrong style
- Fix disabled upload permissions from not working
- Fix React 17/18 warning

## [1.18.0]

- Compatibility with Gutenberg 15.5.0+
- Add PHP access method for improved integration
- Fix KSES for comments
- Fix hiding of the comment textarea

## [1.17.1]

- Revert fix for block inspector tabs in 1.15.0 (Gutenberg changed again)

## [1.17.0]

- Updates to content support block
- Make the user autocompleter optional (enabled by default)

## [1.16.1]

- Fix custom editor settings being reset
- Fix editor inline code style not appearing outside of paragraphs

## [1.16.0]

- Add wp-exclude-emoji to the editor
- Content embed block view assets loaded for everyone (when enabled)

## [1.15.0]

- Support Gutenberg 15.1.0

## [1.14.3]

- Improve PHP 8.1 compatibility
- Add experimental `patchEmoji` option to stop twemoji affecting the editor

## [1.14.2]

- Fix problem with site header offset on compat sites
- Fix problem with some emojis adding a trailing img tag

## [1.14.1]

- Fix problem with block styles being loaded
- Fix z-index issue with popovers
- Improve link editor style
- Show links in notification email

## [1.14.0]

- Add search to content embed block
- Improve Gutenberg support

## [1.13.4]

- Fix block supports modifications incorrectly applied
- Fix HTML in code block

## [1.13.3]

- Fix plain content in bbPress notification emails
- Fix list block KSES filter

## [1.13.2]

- Fix empty bbPress content

## [1.13.1]

- Add class to image KSES
- Minor tweaks for theme compat

## [1.13.0]

- Improve the `replaceParagraphCode` function to better detect code
- Improve bbPress KSES handling
- Fix error when drag/dropping or pasting an image and upload has been disabled
- Fix problem with invalid list blocks
- Fix email notifications

## [1.12.0]

- Add option to auto-detect HTML and PHP code paste
- Fix pasting of shortcodes
- Fix inline code on reply page
- Fix content embed block styles
- Improve name shown in bbPress autocompleter

## [1.11.0]

- Allow editor to be enabled/disabled on bbPress forum or user
- Fix is-pressed style in editor
- Dont load editor if not logged in
- Handle no upload permissions better in image block
- Improve appearance of patterns in block inserter
- Hide upload button
- Add option to disable auto-embed of URLs, defaulting to off
- Improve paste handling
- Include user autocompleter for bbPress, restricted to people in the topic

## [1.10.0]

- Process blocks in bbPress notification emails
- Add a Content Embed block to allow embedding of forum posts and support pages
- Provide basic bbPress KSES filtering so blocks can be added by lower capability users
- Add a theme compatibility CSS file, to help with some themes

## [1.9.0]

- Increase minimum editor size
- Prevent editor buttons accidentally triggering a page submit
- Add filter to enable back-end editing
- Fix inline code in bbPress replies
- Fix minor size difference in bbPress lists

## [1.8.0]

- Use .min in JS filename so it matches WP recommendations
- Add a check for queuing media, for sites that need to do custom setups

## [1.7.0]

- Improve list block appearance
- Split out CSS files so it's easier to identify what is applied
- Remove some unnecessary bbPress CSS
- Fix image block causing crash
- Namespace code

## [1.6.1]

- Don't load admin form reset on front end pages

## [1.6.0]

- Rename to Blocks Everywhere

## [1.5.0]

- Further tweak the loading so handlers are not enabled by default
- Improve placeholders in bbPress
- Allow media upload to work, if enabled

## [1.4.1]

- Improve loading of handlers so plugins have more chance to override them

## [1.4.0]

- Further bbPress improvements
- Conditionally load the handlers depending on what is installed

## [1.3.0]

- Improve bbPress compatibility

## [1.2.1]

- Fix bbPress error 'your reply cannot be empty'

## [1.2.0]

- Support Gutenberg 11.1.0

## [1.1.0]

- Support Gutenberg 10.6.0

## [1.0.0]

- First release
