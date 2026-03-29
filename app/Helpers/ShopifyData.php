<?php

namespace App\Helpers;

use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ShopifyData
{
    /**
     * Get the authenticated shop.
     *
     * @return User
     */
    public static function shop(): User
    {
        /** @var User */
        return Auth::user();
    }

    /**
     * Returns the versioned REST API base path, e.g. /admin/api/2026-01
     */
    public static function apiBase(): string
    {
        $version = config('shopify-app.api_version');
        return "/admin/api/{$version}";
    }

    /**
     * Generic REST GET request.
     */
    public static function get(string $endpoint, array $params = []): mixed
    {
        try {
            $shop = self::shop();
            $base = self::apiBase();
            $response = $shop->api()->rest('GET', "{$base}/{$endpoint}", $params);

            if ($response['errors']) {
                Log::error("Shopify API error on GET {$base}/{$endpoint}", [
                    'shop' => $shop->getDomain()->toNative(),
                    'exception' => $response['exception']?->getMessage(),
                ]);

                return null;
            }

            return $response['body'];
        } catch (Exception $e) {
            Log::error("Shopify REST GET failed: {$endpoint}", [
                'message' => $e->getMessage(),
            ]);

            return null;
        }
    }

    /**
     * Generic REST POST request.
     */
    public static function post(string $endpoint, array $data = []): mixed
    {
        try {
            $shop = self::shop();
            $base = self::apiBase();
            $response = $shop->api()->rest('POST', "{$base}/{$endpoint}", $data);

            if ($response['errors']) {
                Log::error("Shopify API error on POST {$base}/{$endpoint}", [
                    'shop' => $shop->getDomain()->toNative(),
                    'exception' => $response['exception']?->getMessage(),
                ]);

                return null;
            }

            return $response['body'];
        } catch (Exception $e) {
            Log::error("Shopify REST POST failed: {$endpoint}", [
                'message' => $e->getMessage(),
            ]);

            return null;
        }
    }

    /**
     * Generic REST PUT request.
     */
    public static function put(string $endpoint, array $data = []): mixed
    {
        try {
            $shop = self::shop();
            $base = self::apiBase();
            $response = $shop->api()->rest('PUT', "{$base}/{$endpoint}", $data);

            if ($response['errors']) {
                Log::error("Shopify API error on PUT {$base}/{$endpoint}", [
                    'shop' => $shop->getDomain()->toNative(),
                    'exception' => $response['exception']?->getMessage(),
                ]);

                return null;
            }

            return $response['body'];
        } catch (Exception $e) {
            Log::error("Shopify REST PUT failed: {$endpoint}", [
                'message' => $e->getMessage(),
            ]);

            return null;
        }
    }

    /**
     * Generic REST DELETE request.
     */
    public static function delete(string $endpoint): mixed
    {
        try {
            $shop = self::shop();
            $base = self::apiBase();
            $response = $shop->api()->rest('DELETE', "{$base}/{$endpoint}");

            if ($response['errors']) {
                Log::error("Shopify API error on DELETE {$base}/{$endpoint}", [
                    'shop' => $shop->getDomain()->toNative(),
                    'exception' => $response['exception']?->getMessage(),
                ]);

                return null;
            }

            return $response['body'];
        } catch (Exception $e) {
            Log::error("Shopify REST DELETE failed: {$endpoint}", [
                'message' => $e->getMessage(),
            ]);

            return null;
        }
    }

    // -------------------------------------------------------
    // Shorthand methods for common resources
    // -------------------------------------------------------

    public static function shopInfo(): mixed
    {
        return self::get('shop.json')?->shop ?? null;
    }

    public static function products(array $params = ['limit' => 50]): mixed
    {
        return self::get('products.json', $params)?->products ?? [];
    }

    public static function product(int $id): mixed
    {
        return self::get("products/{$id}.json")?->product ?? null;
    }

    public static function customers(array $params = ['limit' => 50]): mixed
    {
        return self::get('customers.json', $params)?->customers ?? [];
    }

    public static function customer(int $id): mixed
    {
        return self::get("customers/{$id}.json")?->customer ?? null;
    }

    public static function orders(array $params = ['limit' => 50, 'status' => 'any']): mixed
    {
        return self::get('orders.json', $params)?->orders ?? [];
    }

    public static function order(int $id): mixed
    {
        return self::get("orders/{$id}.json")?->order ?? null;
    }

    public static function themes(): mixed
    {
        return self::get('themes.json')?->themes ?? [];
    }

    public static function theme(int $id): mixed
    {
        return self::get("themes/{$id}.json")?->theme ?? null;
    }

    public static function collections(array $params = ['limit' => 50]): mixed
    {
        return self::get('custom_collections.json', $params)?->custom_collections ?? [];
    }

    public static function pages(array $params = ['limit' => 50]): mixed
    {
        return self::get('pages.json', $params)?->pages ?? [];
    }
}
