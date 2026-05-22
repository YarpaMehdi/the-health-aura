# Reta - Custom WooCommerce WordPress Theme

Reta is a custom WordPress theme built specifically for WooCommerce, styled using Tailwind CSS for a modern, responsive, and performance-optimized e-commerce experience.

## Tech Stack
* **Core:** WordPress, PHP
* **E-Commerce:** WooCommerce integration and template overrides
* **Styling:** Tailwind CSS (v3)
* **Build Tooling:** Node.js, npm, Tailwind CLI

---

## Getting Started

### Prerequisites
Make sure you have the following installed locally:
* [Node.js](https://nodejs.org/) (LTS version recommended)
* An active WordPress local development environment (e.g., Local by WP Engine, DevKinsta, or Docker/XAMPP)

### Installation
1. Clone or download this theme into your WordPress directory:
   ```bash
   cd wp-content/themes/reta
   ```
2. Install the frontend dependencies:
   ```bash
   npm install
   ```

---

## Development & Build Scripts

This theme uses Tailwind CLI to compile assets. You can run the following scripts from the theme root:

### Start Tailwind Watcher (Development)
Listens to changes in your templates and recompiles the CSS automatically:
```bash
npm run watch
```

### Build for Production
Compiles and minifies the CSS stylesheet:
```bash
npm run build
```

---

## Directory Structure
* `/assets` - CSS inputs/outputs, JavaScript files, and theme images.
  * `/assets/css/input.css` - Tailwind directive entry point.
  * `/assets/css/style.css` - Compiled and minified Tailwind stylesheet.
* `/inc` - Custom PHP helper functions, enqueue scripts, and WooCommerce overrides.
* `/woocommerce` - Customized WooCommerce template override files.
* `functions.php` - Theme configuration, setup, and dependency loading.
* `style.css` - Theme header file containing WordPress metadata.
