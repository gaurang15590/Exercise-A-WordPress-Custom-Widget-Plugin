# Code Structure & Implementation Details

## Overview

This plugin follows WordPress and Elementor best practices with a clean, modular structure. Below are key implementation details for reviewers.

## File Structure

```
team-member-card-widget/
│
├── team-member-card-widget.php          # Main plugin initialization
├── widgets/
│   └── team-member-card.php            # Widget implementation
├── assets/
│   └── css/
│       └── team-member-card.css        # Styling
├── README.md                            # Full documentation
└── QUICK-START.md                       # Quick installation guide
```

## Key Implementation Details

### 1. Main Plugin File (team-member-card-widget.php)

**Purpose**: Initializes plugin, checks dependencies, registers widget

**Key Features**:
- Singleton pattern for plugin instance
- Dependency checks (Elementor, PHP version)
- Admin notices for missing requirements
- Widget registration hook
- Style enqueuing

**Security**:
- `ABSPATH` check prevents direct access
- Proper text domain for translations
- Escaped output in admin notices using `esc_html__()`

**Code Highlights**:
```php
// Singleton pattern
private static $_instance = null;
public static function instance() { ... }

// Dependency checks
if ( ! did_action( 'elementor/loaded' ) ) { ... }

// Widget registration
add_action( 'elementor/widgets/register', array( $this, 'register_widgets' ) );
```

### 2. Widget Class (widgets/team-member-card.php)

**Purpose**: Defines the Elementor widget with controls and rendering

**Widget Structure**:
- Extends `\Elementor\Widget_Base`
- Implements required methods: `get_name()`, `get_title()`, `get_icon()`, `get_categories()`
- `register_controls()`: Defines all widget controls
- `render()`: Server-side rendering (for frontend)
- `content_template()`: Client-side rendering (for Elementor editor)

**Controls Implemented**:

1. **Content Controls** (TAB_CONTENT):
   - `member_name` - TEXT control
   - `member_role` - TEXT control
   - `member_bio` - TEXTAREA control
   - `member_photo` - MEDIA control
   - `member_linkedin` - URL control (with external/nofollow options)

2. **Style Controls** (TAB_STYLE):
   - **Card Section**: Background, border, border radius, box shadow, padding
   - **Image Section**: Size, border radius
   - **Name Section**: Color, typography
   - **Role Section**: Color, typography
   - **Bio Section**: Color, typography
   - **LinkedIn Button Section**: Background color, text color, typography

**Security Implementation**:

```php
// Input sanitization
$name = esc_html( $settings['member_name'] );
$role = esc_html( $settings['member_role'] );
$bio = wp_kses_post( wpautop( $settings['member_bio'] ) );
$photo = esc_url( $settings['member_photo']['url'] );
$linkedin = esc_url( $settings['member_linkedin']['url'] );

// Output escaping
<img src="<?php echo $photo; ?>" alt="<?php echo $name; ?>">
<a href="<?php echo $linkedin; ?>" target="<?php echo esc_attr( $target ); ?>">
```

**Why These Sanitization Functions?**:
- `esc_html()`: Removes all HTML tags, safe for plain text
- `esc_url()`: Validates and sanitizes URLs
- `wp_kses_post()`: Allows safe HTML tags (same as post content)
- `wpautop()`: Converts line breaks to `<p>` tags
- `esc_attr()`: Escapes HTML attributes

**Render Method**:
- Retrieves settings using `get_settings_for_display()`
- Sanitizes all inputs
- Checks if values exist before displaying (defensive programming)
- Uses semantic HTML structure
- Includes SVG icon for LinkedIn button

**Content Template Method**:
- JavaScript-based rendering for Elementor editor
- Uses Underscore.js template syntax `<# ... #>`
- Mirrors PHP render logic for consistency

### 3. Stylesheet (assets/css/team-member-card.css)

**Purpose**: Provides default styling with professional appearance

**Features**:
- Clean, modern card design
- Circular profile photo with border
- Hover effects (card lift, shadow increase, border color change)
- LinkedIn button with hover states
- Fully responsive with media queries
- Flexible layout using CSS Flexbox

**Responsive Breakpoints**:
- Desktop: Default styles
- Tablet: 768px and below
- Mobile: 480px and below

