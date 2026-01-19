# WooCommerce Sliding Panel - Modern 2026 Edition

A modern, mobile-responsive WooCommerce sliding panel plugin with glassmorphism design, built with cutting-edge web technologies.

## ✨ Version 2.0.0 - Major Modernization Update

This version represents a complete modernization of the plugin, bringing it to 2026 standards with improved performance, accessibility, and user experience.

---

## 🎨 2026 UI/UX Features

### Glassmorphism Design
- **Modern blur effects** with `backdrop-filter` for frosted glass appearance
- **Semi-transparent panels** with sophisticated layering
- **Smooth animations** using modern CSS transitions and keyframes
- **Dark mode support** via `prefers-color-scheme` media query

### Mobile-First Responsive Design
- **Bottom sheet UI** on mobile devices (slides up from bottom)
- **Swipe gestures** - Swipe down (mobile) or right (desktop) to close
- **Touch-friendly** interaction areas with 44px minimum touch targets
- **Adaptive layouts** from 320px to 4K displays

### Modern Animations
- **Smooth spring animations** using cubic-bezier easing
- **Micro-interactions** on hover and focus states
- **Pulsing icon** on trigger button for attention
- **Gradient shifting** on button hover
- **Reduced motion support** for accessibility

### Advanced CSS Features
- **CSS Variables** for dynamic theming
- **Custom properties** for easy color customization
- **Modern scrollbar styling** with smooth hover effects
- **High contrast mode** support
- **Container-based responsive design**

---

## 🚀 Technical Modernizations

### Frontend (JavaScript)

#### No jQuery Dependency
- ✅ Converted from jQuery to **vanilla ES6+ JavaScript**
- ✅ ES6 Classes with proper encapsulation
- ✅ Modern DOM APIs (`querySelector`, `classList`, etc.)
- ✅ Arrow functions and template literals
- ✅ Optional chaining (`?.`) for safer code
- ✅ Event delegation for better performance

#### Advanced Features
- **Web Animations API** ready structure
- **Passive event listeners** for better scroll performance
- **RequestAnimationFrame** for smooth animations
- **CustomEvents** for developer hooks
- **Singleton pattern** with global instance

#### Code Example
```javascript
class SlidingPanel {
    constructor() {
        this.panel = document.getElementById('sliding-panel');
        this.init();
    }

    open() {
        this.panel.classList.add('active');
        this.panel?.setAttribute('aria-hidden', 'false');
        this.dispatchEvent('slidingPanelOpened');
    }
}
```

### Backend (PHP)

#### Modern PHP 8.0+ Features
- ✅ **Strict type declarations** (`declare(strict_types=1)`)
- ✅ **Namespaces** (`WooCommerce\SlidingPanel`)
- ✅ **Type hints** on all methods (return types, parameter types)
- ✅ **Named arguments** in function calls
- ✅ **Null-safe operator** (`?self`)
- ✅ **Constructor property promotion**
- ✅ **Arrow functions** for concise callbacks
- ✅ **Match expressions** ready structure

#### Modern Patterns
- **Singleton pattern** for plugin instance
- **Dependency injection** ready
- **REST API endpoints** (`/wp-json/sliding-panel/v1/`)
- **Constants** for configuration values
- **Private methods** for better encapsulation

#### Code Example
```php
class SlidingPanelPlugin {
    private static ?self $instance = null;

    public static function getInstance(): self {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function saveSettings(): void {
        check_ajax_referer('sliding_panel_nonce', 'nonce');
        // Modern sanitization and validation
    }
}
```

### CSS Architecture

#### CSS Variables (Custom Properties)
```css
:root {
    --sp-primary-gradient-start: #da2e49;
    --sp-primary-gradient-end: #1d4ed8;
    --sp-glass-bg: rgba(255, 255, 255, 0.85);
    --sp-transition-base: 300ms cubic-bezier(0.4, 0, 0.2, 1);
}
```

#### Modern Layout
- **Flexbox** for component layouts
- **CSS Grid** ready structure
- **Logical properties** preparation
- **Modern units** (rem, vh, vw)
- **Clamp()** for fluid typography (ready)

#### Dark Mode
```css
@media (prefers-color-scheme: dark) {
    :root {
        --sp-glass-bg: rgba(17, 24, 39, 0.9);
        --sp-text-primary: #f9fafb;
    }
}
```

