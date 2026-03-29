<?php

namespace App\Helpers\Shopify;

class ShopifyShop extends ShopifyClient
{
    public static function info(): mixed
    {
        return static::get('shop.json')?->shop ?? null;
    }

    public static function collections(array $params = ['limit' => 50]): mixed
    {
        return static::get('custom_collections.json', $params)?->custom_collections ?? [];
    }

    public static function pages(array $params = ['limit' => 50]): mixed
    {
        return static::get('pages.json', $params)?->pages ?? [];
    }
}
