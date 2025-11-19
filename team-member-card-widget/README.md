# Team Member Card Widget for Elementor

A custom WordPress plugin that adds a professional Team Member Card widget to Elementor, allowing you to showcase your team members with photos, roles, bios, and LinkedIn profiles.

## 📋 Features

- **Custom Elementor Widget**: Fully integrated with Elementor's drag-and-drop interface
- **Comprehensive Controls**:
  - Name field (text input)
  - Role field (text input)
  - Bio field (textarea with WYSIWYG)
  - Photo upload (media library integration)
  - LinkedIn URL field (with external link options)
- **Advanced Styling Options**:
  - Card background, border, shadow, and padding controls
  - Image size and border radius customization
  - Typography controls for name, role, and bio
  - LinkedIn button color customization
- **Responsive Design**: Mobile-friendly and adapts to all screen sizes
- **Security Best Practices**: All inputs sanitized and outputs escaped
- **Clean Code**: Well-documented, following WordPress and Elementor coding standards

## 🔧 Requirements

- WordPress 5.0 or higher
- PHP 7.0 or higher
- Elementor 3.0.0 or higher (free version)

## 📦 Installation

### Method 1: Upload via WordPress Admin

1. Download the plugin folder as a ZIP file
2. Log in to your WordPress admin dashboard
3. Navigate to **Plugins > Add New**
4. Click **Upload Plugin** button at the top
5. Choose the `team-member-card-widget.zip` file
6. Click **Install Now**
7. After installation, click **Activate Plugin**

### Method 2: Manual Installation via FTP

1. Download the plugin folder
2. Extract the ZIP file
3. Upload the `team-member-card-widget` folder to `/wp-content/plugins/` directory via FTP
4. Log in to WordPress admin dashboard
5. Navigate to **Plugins**
6. Find **Team Member Card Widget** and click **Activate**

### Method 3: Direct Folder Copy (for development)

1. Copy the entire `team-member-card-widget` folder
2. Paste it into your WordPress installation at: `wp-content/plugins/`
3. Go to WordPress admin > Plugins
4. Activate **Team Member Card Widget**

## 🚀 Usage

### Adding the Widget to a Page

1. Edit any page/post with **Elementor**
2. In the left sidebar, search for **"Team Member Card"**
3. Drag the widget onto your page
4. The widget will appear in the **General** category

### Configuring the Widget

#### Content Tab

1. **Name**: Enter the team member's full name
2. **Role**: Enter their job title or role
3. **Bio**: Add a description or biography (supports paragraph formatting)
4. **Photo**: Click to upload or select an image from the media library
5. **LinkedIn URL**: Enter the LinkedIn profile URL
   - Toggle "Open in new window" if desired
   - Toggle "Add nofollow" for SEO purposes

#### Style Tab

Customize the appearance with these options:

- **Card**: Background color, border, border radius, box shadow, padding
- **Image**: Size and border radius
- **Name**: Color and typography
- **Role**: Color and typography
- **Bio**: Color and typography
- **LinkedIn Button**: Background color, text color, and typography

## 🎨 Customization

### CSS Customization

The plugin includes a default stylesheet at:
```
/assets/css/team-member-card.css
```

You can override styles in your theme's CSS file using these classes:

- `.team-member-card` - Main card container
- `.team-member-photo` - Photo wrapper
- `.team-member-photo img` - Photo image
- `.team-member-content` - Content wrapper
- `.team-member-name` - Name heading
- `.team-member-role` - Role text
- `.team-member-bio` - Bio text
- `.team-member-linkedin` - LinkedIn button

### Example Custom CSS

```css
.team-member-card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: #ffffff;
}

.team-member-name {
    color: #ffffff;
}
```

## 🔒 Security Features

This plugin implements WordPress security best practices:

- **Input Sanitization**: All user inputs are sanitized using WordPress functions
  - `esc_html()` for text fields
  - `esc_url()` for URLs
  - `wp_kses_post()` for bio content
- **Output Escaping**: All outputs are properly escaped
  - `esc_attr()` for HTML attributes
  - `esc_html__()` for translatable strings
- **Nonce Verification**: WordPress handles nonce verification through Elementor
- **Direct Access Prevention**: Files cannot be accessed directly (ABSPATH check)

## 📝 Code Structure

```
team-member-card-widget/
├── assets/
│   └── css/
│       └── team-member-card.css
├── widgets/
│   └── team-member-card.php
├── team-member-card-widget.php
└── README.md
```

### File Descriptions

- **team-member-card-widget.php**: Main plugin file with initialization, dependency checks, and widget registration
- **widgets/team-member-card.php**: Widget class with controls and render methods
- **assets/css/team-member-card.css**: Default styling for the widget

## 🐛 Troubleshooting

### Widget Not Appearing in Elementor

1. Ensure Elementor is installed and activated
2. Check that the plugin is activated in WordPress admin
3. Clear Elementor cache: **Elementor > Tools > Regenerate CSS**
4. Clear browser cache

### Styles Not Loading

1. Regenerate Elementor CSS files
2. Check browser console for 404 errors
3. Verify file permissions on the assets folder

### Admin Notices

The plugin will show notices if:
- Elementor is not installed
- Elementor version is below 3.0.0
- PHP version is below 7.0

## 🎬 Demo

The widget creates a professional card layout featuring:
- Circular profile photo at the top
- Name displayed prominently
- Role in uppercase with letter spacing
- Bio with paragraph formatting
- LinkedIn button with icon
- Hover effects for enhanced interactivity
- Fully responsive design

## 🛠 Development

### Built With

- WordPress Plugin API
- Elementor Widget API
- PHP 7.0+
- Modern CSS3

### Coding Standards

- Follows WordPress Coding Standards
- Follows Elementor Widget Development Guidelines
- PSR-4 autoloading compatible structure
- Comprehensive inline documentation

## 📄 License

This plugin is licensed under GPL v2 or later.

## 👤 Author

**Your Name**
- Website: https://yourwebsite.com

## 🤝 Contributing

This is a demonstration project created for a technical assessment. 

## 📞 Support

For issues or questions about this plugin, please refer to the screen recording demonstration or contact the developer.

## ✅ Changelog

### Version 1.0.0
- Initial release
- Team Member Card widget with all core features
- Full Elementor integration
- Responsive design
- Security implementations
- Style customization options

## 📸 Screenshots

(Screenshots would typically be included here showing:)
1. Widget in Elementor panel
2. Content controls interface
3. Style controls interface
4. Front-end display example
5. Responsive display on mobile

---

**Note**: This plugin requires Elementor to be installed and activated. It will not function without Elementor.
