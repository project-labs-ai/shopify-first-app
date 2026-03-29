<?php

namespace App\Helpers\Shopify;

class ShopifyProduct extends ShopifyClient
{
    public static function all(array $params = ['limit' => 50]): mixed
    {
        return static::get('products.json', $params)?->products ?? [];
    }

    public static function find(int $id): mixed
    {
        return static::get("products/{$id}.json")?->product ?? null;
    }
}
