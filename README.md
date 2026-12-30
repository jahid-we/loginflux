# Loginflux

> Transform your WordPress login page with animated visual effects, dynamic backgrounds, glassmorphism, custom branding, and modern color controls.

[![Version](https://img.shields.io/badge/version-1.4.1-blue.svg)](https://github.com/jahid-we/loginflux)
[![WordPress Plugin](https://img.shields.io/badge/WordPress-Loginflux-blue?logo=wordpress)](https://wordpress.org/plugins/loginflux/)
[![License: GPL v2+](https://img.shields.io/badge/License-GPL%20v2%2B-green.svg)](https://www.gnu.org/licenses/gpl-2.0.html)

**🔗 [View Loginflux on WordPress.org](https://wordpress.org/plugins/loginflux/)**

---

## ✨ Features

- **8 Modern Animated Background Engines**: 
  - **Animation 1 (Pulse Orb & Cyber Grid)**: Dual rotating glowing orbs with a linear cyberpunk tech grid.
  - **Animation 2 (Nebula Glow & Noise)**: Tri-color pulsing ambient nebula with organic noise filter.
  - **Animation 3 (Aurora Gradient Flow)**: Hypnotic 4-color dynamic shifting Aurora fluid flow.
  - **Animation 4 (Ambient Mesh Spin)**: Continuous 360-degree rotating 3-point ambient gradient mesh.
  - **Animation 5 (Cosmic Starfield & Stardust)**: Deep-space stardust particles drifting with glowing stars.
  - **Animation 6 (Holographic Prism & Cyber Waves)**: Chromatic iridescent waves with sleek cyber accents.
  - **Animation 7 (Retro Synthwave & Neon Horizon)**: 80s neon horizon floor with radiant perspective glow.
  - **Animation 8 (Liquid Morphing Blobs)**: Organic fluid metaballs with smooth SaaS glow.
- **Smart Background Handling**: If a custom background image is uploaded, it takes priority; if no image is present, your chosen animated visual engine takes over seamlessly.
- **Form Controls & Element Visibility**: Modern iOS-style toggle switches to hide or show "Lost your password?", "Back to website", "Remember me", and Language Switcher.
- **Custom Input Placeholders**: Set custom placeholder hints for Username/Email and Password input fields.
- **Custom Footer / Copyright Content**: Display custom copyright, disclaimer, or privacy notice with HTML link support below the form.
- **WordPress Media Uploader**: Native WP media modal integration for instant logo and background wallpaper uploads.
- **Glassmorphism UI**: Frosted glass card with customizable blur, opacity, and border radius.
- **Brand Customization**: Custom logo upload, dimensions (width & height), and subtitle text.
- **WordPress Color Pickers**: Real-time hex color pickers for primary accents, hover states, text, and all individual animation palette stops.
- **Interactive Visual Selector**: Sleek card-based animation switcher with live micro-preview animations.
- **Performance & Privacy First**: Zero frontend page overhead — admin UI code and assets only load inside wp-admin/settings, options are not autoloaded, only the active animation's CSS variables are emitted, and zero external Google Fonts requests are made (100% system font stack, GDPR-friendly).
- **Accessibility Ready**: Built-in support for `@media (prefers-reduced-motion)` on both the login screen and admin preview cards.
- **Modern Admin Dashboard**: Clean 2-column dashboard with tabbed navigation and author sidebar details.
- **WordPress.org Ready**: Strict CSS/URL/HTML sanitization and escaping, server-side numeric bounds clamping, nonce protection, safe DOM manipulation, and internationalization (`loginflux`).

---

## 🚀 Installation

1. Download or clone this repository to `/wp-content/plugins/loginflux/`.
2. Activate the plugin through the **Plugins** menu in WordPress.
3. Navigate to **Settings → Loginflux** in the WordPress admin menu to configure your settings.

---

## ⚡ Performance & Security Architecture

- **Zero public frontend impact**: Loginflux only enqueues styles on `wp-login.php` and only loads admin scripts/styles on `Settings → Loginflux`. Admin PHP files (`includes/admin/*`, `includes/reset-settings.php`) are skipped entirely on public site pages.
- **Non-autoloaded options**: `loginflux_settings` and `loginflux_activation_redirect` are stored with `autoload = 'no'` so they never add memory overhead to `wp_load_alloptions()` on public pages.
- **Minimal dynamic CSS & JS**: Inline CSS custom properties are generated only for the active animation (or omitted when a background image is set). The footer script is skipped completely when no custom placeholders or footer text are configured.
- **No external requests**: Removed external Google Fonts `@import` rules in favor of native system fonts for instant rendering and GDPR compliance.
- **Hardened sanitization & escaping**: Strict CSS color validation (`hex`, `rgb/rgba`, `hsl/hsla`, `transparent`), CSS `url()` escaping, server-side numeric clamping, safe DOM element creation in admin JS, and nonce/capability verification on all actions.

---

## 📝 Changelog

### 1.4.1
- **Performance**: Loaded admin-only PHP files strictly inside `is_admin()` so public frontend requests skip ~61 KB of admin dashboard templates.
- **Performance**: Set `loginflux_settings` and `loginflux_activation_redirect` options to non-autoloaded (`'no'`).
- **Performance**: Removed render-blocking external Google Fonts `@import` from both login and admin stylesheets (now uses fast, GDPR-friendly system fonts).
- **Performance**: Emitted inline CSS variables only for the active animation (or none when a background image is active), and skipped outputting the inline footer `<script>` when no placeholders or footer text are configured.
- **Performance**: Added GPU compositing (`will-change: transform`, `contain: layout style paint`) hints for animated layers and `@media (prefers-reduced-motion)` support for admin preview cards.
- **Security**: Added strict CSS color validation (`jzlf_sanitize_css_color`) to prevent CSS injection via `card_bg_color`.
- **Security**: Added `jzlf_esc_css_url` for safely escaping URLs inside CSS `url('...')` declarations.
- **Security**: Enforced server-side numeric bounds clamping (`jzlf_clamp_int`) for logo dimensions, animation speeds, blur radii, and border radius.
- **Security**: Replaced string-concatenated `.html()` in the admin media uploader preview with safe jQuery DOM element construction, and safely matched `localStorage` tab names with `.filter()`.
- **Bug Fix**: Fixed `card_blur` and `border_radius` treating `0` as empty and reverting to defaults (`28px` / `24px`).
- **Bug Fix**: Hardened `jzlf_redirect_after_activation` to skip AJAX, cron, WP-CLI, network admin, and bulk plugin activation.
- **Bug Fix**: Ensured invalid hex colors fall back to defaults instead of saving `null`.

### 1.4.0
- Added Form Controls tab, element visibility toggles, custom input placeholders, and custom login footer/copyright content.

---

## 👨‍💻 Author

- **Author**: Jahid Hasan
- **GitHub**: [@jahid-we](https://github.com/jahid-we)
- **Repository**: [Loginflux](https://github.com/jahid-we/loginflux)

---

## 📄 License

This project is licensed under the GPL v2 or later license - see the [license.txt](license.txt) file for details.
