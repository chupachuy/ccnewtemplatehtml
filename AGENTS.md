# AGENTS.md - Proyecto Comunicación Científica

## Overview

This is a PHP-based website using Apache/XAMPP. The project uses PHP includes for templating, Bootstrap 5 (CDN), Font Awesome 6 Pro (local), vanilla JavaScript, and custom CSS.

## Project Structure

```
ccnew/
├── index.php              # Main entry point
├── header.php             # Site header with navigation
├── footer.php             # Site footer
├── style.css              # Main stylesheet
├── includes/              # PHP includes
│   ├── sidebar.php
│   └── catalogo-oa.php
├── js/                    # Bootstrap JavaScript (local)
├── images/                # SVG and JPG assets
├── FontAwesome7/          # Font Awesome package
└── fontawesome-pro-6/     # Font Awesome Pro (local)
```

## Build/Lint/Test Commands

### Running the Project

This is a PHP project without a build system. To run:

```bash
# Start XAMPP Apache server, then access via:
http://localhost/ccnew/

# Or use PHP built-in server (from project root):
php -S localhost:8000
```

### Linting

No automated linter is configured. Manual review required:

- PHP: Use PHPStorm or VS Code with PHP Intelephense
- CSS: CSS is written in plain CSS (not SCSS/Sass)
- JS: Vanilla JavaScript (ES6+)

### Testing

No test framework is configured. Manual testing via browser.

## Code Style Guidelines

### General Principles

- Use Spanish for UI text and comments
- Use English for variable/function names
- Keep files simple and readable
- Use Bootstrap utility classes when possible

### PHP

**File Organization:**

- Header files should output complete HTML `<head>` and opening `<body>` tags
- Footer files should close with `</body></html>`
- Use `include()` for reusable components

**Naming Conventions:**

- Files: lowercase with hyphens (e.g., `catalogo-oa.php`)
- Variables: camelCase (e.g., `$userName`, `$articleList`)
- Constants: UPPER_CASE with underscores (e.g., `MAX_UPLOAD_SIZE`)

**Error Handling:**

- Display errors disabled in production
- Use meaningful error messages
- Validate all user inputs

**Example Structure:**

```php
<?php
// Include header first
include('header.php');
?>

<div class="container">
    <!-- Content here -->
</div>

<?php include('footer.php'); ?>
```

### HTML/Bootstrap

- Use Bootstrap 5 classes for layout and styling
- Semantic HTML5 elements (`<header>`, `<nav>`, `<main>`, `<section>`, `<footer>`)
- Accessibility: include `aria-label`, `alt` text, proper heading hierarchy
- Responsive: use Bootstrap breakpoints (`-md`, `-lg`, etc.)

**Example:**

```html
<header class="site-header shadow-sm bg-white">
  <div class="container-fluid px-4">
    <!-- Header content -->
  </div>
</header>
```

### CSS

- Use custom CSS in `style.css` for project-specific styling
- Follow existing naming conventions (lowercase with hyphens for classes)
- Use CSS custom properties for colors if needed
- Group related styles with comments
- Keep specificity low, prefer class selectors over IDs

**Organization:**

```css
/* Typography & Reset */
/* Layout Components */
/* Specific Sections */
/* Responsive Breakpoints */
```

### JavaScript

- Place inline scripts in `<head>` or before `</body>`
- Use vanilla JavaScript (no jQuery)
- Use `const` and `let` instead of `var`
- Use modern ES6+ syntax
- Wrap in DOMContentLoaded event listener

**Example:**

```javascript
document.addEventListener("DOMContentLoaded", function () {
  const element = document.getElementById("elementId");
  if (element) {
    element.addEventListener("click", function () {
      // Handle click
    });
  }
});
```

### Images and Assets

- Use SVG for logos and icons when possible
- Optimize JPG images for web
- Reference assets with relative paths from project root

### Font Awesome

- Font Awesome Pro 6 is installed locally in `fontawesome-pro-6/`
- Use solid, regular, light, and duotone styles as needed
- Reference via local CSS: `fontawesome-pro-6/fontawesome6/pro/css/all.css`

## Working with This Project

1. **Making Changes:** Edit PHP files in root or `includes/`, edit CSS in `style.css`
2. **Testing:** Access via browser, clear cache if needed
3. **Adding New Pages:** Create new PHP file, include header/footer
4. **Adding Dependencies:** Add via CDN in header.php or local in appropriate folder

## Notes

- No npm/build tools required
- No TypeScript
- No testing framework
- Font Awesome Pro license required for production use
