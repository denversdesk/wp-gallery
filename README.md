# AMK Media Gallery - WordPress Elementor Plugin

A powerful WordPress Elementor plugin for creating interactive media galleries with images and YouTube videos. Features a beautiful lightbox with slide animations, thumbnail navigation, and responsive design.

![Gallery Demo](screen.png)

## Features

✨ **Mixed Media Support**
- Upload images via WordPress Media Library
- Embed YouTube videos with automatic thumbnail extraction
- Supports multiple YouTube URL formats

🎨 **Beautiful Lightbox**
- Smooth slide animations between items
- Thumbnail navigation strip
- Info panel with descriptions and copyright
- Keyboard navigation support
- Responsive design for all devices

⚙️ **Elementor Integration**
- Easy-to-use repeater interface
- Conditional controls based on media type
- Responsive column controls
- Customizable gap spacing

## Requirements

- WordPress 5.0 or higher
- Elementor 3.0 or higher
- PHP 7.0 or higher

## Installation

### Method 1: Upload via WordPress Admin

1. Download the plugin folder
2. Compress the `AMK Gallery` folder into a ZIP file
3. Go to **WordPress Admin → Plugins → Add New → Upload Plugin**
4. Choose the ZIP file and click **Install Now**
5. Activate the plugin

### Method 2: Manual Installation

1. Download the plugin folder
2. Upload the entire `AMK Gallery` folder to `/wp-content/plugins/`
3. Go to **WordPress Admin → Plugins**
4. Find "AMK Media Gallery" and click **Activate**

## Usage

### Adding the Widget to a Page

1. Edit a page with **Elementor**
2. Search for **"AMK Media Gallery"** in the widgets panel
3. Drag the widget to your desired location

### Adding Gallery Items

The widget uses Elementor's repeater control to manage gallery items:

#### Adding an Image

1. Click **Add Item**
2. Set **Media Type** to **Image**
3. Click **Choose Image** to open WordPress Media Library
4. Select your image
5. Fill in:
   - **Title**: The image title
   - **Description**: A detailed description
   - **Copyright**: Photo credit or copyright text

#### Adding a YouTube Video

1. Click **Add Item**
2. Set **Media Type** to **YouTube Video**
3. Paste the YouTube URL in **YouTube Video URL**
4. Fill in:
   - **Title**: The video title
   - **Description**: A detailed description
   - **Copyright**: Video credit or copyright text

### Supported YouTube URL Formats

The plugin automatically extracts video IDs from various YouTube URL formats:

- `https://www.youtube.com/watch?v=VIDEO_ID`
- `https://www.youtube.com/embed/VIDEO_ID`
- `https://youtu.be/VIDEO_ID`
- `https://www.youtube.com/watch?v=VIDEO_ID&other=params`
- `https://www.youtube.com/embed/VIDEO_ID?si=other_data`

The system automatically ignores unnecessary query parameters and extracts the correct video ID.

## Lightbox Features

### Navigation

- **Click** on any gallery item to open the lightbox
- **Arrow keys** (← →) to navigate between items
- **Escape key** to close the lightbox
- **Prev/Next buttons** for mouse navigation
- **Thumbnail strip** at the bottom for quick access

### Info Panel

- Click the **info icon** (ⓘ) to toggle the description panel
- View title, full description, and copyright information
- Click the **X** or the info icon again to hide

### Video Playback

- YouTube videos automatically play when opened in the lightbox
- Videos stop when navigating to another item or closing the lightbox
- High-quality video thumbnails are automatically generated

## Customization

### Style Settings

In the Elementor panel, you can customize:

- **Columns**: Set different column counts for desktop, tablet, and mobile
- **Gap**: Adjust spacing between gallery items

### Advanced Styling

For developers, you can override styles by targeting these CSS classes:

- `.amk-gallery-grid` - Gallery grid container
- `.amk-gallery-item` - Individual gallery items
- `.amk-lightbox` - Lightbox overlay
- `.amk-overlay` - Hover overlay (custom color: rgba(99, 38, 0, 0.8))

## Screenshots

### Repeater Interface
The plugin provides an intuitive repeater interface where you can add unlimited gallery items:

![Repeater Interface](Gallery%20Item%20Repeater.png)

Each item can be configured as either an image or YouTube video with all necessary fields.

## Technical Details

### YouTube Thumbnail Generation

The plugin uses YouTube's thumbnail API to automatically generate high-quality thumbnails:
```
https://img.youtube.com/vi/VIDEO_ID/maxresdefault.jpg
```

### File Structure

```
AMK Gallery/
├── amk-media-gallery.php          # Main plugin file
├── widgets/
│   └── class-amk-gallery-widget.php # Elementor widget class
├── assets/
│   ├── css/
│   │   └── gallery-style.css       # Gallery styles
│   └── js/
│       └── gallery-script.js       # Lightbox functionality
├── README.md                        # This file
└── LICENSE                          # License file
```

## Browser Compatibility

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers (iOS Safari, Chrome Mobile)

## Support

For issues or feature requests, please contact the support team.

## Credits

Developed by **Action Aid**
Icons by **Google Material Icons**

## License

This plugin is licensed under the GPL v2 or later.

---

**Version**: 1.0.0  
**Last Updated**: January 2026
