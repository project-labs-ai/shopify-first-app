<?php

namespace App\Helpers\Shopify;

class ShopifyOrder extends ShopifyClient
{
    public static function all(array $params = ['limit' => 50, 'status' => 'any']): mixed
    {
        return static::get('orders.json', $params)?->orders ?? [];
    }

    public static function find(int $id): mixed
    {
        return static::get("orders/{$id}.json")?->order ?? null;
    }
}
