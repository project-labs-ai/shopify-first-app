<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\WishlistItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    /**
     * GET /api/wishlist?shop=x.myshopify.com&customer_id=123
     * Returns all wishlist product IDs for the customer.
     */
    public function index(Request $request): JsonResponse
    {
        [$shop, $customerId, $error] = $this->resolveParams($request);
        if ($error) return $error;

        $items = WishlistItem::where('shop', $shop)
            ->where('customer_id', $customerId)
            ->get(['product_id', 'variant_id']);

        return response()->json(['items' => $items]);
    }

    /**
     * POST /api/wishlist
     * Body: { shop, customer_id, product_id, variant_id? }
     * Toggles the item — adds if absent, removes if present.
     */
    public function toggle(Request $request): JsonResponse
    {
        $request->validate([
            'shop'        => 'required|string',
            'customer_id' => 'required|string',
            'product_id'  => 'required|integer',
            'variant_id'  => 'nullable|integer',
        ]);

        $shop       = $this->normalizeDomain($request->input('shop'));
        $customerId = $request->input('customer_id');
        $productId  = (int) $request->input('product_id');
        $variantId  = $request->input('variant_id') ? (int) $request->input('variant_id') : null;

        if (!$this->shopExists($shop)) {
            return response()->json(['error' => 'Shop not found.'], 404);
        }

        $existing = WishlistItem::where('shop', $shop)
            ->where('customer_id', $customerId)
            ->where('product_id', $productId)
            ->first();

        if ($existing) {
            $existing->delete();
            $inWishlist = false;
        } else {
            WishlistItem::create([
                'shop'        => $shop,
                'customer_id' => $customerId,
                'product_id'  => $productId,
                'variant_id'  => $variantId,
            ]);
            $inWishlist = true;
        }

        $items = WishlistItem::where('shop', $shop)
            ->where('customer_id', $customerId)
            ->get(['product_id', 'variant_id']);

        return response()->json(['in_wishlist' => $inWishlist, 'items' => $items]);
    }

    /**
     * DELETE /api/wishlist/{productId}?shop=x.myshopify.com&customer_id=123
     */
    public function destroy(Request $request, int $productId): JsonResponse
    {
        [$shop, $customerId, $error] = $this->resolveParams($request);
        if ($error) return $error;

        WishlistItem::where('shop', $shop)
            ->where('customer_id', $customerId)
            ->where('product_id', $productId)
            ->delete();

        $items = WishlistItem::where('shop', $shop)
            ->where('customer_id', $customerId)
            ->get(['product_id', 'variant_id']);

        return response()->json(['items' => $items]);
    }

    // -------------------------------------------------------

    private function resolveParams(Request $request): array
    {
        $shop       = $this->normalizeDomain($request->query('shop', ''));
        $customerId = $request->query('customer_id', '');

        if (!$shop || !$customerId) {
            return [null, null, response()->json(['error' => 'shop and customer_id are required.'], 422)];
        }

        if (!$this->shopExists($shop)) {
            return [null, null, response()->json(['error' => 'Shop not found.'], 404)];
        }

        return [$shop, $customerId, null];
    }

    private function normalizeDomain(string $domain): string
    {
        return strtolower(trim($domain));
    }

    private function shopExists(string $shop): bool
    {
        return User::where('name', $shop)->exists();
    }
}