---

## ♿ Accessibility Improvements

### WCAG 2.1 Level AA Compliant

#### ARIA Attributes
- `role="dialog"` on panel
- `aria-modal="true"` for modal behavior
- `aria-labelledby` connecting title to panel
- `aria-expanded` on trigger button
- `aria-hidden` on SVG icons
- `aria-label` on interactive elements

#### Keyboard Navigation
- ✅ **Tab/Shift+Tab** - Navigate through focusable elements
- ✅ **Escape** - Close panel
- ✅ **Focus trap** - Keeps focus within panel when open
- ✅ **Focus restoration** - Returns focus to trigger on close
- ✅ **Visible focus indicators**

#### Screen Reader Support
- Semantic HTML5 elements (`<nav>`, `<aside>`, `<header>`)
- Descriptive ARIA labels
- Proper heading hierarchy
- Status announcements with `role="status"`

#### Reduced Motion
```css
@media (prefers-reduced-motion: reduce) {
    * {
        animation-duration: 0.01ms !important;
        transition-duration: 0.01ms !important;
    }
}
```

---

## 📱 Mobile Optimizations

### Bottom Sheet Design
On mobile devices (≤768px), the panel transforms into a bottom sheet:
- Slides up from bottom instead of from side
- Swipe indicator at top
- 90vh height for comfortable viewing
- Swipe down to close gesture

### Touch Gestures
- **Swipe threshold**: 30% of panel width/height
- **Continuous feedback** with opacity and transform
- **Snap-back animation** if threshold not met
- **Passive touch listeners** for smooth scrolling

### Responsive Breakpoints
- **480px** - Small mobile (iPhone SE)
- **640px** - Mobile (iPhone 12)
- **768px** - Tablet (iPad)
- **1024px+** - Desktop

---

## 🔌 REST API Endpoints

### Get Categories
```
GET /wp-json/sliding-panel/v1/categories
```
Returns all WooCommerce product categories with URLs.

### Get Settings
```
GET /wp-json/sliding-panel/v1/settings
```
Returns current panel configuration.

### Example Response
```json
{
    "message": "Shop by Category",
    "buttons": [
        {
            "name": "Clothing",
            "category_slug": "clothing",
            "category_name": "Clothing"
        }
    ],
    "colors": {
        "primary": "#da2e49",
        "secondary": "#1d4ed8"
    }
}
```

---

## 🎯 Performance Optimizations

### Frontend
- **No jQuery** - Reduces bundle size by ~87KB
- **Deferred loading** - Scripts load with `defer` strategy
- **Passive listeners** - Improves scroll performance
- **CSS containment** ready
- **Will-change hints** on animated elements
- **GPU acceleration** via transforms

### Backend
- **Type safety** prevents runtime errors
- **Singleton pattern** prevents duplicate instances
- **Option caching** via WordPress transients (ready)
- **Efficient queries** with proper WP_Query usage

---

## 🛠️ Installation

1. Upload the plugin folder to `/wp-content/plugins/`
2. Activate through the 'Plugins' menu in WordPress
3. Configure via Settings > Sliding Panel
4. Add your WooCommerce categories
5. Customize colors and messages

---

## ⚙️ Configuration

### Admin Panel
Navigate to **Settings > Sliding Panel** to configure:

1. **Custom Message**: Button text (e.g., "Shop by Category")
2. **Gradient Colors**: Two colors for the gradient effect
3. **Category Buttons**: Add/remove category buttons

### CSS Customization
Override CSS variables in your theme:

```css
:root {
    --sp-primary-gradient-start: #your-color;
    --sp-primary-gradient-end: #your-color;
    --sp-radius-lg: 1.5rem;
}
```

---

## 🎨 Design System

### Colors
- **Primary Gradient**: `#da2e49` → `#1d4ed8`
- **Glass Background**: `rgba(255, 255, 255, 0.85)`
- **Overlay**: `rgba(0, 0, 0, 0.6)` with blur

### Spacing Scale
- `--sp-spacing-xs`: 0.5rem (8px)
- `--sp-spacing-sm`: 0.75rem (12px)
- `--sp-spacing-md`: 1rem (16px)
- `--sp-spacing-lg`: 1.5rem (24px)
- `--sp-spacing-xl`: 2rem (32px)

