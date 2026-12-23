# Tekhvet

Corporate website and product catalogue for a manufacturer of feed additives.

![Tekhvet on desktop and mobile](docs/cover.webp)

**My role:** WordPress and Elementor development, front end and back end  
**Stack:** WordPress, Elementor Pro, WooCommerce, ACF, PHP, JavaScript, jQuery, CSS

## What the site does

- **Two-level catalogue.** A visitor picks an animal group, then a product type. The same page shows subcategories or products, loaded with AJAX.
- **Filters built from real data.** Only attributes used in the current category are shown.
- **Built with Elementor.** Pages are edited visually, and the catalogue logic lives in a child theme.
- **Video hero, company history timeline and news.**
- **Language switcher** and a separate mobile layout.

## Preview

![Scrolling through the home page](docs/scroll.webp)

<details>
<summary><b>More pages</b></summary>

**Catalogue**
![Catalogue](docs/catalog.webp)

**Category**
![Category](docs/category.webp)

**Products**
![Products](docs/subcategory.webp)

**Production**
![Production](docs/production.webp)

</details>

### Mobile

![Mobile version](docs/mobile.webp)

## Code

| File | What is inside |
| --- | --- |
| [`techvet-child/functions.php`](techvet-child/functions.php) | AJAX catalogue, filters, category and product cards |
| [`techvet-child/assets/main.js`](techvet-child/assets/main.js) | Filters, tabs, search, language switcher |
| [`techvet-child/style.css`](techvet-child/style.css) | Custom styles |

Only the custom child theme is published. Elementor Pro, the parent theme and the site content are not included. The screenshots show an English version with placeholder contacts.
