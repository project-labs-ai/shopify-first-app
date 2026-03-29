<?php

namespace App\Helpers\Shopify;

class ShopifyMetafield extends ShopifyClient
{
    public static function getShop(string $namespace, string $key): mixed
    {
        $result = static::get('metafields.json', [
            'metafield[owner_resource]' => 'shop',
            'namespace'                 => $namespace,
            'key'                       => $key,
        ]);

        return $result?->metafields[0] ?? null;
    }

    public static function saveShop(string $namespace, string $key, string $value, string $type = 'json'): mixed
    {
        $existing = static::getShop($namespace, $key);

        if ($existing) {
            return static::put("metafields/{$existing->id}.json", [
                'metafield' => ['value' => $value, 'type' => $type],
            ])?->metafield ?? null;
        }

        return static::post('metafields.json', [
            'metafield' => [
                'namespace'      => $namespace,
                'key'            => $key,
                'value'          => $value,
                'type'           => $type,
                'owner_resource' => 'shop',
            ],
        ])?->metafield ?? null;
    }
}
