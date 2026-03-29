<?php

namespace App\Helpers\Shopify;

use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

abstract class ShopifyClient
{
    public static function shop(): User
    {
        /** @var User */
        return Auth::user();
    }

    public static function apiBase(): string
    {
        $version = config('shopify-app.api_version');
        return "/admin/api/{$version}";
    }

    /**
     * Raw REST request — returns the full response array including status, body, and errors.
     * Use this when you need to inspect errors directly rather than getting null.
     */
    public static function rawRequest(string $method, string $endpoint, array $params = []): array
    {
        try {
            $shop = static::shop();
            $base = static::apiBase();
            return $shop->api()->rest($method, "{$base}/{$endpoint}", $params ?: null);
        } catch (Exception $e) {
            return [
                'errors'    => true,
                'status'    => null,
                'body'      => null,
                'exception' => $e,
            ];
        }
    }

    public static function get(string $endpoint, array $params = []): mixed
    {
        try {
            $shop     = static::shop();
            $base     = static::apiBase();
            $response = $shop->api()->rest('GET', "{$base}/{$endpoint}", $params ?: null);

            if ($response['errors']) {
                Log::error("Shopify API error on GET {$base}/{$endpoint}", [
                    'shop'      => $shop->getDomain()->toNative(),
                    'exception' => $response['exception']?->getMessage(),
                ]);
                return null;
            }

            return $response['body'];
        } catch (Exception $e) {
            Log::error("Shopify REST GET failed: {$endpoint}", ['message' => $e->getMessage()]);
            return null;
        }
    }

    public static function post(string $endpoint, array $data = []): mixed
    {
        try {
            $shop     = static::shop();
            $base     = static::apiBase();
            $response = $shop->api()->rest('POST', "{$base}/{$endpoint}", $data);

            if ($response['errors']) {
                Log::error("Shopify API error on POST {$base}/{$endpoint}", [
                    'shop'      => $shop->getDomain()->toNative(),
                    'exception' => $response['exception']?->getMessage(),
                ]);
                return null;
            }

            return $response['body'];
        } catch (Exception $e) {
            Log::error("Shopify REST POST failed: {$endpoint}", ['message' => $e->getMessage()]);
            return null;
        }
    }

    public static function put(string $endpoint, array $data = []): mixed
    {
        try {
            $shop     = static::shop();
            $base     = static::apiBase();
            $response = $shop->api()->rest('PUT', "{$base}/{$endpoint}", $data);

            if ($response['errors']) {
                Log::error("Shopify API error on PUT {$base}/{$endpoint}", [
                    'shop'      => $shop->getDomain()->toNative(),
                    'status'    => $response['status'],
                    'body'      => $response['body'],
                    'exception' => $response['exception']?->getMessage(),
                ]);
                return null;
            }

            return $response['body'];
        } catch (Exception $e) {
            Log::error("Shopify REST PUT failed: {$endpoint}", ['message' => $e->getMessage()]);
            return null;
        }
    }

    public static function delete(string $endpoint): mixed
    {
        try {
            $shop     = static::shop();
            $base     = static::apiBase();
            $response = $shop->api()->rest('DELETE', "{$base}/{$endpoint}");

            if ($response['errors']) {
                Log::error("Shopify API error on DELETE {$base}/{$endpoint}", [
                    'shop'      => $shop->getDomain()->toNative(),
                    'exception' => $response['exception']?->getMessage(),
                ]);
                return null;
            }

            return $response['body'];
        } catch (Exception $e) {
            Log::error("Shopify REST DELETE failed: {$endpoint}", ['message' => $e->getMessage()]);
            return null;
        }
    }
}
