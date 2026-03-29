<?php

namespace App\Helpers;

use App\Helpers\Shopify\ShopifyClient;
use App\Helpers\Shopify\ShopifyCustomer;
use App\Helpers\Shopify\ShopifyMetafield;
use App\Helpers\Shopify\ShopifyOrder;
use App\Helpers\Shopify\ShopifyProduct;
use App\Helpers\Shopify\ShopifyShop;
use App\Helpers\Shopify\ShopifyTheme;

/**
 * @deprecated Use the specific Shopify service classes directly.
 *             This class exists only for backward compatibility.
 */
class ShopifyData extends ShopifyClient
{
    // Shop
    public static function shopInfo(): mixed          { return ShopifyShop::info(); }
    public static function collections(array $p = ['limit' => 50]): mixed { return ShopifyShop::collections($p); }
    public static function pages(array $p = ['limit' => 50]): mixed       { return ShopifyShop::pages($p); }

    // Products
    public static function products(array $p = ['limit' => 50]): mixed { return ShopifyProduct::all($p); }
    public static function product(int $id): mixed                      { return ShopifyProduct::find($id); }

    // Customers
    public static function customers(array $p = ['limit' => 50]): mixed { return ShopifyCustomer::all($p); }
    public static function customer(int $id): mixed                      { return ShopifyCustomer::find($id); }

    // Orders
    public static function orders(array $p = ['limit' => 50, 'status' => 'any']): mixed { return ShopifyOrder::all($p); }
    public static function order(int $id): mixed                                          { return ShopifyOrder::find($id); }

    // Themes
    public static function themes(): mixed                                    { return ShopifyTheme::all(); }
    public static function theme(int $id): mixed                              { return ShopifyTheme::find($id); }
    public static function activeTheme(): mixed                               { return ShopifyTheme::active(); }
    public static function themeAsset(int $themeId, string $key): mixed      { return ShopifyTheme::asset($themeId, $key); }
    public static function putThemeAsset(int $themeId, string $key, string $value): mixed { return ShopifyTheme::putAsset($themeId, $key, $value); }

    // Metafields
    public static function getShopMetafield(string $ns, string $key): mixed                              { return ShopifyMetafield::getShop($ns, $key); }
    public static function saveShopMetafield(string $ns, string $key, string $value, string $type = 'json'): mixed { return ShopifyMetafield::saveShop($ns, $key, $value, $type); }
}
