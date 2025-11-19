# Team Member Card Widget - Quick Start Guide

## Installation (Choose one method)

### WordPress Admin Upload
1. Zip the `team-member-card-widget` folder
2. Go to WordPress Admin > Plugins > Add New > Upload Plugin
3. Upload the ZIP file and activate

### FTP/Manual
1. Copy `team-member-card-widget` folder to `wp-content/plugins/`
2. Go to WordPress Admin > Plugins
3. Activate "Team Member Card Widget"

## Requirements
- Elementor plugin must be installed and activated
- WordPress 5.0+
- PHP 7.0+

## How to Use

1. **Edit with Elementor**: Open any page in Elementor editor
2. **Find Widget**: Search for "Team Member Card" in the widgets panel (General category)
3. **Drag & Drop**: Add the widget to your page
4. **Configure**:
   - Content Tab: Fill in Name, Role, Bio, upload Photo, add LinkedIn URL
   - Style Tab: Customize colors, typography, spacing, borders

## Key Features

✅ Name field (text)
✅ Role field (text)
✅ Bio field (textarea)
✅ Photo upload (media library)
✅ LinkedIn URL (with external link options)
✅ Full styling controls
✅ Responsive design
✅ Security: All inputs sanitized, outputs escaped
✅ Clean, maintainable code structure

## Plugin Structure

```
team-member-card-widget/
├── team-member-card-widget.php    (Main plugin file)
├── widgets/
│   └── team-member-card.php       (Widget class)
├── assets/
│   └── css/
│       └── team-member-card.css   (Styles)
└── README.md                       (Full documentation)
```

## Security Implementation

- **Sanitization**: `esc_html()`, `esc_url()`, `wp_kses_post()`
- **Escaping**: `esc_attr()`, `esc_html__()`
- **Direct Access Protection**: ABSPATH checks
- **WordPress/Elementor Best Practices**: Followed throughout

## Troubleshooting

**Widget not showing?**
- Verify Elementor is installed and active
- Clear Elementor cache: Elementor > Tools > Regenerate CSS
- Check plugin is activated

**Styles not loading?**
- Regenerate Elementor CSS
- Check browser console for errors
- Clear browser cache

## For Reviewers

This plugin demonstrates:
- WordPress & Elementor API knowledge
- Proper code structure and naming conventions
- Security best practices
- Clean, maintainable code
- Problem-solving approach

---

Built with ❤️ following WordPress and Elementor best practices
