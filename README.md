![Mojarad Screenshot Mockup Carousel](screenshots/hero.png)

# Mojarad Screenshot Mockup Carousel

Display long website screenshots inside animated desktop and mobile mockups with smooth synchronized scrolling and carousel transitions.

Perfect for portfolio websites, agencies, freelancers, UI/UX designers, product teams, and WordPress developers who want to showcase websites and case studies in a more polished and visual way.

[View on WordPress.org](https://wordpress.org/plugins/mojarad-screenshot-mockup-carousel/)

---

## Preview

### Showcase Manager

![Showcase Manager](screenshots/dashboard.png)

Manage registered showcase items directly from the WordPress dashboard.

---

### Showcase Editor

![Showcase Editor](screenshots/editor.png)

Create showcase slides and upload matching desktop and mobile screenshots for each project.

---

### Global Settings

![Global Settings](screenshots/settings.png)

Customize colors, autoplay behavior, scroll duration, pause settings, device shadow, and layout width from one settings page.

---

### Mobile Frontend Example

![Mobile Frontend Example](screenshots/mobile-preview.png)

Responsive animated showcase presentation optimized for mobile devices.

---

## Description

Mojarad Screenshot Mockup Carousel is a lightweight WordPress plugin for presenting long website screenshots inside animated desktop and mobile device mockups.

Instead of displaying static screenshots, the plugin places your desktop and mobile screenshots inside responsive device mockups. Long screenshots scroll smoothly inside the device screens, while desktop and mobile slides stay synchronized in one clean carousel.

This creates a modern showcase experience for:

* Website portfolios
* Client project presentations
* UI/UX case studies
* Landing page previews
* Product showcases
* Web app screenshots
* WordPress project galleries

Version `1.1.0` improves performance for pages that contain multiple showcase shortcodes. It introduces lazy image loading, viewport-based carousel activation, progressive slide loading, skeleton placeholders, and a shortcode slide limit attribute.

The plugin is built with a lightweight frontend architecture and does not depend on heavy slider libraries or external frontend frameworks.

---

## Key Features

* Animated desktop and mobile mockups
* Smooth auto-scrolling screenshots
* Synchronized desktop and mobile slide transitions
* Responsive 4:3 showcase layout
* Lightweight frontend rendering
* Shortcode support
* Shortcode slide limit attribute
* Lazy image loading
* Viewport-based carousel activation
* Autoplay pause outside viewport
* Progressive slide image preloading
* Skeleton loading placeholders
* Global animation settings
* Hover pause support
* Automatic image scaling
* Drag and drop slide sorting
* Theme-independent architecture
* Built-in fallback screenshots
* Persian language files

---

## Performance Improvements

Mojarad Screenshot Mockup Carousel is designed to work better on pages that include multiple showcases.

The plugin does not immediately load all showcase images on page load. Instead, it waits until each showcase gets close to the viewport, then loads and activates that showcase.

This helps reduce the initial page load weight when using several showcase shortcodes on the same portfolio page.

Version `1.1.0` includes:

* Lazy image loading
* Carousel activation near viewport
* Autoplay pause when outside viewport
* Progressive slide image preloading
* Skeleton placeholders before images load
* Fixed image width and height attributes where possible

---

## Shortcode Usage

Display all slides:

```text
[mojasmc_showcase id="1"]
```

Display only the first two slides:

```text
[mojasmc_showcase id="1" limit="2"]
```

The `limit` attribute is useful for portfolio overview pages, archive pages, landing pages, and pages that contain multiple showcases.

If the `limit` attribute is not provided, all slides will be displayed.

---

## Recommended Screenshot Workflow

For the best visual result, use full-page screenshots.

### Desktop Screenshots

For desktop screenshots, it is recommended to use the GoFullPage Chrome extension to capture full-length website screenshots.

Long screenshots create smoother scrolling animations inside the desktop mockup.

### Mobile Screenshots

For mobile screenshots, full-page continuous screenshots are recommended as well. Many Samsung devices support long screenshot capture natively. Other devices may require browser tools or third-party applications depending on the operating system.

Recommended workflow:

1. Capture a full-page desktop screenshot.
2. Capture a full-page mobile screenshot.
3. Add both images to the same slide.
4. Keep each desktop and mobile image pair related to the same page or section.
5. Repeat for additional slides.

---

## Built-in Fallback Images

If a slide is missing a desktop or mobile screenshot, the plugin automatically displays a built-in fallback image.

This keeps the showcase layout stable even if one image is not provided.

---

## Global Settings

The plugin includes a global settings page where you can customize the showcase behavior and controls.

Available settings include:

* Arrow color
* Arrow background color
* Arrow hover background color
* Dot color
* Active dot color
* Scroll duration
* Start hold
* End hold
* Autoplay
* Pause on hover
* Device shadow
* Maximum showcase width
* Controls position

---

## Perfect For

* Freelancers
* Agencies
* Portfolio websites
* Product showcases
* Case studies
* UI/UX presentations
* Creative studios
* WordPress developers

---

## Installation

1. Download or clone this repository.
2. Upload the plugin folder to `/wp-content/plugins/`.
3. Activate the plugin from the WordPress admin dashboard.
4. Go to `Showcase > Add New`.
5. Add your desktop and mobile screenshots.
6. Save the showcase.
7. Copy the generated shortcode.
8. Place the shortcode inside any page, post, or builder that supports shortcodes.

---

## FAQ

### Does the plugin support responsive layouts?

Yes. The showcase layout is responsive and adapts to different screen sizes.

### Can I add more than one slide?

Yes. Each showcase can contain multiple slides.

### Do desktop and mobile screenshots need to have the same height?

No. The plugin calculates scrolling distance for each screenshot independently.

### Can I use only desktop screenshots?

Yes. If a mobile screenshot is not provided, the plugin automatically displays a built-in mobile fallback image.

### Can I use only mobile screenshots?

Yes. If a desktop screenshot is not provided, the plugin automatically displays a built-in desktop fallback image.

### Does the plugin require Elementor?

No. The plugin is standalone and works with any WordPress theme or builder that supports shortcodes.

### Can I control autoplay and animation speed?

Yes. Global animation settings are available from the plugin settings panel.

### Can I limit the number of slides shown in a shortcode?

Yes. Use the `limit` attribute.

Example:

```text
[mojasmc_showcase id="1" limit="2"]
```

### Does the plugin lazy load images?

Yes. Images are loaded when the showcase gets close to the viewport, and slide images are progressively loaded.

### Does autoplay continue when the showcase is outside the viewport?

No. The carousel pauses when it is outside the viewport and resumes when it becomes visible again.

### Does the plugin include Persian language files?

Yes. Persian language files are included.

---

## Changelog

### 1.1.0

* Added lazy image loading.
* Added viewport-based carousel activation.
* Added autoplay pause outside viewport.
* Added progressive slide image preloading.
* Added skeleton loading placeholders.
* Added shortcode slide limit attribute.
* Improved performance for pages with multiple showcases.
* Improved Persian language loading with plugin textdomain support.

### 1.0.1

* Added Persian language files.

### 1.0.0

* Initial release.
* Added animated desktop and mobile mockups.
* Added smooth scrolling screenshots.
* Added synchronized carousel slides.
* Added responsive layouts.
* Added global animation settings.
* Added shortcode support.

---

## WordPress Plugin Directory

This plugin is available on WordPress.org:

https://wordpress.org/plugins/mojarad-screenshot-mockup-carousel/

---

## Author

**Alireza Mojarad**

Website: https://mojarad.ir

---

## License

GPL v2 or later.

This plugin is licensed under the GNU General Public License v2.0 or later.
