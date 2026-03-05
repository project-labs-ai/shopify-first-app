# Laravel Shopify (kyon147/laravel-shopify) - Complete Documentation

> Source: https://github.com/Kyon147/laravel-shopify/wiki
> Package version: v25.1.x

---

## Table of Contents

1. [Installation](#1-installation)
2. [Route List](#2-route-list)
3. [Usage](#3-usage)
4. [Event Listener System](#4-event-listener-system)
5. [Authentication Process](#5-authentication-process)
6. [Creating Webhooks](#6-creating-webhooks)
7. [GDPR Compliance](#7-gdpr-compliance)
8. [Creating a Billable App](#8-creating-a-billable-app)
9. [Custom Billing Declined Page](#9-custom-billing-declined-page)
10. [After Authentication Job](#10-after-authentication-job)
11. [App Uninstall Handling](#11-app-uninstall-handling)
12. [App Proxies](#12-app-proxies)
13. [App Extensions](#13-app-extensions)
14. [Overriding and Extending](#14-overriding-and-extending)
15. [Namespacing Your App](#15-namespacing-your-app)
16. [Prefixing Routes](#16-prefixing-routes)
17. [Multiple Custom Apps on Same Codebase](#17-multiple-custom-apps-on-same-codebase)
18. [Free Access Based on Shopify Plan](#18-free-access-based-on-shopify-plan)
19. [Checking Charge Status](#19-checking-charge-status)
20. [Custom Exception Handling](#20-custom-exception-handling)
21. [The Loop Problem](#21-the-loop-problem)
22. [Developing Locally](#22-developing-locally)
23. [ngrok](#23-ngrok)
24. [Common Problems](#24-common-problems)
25. [Upgrading Guide](#25-upgrading-guide)
26. [Protected Customer Data Access](#26-protected-customer-data-access)
27. [App Bridge Compatibility Notes](#27-app-bridge-compatibility-notes)
28. [API Scopes Reference](#28-api-scopes-reference)

---

## 1. Installation

### Install the Package

```bash
# If migrating from osiset/laravel-shopify
composer remove osiset/laravel-shopify

# Install
composer require kyon147/laravel-shopify
```

Providers and facades are auto-discovered.

### Publish Configuration

```bash
php artisan vendor:publish --tag=shopify-config
```

This creates `config/shopify-app.php`. Required fields: `app_name`, `api_key`, `api_secret`, `api_scopes`.

### Shopify App Setup

In the Shopify Partner dashboard, configure:

- **Callback URL:** `https://(your-domain).com/`
- **Redirect URI:** `https://(your-domain).com/authenticate`

> Both URLs **must** use HTTPS, or you'll get: `Oauth error invalid_request: The redirect_uri is not whitelisted`

### Routing

The package requires a route named `home`. Create it in `routes/web.php`:

```php
Route::get('/', function () {
    return view('welcome');
})->middleware(['verify.shopify'])->name('home');
```

Your view should extend the package layout:

```blade
@extends('shopify-app::layouts.default')

@section('content')
    <p>You are: {{ $shopDomain ?? Auth::user()->name }}</p>
@endsection
```

### Middlewares

Automatically registered by the package provider:

| Middleware | Purpose |
|---|---|
| `verify.shopify` | Shop auth, verification, session token handling |
| `verify.scopes` | Verifies accepted API scopes match configured ones |
| `auth.webhook` | Verifies webhooks and their data |
| `auth.proxy` | Verifies proxy requests |

### User Model

Modify `app/Models/User.php`:

```php
<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Osiset\ShopifyApp\Contracts\ShopModel as IShopModel;
use Osiset\ShopifyApp\Traits\ShopModel;

class User extends Authenticatable implements IShopModel
{
    use Notifiable;
    use ShopModel;

    protected $fillable = [
        'name', 'email', 'password',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            // DO NOT add 'password' => 'hashed' — the package stores
            // the Shopify access token in the password column as plain text.
        ];
    }
}
```

> **Important (Laravel 10+):** Do NOT cast `password` as `hashed`. The package stores the Shopify access token in the `password` column. Hashing it will break all API calls with 401 errors.

### Migrations

```bash
# Automatic
php artisan migrate

# Manual (optional)
# Set SHOPIFY_MANUAL_MIGRATIONS=1 in .env, then:
php artisan vendor:publish --tag=shopify-migrations
php artisan migrate
```

### CSRF

Disable CSRF verification for Shopify requests.

**Laravel 11+** — in `bootstrap/app.php`:

```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->validateCsrfTokens(except: ['*']);
})
```

**Laravel 10 and below** — in `App\Http\Middleware\VerifyCsrfToken.php`:

```php
protected $except = ['*'];
```

### Frontend Engine

```env
# For Blade templates (default)
SHOPIFY_FRONTEND_ENGINE="MPA"

# For React/Vue SPA
SHOPIFY_FRONTEND_ENGINE="SPA"
```

### AppBridge & CSP

AppBridge is enabled by default and required for session tokens.

**Remove `X-Frame-Options` header** — for Nginx/Laravel Forge, comment out:

```nginx
# add_header X-Frame-Options "SAMEORIGIN";
```

For additional CSP domains, configure in `config/shopify-app.php`:

```php
'iframe_ancestors' => 'mysite.com subdomain.yoursite.net',
```

### Jobs (Queue Driver)

If using webhooks, scripttags, or after-install hooks, configure a proper queue driver (Redis or database) in `config/queue.php` instead of the default `sync` driver.

#### ScriptTags Job

Add `write_script_tags` to scopes:

```php
'api_scopes' => env('SHOPIFY_API_SCOPES', 'read_products,write_products,write_script_tags'),
```

Configure script tags:

```php
'scripttags' => [
    [
        'src' => env('SHOPIFY_SCRIPTTAG_1_SRC', 'https://some-app.com/script.js'),
        'event' => env('SHOPIFY_SCRIPTTAG_1_EVENT', 'onload'),
        'display_scope' => env('SHOPIFY_SCRIPTTAG_1_DISPLAY_SCOPE', 'online_store')
    ]
],
```

#### Uninstalled Job (Recommended)

```bash
php artisan vendor:publish --tag=shopify-jobs
```

Creates `App/Jobs/AppUninstalledJob`. Register the webhook:

```php
'webhooks' => [
    [
        'topic' => env('SHOPIFY_WEBHOOK_1_TOPIC', 'APP_UNINSTALLED'),
        'address' => env('SHOPIFY_WEBHOOK_1_ADDRESS', 'https://(your-domain).com/webhook/app-uninstalled')
    ],
],
```

---

## 2. Route List

### Package Routes

| Route | Method | Purpose |
|---|---|---|
| `/` | GET | App home for authenticated shops |
| `/login` | GET | Login/install page |
| `/authenticate/{type?}` | POST/GET | Authenticates/installs the shop |
| `/billing/{plan?}` | GET | Billing screen (if enabled) |
| `/billing/process/{plan?}` | GET | Processes billing response |
| `/billing/usage-charge` | POST/GET | Creates usage charge for recurring charge |

### Deprecated Routes

| Route | Purpose |
|---|---|
| `/itp` | ITP cookie attempt (removed in v17) |
| `/itp/ask` | Cookie consent fallback (removed in v17) |

To prefix routes, see [Prefixing Routes](#16-prefixing-routes).

---

## 3. Usage

### Accessing the Current Shop

```php
use Illuminate\Support\Facades\Auth;

$shop = Auth::user();
$domain = $shop->getDomain()->toNative();
```

### REST API Calls

All calls go through the underlying `gnikyt/basic-shopify-api` library.

```php
$shop = Auth::user();

// GET
$request = $shop->api()->rest('GET', '/admin/shop.json');
echo $request['body']['shop']['name'];

// GET with parameters
$request = $shop->api()->rest('GET', '/admin/api/customers/search.json', [
    'query' => "phone:{$phone}"
]);
echo $request['body']['customers'];

// POST with payload
$request = $shop->api()->rest('POST', '/admin/api/customers/customer.json', [
    'customer' => ['phone' => $phone]
]);
echo $request['body']['customers'];
```

**Response structure:**

```php
$response['body']       // Decoded body (ResponseAccess object)
$response['errors']     // true if error occurred
$response['exception']  // Exception object if errors === true
```

### GraphQL API Calls

```php
$shop = Auth::user();
$request = $shop->api()->graph('{ shop { name } }');
echo $request['body']['data']['shop']['name'];
```

### Accessing Shop's Plan Charge

```php
use Osiset\ShopifyApp\Services\ChargeHelper;

$shop = Auth::user();
$chargeHelper = app()->make(ChargeHelper::class);
$charge = $chargeHelper->chargeForPlan($shop->plan->getId(), $shop);
$chargeApi = $chargeHelper->useCharge($charge->getReference())->retrieve($shop);
```

### Rate Limiting

Handled automatically by BasicShopifyAPI.

| Plan Type | REST Limit | GraphQL Limit |
|---|---|---|
| Plus | 2 calls / 500ms (4/s) | 100 points / 1s |
| Regular | 1 call / 500ms (2/s) | 50 points / 1s |

API calls automatically retry (default 2 times) on 500, 429, or 503 responses.

---

## 4. Event Listener System

### Available Events

| Event | Properties |
|---|---|
| `AppInstalledEvent` | `ShopId $shopId` |
| `ShopAuthenticatedEvent` | `ShopId $shopId` |
| `ShopDeletedEvent` | `ShopModel $shop` |
| `AppUninstalledEvent` | `ShopModel $shop` |
| `PlanActivatedEvent` | `ShopModel $shop`, `Plan $plan`, `ChargeId $chargeId` |

### Configuration

In `config/shopify-app.php`:

```php
'listen' => [
    \Osiset\ShopifyApp\Messaging\Events\AppInstalledEvent::class => [
        // \App\Listeners\MyListener::class,
    ],
    \Osiset\ShopifyApp\Messaging\Events\ShopAuthenticatedEvent::class => [],
    \Osiset\ShopifyApp\Messaging\Events\ShopDeletedEvent::class => [],
    \Osiset\ShopifyApp\Messaging\Events\AppUninstalledEvent::class => [],
    \Osiset\ShopifyApp\Messaging\Events\PlanActivatedEvent::class => [],
],
```

> **Laravel 11+:** Listeners in `App\Listeners` are auto-registered. Manual registration here causes double execution.

To disable the legacy AppUninstalled system:

```php
'app_legacy_supports' => [
    'after_authenticate_job' => false,
],
```

### Example Listener

```php
<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Bus\Queueable;
use Osiset\ShopifyApp\Messaging\Events\PlanActivatedEvent;

class SendPlanActivatedEmail implements ShouldQueue
{
    use Queueable;

    public function handle(PlanActivatedEvent $event)
    {
        Mail::to($event->shop->email)
            ->send(new PlanActivatedMail($event->plan, $event->chargeId));
    }
}
```

---

## 5. Authentication Process

This package uses Shopify's session tokens (JWT).

### Install Flow

1. Initial app request
2. Redirect to `/authenticate/token` for a token
3. Redirect to the permissions page
4. Install actions
5. Redirect to `/authenticate/token`, then to home route

### Revisit Flow

1. Initial app request
2. Redirect to `/authenticate/token` for a token
3. Redirect to home route

### Session Tokens

A JS solution is pre-implemented that refreshes the session token every 2 seconds.

**SPA:** Use `window.sessionToken` for requests.

**Helpers:**

```php
// In controller
$url = URL::tokenRoute('orders.view', ['id' => 1]);

// In Blade
<a href="{{ URL::tokenRoute('orders.view', ['id' => 1]) }}">Order #1</a>

// Redirect
return Redirect::tokenRedirect('orders.view', ['id' => 1]);
```

**Forms:** Use `@sessionToken` Blade directive inside forms.

**Axios Interceptor:**

```javascript
axios.interceptors.request.use(function (config) {
    return utils.getSessionToken(window['app-bridge-app'])
        .then((token) => {
            config.headers.Authorization = `Bearer ${token}`;
            return config;
        });
});
```

---

## 6. Creating Webhooks

### Generate a Webhook Job

```bash
php artisan shopify-app:make:webhook OrdersCreateJob orders/create
```

Creates `App/Jobs/OrdersCreateJob.php`.

### Register in Config

```php
// config/shopify-app.php
'webhooks' => [
    [
        'topic' => 'ORDERS_CREATE',
        'address' => 'https://your-app.com/webhook/orders-create'
    ],
],
```

### Topic Format (GraphQL)

| REST Format | GraphQL Format |
|---|---|
| `app/uninstalled` | `APP_UNINSTALLED` |
| `customers/update` | `CUSTOMERS_UPDATE` |
| `orders/partially_fulfilled` | `ORDERS_PARTIALLY_FULFILLED` |
| `order_transactions/create` | `ORDER_TRANSACTIONS_CREATE` |

### How Routing Works

The package route `/webhook/{type}` maps to jobs in `App/Jobs` using PascalCase conversion:

| Webhook URL | Job Class |
|---|---|
| `/webhook/orders-create` | `App\Jobs\OrdersCreateJob` |
| `/webhook/customers-update` | `App\Jobs\CustomersUpdateJob` |

Missing jobs return HTTP 500. Successful dispatches return HTTP 201.

### Custom Controller (Optional)

```php
Route::post('/webhook/custom', 'App\Http\Controllers\CustomWebhookController')
    ->middleware('auth.webhook');
```

### Webhook Restrictions

Webhooks cannot target: localhost, URLs ending with "internal", fake domains, Shopify domains, or URLs containing "Shopify".

---

## 7. GDPR Compliance

### shop/redact

Sent 48 hours after uninstall. Must complete within 30 days.

```bash
php artisan shopify-app:make:webhook ShopRedactJob shop/redact
```

```php
<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Osiset\ShopifyApp\Objects\Values\ShopDomain;
use App\Models\User;

class ShopRedactJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public ShopDomain $shopDomain,
        public object $data
    ) {}

    public function handle()
    {
        $shop = User::where('name', $this->shopDomain->toNative())->first();
        $shop?->delete();
    }
}
```

### customers/redact

```bash
php artisan shopify-app:make:webhook CustomersRedactJob customers/redact
```

### customers/data_request

```bash
php artisan shopify-app:make:webhook CustomersDataRequestJob customers/data_request
```

### Activate GDPR Webhooks

In Shopify Partner Dashboard > App > Configuration > Compliance webhooks:

- `https://(your-domain).com/webhook/shop-redact`
- `https://(your-domain).com/webhook/customers-redact`
- `https://(your-domain).com/webhook/customers-data-request`

> Do **NOT** register GDPR webhooks in `config/shopify-app.php`. Shopify fires them automatically.

---

## 8. Creating a Billable App

### Setup

```env
SHOPIFY_BILLING_ENABLED=1
```

| Config Key | Values |
|---|---|
| `billing_enabled` | `0` (disabled, default) / `1` (enabled) |
| `billing_freemium_enabled` | `0` (disabled, default) / `1` (enabled) |
| `billing_redirect` | Path to handle charge response (default: `/billing/process`) |

### Creating Plans

Plans are stored in the `plans` table.

| Field | Description |
|---|---|
| `type` | `RECURRING` or `ONETIME` (required) |
| `name` | Plan name (required) |
| `price` | Plan price (required) |
| `interval` | `EVERY_30_DAYS` or `ANNUAL` |
| `capped_amount` | Max usage charge amount |
| `terms` | Usage charge terms |
| `trial_days` | Number of trial days |
| `test` | Boolean, test mode |
| `on_install` | Boolean, shown on install (only one plan can be true) |

```sql
INSERT INTO plans (`type`,`name`,`price`,`interval`,`capped_amount`,`terms`,`trial_days`,`test`,`on_install`,`created_at`,`updated_at`)
VALUES ('RECURRING','Test Plan',5.00,'EVERY_30_DAYS',10.00,'Test terms',7,FALSE,1,NULL,NULL);
```

### Billing Flow

1. Shop installs the app
2. Shop accepts permissions
3. Billing screen presented:
   - **Accept:** Charge activated, saved to DB, redirect to home
   - **Decline:** Charge declined, redirect to error screen

### Grandfathered Mode

```php
$shop->isGrandfathered(); // Check
$shop->shopify_grandfathered = true; // Set
```

### Freemium Mode

```php
$shop->isFreemium(); // Check
```

### Upgrading / Downgrading Plans

```blade
<a href="{{ route('billing', ['plan' => 2, 'shop' => Auth::user()->name, 'host' => request()->input('host')]) }}">
    Upgrade
</a>
```

### Usage Charges

```php
public function index()
{
    $charge = [
        'description' => 'Five e-mails',
        'price'       => 1.00,
        'redirect'    => route('example.success'),
    ];

    $signature = Util::createHmac(
        ['data' => $charge, 'buildQuery' => true],
        Config::get('shopify-app.api_secret')
    );

    $usageChargeRoute = route('billing.usage_charge',
        array_merge($charge, ['signature' => $signature->toNative()])
    );

    return view('example.index', compact('usageChargeRoute'));
}
```

### Billable Middleware

```php
Route::get('/settings', [SettingsController::class, 'index'])
    ->middleware(['verify.shopify', 'billable'])
    ->name('settings');
```

> **SPA Mode:** The `billable` middleware cannot be used because SPA mode overrides auth. Manage billing within the SPA. The middleware returns 402 JSON with `forceRedirectUrl`.

---

## 9. Custom Billing Declined Page

Create: `resources/views/vendor/shopify-app/billing/error.blade.php`

```blade
@extends('shopify-app::layouts.default')

@section('content')
    <p>{{ $message }}</p>
@endsection
```

---

## 10. After Authentication Job

Fires after installation or authentication. Use cases: welcome emails, database setup, theme asset uploads.

### Setup

```bash
php artisan make:job AfterAuthenticateJob
```

In `config/shopify-app.php`:

```php
'after_authenticate_job' => [
    'job' => \App\Jobs\AfterAuthenticateJob::class,
    'inline' => false, // true = runs immediately before user accesses app
],
```

> **Note:** This job runs on every new session, not just on install. Track execution in the database to run only once.

---

## 11. App Uninstall Handling

Built-in job (disabled by default) that soft deletes the shop and charges.

```bash
php artisan vendor:publish --tag=shopify-jobs
```

Register the webhook in `config/shopify-app.php`:

```php
'webhooks' => [
    [
        'topic' => 'APP_UNINSTALLED',
        'address' => 'https://(your-domain).com/webhook/app-uninstalled'
    ],
],
```

---

## 12. App Proxies

Display content inside a shop with its own URL (e.g., `http://cool-shop.com/apps/cool-app`).

### Shopify Setup

1. Visit app in Shopify Dashboard > Extensions > Manage Extensions
2. Enable Online Store
3. Enter handle (e.g., `apps/proxy`)
4. Enter proxy route URL
5. Save

### Route

```php
Route::get('/proxy', [AppProxyController::class, 'index'])->middleware('auth.proxy');
```

### Liquid Response

```php
Route::get('/proxy', function () {
    return response('Hello, world!')
        ->withHeaders(['Content-Type' => 'application/liquid']);
})->middleware('auth.proxy');
```

> Return `application/liquid` content type for Shopify theme integration.

---

## 13. App Extensions

Shopify now requires Theme App Extensions instead of ScriptTag API.

### Setup

1. Create a directory for the extension
2. Add `shopify.app.toml`:

```toml
NAME = "YOUR APP NAME"
SCOPES = "YOUR SCOPES"
SHOPIFY_API_KEY = "YOUR API KEY"
SHOPIFY_API_SECRET = "YOUR SECRET"
APP_URL = "YOUR APP URL"
HOST = "YOUR HOST"
PORT = "YOUR PORT"
```

3. Create `package.json`:

```json
{
  "name": "app-name",
  "private": true,
  "scripts": {
    "shopify": "shopify",
    "build": "shopify app build",
    "dev": "shopify app dev",
    "deploy": "shopify app deploy"
  },
  "dependencies": {
    "@shopify/app": "^3",
    "@shopify/cli": "^3"
  }
}
```

4. `npm install`
5. `npm run scaffold extension` — select type and name
6. `npm run deploy` (requires Ruby and Bundler)
7. Enable developer preview in Partner dashboard
8. Install and test

### Replace ScriptTag with Extension

Remove scripttags from `config/shopify-app.php`, then in the extension block:

```liquid
<script src="{{ 'your-script.js' | asset_url }}#shop={{ shop.permanent_domain }}" defer></script>
{% schema %}
{
  "name": "Your Script",
  "target": "body",
  "settings": []
}
{% endschema %}
```

---

## 14. Overriding and Extending

### Routes

Override built-in routes:

```env
SHOPIFY_MANUAL_ROUTES=home
SHOPIFY_MANUAL_ROUTES=home,billing  # Multiple
```

### Views

Create files in `resources/views/vendor/shopify-app/`. Example:

`resources/views/vendor/shopify-app/layouts/default.blade.php`

### Models

Edit `app/Models/User.php` directly.

---

## 15. Namespacing Your App

Run multiple apps on the same database. A `namespace` column exists on the `shops` table.

```env
SHOPIFY_APP_NAMESPACE=my-app
```

### Find All Instances of a Shop

```php
use App\Models\User;
use Osiset\ShopifyApp\Storage\Scopes\Namespacing;

$instances = User::withoutGlobalScope(Namespacing::class)
    ->where('name', 'example.myshopify.com')
    ->get();
```

---

## 16. Prefixing Routes

```env
SHOPIFY_APP_PREFIX=app
SHOPIFY_API_REDIRECT=app/authenticate
SHOPIFY_BILLING_REDIRECT=app/billing/process
```

All routes will exist under `/app`. Update your Shopify app settings to reflect the new URLs.

---

## 17. Multiple Custom Apps on Same Codebase

Use `config_api_callback` in `config/shopify-app.php` for dynamic API key swapping:

```php
'config_api_callback' => function (string $key, $shop) {
    $fullKey = "shopify-app.{$key}";
    if (! $shop) {
        return Config::get($fullKey);
    }
    $shopDomain = $shop instanceof ShopDomainValue ?
        $shop->toNative() : $shop;
    $shopDomain = preg_replace('/[^A-Z0-9]/', '', strtoupper(explode('.', $shopDomain)[0]));
    return env(strtoupper($key) . "_" . $shopDomain, Config::get($fullKey));
}
```

Then in `.env` for `charles-store.myshopify.com`:

```env
API_KEY_CHARLESSTORE="your-api-key"
API_SECRET_CHARLESSTORE="your-secret"
```

---

## 18. Free Access Based on Shopify Plan

Use the After Authentication Job to grant grandfathered status:

```php
public function handle()
{
    if (!$this->shop->isGrandfathered()) {
        $planName = $this->shop->api()
            ->rest('GET', '/admin/shop.json')
            ->body->shop->plan_name;

        if (in_array($planName, ['affiliate', 'staff_business'])) {
            $this->shop->shopify_grandfathered = true;
            $this->shop->save();
        }
    }
}
```

**Shopify plan values:** `affiliate`, `staff`, `professional`, `custom`, `shopify_plus`, `unlimited`, `basic`, `cancelled`, `staff_business`, `trial`, `dormant`, `frozen`, `enterprise`, `starter`, and others.

---

## 19. Checking Charge Status

The package stores charges but doesn't actively monitor status changes. Implement scheduled checks:

```php
use Osiset\ShopifyApp\Services\ChargeHelper;
use App\Models\User;

$chs = resolve(ChargeHelper::class);

foreach (User::all() as $shop) {
    $plan = $shop->plan;
    if ($plan === null) continue;

    $charge = $chs->chargeForPlan($plan->getId(), $shop);
    $chs->useCharge($charge->getReference());
    $chargeData = $chs->retrieve($shop);

    // Check $chargeData['status']
}
```

---

## 20. Custom Exception Handling

### Exceptions

| Exception | Cause |
|---|---|
| `ApiException` | API errors |
| `MissingShopDomainException` | Bad sessions or direct access outside Shopify |
| `ChargeNotRecurringException` | Usage charges on a one-time charge |
| `SignatureVerificationException` | HMAC/proxy/webhook signature validation failure |

### Custom Handler

```php
// app/Exceptions/Handler.php (or bootstrap/app.php in Laravel 11+)
use Osiset\ShopifyApp\Exceptions\MissingShopDomainException;

$this->renderable(function (MissingShopDomainException $e) {
    return redirect('https://www.shopify.com/login');
});

// Catch ALL package exceptions:
$this->renderable(function (\Osiset\ShopifyApp\Exceptions\BaseException $e) {
    return response()->view('errors.custom', [], 500);
});
```

---

## 21. The Loop Problem

If you listen for a webhook (e.g., `customers/update`) and then make an API call to update the same resource, you create an infinite loop.

**Solution:** Don't update the same resource within a cooldown period (e.g., 60 seconds). Track recent updates and skip processing if the resource was just modified by your app.

---

## 22. Developing Locally

Shopify requires HTTPS.

### Valet (macOS)

```bash
valet secure appname
# Access via https://appname.test
```

### Docker

1. Generate self-signed SSL certificates with OpenSSL
2. Configure Nginx with SSL
3. Use Docker Compose to bind port 8000 to container port 443
4. Optionally use SQLite: `touch database/database.sqlite`

---

## 23. ngrok

Common issues: webhooks not received, auth flow errors, cookie issues (HTTP-to-HTTPS redirects).

### Fix: Force HTTPS

In `app/Providers/AppServiceProvider.php`:

```php
public function boot(\Illuminate\Contracts\Routing\UrlGenerator $url)
{
    $url->forceScheme('https');
}
```

---

## 24. Common Problems

| Problem | Solution |
|---|---|
| JWT Token Expiry / Infinite Loop | Check computer time sync; check redirect URL config |
| Missing Auth URL | Check API keys in partner account |
| Uninstall Job Not Working | Test on actual servers, not locally |
| MissingShopDomainException in logs | Bots visiting outside Shopify admin (expected) |
| 401 Unauthorized on API calls | Remove `'password' => 'hashed'` cast; reinstall app |
| 401 after deleting & recreating app | Update `SHOPIFY_API_KEY` and `SHOPIFY_API_SECRET` in `.env` with the new app's Client ID and Client Secret from Dev Dashboard, then reinstall |
| 403 Forbidden on customers/orders endpoints | Requires Shopify Protected Customer Data Access approval (see section 26) |
| `Unexpected attributes on <button>: commandfor,command` | App Bridge does not support `commandfor`/`command` invoker attributes inside `<ui-title-bar>`. Use `onclick` with native dialog methods instead (see section 27) |
| 404 when installing app | Ensure your local dev server is running and App URL in Dev Dashboard matches `APP_URL` in `.env` |
| Token still hashed after removing cast | Clear the token via tinker (`User::first()->update(['password' => ''])`), then reinstall the app |
| 401 after clearing users and reinstalling | The package uses soft-deletes (`deleted_at`). Use `User::withTrashed()->forceDelete()` instead of `User::query()->delete()` — soft-deleted users retain stale tokens and block fresh OAuth |
| App loads in Shopify but API returns 401 | Check if user is soft-deleted: `User::withTrashed()->first()`. If `deleted_at` is set, the middleware finds the user but `Auth::user()` returns null. Force-delete and reinstall |
| "Use legacy install flow" causes 404 on install | Dev Dashboard apps should use the new token exchange flow (leave legacy unchecked). Package v25.1+ supports token exchange natively |

---

## 26. Protected Customer Data Access

Shopify requires apps to be approved for **Protected Customer Data Access** before they can use endpoints like `customers.json`, `orders.json`, and other endpoints that return customer information. Without approval, these endpoints return **403 Forbidden**.

### Scopes That Require Protected Data Approval

- `read_customers` / `write_customers`
- `read_orders` / `write_orders`
- Any endpoint returning customer personal data (name, email, phone, address)

### How to Request Access (Dev Dashboard)

1. Go to **Dev Dashboard** → your app → **Versions**
2. Click **"Create a version"**
3. In the **Access** section, you'll see a warning: *"Some scopes require Shopify permission before you can include them in a version."*
4. Click **"Request access"** link — this opens the Shopify Partners **Protected customer data access** page

### Step 1: Select Data Use and Reasons

1. Click **"Select"** next to **"Protected customer data"**
2. Check the reasons that apply to your app (e.g., App functionality, Store management)
3. Click **"Save"**
4. Expand **"Protected customer fields"** and select the fields your app needs (Name, Email, Phone, Address)
5. For each field, select the applicable reasons and save

### Step 2: Provide Data Protection Details

1. Click **"Provide details"** next to "Data protection details"
2. Answer all questions about how your app handles customer data:
   - **Purpose**: How you process, communicate, and limit personal data use
   - **Consent**: Privacy agreements, customer consent handling
   - **Storage**: Data retention, encryption at rest/in transit, backups
   - **Access**: Staff access limits, password policies, logging
   - **Audits**: Third-party security certifications (if any)
3. Save all answers

### Step 3: Release and Reinstall

1. Go back to **Dev Dashboard → Versions → Create a version**
2. Verify scopes include `read_customers`, `write_customers` etc.
3. Click **"Release"**
4. **Reinstall the app** on your dev store to apply new permissions

> **Note:** For dev stores, you can access protected customer data immediately after selecting your data use in Step 1 — no review required. Apps distributed on the App Store must wait for Shopify review.

---

## 27. App Bridge Compatibility Notes

### Button Attributes Inside `<ui-title-bar>`

Shopify App Bridge does **not** support the HTML Invoker Commands API (`commandfor`/`command` attributes) inside `<ui-title-bar>`. Using them will cause console errors:

```
Unexpected attributes on <button>: commandfor, command
```

**Instead of:**
```html
<ui-title-bar title="Dashboard">
    <button variant="primary" commandfor="my-modal" command="show-modal">Open Modal</button>
</ui-title-bar>
```

**Use onclick with native dialog methods:**
```html
<ui-title-bar title="Dashboard">
    <button variant="primary" onclick="document.getElementById('my-modal').showModal()">Open Modal</button>
</ui-title-bar>
```

### Modal Close Buttons

Similarly, close buttons inside modals should use `onclick` instead of `command`/`commandfor`:

```html
<!-- Instead of: command="close" commandfor="my-modal" -->
<button onclick="document.getElementById('my-modal').close()">Close</button>
```

---

## 28. API Scopes Reference

Common scopes and their corresponding REST API endpoints:

| Scope | Endpoints | Protected Data? |
|---|---|---|
| `read_products` / `write_products` | `products.json`, `custom_collections.json`, `smart_collections.json` | No |
| `read_customers` / `write_customers` | `customers.json` | **Yes** — requires approval |
| `read_orders` / `write_orders` | `orders.json` | **Yes** — requires approval |
| `read_themes` / `write_themes` | `themes.json` | No |
| `read_content` / `write_content` | `pages.json`, `blogs.json`, `articles.json` | No |
| `read_shipping` / `write_shipping` | Shipping zones, carrier services | No |
| `read_inventory` / `write_inventory` | Inventory items, levels | No |

> Always add scopes to `SHOPIFY_API_SCOPES` in `.env` and reinstall the app after changes. The config fallback in `config/shopify-app.php` is only used if the env variable is not set.

---

## 25. Upgrading Guide

### v25.0.0 → v25.1.0

No breaking changes. Queue behavior improved.

### v24.0.0 → v24.1.0

App Bridge b4 added to fullpage redirects.

### v23.1.0 → v24.0.0

`frontend_engine` renamed to `frontend_type`. Values changed: `BLADE`/`REACT` → `SPA`/`MPA`.

### v22.0.0 → v23.0.0

Laravel 12 support.

### v21.2.0 → v22.0.0

Migrated to AppBridge v4. Removed configs: `SHOPIFY_APPBRIDGE_ENABLED`, `SHOPIFY_APPBRIDGE_VERSION`, `SHOPIFY_APPBRIDGE_CDN_URL`, `SHOPIFY_TURBO_ENABLED`.

### v20.0.0 → v21.0.0

Laravel 11 support.

### v19.x.x → v20.0.0

Base Shopify API version updated.

### v18.x.x → v19.0.0

Theme-level support added (migration required). API package namespace changed.

### v16.x.x → v17.0.0

- `auth.shopify` + `auth.token` → `verify.shopify`
- ITP routes removed
- Migration required for `password_updated_at`
- CSRF must be disabled
- Webhook topics: `app/uninstalled` → `APP_UNINSTALLED`
