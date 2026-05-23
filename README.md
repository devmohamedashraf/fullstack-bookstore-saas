# Scribe — Digital Bookstore SaaS

A modern, production-grade Digital Ebook Bookstore SaaS built with high design quality, maximum security, and best practices.

**Featuring a custom, premium UI/UX design with exceptional attention to typography, layout harmony, and interactive micro-animations.**

Built with **Laravel 13**, **React 19 (Inertia.js v3)**, **Tailwind CSS v4**, **Filament v5**, and **Stripe**.

---

## Features

### Modern Glassmorphic SPA
* **Immersive Interface**: Sleek client-side SPA designed with dark modes, curated pastel card themes, harmony HSL palettes, and fluid React micro-animations.
* **Inertia.js v3 Powered**: Blazing fast SPA feel with zero-API-boilerplate server-side routing, deferred props, layout prop states, and instant navigation.

### Smart Cart & Catalog
* **Database Synchronization**: Shopping cart state is synced directly with the database for authenticated users.
* **Refactored Architecture**: Consolidated into a clean RESTful controller to maintain maximum codebase elegance.

### Secure Checkout (Dual-Path Stripe)
* **Flexible Purchasing**: Supports single-book checkout directly from product pages, as well as multi-item cart checkouts.
* **Resilient Order Fulfillment**: Asynchronous webhook-based fulfillment paired with a reliable synchronous fallback redirection to completely eliminate race conditions.
* **Stripe Customization**: Real book cover images are uploaded directly to Stripe's payment screens, and lengthy book descriptions are omitted to ensure high design clarity.

### Private Ebook Vault
* **High-Security Storage**: Ebooks are stored privately inside the secure storage disk.
* **Temporary Download Links**: Served to verified owners via cryptographically signed URLs (valid for 15 minutes) to completely prevent unauthorized file sharing.

### Administrative Control
* **Filament v5 Admin Panel**: Full administrative control over users, orders, and ebook catalog, populated with real-time statistics widgets, audit logs, and interactive charts.

### Reliable Testing Suite
* **Robust Coverage**: Comprehensive feature test coverage with Pest PHP, verifying cart transactions, download permissions, auth redirects, and mock Stripe API payloads.

---

## Technology Stack

* **PHP Version**: `8.4` (utilizing constructor property promotion, explicit strict typehints, and static initializers)
* **Framework**: `Laravel 13`
* **Frontend**: `React 19` (TypeScript, Vite, `@inertiajs/react` v3)
* **Styling**: `Tailwind CSS v4`
* **Billing**: `Laravel Cashier v16` (integrated with Stripe API)
* **Admin Portal**: `Filament v5` (Livewire v4)
* **Testing**: `Pest PHP v4` (with Mockery integration)
* **Code Formatter**: `Laravel Pint`

---

## Project Architecture

### Core Backend Controllers
* **[CartController](app/Http/Controllers/CartController.php)**: Consolidated RESTful resource managing index, store, destroy, and clear actions. Ebooks are digital and do not track redundant quantities.
* **[CheckoutController](app/Http/Controllers/CheckoutController.php)**: Invokable controller orchestrating instant single-book Stripe sessions and secure order landing callbacks (`success`).
* **[CartCheckoutController](app/Http/Controllers/CartCheckoutController.php)**: Direct multi-item checkout session builder integrated with cover image assets.
* **[DownloadController](app/Http/Controllers/DownloadController.php)**: Secured downloader ensuring users cannot stream files they don't own, backed by cryptographic signature verification.
* **[StripeWebhookController](app/Http/Controllers/StripeWebhookController.php)**: Manual signature verification and asynchronous fulfillment worker.

### Frontend Components
* **[Cart Page Component](resources/js/pages/cart.tsx)**: Modern responsive cart dashboard built with beautiful warning banners for duplicate book checking, price calculations, and Stripe redirections.
* **[Book Showcase Page](resources/js/pages/books/show.tsx)**: Premium detail layout including related books, favorites buttons, and dynamic Buy vs Download states.

---

## Application Showcase

### Catalog Showcase
A stunning landing and discovery layout utilizing curated color harmonies, custom animations, and responsive book grids.
<p align="center">
  <img src="public/screenshots/homepage.png" alt="Catalog Showcase" width="100%" style="border-radius: 8px; box-shadow: 0 4px 30px rgba(0,0,0,0.15);" />
</p>

---

### Sleek Book Details & Smart Cart
Frictionless single-book checkout details page and unified database-synchronized shopping cart.
<p align="center">
  <img src="public/screenshots/book-details.png" alt="Book Details" width="49%" style="border-radius: 8px; box-shadow: 0 4px 20px rgba(0,0,0,0.1);" />
  <img src="public/screenshots/cart.png" alt="Smart Cart" width="49%" style="border-radius: 8px; box-shadow: 0 4px 20px rgba(0,0,0,0.1);" />
</p>

---

### Orders & Account History
Secure downloadable order summary and historical purchase tracking.
<p align="center">
  <img src="public/screenshots/account-orders.png" alt="Account Orders" width="49%" style="border-radius: 8px; box-shadow: 0 4px 20px rgba(0,0,0,0.1);" />
  <img src="public/screenshots/order-details.png" alt="Order Details" width="49%" style="border-radius: 8px; box-shadow: 0 4px 20px rgba(0,0,0,0.1);" />
</p>

---

## Installation & Setup

Ensure you have [Docker](https://www.docker.com) installed on your machine.

### 1. Clone the Repository
```bash
git clone https://github.com/yourusername/laravel-bookstore-saas.git
cd laravel-bookstore-saas
```

### 2. Configure Environment Variables
Copy the template `.env` file:
```bash
cp .env.example .env
```
Ensure you update your `STRIPE_KEY` and `STRIPE_SECRET` variables.

### 3. Spin up Laravel Sail
Start the Docker environments in the background:
```bash
./vendor/bin/sail up -d
```

### 4. Install Dependencies
Run composer and node package installations:
```bash
./vendor/bin/sail composer install
./vendor/bin/sail npm install
```

### 5. Generate Key & Run Migrations
Run the application key generator and seed the database with premium mock books, users, and admin data:
```bash
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate --seed
./vendor/bin/sail artisan storage:link
```

### 6. Run Dev Server
Launch Vite to bundle your Inertia/React SPA assets:
```bash
./vendor/bin/sail npm run dev
```
Open [http://localhost:8000](http://localhost:8000) in your browser.

---

## Testing

The codebase is programmatically backed by an extensive Pest PHP test suite. Run the tests in compact mode:

```bash
./vendor/bin/sail test --compact
```

To run Pint and enforce code style compliance:
```bash
./vendor/bin/sail pint --dirty
```

---

## License

The Scribe application is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