**CSS Best Practices**:
- BEM-like naming convention
- Proper specificity (using classes, not IDs)
- Transitions for smooth animations
- Mobile-first considerations

## WordPress & Elementor API Usage

### WordPress APIs Used:

1. **Plugin API**:
   - `add_action()` - Hook into WordPress lifecycle
   - `add_filter()` - (available for extensions)
   - Plugin header comments for WP recognition

2. **Internationalization**:
   - `esc_html__()` - Translatable strings with escaping
   - Text domain: `team-member-card-widget`

3. **Security Functions**:
   - `esc_html()`, `esc_url()`, `esc_attr()`
   - `wp_kses_post()` - Safe HTML sanitization
   - `wpautop()` - Auto-paragraph formatting

4. **Asset Management**:
   - `wp_enqueue_style()` - Proper style enqueuing
   - `plugins_url()` - Correct plugin URL generation

### Elementor APIs Used:

1. **Widget Base Class**:
   - `\Elementor\Widget_Base` - Foundation for all widgets

2. **Controls**:
   - `\Elementor\Controls_Manager` - Access to all control types
   - TEXT, TEXTAREA, MEDIA, URL controls
   - COLOR, DIMENSIONS, SLIDER controls
   - GROUP controls (Typography, Border, Box Shadow)

3. **Control Sections**:
   - `start_controls_section()` / `end_controls_section()`
   - TAB_CONTENT and TAB_STYLE tabs

4. **Helper Functions**:
   - `\Elementor\Utils::get_placeholder_image_src()` - Default placeholder

5. **Widget Registration**:
   - `elementor/widgets/register` action hook
   - `$widgets_manager->register()` method

## Code Quality & Best Practices

### Naming Conventions:
- **Classes**: PascalCase (`Team_Member_Card_Widget`)
- **Functions/Methods**: snake_case (`register_widgets()`)
- **Variables**: snake_case (`$member_name`)
- **CSS Classes**: kebab-case (`team-member-card`)
- **Constants**: UPPER_SNAKE_CASE (`MINIMUM_PHP_VERSION`)

### Code Structure:
- Single Responsibility Principle (each file/class has one purpose)
- DRY (Don't Repeat Yourself)
- Defensive programming (check before using)
- Comprehensive inline documentation
- PHPDoc comments for all classes and methods

### WordPress Coding Standards:
- Proper indentation (tabs for PHP)
- Space after control structures
- Yoda conditions for comparisons: `if ( ! empty( $value ) )`
- Array syntax: `array()` (WP standard, though `[]` is PHP 5.4+)

### Security Considerations:
- **Never trust user input**: All inputs sanitized
- **Escape output**: All outputs escaped based on context
- **Validate URLs**: Using `esc_url()`
- **Prevent direct access**: ABSPATH checks
- **Safe HTML**: Using `wp_kses_post()` for bio content

## Extensibility & Maintainability

### Easy to Extend:
- Add new controls in `register_controls()` method
- Modify rendering in `render()` method
- Add new style options in style sections
- Override CSS with theme styles

### Maintainable Code:
- Clear separation of concerns
- Well-commented code
- Logical file organization
- Consistent naming
- Follows established patterns

## Testing Checklist

- [ ] Plugin activates without errors
- [ ] Widget appears in Elementor panel
- [ ] All controls work correctly
- [ ] Image upload functions properly
- [ ] LinkedIn link opens correctly (external/nofollow work)
- [ ] Styling controls affect display
- [ ] Responsive design works on mobile
- [ ] No console errors
- [ ] Proper HTML output (validate)
- [ ] Security: XSS prevention verified

## Performance Considerations

- **Minimal Dependencies**: Only requires Elementor
- **CSS Only**: No JavaScript on frontend (fast loading)
- **Inline SVG**: LinkedIn icon embedded (no extra HTTP request)
- **Efficient Hooks**: Only necessary hooks used
- **Conditional Loading**: Styles only loaded when needed

## Browser Compatibility

- Modern browsers (Chrome, Firefox, Safari, Edge)
- CSS3 features used (transitions, flexbox, box-shadow)
- Graceful degradation for older browsers

---

This implementation demonstrates professional WordPress plugin development with attention to:
- Security
- Performance
- Maintainability
- User Experience
- Code Quality
- Best Practices