### Border Radius
- `--sp-radius-sm`: 0.5rem (8px)
- `--sp-radius-md`: 0.75rem (12px)
- `--sp-radius-lg`: 1rem (16px)
- `--sp-radius-xl`: 1.5rem (24px)

### Typography
- **Font Family**: System font stack (-apple-system, BlinkMacSystemFont, Segoe UI, Roboto)
- **Base Size**: 16px (1rem)
- **Heading**: 1.25rem (20px) - Bold
- **Body**: 0.9375rem (15px) - Regular

---

## 🔧 Developer Hooks

### JavaScript Events

```javascript
// Listen to panel opened
document.addEventListener('slidingPanelOpened', (e) => {
    console.log('Panel opened', e.detail.panel);
});

// Listen to panel closed
document.addEventListener('slidingPanelClosed', (e) => {
    console.log('Panel closed', e.detail.panel);
});

// Access panel instance
window.slidingPanel.open();
window.slidingPanel.close();
```

### PHP Filters (Coming Soon)
```php
// Customize button output
add_filter('sliding_panel_button_html', function($html, $button) {
    return $html;
}, 10, 2);
```

---

## 📦 File Structure

```
Woocommerce-Slide-Panel/
├── sliding-panel-plugin.php       # Main plugin file (PHP 8.0+)
├── README.md                       # This file
├── LICENSE                         # GPL v2 License
├── assets/
│   ├── css/
│   │   ├── frontend.css           # Modern CSS with variables
│   │   └── admin.css              # Admin panel styles
│   └── js/
│       ├── frontend.js            # Vanilla ES6+ JavaScript
│       └── admin.js               # Admin panel logic
├── templates/
│   ├── frontend-panel.php         # Frontend template (ARIA)
│   └── admin-page.php             # Admin settings page
└── languages/
    └── sliding-panel.pot          # Translation template
```

---

## 🌐 Browser Support

- ✅ Chrome 90+ (2021+)
- ✅ Firefox 88+ (2021+)
- ✅ Safari 14+ (2020+)
- ✅ Edge 90+ (2021+)
- ✅ Mobile Safari iOS 14+
- ✅ Chrome Android 90+

### Graceful Degradation
- Backdrop filter fallback for older browsers
- CSS Grid fallback to Flexbox
- Modern JS features transpilable if needed

---

## 🔒 Security

- ✅ **Nonce verification** on all AJAX requests
- ✅ **Capability checks** for admin functions
- ✅ **Input sanitization** with WordPress functions
- ✅ **Output escaping** preventing XSS
- ✅ **Type safety** preventing type juggling attacks
- ✅ **CSRF protection** built-in

---

## 📄 Requirements

- **WordPress**: 6.0 or higher
- **PHP**: 8.0 or higher
- **WooCommerce**: 7.0 or higher
- **Browser**: Modern browser with CSS Grid & ES6 support

---

## 🚀 What's New in 2.0.0

### Frontend
- ✅ Converted jQuery to Vanilla JavaScript ES6+
- ✅ Glassmorphism UI design
- ✅ Mobile bottom sheet on devices ≤768px
- ✅ Touch gestures (swipe to close)
- ✅ Dark mode support
- ✅ CSS Variables for theming
- ✅ ARIA labels and accessibility improvements
- ✅ Smooth spring animations
- ✅ Reduced motion support

### Backend
- ✅ PHP 8.0+ with strict types
- ✅ Namespaced code
- ✅ Type hints on all methods
- ✅ Singleton pattern
- ✅ REST API endpoints
- ✅ Modern WordPress coding standards
- ✅ Better error handling
- ✅ Improved security

### Performance
- ✅ Removed jQuery dependency (-87KB)
- ✅ Deferred script loading
- ✅ Passive event listeners
- ✅ GPU-accelerated animations
- ✅ Optimized repaints/reflows

---

## 📝 License

GPL v2 or later

---

## 👨‍💻 Contributing

Contributions are welcome! Please follow WordPress coding standards and ensure all code is properly documented.

---

## 🐛 Bug Reports

Please report bugs via GitHub Issues with:
1. WordPress version
2. WooCommerce version
3. PHP version
4. Browser and OS
5. Steps to reproduce

---

## 📧 Support

For support, please visit the WordPress.org support forums or create an issue on GitHub.

---

**Made with ❤️ for the WordPress community**

*Last Updated: January 2026*
