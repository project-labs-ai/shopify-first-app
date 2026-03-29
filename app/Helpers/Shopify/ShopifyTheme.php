<?php

namespace App\Helpers\Shopify;

class ShopifyTheme extends ShopifyClient
{
    public static function all(): mixed
    {
        return static::get('themes.json')?->themes ?? [];
    }

    public static function find(int $id): mixed
    {
        return static::get("themes/{$id}.json")?->theme ?? null;
    }

    public static function active(): mixed
    {
        foreach (static::all() as $theme) {
            if ($theme->role === 'main') {
                return $theme;
            }
        }
        return null;
    }

    public static function asset(int $themeId, string $key): mixed
    {
        $response = static::rawRequest('GET', "themes/{$themeId}/assets.json?asset[key]={$key}");
        if ($response['errors']) {
            return null;
        }
        return $response['body']?->asset ?? null;
    }

    public static function putAsset(int $themeId, string $key, string $value): mixed
    {
        return static::put("themes/{$themeId}/assets.json", [
            'asset' => ['key' => $key, 'value' => $value],
        ])?->asset ?? null;
    }

    public static function deleteAsset(int $themeId, string $key): array
    {
        $encodedKey = urlencode($key);
        return static::rawRequest('DELETE', "themes/{$themeId}/assets.json?asset[key]={$encodedKey}");
    }
}
