<button command="show-modal" commandfor="configure-modal" class="inline-flex items-center gap-1.5 rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
        <path stroke-linecap="round" stroke-linejoin="round" d="M4.098 19.902a3.75 3.75 0 0 0 5.304 0l6.401-6.402M6.75 21A3.75 3.75 0 0 1 3 17.25V4.125C3 3.504 3.504 3 4.125 3h5.25c.621 0 1.125.504 1.125 1.125v4.072M6.75 21a3.75 3.75 0 0 0 3.75-3.75V8.197M6.75 21h13.125c.621 0 1.125-.504 1.125-1.125v-5.25c0-.621-.504-1.125-1.125-1.125h-4.072M10.5 8.197l2.88-2.88c.438-.439 1.15-.439 1.59 0l3.712 3.713c.44.44.44 1.152 0 1.59l-2.879 2.88M6.75 17.25h.008v.008H6.75v-.008z"/>
    </svg>
    Configure Theme
</button>

<el-dialog>
    <dialog id="configure-modal" aria-labelledby="configure-modal-title" class="fixed inset-0 size-auto max-h-none max-w-none overflow-y-auto bg-transparent backdrop:bg-transparent">
        <el-dialog-backdrop class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity data-closed:opacity-0 data-enter:duration-300 data-enter:ease-out data-leave:duration-200 data-leave:ease-in"></el-dialog-backdrop>

        <div tabindex="0" class="flex min-h-full items-end justify-center p-4 text-center focus:outline-none sm:items-center sm:p-0">
            <el-dialog-panel class="relative transform overflow-hidden rounded-xl bg-white text-left shadow-2xl transition-all data-closed:translate-y-4 data-closed:opacity-0 data-enter:duration-300 data-enter:ease-out data-leave:duration-200 data-leave:ease-in sm:my-8 sm:w-full sm:max-w-xl data-closed:sm:translate-y-0 data-closed:sm:scale-95">

                {{-- Header --}}
                <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4">
                    <div class="flex items-center gap-3">
                        <div class="flex size-10 shrink-0 items-center justify-center rounded-lg bg-indigo-50">
                            <svg class="h-5 w-5 text-indigo-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.098 19.902a3.75 3.75 0 0 0 5.304 0l6.401-6.402M6.75 21A3.75 3.75 0 0 1 3 17.25V4.125C3 3.504 3.504 3 4.125 3h5.25c.621 0 1.125.504 1.125 1.125v4.072M6.75 21a3.75 3.75 0 0 0 3.75-3.75V8.197M6.75 21h13.125c.621 0 1.125-.504 1.125-1.125v-5.25c0-.621-.504-1.125-1.125-1.125h-4.072M10.5 8.197l2.88-2.88c.438-.439 1.15-.439 1.59 0l3.712 3.713c.44.44.44 1.152 0 1.59l-2.879 2.88M6.75 17.25h.008v.008H6.75v-.008z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 id="configure-modal-title" class="text-base font-semibold text-gray-900">Configure Theme</h3>
                            <p class="text-sm text-gray-500">Customize the wishlist appearance on your storefront</p>
                        </div>
                    </div>
                    <button type="button" command="close" commandfor="configure-modal" class="rounded-lg p-1.5 text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                {{-- Body --}}
                <div class="px-6 py-5 space-y-6 max-h-[70vh] overflow-y-auto">

                    {{-- Icon Style --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-900 mb-3">Wishlist Icon</label>
                        <div class="grid grid-cols-3 gap-3">
                            <label class="relative flex cursor-pointer flex-col items-center gap-2 rounded-lg border-2 border-indigo-500 bg-indigo-50 p-4 text-center">
                                <input type="radio" name="icon_style" value="heart" class="sr-only" checked>
                                <svg class="h-6 w-6 text-indigo-600" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M11.645 20.91l-.007-.003-.022-.012a15.247 15.247 0 0 1-.383-.218 25.18 25.18 0 0 1-4.244-3.17C4.688 15.36 2.25 12.174 2.25 8.25 2.25 5.322 4.714 3 7.688 3A5.5 5.5 0 0 1 12 5.052 5.5 5.5 0 0 1 16.313 3c2.973 0 5.437 2.322 5.437 5.25 0 3.925-2.438 7.111-4.739 9.256a25.175 25.175 0 0 1-4.244 3.17 15.247 15.247 0 0 1-.383.219l-.022.012-.007.004-.003.001a.752.752 0 0 1-.704 0l-.003-.001z"/>
                                </svg>
                                <span class="text-xs font-medium text-indigo-700">Heart</span>
                            </label>
                            <label class="relative flex cursor-pointer flex-col items-center gap-2 rounded-lg border-2 border-gray-200 p-4 text-center hover:border-gray-300 hover:bg-gray-50">
                                <input type="radio" name="icon_style" value="star" class="sr-only">
                                <svg class="h-6 w-6 text-gray-500" viewBox="0 0 24 24" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.006 5.404.434c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.434 2.082-5.005z" clip-rule="evenodd"/>
                                </svg>
                                <span class="text-xs font-medium text-gray-600">Star</span>
                            </label>
                            <label class="relative flex cursor-pointer flex-col items-center gap-2 rounded-lg border-2 border-gray-200 p-4 text-center hover:border-gray-300 hover:bg-gray-50">
                                <input type="radio" name="icon_style" value="bookmark" class="sr-only">
                                <svg class="h-6 w-6 text-gray-500" viewBox="0 0 24 24" fill="currentColor">
                                    <path fill-rule="evenodd" d="M6.32 2.577a49.255 49.255 0 0 1 11.36 0c1.497.174 2.57 1.46 2.57 2.93V21a.75.75 0 0 1-1.085.67L12 18.089l-7.165 3.583A.75.75 0 0 1 3.75 21V5.507c0-1.47 1.073-2.756 2.57-2.93z" clip-rule="evenodd"/>
                                </svg>
                                <span class="text-xs font-medium text-gray-600">Bookmark</span>
                            </label>
                        </div>
                    </div>

                    {{-- Colors --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-900 mb-3">Colors</label>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1.5">Primary Color</label>
                                <div class="flex items-center gap-2">
                                    <input type="color" name="primary_color" value="#4f46e5" class="h-9 w-9 cursor-pointer rounded-lg border border-gray-300 p-0.5">
                                    <input type="text" value="#4f46e5" class="block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-900 font-mono shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1.5">Icon Color (Active)</label>
                                <div class="flex items-center gap-2">
                                    <input type="color" name="active_color" value="#ef4444" class="h-9 w-9 cursor-pointer rounded-lg border border-gray-300 p-0.5">
                                    <input type="text" value="#ef4444" class="block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-900 font-mono shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Button Style --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-900 mb-3">Button Style</label>
                        <div class="grid grid-cols-2 gap-3">
                            <label class="relative flex cursor-pointer items-center justify-center gap-2 rounded-lg border-2 border-indigo-500 bg-indigo-50 px-4 py-3">
                                <input type="radio" name="button_style" value="icon_text" class="sr-only" checked>
                                <svg class="h-4 w-4 text-indigo-600" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M11.645 20.91l-.007-.003-.022-.012a15.247 15.247 0 0 1-.383-.218 25.18 25.18 0 0 1-4.244-3.17C4.688 15.36 2.25 12.174 2.25 8.25 2.25 5.322 4.714 3 7.688 3A5.5 5.5 0 0 1 12 5.052 5.5 5.5 0 0 1 16.313 3c2.973 0 5.437 2.322 5.437 5.25 0 3.925-2.438 7.111-4.739 9.256a25.175 25.175 0 0 1-4.244 3.17 15.247 15.247 0 0 1-.383.219l-.022.012-.007.004-.003.001a.752.752 0 0 1-.704 0l-.003-.001z"/>
                                </svg>
                                <span class="text-sm font-medium text-indigo-700">Icon + Text</span>
                            </label>
                            <label class="relative flex cursor-pointer items-center justify-center gap-2 rounded-lg border-2 border-gray-200 px-4 py-3 hover:border-gray-300 hover:bg-gray-50">
                                <input type="radio" name="button_style" value="icon_only" class="sr-only">
                                <svg class="h-4 w-4 text-gray-500" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M11.645 20.91l-.007-.003-.022-.012a15.247 15.247 0 0 1-.383-.218 25.18 25.18 0 0 1-4.244-3.17C4.688 15.36 2.25 12.174 2.25 8.25 2.25 5.322 4.714 3 7.688 3A5.5 5.5 0 0 1 12 5.052 5.5 5.5 0 0 1 16.313 3c2.973 0 5.437 2.322 5.437 5.25 0 3.925-2.438 7.111-4.739 9.256a25.175 25.175 0 0 1-4.244 3.17 15.247 15.247 0 0 1-.383.219l-.022.012-.007.004-.003.001a.752.752 0 0 1-.704 0l-.003-.001z"/>
                                </svg>
                                <span class="text-sm font-medium text-gray-600">Icon Only</span>
                            </label>
                        </div>
                    </div>

                    {{-- Button Label --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-900 mb-1.5" for="btn-label">Button Label</label>
                        <input type="text" id="btn-label" name="button_label" class="block w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm text-gray-900 placeholder-gray-400 shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500" value="Add to Wishlist">
                    </div>

                    {{-- Position --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-900 mb-1.5" for="btn-position">Button Position</label>
                        <select id="btn-position" name="button_position" class="block w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
                            <option value="below_add_to_cart">Below Add to Cart</option>
                            <option value="above_add_to_cart">Above Add to Cart</option>
                            <option value="next_to_add_to_cart">Next to Add to Cart</option>
                            <option value="product_image">On Product Image</option>
                        </select>
                    </div>

                    {{-- Preview --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-900 mb-3">Preview</label>
                        <div class="rounded-lg border border-gray-200 bg-gray-50 p-6 flex items-center justify-center">
                            <button type="button" class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-indigo-500">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/>
                                </svg>
                                Add to Wishlist
                            </button>
                        </div>
                    </div>

                </div>

                {{-- Footer --}}
                <div class="flex items-center justify-end gap-3 border-t border-gray-200 bg-gray-50 px-6 py-4">
                    <button type="button" command="close" commandfor="configure-modal" class="rounded-lg px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-300">Cancel</button>
                    <button type="button" id="save-theme-btn" onclick="handleSaveTheme(this)" class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed">
                        <svg id="save-spinner" class="hidden h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 0 1 4 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span id="save-text">Save Changes</span>
                    </button>
                </div>

            </el-dialog-panel>
        </div>
    </dialog>
</el-dialog>

<script>
    function handleSaveTheme(btn) {
        const spinner = document.getElementById('save-spinner');
        const text = document.getElementById('save-text');

        btn.disabled = true;
        spinner.classList.remove('hidden');
        text.textContent = 'Saving...';

        // Simulate save — replace with actual AJAX call
        setTimeout(() => {
            btn.disabled = false;
            spinner.classList.add('hidden');
            text.textContent = 'Save Changes';
            document.getElementById('configure-modal').close();
        }, 2000);
    }
</script>
