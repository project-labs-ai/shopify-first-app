<?php

namespace App\Http\Controllers;

use App\Helpers\Shopify\ShopifyMetafield;
use App\Helpers\Shopify\ShopifyTheme;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SettingsController extends Controller
{
    private const SNIPPET_KEY = 'snippets/wishlist-button.liquid';

    private const THEME_DEFAULTS = [
        'icon_style'      => 'heart',
        'primary_color'   => '#4f46e5',
        'active_color'    => '#ef4444',
        'button_style'    => 'icon_text',
        'button_label'    => 'Add to Wishlist',
        'button_position' => 'below_add_to_cart',
    ];

    public function index()
    {
        return view('pages.settings');
    }

    public function getTheme(): JsonResponse
    {
        $metafield = ShopifyMetafield::getShop('wishlist', 'theme_config');
        $saved = $metafield ? json_decode($metafield->value, true) : [];
        return response()->json(array_merge(self::THEME_DEFAULTS, $saved ?: []));
    }

    public function saveTheme(Request $request): JsonResponse
    {
        $data   = $request->only(array_keys(self::THEME_DEFAULTS));
        $result = ShopifyMetafield::saveShop('wishlist', 'theme_config', json_encode($data));

        if (!$result) {
            return response()->json(['success' => false, 'message' => 'Failed to save theme settings.'], 500);
        }

        // Re-push snippet to every theme that already has it installed
        $snippet = $this->buildSnippet($data);
        foreach (ShopifyTheme::all() as $theme) {
            if (ShopifyTheme::asset($theme->id, self::SNIPPET_KEY)) {
                ShopifyTheme::putAsset($theme->id, self::SNIPPET_KEY, $snippet);
            }
        }

        return response()->json(['success' => true]);
    }

    public function getThemeStatus(): JsonResponse
    {
        $themes   = ShopifyTheme::all();
        $result   = [];
        $activeId = null;

        // Only include themes that support the Assets API (excludes checkout/system themes)
        $editableRoles = ['main', 'unpublished', 'development', 'demo'];

        foreach ($themes as $theme) {
            if (!in_array($theme->role, $editableRoles, true)) {
                continue;
            }
            $asset    = ShopifyTheme::asset($theme->id, self::SNIPPET_KEY);
            $result[] = [
                'id'        => $theme->id,
                'name'      => $theme->name,
                'role'      => $theme->role,
                'installed' => $asset !== null,
            ];
            if ($theme->role === 'main') {
                $activeId = $theme->id;
            }
        }

        return response()->json(['themes' => $result, 'active_id' => $activeId]);
    }

    public function installTheme(int $themeId): JsonResponse
    {
        // Pre-flight: confirm the theme exists and is accessible
        $themeCheck = ShopifyTheme::rawRequest('GET', "themes/{$themeId}.json");
        if ($themeCheck['errors'] || !($themeCheck['body']?->theme ?? null)) {
            $status  = $themeCheck['status'] ?? $this->extractHttpStatus($themeCheck['exception'] ?? null);
            $message = $status === 404
                ? 'Theme not found. It may have been deleted — please refresh the theme list.'
                : $this->extractShopifyError($themeCheck);
            Log::error('Theme pre-flight check failed', [
                'theme_id' => $themeId,
                'status'   => $status,
                'message'  => $message,
            ]);
            return response()->json(['success' => false, 'message' => $message, 'refresh_themes' => true], 422);
        }

        $response = ShopifyTheme::rawRequest('PUT', "themes/{$themeId}/assets.json", [
            'asset' => ['key' => self::SNIPPET_KEY, 'value' => $this->buildSnippet($this->currentSettings())],
        ]);

        if ($response['errors']) {
            $status       = $response['status'] ?? $this->extractHttpStatus($response['exception'] ?? null);
            $shopifyError = $this->extractShopifyError($response);

            Log::error('Failed to install theme snippet', [
                'theme_id' => $themeId,
                'status'   => $status,
                'error'    => $shopifyError,
            ]);

            // 404 on the assets endpoint (after a passing theme pre-flight) means Shopify is
            // blocking API writes — most commonly a GitHub-connected theme.
            if ($status === 404) {
                return response()->json([
                    'success' => false,
                    'message' => 'Shopify blocked the asset upload for this theme. '
                        . 'This usually means the theme is connected to GitHub, which prevents API modifications. '
                        . 'Disconnect GitHub sync in Shopify admin → Online Store → Themes, then try again.',
                ], 422);
            }

            return response()->json(['success' => false, 'message' => $shopifyError], 500);
        }

        return response()->json(['success' => true]);
    }

    public function uninstallTheme(int $themeId): JsonResponse
    {
        $response = ShopifyTheme::deleteAsset($themeId, self::SNIPPET_KEY);

        if ($response['errors']) {
            $shopifyError = $this->extractShopifyError($response);
            Log::error('Failed to uninstall theme snippet', [
                'theme_id' => $themeId,
                'status'   => $response['status'],
                'error'    => $shopifyError,
            ]);
            return response()->json(['success' => false, 'message' => $shopifyError], 500);
        }

        return response()->json(['success' => true]);
    }

    // -------------------------------------------------------

    private function extractHttpStatus(?\Throwable $e): ?int
    {
        if ($e instanceof RequestException && $e->hasResponse()) {
            return $e->getResponse()->getStatusCode();
        }
        return null;
    }

    private function extractShopifyError(array $response): string
    {
        if ($response['body']) {
            $body   = $response['body'];
            $errors = is_object($body) ? ($body->errors ?? $body->error ?? null) : ($body['errors'] ?? $body['error'] ?? null);
            if ($errors) {
                return is_string($errors) ? $errors : json_encode($errors);
            }
        }
        if ($response['exception'] ?? null) {
            return $response['exception']->getMessage();
        }
        return "Shopify returned HTTP {$response['status']}.";
    }

    private function currentSettings(): array
    {
        $metafield = ShopifyMetafield::getShop('wishlist', 'theme_config');
        $saved     = $metafield ? json_decode($metafield->value, true) : [];
        return array_merge(self::THEME_DEFAULTS, $saved ?: []);
    }

    private function buildSnippet(array $s): string
    {
        $primary   = htmlspecialchars($s['primary_color'], ENT_QUOTES);
        $active    = htmlspecialchars($s['active_color'], ENT_QUOTES);
        $label     = htmlspecialchars($s['button_label'], ENT_QUOTES);
        $showLabel = ($s['button_style'] ?? 'icon_text') !== 'icon_only';
        $apiUrl    = rtrim(config('app.url'), '/');

        $iconSvg = match ($s['icon_style'] ?? 'heart') {
            'star'     => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="wishlist-btn__icon" aria-hidden="true"><path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.006 5.404.434c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.434 2.082-5.005z" clip-rule="evenodd"/></svg>',
            'bookmark' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="wishlist-btn__icon" aria-hidden="true"><path fill-rule="evenodd" d="M6.32 2.577a49.255 49.255 0 0 1 11.36 0c1.497.174 2.57 1.46 2.57 2.93V21a.75.75 0 0 1-1.085.67L12 18.089l-7.165 3.583A.75.75 0 0 1 3.75 21V5.507c0-1.47 1.073-2.756 2.57-2.93z" clip-rule="evenodd"/></svg>',
            default    => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="wishlist-btn__icon" aria-hidden="true"><path d="M11.645 20.91l-.007-.003-.022-.012a15.247 15.247 0 0 1-.383-.218 25.18 25.18 0 0 1-4.244-3.17C4.688 15.36 2.25 12.174 2.25 8.25 2.25 5.322 4.714 3 7.688 3A5.5 5.5 0 0 1 12 5.052 5.5 5.5 0 0 1 16.313 3c2.973 0 5.437 2.322 5.437 5.25 0 3.925-2.438 7.111-4.739 9.256a25.175 25.175 0 0 1-4.244 3.17 15.247 15.247 0 0 1-.383.219l-.022.012-.007.004-.003.001a.752.752 0 0 1-.704 0l-.003-.001z"/></svg>',
        };

        $labelHtml = $showLabel ? "<span class=\"wishlist-btn__label\">{$label}</span>" : '';

        return <<<LIQUID
        {%- comment -%}Wishlist Button — managed by Wishlist App. Do not edit manually.{%- endcomment -%}
        <style>
          .wishlist-btn__trigger {
            display: inline-flex; align-items: center; gap: 0.5rem;
            padding: 0.625rem 1rem; border-radius: 0.5rem;
            background-color: {$primary}; color: #fff;
            font-size: 0.875rem; font-weight: 500;
            border: none; cursor: pointer; transition: opacity 0.15s;
          }
          .wishlist-btn__trigger:hover { opacity: 0.85; }
          .wishlist-btn__trigger.is-active { background-color: {$active}; }
          .wishlist-btn__icon { width: 1rem; height: 1rem; flex-shrink: 0; }
        </style>
        <wishlist-button
          data-product-id="{{ product.id }}"
          data-variant-id="{{ product.selected_or_first_available_variant.id }}"
          data-shop="{{ shop.permanent_domain }}"
          data-customer-id="{{ customer.id | default: '' }}"
          data-api-url="{$apiUrl}/api/wishlist"
        >
          <button type="button" class="wishlist-btn__trigger" aria-label="{$label}">
            {$iconSvg}
            {$labelHtml}
          </button>
        </wishlist-button>
        LIQUID;
    }
}
