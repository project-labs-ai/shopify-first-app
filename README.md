# Shopify Wishlist App

A Laravel-based Shopify admin app that provides a dashboard for managing shop data — products, customers, orders, themes, and analytics — with full Shopify OAuth integration via App Bridge.

## Requirements

- PHP 8.2+
- Composer
- Node.js & npm
- A Shopify Partner account and app credentials

## Installation

```bash
# Install PHP dependencies
composer install

# Install Node dependencies
npm install

# Copy environment file and configure it
cp .env.example .env
php artisan key:generate

# Run database migrations
php artisan migrate

# Build frontend assets
npm run build
```

## Configuration

Edit `.env` and fill in your Shopify app credentials:

| Variable | Description |
|---|---|
| `SHOPIFY_API_KEY` | Your app's Client ID (from Shopify Partner dashboard) |
| `SHOPIFY_API_SECRET` | Your app's Client Secret |
| `SHOPIFY_API_VERSION` | Shopify API version (e.g. `2026-01`) |
| `SHOPIFY_API_SCOPES` | Comma-separated OAuth scopes |
| `SHOPIFY_APP_NAME` | Display name for your app |
| `SHOPIFY_API_REDIRECT` | OAuth callback path (default: `/authenticate`) |

Required API scopes:
```
read_products, write_products, read_orders, read_themes, write_themes, read_customers, read_content
```

## Development

```bash
npm run dev
```

This runs the Laravel dev server, queue worker, log viewer, and Vite dev server concurrently.

## Routes

All routes are protected by Shopify session verification (`verify.shopify` middleware).

| Path | Controller | Description |
|---|---|---|
| `/` | `DashboardController` | Main dashboard with shop overview |
| `/products` | `ProductController` | Product listing |
| `/customers` | `CustomerController` | Customer listing |
| `/analytics` | `AnalyticsController` | Analytics page |
| `/settings` | `SettingsController` | App settings |

## Stack

- **Framework:** Laravel 12
- **Shopify integration:** [`kyon147/laravel-shopify`](https://github.com/kyon147/laravel-shopify) v25
- **Frontend:** Tailwind CSS v4, Vite, Axios
- **Database:** SQLite (default), configurable via `DB_CONNECTION`

## Testing

```bash
php artisan test
```

## Docs

See [`docs/laravel-shopify-wiki.md`](docs/laravel-shopify-wiki.md) for detailed documentation on the Shopify integration, including authentication flow, webhooks, billing, and troubleshooting.

## License

MIT
