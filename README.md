# doku-browser

A lightweight PHP documentation browser with a cyberpunk-styled topbar.
Auto-discovers HTML files from the `docs/` folder and displays them in an iframe —
no page reloads, no dependencies, no build step.

## Usage

```bash
# Clone
git clone https://github.com/djoxer/doku-browser.git
cd doku-browser

# Add your HTML docs
mkdir docs
cp your-documentation.html docs/

# Start
php -S localhost:8080
```

Open `http://localhost:8080` in your browser.

## Features

- Auto-scans `docs/` for `.html` files
- Dropdown navigation with doc count
- Iframe viewer — stays on one page
- Works on USB stick, IIS, Apache, Hetzner — no config needed

## Requirements

- PHP 7.4+ (built-in server or any web server with PHP)

## Author

Djoxer <djoxer@pm.me>
