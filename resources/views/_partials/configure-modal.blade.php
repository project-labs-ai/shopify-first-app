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
                    <button type="button" onclick="document.getElementById('configure-modal').close()" class="rounded-lg p-1.5 text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                {{-- Body --}}
                <div class="px-6 py-5 space-y-6 max-h-[70vh] overflow-y-auto">

                    {{-- Theme Installation --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-900 mb-3">Theme</label>
                        <div class="rounded-lg border border-gray-200 bg-gray-50 px-4 py-3 space-y-3">
                            <select id="theme-select" onchange="handleThemeSelect(this.value)"
                                class="block w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 disabled:opacity-50 disabled:cursor-not-allowed"
                                disabled>
                                <option>Loading themes…</option>
                            </select>
                            <div class="flex items-center justify-between">
                                <span id="theme-badge" class="hidden"></span>
                                <button id="theme-toggle-btn" type="button" onclick="handleThemeToggle(this)"
                                    class="inline-flex items-center gap-1.5 rounded-lg border px-3 py-1.5 text-xs font-semibold transition disabled:opacity-50 disabled:cursor-not-allowed" disabled>
                                    <svg id="theme-toggle-spinner" class="hidden h-3 w-3 animate-spin" viewBox="0 0 24 24" fill="none">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 0 1 4 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    <span id="theme-toggle-text">…</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-gray-100"></div>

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
                            <button type="button" id="preview-btn" class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-indigo-500">
                                <svg id="preview-icon" class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"></svg>
                                <span id="preview-label">Add to Wishlist</span>
                            </button>
                        </div>
                    </div>

                </div>

                {{-- Footer --}}
                <div class="flex items-center justify-end gap-3 border-t border-gray-200 bg-gray-50 px-6 py-4">
                    <button type="button" onclick="document.getElementById('configure-modal').close()" class="rounded-lg px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-300">Cancel</button>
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
    const configureModal = document.getElementById('configure-modal');
    let themesData      = [];
    let selectedThemeId = null;

    configureModal.addEventListener('toggle', function (e) {
        if (e.newState === 'open') {
            loadThemeSettings();
            loadThemeStatus();
        }
    });

    // ── Theme status ──────────────────────────────────────────

    function loadThemeStatus() {
        const select    = document.getElementById('theme-select');
        const toggleBtn = document.getElementById('theme-toggle-btn');

        select.disabled = true;
        toggleBtn.disabled = true;
        select.innerHTML = '<option>Loading themes…</option>';

        fetch('{{ route("settings.theme.status") }}')
            .then(r => r.json())
            .then(data => {
                themesData = (data.themes ?? []).map(t => ({ ...t, id: String(t.id) }));
                selectedThemeId = data.active_id ? String(data.active_id) : (themesData[0]?.id ?? null);

                select.innerHTML = themesData.map(t => {
                    const label = t.name + (t.role === 'main' ? ' (Active)' : '');
                    return `<option value="${t.id}" ${t.id === selectedThemeId ? 'selected' : ''}>${label}</option>`;
                }).join('');

                select.disabled = themesData.length === 0;
                renderThemeToggle();
            })
            .catch(() => {
                select.innerHTML = '<option>Unable to load themes</option>';
            });
    }

    function handleThemeSelect(value) {
        selectedThemeId = value ? String(value) : null;
        renderThemeToggle();
    }

    function renderThemeToggle() {
        const badge      = document.getElementById('theme-badge');
        const toggleBtn  = document.getElementById('theme-toggle-btn');
        const toggleText = document.getElementById('theme-toggle-text');

        const theme     = themesData.find(t => t.id === selectedThemeId);
        const installed = theme?.installed ?? false;

        if (!selectedThemeId || !theme) {
            badge.className = 'hidden';
            toggleBtn.disabled = true;
            toggleText.textContent = '…';
            return;
        }

        badge.classList.remove('hidden');
        toggleBtn.disabled = false;

        if (installed) {
            badge.className   = 'inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium bg-green-50 text-green-700 ring-1 ring-green-600/20';
            badge.textContent = 'Installed';
            toggleBtn.className  = 'inline-flex items-center gap-1.5 rounded-lg border border-red-300 bg-white px-3 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-50 transition disabled:opacity-50 disabled:cursor-not-allowed';
            toggleText.textContent = 'Remove';
        } else {
            badge.className   = 'inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium bg-gray-100 text-gray-600';
            badge.textContent = 'Not installed';
            toggleBtn.className  = 'inline-flex items-center gap-1.5 rounded-lg border border-indigo-300 bg-white px-3 py-1.5 text-xs font-semibold text-indigo-600 hover:bg-indigo-50 transition disabled:opacity-50 disabled:cursor-not-allowed';
            toggleText.textContent = 'Add to Theme';
        }
    }

    function handleThemeToggle(btn) {
        const spinner = document.getElementById('theme-toggle-spinner');
        const text    = document.getElementById('theme-toggle-text');
        const theme   = themesData.find(t => t.id === selectedThemeId);

        if (!theme) return;

        btn.disabled = true;
        spinner.classList.remove('hidden');
        text.textContent = theme.installed ? 'Removing…' : 'Adding…';

        fetch(`/settings/theme/${selectedThemeId}/install`, {
            method: theme.installed ? 'DELETE' : 'POST',
            headers: { 'Content-Type': 'application/json' },
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                theme.installed = !theme.installed;
                renderThemeToggle();
            } else {
                alert('Error: ' + (data.message ?? 'Operation failed.'));
                if (data.refresh_themes) {
                    loadThemeStatus();
                }
            }
        })
        .catch(() => alert('Network error. Please try again.'))
        .finally(() => {
            btn.disabled = false;
            spinner.classList.add('hidden');
        });
    }

    // ── Settings ──────────────────────────────────────────────

    function loadThemeSettings() {
        fetch('{{ route("settings.theme.get") }}')
            .then(r => r.json())
            .then(s => {
                setRadioGroup('icon_style', s.icon_style);
                setRadioGroup('button_style', s.button_style);
                setColorField('primary_color', s.primary_color);
                setColorField('active_color', s.active_color);
                document.querySelector('[name="button_label"]').value = s.button_label;
                document.querySelector('[name="button_position"]').value = s.button_position;
                updatePreview(s);
            })
            .catch(() => {});
    }

    function setRadioGroup(name, value) {
        document.querySelectorAll(`[name="${name}"]`).forEach(radio => {
            const active = radio.value === value;
            radio.checked = active;
            const label = radio.closest('label');
            label.classList.toggle('border-indigo-500', active);
            label.classList.toggle('bg-indigo-50', active);
            label.classList.toggle('border-gray-200', !active);
            label.querySelectorAll('svg').forEach(svg => {
                svg.classList.toggle('text-indigo-600', active);
                svg.classList.toggle('text-gray-500', !active);
            });
            label.querySelectorAll('span').forEach(span => {
                span.classList.toggle('text-indigo-700', active);
                span.classList.toggle('text-gray-600', !active);
            });
        });
    }

    function setColorField(name, value) {
        const picker = document.querySelector(`[name="${name}"]`);
        picker.value = value;
        picker.nextElementSibling.value = value;
    }

    const ICON_PATHS = {
        heart:    '<path d="M11.645 20.91l-.007-.003-.022-.012a15.247 15.247 0 0 1-.383-.218 25.18 25.18 0 0 1-4.244-3.17C4.688 15.36 2.25 12.174 2.25 8.25 2.25 5.322 4.714 3 7.688 3A5.5 5.5 0 0 1 12 5.052 5.5 5.5 0 0 1 16.313 3c2.973 0 5.437 2.322 5.437 5.25 0 3.925-2.438 7.111-4.739 9.256a25.175 25.175 0 0 1-4.244 3.17 15.247 15.247 0 0 1-.383.219l-.022.012-.007.004-.003.001a.752.752 0 0 1-.704 0l-.003-.001z"/>',
        star:     '<path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.006 5.404.434c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.434 2.082-5.005z" clip-rule="evenodd"/>',
        bookmark: '<path fill-rule="evenodd" d="M6.32 2.577a49.255 49.255 0 0 1 11.36 0c1.497.174 2.57 1.46 2.57 2.93V21a.75.75 0 0 1-1.085.67L12 18.089l-7.165 3.583A.75.75 0 0 1 3.75 21V5.507c0-1.47 1.073-2.756 2.57-2.93z" clip-rule="evenodd"/>',
    };

    function updatePreview(s) {
        const btn   = document.getElementById('preview-btn');
        const label = document.getElementById('preview-label');
        const icon  = document.getElementById('preview-icon');

        btn.style.backgroundColor = s.primary_color;
        label.textContent = s.button_label;
        label.classList.toggle('hidden', s.button_style === 'icon_only');
        icon.innerHTML = ICON_PATHS[s.icon_style] ?? ICON_PATHS.heart;
    }

    // Sync color text inputs with picker
    document.querySelectorAll('[name="primary_color"], [name="active_color"]').forEach(picker => {
        picker.addEventListener('input', function () {
            this.nextElementSibling.value = this.value;
            if (this.name === 'primary_color') {
                document.getElementById('preview-btn').style.backgroundColor = this.value;
            }
        });
        picker.nextElementSibling.addEventListener('input', function () {
            const hex = this.value;
            if (/^#[0-9a-fA-F]{6}$/.test(hex)) {
                this.previousElementSibling.value = hex;
                if (this.previousElementSibling.name === 'primary_color') {
                    document.getElementById('preview-btn').style.backgroundColor = hex;
                }
            }
        });
    });

    document.querySelector('[name="button_label"]').addEventListener('input', function () {
        document.getElementById('preview-label').textContent = this.value;
    });

    document.querySelectorAll('[name="button_style"]').forEach(radio => {
        radio.addEventListener('change', function () {
            setRadioGroup('button_style', this.value);
            document.getElementById('preview-label').classList.toggle('hidden', this.value === 'icon_only');
        });
    });

    document.querySelectorAll('[name="icon_style"]').forEach(radio => {
        radio.addEventListener('change', function () {
            setRadioGroup('icon_style', this.value);
            document.getElementById('preview-icon').innerHTML = ICON_PATHS[this.value] ?? ICON_PATHS.heart;
        });
    });

    // ── Save ──────────────────────────────────────────────────

    function handleSaveTheme(btn) {
        const spinner = document.getElementById('save-spinner');
        const text    = document.getElementById('save-text');

        btn.disabled = true;
        spinner.classList.remove('hidden');
        text.textContent = 'Saving…';

        const payload = {
            icon_style:      document.querySelector('[name="icon_style"]:checked')?.value,
            primary_color:   document.querySelector('[name="primary_color"]').value,
            active_color:    document.querySelector('[name="active_color"]').value,
            button_style:    document.querySelector('[name="button_style"]:checked')?.value,
            button_label:    document.querySelector('[name="button_label"]').value,
            button_position: document.querySelector('[name="button_position"]').value,
        };

        fetch('{{ route("settings.theme.save") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload),
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                configureModal.close();
            } else {
                alert(data.message ?? 'Failed to save settings.');
            }
        })
        .catch(() => alert('Network error. Please try again.'))
        .finally(() => {
            btn.disabled = false;
            spinner.classList.add('hidden');
            text.textContent = 'Save Changes';
        });
    }
</script>
