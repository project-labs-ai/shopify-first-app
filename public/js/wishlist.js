/**
 * Wishlist Web Component
 * Loaded on every storefront page via Shopify ScriptTag.
 * Pairs with the `snippets/wishlist-button.liquid` theme snippet.
 *
 * - Logged-in customers: state is persisted server-side via the wishlist API.
 * - Guests: state is persisted in localStorage only.
 */
(function () {
  'use strict';

  const LS_KEY = 'wishlist_items';

  // ── localStorage helpers (guest fallback) ──────────────────────────────────

  function lsGet() {
    try { return JSON.parse(localStorage.getItem(LS_KEY) || '[]'); } catch { return []; }
  }

  function lsSet(items) {
    localStorage.setItem(LS_KEY, JSON.stringify(items));
  }

  function lsHas(productId) {
    return lsGet().includes(String(productId));
  }

  function lsToggle(productId) {
    const id    = String(productId);
    const items = lsGet();
    const idx   = items.indexOf(id);
    if (idx === -1) { items.push(id); } else { items.splice(idx, 1); }
    lsSet(items);
    return idx === -1;
  }

  // ── API helpers (authenticated customers) ──────────────────────────────────

  async function apiToggle(apiUrl, shop, customerId, productId, variantId) {
    const res = await fetch(apiUrl, {
      method:  'POST',
      headers: { 'Content-Type': 'application/json' },
      body:    JSON.stringify({ shop, customer_id: customerId, product_id: productId, variant_id: variantId || null }),
    });
    if (!res.ok) throw new Error('Wishlist API error: ' + res.status);
    return res.json(); // { in_wishlist, items }
  }

  async function apiGet(apiUrl, shop, customerId) {
    const url = `${apiUrl}?shop=${encodeURIComponent(shop)}&customer_id=${encodeURIComponent(customerId)}`;
    const res = await fetch(url);
    if (!res.ok) throw new Error('Wishlist API error: ' + res.status);
    return res.json(); // { items: [{ product_id, variant_id }] }
  }

  // ── Sync all buttons on the page for the same product ──────────────────────

  function syncButtons(productId, inWishlist) {
    document.querySelectorAll(`wishlist-button[data-product-id="${productId}"]`).forEach((el) => {
      el.querySelector('button')?.classList.toggle('is-active', inWishlist);
    });
  }

  // ── Custom Element ──────────────────────────────────────────────────────────

  class WishlistButton extends HTMLElement {
    async connectedCallback() {
      this._productId  = this.dataset.productId;
      this._variantId  = this.dataset.variantId;
      this._shop       = this.dataset.shop;
      this._customerId = this.dataset.customerId;
      this._apiUrl     = this.dataset.apiUrl;
      this._useApi     = !!(this._apiUrl && this._shop && this._customerId);

      const btn = this.querySelector('button');
      if (!btn) return;

      // Restore persisted state
      if (this._useApi) {
        try {
          const { items } = await apiGet(this._apiUrl, this._shop, this._customerId);
          const ids = items.map((i) => String(i.product_id));
          syncButtons(this._productId, ids.includes(String(this._productId)));
        } catch {
          btn.classList.toggle('is-active', lsHas(this._productId));
        }
      } else {
        btn.classList.toggle('is-active', lsHas(this._productId));
      }

      btn.addEventListener('click', () => this._handleClick());
    }

    async _handleClick() {
      let inWishlist;
      let items = [];

      if (this._useApi) {
        try {
          const result = await apiToggle(
            this._apiUrl, this._shop, this._customerId,
            this._productId, this._variantId
          );
          inWishlist = result.in_wishlist;
          items      = result.items.map((i) => String(i.product_id));
        } catch {
          // API failed — fall back to localStorage
          inWishlist = lsToggle(this._productId);
          items      = lsGet();
        }
      } else {
        inWishlist = lsToggle(this._productId);
        items      = lsGet();
      }

      syncButtons(this._productId, inWishlist);

      document.dispatchEvent(
        new CustomEvent('wishlist:change', {
          bubbles: true,
          detail: {
            productId:  this._productId,
            variantId:  this._variantId,
            inWishlist,
            items,
          },
        })
      );
    }
  }

  if (!customElements.get('wishlist-button')) {
    customElements.define('wishlist-button', WishlistButton);
  }
})();
