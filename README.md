# SuPWR Interactive Media Gallery

A polished, responsive, and fully interactive media gallery component built with **HTML5**, **Tailwind CSS**, and **Vanilla JavaScript**. This gallery is designed to showcase high-quality images and videos with a premium user experience, featuring smooth transitions, touch-friendly navigation, and a dynamic lightbox.

## 🌟 Features

-   **Responsive Grid Layout**: Adaptive grid that looks great on mobile, tablet, and desktop.
-   **Interactive Lightbox**:
    -   **Fade & Slide Animations**: Smooth fade-in/out for the modal and directional slide transitions for navigation.
    -   **Video Support**: Native support for YouTube embeds.
    -   **Keyboard Navigation**: Arrow keys to navigate, Escape to close.
    -   **Touch Friendly**: Large touch targets for buttons.
-   **Rich Content Overlays**:
    -   **Hover Effects**: Custom dark brown overlays with text truncation on the grid.
    -   **Details Panel**: Toggleable slide-up panel in the lightbox showing full descriptions and credits.
-   **Smart Thumbnails**:
    -   **Active State**: The current item is highlighted with a larger scale and thick orange border.
    -   **Auto-Scroll**: The thumbnail strip automatically scrolls to keep the active item in view.
-   **Theme Support**: Built-in support for Dark styling (via Tailwind dark mode).

## 🚀 Setup & Usage

1.  **Dependencies**: The project uses [Tailwind CSS](https://tailwindcss.com/) via CDN for styling and [Google Fonts](https://fonts.google.com/) (Playfair Display, Roboto, Material Icons). No build step is required.
    ```html
    <script src="https://cdn.tailwindcss.com?plugins=forms,typography"></script>
    <link href="https://fonts.googleapis.com/css2?..." rel="stylesheet" />
    ```
2.  **Run**: Simply open `code.html` in any modern web browser.

## 🛠️ Configuration & Data Attributes

The gallery relies on `data-*` attributes on the `.gallery-item` elements to populate the lightbox content dynamically.

### Structure
```html
<div class="gallery-item ..."
     data-type="image" 
     data-src="URL_TO_FULL_MEDIA"
     data-thumb="URL_TO_THUMBNAIL"
     data-title="Title Text"
     data-subtitle="Subtitle Text"
     data-desc="Full Description Text..."
     data-credit="Photo Credit">
    <!-- Grid Thumbnail Image -->
    <img src="..." alt="..." />
    <!-- Hover Overlay -->
    <div class="overlay ...">...</div>
</div>
```

### Attributes Guide

| Attribute      | Description                                | Example Value |
| :---           | :---                                       | :--- |
| `data-type`    | Content type. Supports `image` or `video`. | `"image"`, `"video"` |
| `data-src`     | Source URL for the lightbox. <br>For images: Direct image link.<br>For videos: YouTube Embed URL (e.g., `.../embed/ID?autoplay=1`). | `"https://.../image.jpg"` |
| `data-thumb`   | URL for the small thumbnail in the bottom strip. | `"https://.../thumb.jpg"` |
| `data-title`   | Main title shown in the lightbox. | `"Study Circle"` |
| `data-subtitle`| Subtitle (used for context). | `"Karachi, Pakistan"` |
| `data-desc`    | Full description text. Shown in the info panel. | `"Members of the..."` |
| `data-credit`  | Media credit/source. | `"Photo by..."` |

## 🎨 Styling

### Tailwind Configuration
The custom color palette is defined in the Tailwind config script within `code.html`:
-   `primary`: `#FF914D` (Orange)
-   `surface-dark`: `#1E1E1E` (Dark Grey for info panel)
-   `overlay-dark`: `rgba(0, 0, 0, 0.85)`

### Custom CSS
Specific overrides are added in the `<style>` block:
-   **Thumbnails**: Custom scrollbar styling for a sleek look.
-   **Overlay Color**: `rgba(99, 38, 0, 0.8)` (Dark Brown) on hover.
    ```css
    .bg-primary\/80 {
        background-color: rgba(99, 38, 0, 0.8) !important;
    }
    ```
-   **Line Clamp**: Webkit box utilities to truncate long text on grid overlays.

## 💻 JavaScript Logic

The script handles all interaction logic:

1.  **State Management**:
    -   `currentIndex`: Tracks the active gallery item.
    -   `isDescVisible`: Toggles the description panel visibility (Default: `false`).

2.  **`openLightbox(index)`**:
    -   Fades in the modal (`opacity-0` -> `opacity-100`).
    -   Calls `updateLightboxContent('none')`.
    -   Initializes thumbnails.

3.  **`updateLightboxContent(direction)`**:
    -   **Directional Slides**: Accepts `'next'`, `'prev'`, or `'none'`.
    -   Uses CSS transforms (`translate-x-full`) to animate the current image out and the new one in from the correct side.
    -   Updates DOM content (Title, Desc, Src) during the transition (when hidden) to ensure smooth replacement.

4.  **`initThumbnails()`**:
    -   Generates the thumbnail strip dynamically using `data-thumb`.
    -   **Styling**:
        -   **Active**: `border-4 border-primary opacity-100 scale-110 z-10`.
        -   **Inactive**: `border border-primary opacity-50`.
        -   **Hover**: Transforms to match active style.

## 🤝 Credits

-   **Design**: SuPWR / Action Aid
-   **Icons**: Google Material Icons
-   **Photos/Content**: SuPWR Public Archive
