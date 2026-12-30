[README.md](https://github.com/user-attachments/files/37008133/README.md)
# Talal Fantasy

An anime- and manga-inspired print-on-demand storefront built with **Laravel 13**, **Filament 5**, and **Tailwind CSS 4**. Customers can browse products, choose available variants, add artwork, preview print placement, and submit orders with cash on delivery across Morocco.

<p>
  <a href="https://www.php.net/"><img src="https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php&logoColor=white" alt="PHP 8.3 or newer"></a>
  <a href="https://laravel.com/"><img src="https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white" alt="Laravel 13"></a>
  <a href="https://filamentphp.com/"><img src="https://img.shields.io/badge/Filament-5-F59E0B" alt="Filament 5"></a>
  <a href="https://tailwindcss.com/"><img src="https://img.shields.io/badge/Tailwind_CSS-4-06B6D4?logo=tailwindcss&logoColor=white" alt="Tailwind CSS 4"></a>
  <a href="https://vite.dev/"><img src="https://img.shields.io/badge/Vite-8-646CFF?logo=vite&logoColor=white" alt="Vite 8"></a>
  <a href="LICENSE"><img src="https://img.shields.io/badge/License-MIT-green.svg" alt="MIT License"></a>
</p>

## Overview

Talal Fantasy is a print-on-demand storefront for anime- and manga-inspired apparel and accessories. The storefront is implemented as a Laravel application with server-rendered views and a Filament administration panel.

The product flow lets a customer select a product variant, choose an approved sample design or upload their own artwork, adjust the print preview, and add the configured item to a session-based cart. The checkout form collects delivery details and creates an order record.

The repository includes seeded product variants and sample designs for local development. The default database configuration in `.env.example` uses SQLite.

**Repository:** [github.com/zlatan-dev10/Talal-Fantasy](https://github.com/zlatan-dev10/Talal-Fantasy)

## Screenshots

The screenshots below are included in this repository package under `docs/screenshots/`. The paths and filenames in this README match those files exactly.

<table>
  <tr>
    <td width="50%">
      <strong>Homepage</strong><br>
      <img src="docs/screenshots/01-homepage.png" alt="Talal Fantasy homepage" width="100%">
    </td>
    <td width="50%">
      <strong>Shop catalog</strong><br>
      <img src="docs/screenshots/02-shop-catalog.png" alt="Product catalog with apparel and accessories" width="100%">
    </td>
  </tr>
  <tr>
    <td width="50%">
      <strong>Product customizer</strong><br>
      <img src="docs/screenshots/03-product-customizer.png" alt="Product customizer with color, size, artwork upload and sample designs" width="100%">
    </td>
    <td width="50%">
      <strong>Print preview and configuration</strong><br>
      <img src="docs/screenshots/04-customizer-preview.png" alt="Customized garment preview with print settings and quantity" width="100%">
    </td>
  </tr>
  <tr>
    <td width="50%">
      <strong>Shopping cart</strong><br>
      <img src="docs/screenshots/05-shopping-cart.png" alt="Shopping cart with configured product and order summary" width="100%">
    </td>
    <td width="50%">
      <strong>Checkout</strong><br>
      <img src="docs/screenshots/06-checkout.png" alt="Checkout form with customer and delivery details" width="100%">
    </td>
  </tr>
  <tr>
    <td width="50%">
      <strong>Contact page</strong><br>
      <img src="docs/screenshots/07-contact.png" alt="Contact form and artwork guidance" width="100%">
    </td>
    <td width="50%">
      <strong>Project repository</strong><br>
      <a href="https://github.com/zlatan-dev10/Talal-Fantasy">View source code on GitHub</a>
    </td>
  </tr>
</table>

## Features

### Storefront and catalog

- Homepage with featured products.
- Shop page with the product catalog.
- Product detail pages using product slugs.
- Product variants with available sizes, colors, and variant-specific price adjustments.
- Product image selection based on the selected color, with a fallback to the base product image.

### Artwork and print customization

- Choose a public, approved design from the sample gallery.
- Upload custom artwork in PNG, JPG, JPEG, or WEBP format (maximum file size: 5 MB).
- Preview the artwork on the selected product.
- Configure single-print or all-over pattern mode.
- Adjust print scale and horizontal/vertical offsets.
- Select product quantity before adding the configuration to the cart.

Uploaded artwork is assigned a generated filename and saved under `public/uploads/designs/` by the cart endpoint.

### Cart and orders

- Session-based cart.
- Add configured products to the cart.
- Update item quantities and remove cart items.
- Group identical product configurations in the cart.
- Checkout fields for customer name, phone, city, delivery address, and optional order notes.
- Order creation inside a database transaction.
- Order number and order confirmation page.

### Contact

- Contact form with name, email, optional subject, and message.
- Submitted messages are stored as contact-message records.

### Administration

- Filament 5 administration panel.
- Login-protected panel available at `/admin`.
- Panel resources, pages, and widgets are discovered from the application's Filament directories.

## Order and payment notes

The checkout flow accepts `cod` and `card` as payment-method values and stores the selected value with the order. **The card option is a demo placeholder; the current checkout controller does not connect to a card-payment gateway or process a real card charge.** Cash on delivery is the intended order flow shown in the storefront.

The cart is stored in the Laravel session. Orders and order items are saved in the configured database. The cart is cleared after an order is created.

## Tech stack

| Area | Technology |
| --- | --- |
| Language | PHP 8.3+ |
| Application framework | Laravel 13 |
| Admin panel | Filament 5 |
| Views | Laravel Blade |
| Styling | Tailwind CSS 4 |
| Front-end build | Vite 8, Laravel Vite plugin |
| Client-side code | JavaScript, HTML, CSS |
| Data access | Laravel Eloquent ORM |
| Default local database | SQLite |
| Tests | PHPUnit through `php artisan test` |

## Architecture

The application uses Laravel routes and controllers for the customer-facing storefront. Eloquent models represent products, variants, designs, orders, order items, and contact messages.

| Component | Responsibility |
| --- | --- |
| `routes/web.php` | Homepage, shop, product, cart, checkout, order confirmation, and contact routes |
| `app/Http/Controllers/` | Storefront requests, validation, cart operations, order creation, and contact submissions |
| `app/Models/` | Eloquent models and product/order relationships |
| `app/Providers/Filament/AdminPanelProvider.php` | Filament panel configuration and authentication middleware |
| `app/Filament/` | Filament resources, pages, and widgets discovered by the panel provider |
| `database/migrations/` | Database schema |
| `database/seeders/DatabaseSeeder.php` | Sample products, product variants, and sample designs |
| `resources/views/` | Blade templates for the storefront |
| `resources/css/` and `resources/js/` | Front-end source assets |
| `public/images/` | Product and sample-design image assets |
| `public/uploads/designs/` | Customer-uploaded artwork files (created when needed) |
| `tests/` | PHPUnit test suites |

## Installation

### Requirements

- PHP 8.3 or newer
- Composer
- Node.js and npm
- A database supported by the Laravel configuration (SQLite is used by the supplied `.env.example`)

### 1. Clone the repository

```bash
git clone https://github.com/zlatan-dev10/Talal-Fantasy.git
cd Talal-Fantasy
```

### 2. Install PHP dependencies and configure the environment

```bash
composer install
cp .env.example .env
php artisan key:generate
```

On Windows PowerShell, use this instead of `cp`:

```powershell
Copy-Item .env.example .env
```

### 3. Configure the database

The example environment uses SQLite. Make sure `DB_CONNECTION=sqlite` is set in `.env` and create the database file if it does not already exist.

Linux / macOS:

```bash
mkdir -p database
touch database/database.sqlite
```

Windows PowerShell:

```powershell
New-Item -ItemType File -Force database/database.sqlite
```

Run migrations and seed the sample catalog:

```bash
php artisan migrate --seed
```

### 4. Install front-end dependencies and build assets

```bash
npm install
npm run build
```

### 5. Start the application

```bash
php artisan serve
```

Open `http://127.0.0.1:8000` in your browser.

### 6. Open the admin panel (optional)

The Filament panel is available at:

```text
http://127.0.0.1:8000/admin
```

Create an administrator account for your local environment with:

```bash
php artisan make:filament-user
```

### Front-end development mode

For asset hot reloading, run the Laravel server and Vite in separate terminals:

```bash
php artisan serve
```

```bash
npm run dev
```

## Testing

Run the Laravel test suite with:

```bash
php artisan test
```

The PHPUnit configuration uses an in-memory SQLite database for tests.

## Security and configuration

- Keep `.env` out of version control. Use `.env.example` as the configuration template.
- Generate a unique `APP_KEY` for each local or deployed environment.
- Do not commit real database credentials, production secrets, customer information, or private uploaded artwork.
- The custom artwork upload endpoint validates the image type and enforces a 5 MB size limit.
- Uploaded artwork is stored below the public web directory in `public/uploads/designs/`; do not use this location for files that must remain private.
- Review and moderate sample designs before marking them public and approved.
- Configure production mail, database, session, cache, and filesystem settings before deployment. The example environment is intended for local development.

## License

This project is licensed under the [MIT License](LICENSE).
