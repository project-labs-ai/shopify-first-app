<?php

namespace App\Helpers\Shopify;

class ShopifyCustomer extends ShopifyClient
{
    public static function all(array $params = ['limit' => 50]): mixed
    {
        return static::get('customers.json', $params)?->customers ?? [];
    }

    public static function find(int $id): mixed
    {
        return static::get("customers/{$id}.json")?->customer ?? null;
    }
}
