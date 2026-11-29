@props([
    'inputName' => 'receipt',
    'inputRef' => 'expenseReceiptInput',
    'existingReceiptUrl' => null,
    'existingReceiptName' => null,
    'existingIsPdf' => false,
    'label' => 'Struk / Bukti (Opsional)',
    'helperText' => 'JPG, PNG, atau PDF — maks. 4 MB',
])

<div
    x-data="{
        file: null,
        preview: null,
        selected: false,
        existingUrl: @js($existingReceiptUrl),
        existingName: @js($existingReceiptName ?: 'Struk Tersimpan'),
        existingIsPdf: @js((bool) $existingIsPdf),
        removeExisting: false,
        syncInput() {
            const transfer = new DataTransfer();
            if (this.file) {
                transfer.items.add(this.file);
            }
            this.$refs['{{ $inputRef }}'].files = transfer.files;
        },
        setFile(e) {
            const incoming = e.target.files?.[0];
            if (!incoming) return;

            if (this.preview?.src) {
                URL.revokeObjectURL(this.preview.src);
            }

            const isPdf = incoming.type === 'application/pdf' || incoming.name.toLowerCase().endsWith('.pdf');
            this.file = incoming;
            this.preview = {
                name: incoming.name,
                size: (incoming.size / 1024).toFixed(0) + ' KB',
                isPdf,
                src: isPdf ? null : URL.createObjectURL(incoming),
            };
            this.selected = false;
            this.removeExisting = false;
            this.syncInput();
        },
        removeCurrent() {
            if (this.preview) {
                if (this.preview.src) {
                    URL.revokeObjectURL(this.preview.src);
                }
                this.file = null;
                this.preview = null;
                this.selected = false;
                this.syncInput();
                return;
            }
            if (this.existingUrl && !this.removeExisting) {
                this.removeExisting = true;
                this.selected = false;
            }
        },
        hasVisibleItem() {
            return Boolean(this.preview) || (Boolean(this.existingUrl) && !this.removeExisting);
        },
        resetAll() {
            if (this.preview?.src) {
                URL.revokeObjectURL(this.preview.src);
            }
            this.file = null;
            this.preview = null;
            this.selected = false;
            this.removeExisting = false;
            this.syncInput();
        }
    }"
    @reset-expense-receipt-picker.window="resetAll()"
>
    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300">
        {{ $label }}
    </label>

    {{-- Drop Zone --}}
    <div
        class="mt-1.5 flex flex-col items-center justify-center rounded-xl border-2 border-dashed border-gray-200 bg-gray-50/50 p-3.5 text-center cursor-pointer transition hover:border-brand-400 hover:bg-brand-50/30 dark:border-gray-700 dark:bg-white/[0.02] dark:hover:border-brand-500/50"
        @click="$refs['{{ $inputRef }}'].click()"
        @dragover.prevent
        @drop.prevent="setFile({ target: { files: $event.dataTransfer.files } })"
    >
        <svg class="h-6 w-6 text-gray-400 dark:text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
        </svg>
        <p class="mt-1 text-xs font-medium text-gray-600 dark:text-gray-400">
            Klik atau seret struk / foto ke sini
        </p>
        <p class="text-[11px] text-gray-400">{{ $helperText }}</p>
    </div>

    {{-- Hidden real input synced via DataTransfer --}}
    <input
        type="file"
        name="{{ $inputName }}"
        accept=".jpg,.jpeg,.png,.pdf"
        class="sr-only"
        x-ref="{{ $inputRef }}"
        @change="setFile($event)"
    />
    <input type="hidden" name="remove_receipt" :value="removeExisting ? '1' : '0'" />

    {{-- Preview Card (mirrors post-photo-picker & location-photo-picker) --}}
    <div x-show="hasVisibleItem()" x-cloak class="mt-3">
        <div class="mb-2 flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-2">
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                    <span x-text="preview ? 'Preview struk baru' : 'Struk tersimpan'"></span>
                </p>
                <span class="text-xs text-gray-400">&bull;</span>
                <button
                    type="button"
                    @click="selected = !selected"
                    class="text-xs font-medium text-brand-500 hover:text-brand-600 dark:text-brand-400"
                >
                    <span x-text="selected ? 'Batal Pilih' : 'Pilih'"></span>
                </button>
            </div>

            <template x-if="selected">
                <button
                    type="button"
                    @click="removeCurrent()"
                    class="inline-flex w-full sm:w-auto items-center justify-center gap-1.5 rounded-lg bg-error-500 px-3 py-1.5 text-xs font-medium text-white shadow-theme-xs transition hover:bg-error-600"
                >
                    <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M8.75 1A2.75 2.75 0 006 3.75v.443c-.795.077-1.584.176-2.365.298a.75.75 0 10.23 1.482l.149-.022.841 10.518A2.75 2.75 0 007.596 19h4.807a2.75 2.75 0 002.742-2.53l.841-10.52.149.023a.75.75 0 00.23-1.482A41.03 41.03 0 0014 4.193V3.75A2.75 2.75 0 0011.25 1h-2.5zM10 4c.84 0 1.673.025 2.5.075V3.75c0-.69-.56-1.25-1.25-1.25h-2.5c-.69 0-1.25.56-1.25 1.25v.325C8.327 4.025 9.16 4 10 4zM8.58 7.72a.75.75 0 00-1.5.06l.3 7.5a.75.75 0 101.5-.06l-.3-7.5zm4.34.06a.75.75 0 10-1.5-.06l-.3 7.5a.75.75 0 101.5.06l.3-7.5z" clip-rule="evenodd" />
                    </svg>
                    <span>Hapus Struk</span>
                </button>
            </template>
        </div>

        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
            <div
                class="group relative overflow-hidden rounded-xl border border-gray-200 bg-gray-100 transition hover:shadow-theme-xs dark:border-gray-700 dark:bg-gray-800"
                :class="selected ? 'ring-2 ring-error-500 border-error-500' : ''"
            >
                {{-- Image preview (new or existing) --}}
                <template x-if="(preview && !preview.isPdf) || (!preview && existingUrl && !existingIsPdf && !removeExisting)">
                    <img
                        :src="preview ? preview.src : existingUrl"
                        :alt="preview ? preview.name : existingName"
                        class="h-28 w-full object-cover transition duration-200 group-hover:scale-105"
                    />
                </template>

                {{-- PDF preview card (new or existing) --}}
                <template x-if="(preview && preview.isPdf) || (!preview && existingUrl && existingIsPdf && !removeExisting)">
                    <div class="flex h-28 flex-col items-center justify-center gap-1 bg-gray-50 p-3 text-center dark:bg-gray-900">
                        <svg class="h-8 w-8 text-error-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                        </svg>
                        <p class="w-full truncate text-[11px] font-medium text-gray-700 dark:text-gray-300" x-text="preview ? preview.name : existingName"></p>
                        <template x-if="!preview && existingUrl">
                            <a :href="existingUrl" target="_blank" class="text-[10px] font-semibold text-brand-500 hover:underline">Buka PDF →</a>
                        </template>
                    </div>
                </template>

                {{-- Badge in Top Left --}}
                <div class="pointer-events-none absolute top-1.5 start-1.5 z-10">
                    <span
                        class="rounded px-1.5 py-0.5 text-[10px] font-semibold text-white shadow-sm backdrop-blur-sm"
                        :class="preview ? 'bg-brand-600/90' : 'bg-gray-700/85'"
                        x-text="preview ? 'Struk Baru' : 'Tersimpan'"
                    ></span>
                </div>

                {{-- Checkbox Selection in Top Right --}}
                <div class="absolute top-1.5 end-1.5 z-10">
                    <label class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-md bg-white/90 shadow-sm backdrop-blur-sm transition hover:bg-white dark:bg-gray-900/90 dark:hover:bg-gray-900">
                        <input
                            type="checkbox"
                            x-model="selected"
                            class="h-4 w-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500 dark:border-gray-600 dark:bg-gray-800"
                        />
                    </label>
                </div>

                {{-- Quick Delete Button in Bottom Right (always visible on mobile) --}}
                <div class="absolute bottom-1.5 end-1.5 z-10 opacity-100 transition sm:opacity-0 sm:group-hover:opacity-100">
                    <button
                        type="button"
                        @click.stop="removeCurrent()"
                        title="Hapus struk ini"
                        class="flex h-7 w-7 items-center justify-center rounded-lg bg-error-600/90 text-white shadow-sm transition hover:bg-error-600"
                    >
                        <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M8.75 1A2.75 2.75 0 006 3.75v.443c-.795.077-1.584.176-2.365.298a.75.75 0 10.23 1.482l.149-.022.841 10.518A2.75 2.75 0 007.596 19h4.807a2.75 2.75 0 002.742-2.53l.841-10.52.149.023a.75.75 0 00.23-1.482A41.03 41.03 0 0014 4.193V3.75A2.75 2.75 0 0011.25 1h-2.5zM10 4c.84 0 1.673.025 2.5.075V3.75c0-.69-.56-1.25-1.25-1.25h-2.5c-.69 0-1.25.56-1.25 1.25v.325C8.327 4.025 9.16 4 10 4zM8.58 7.72a.75.75 0 00-1.5.06l.3 7.5a.75.75 0 101.5-.06l-.3-7.5zm4.34.06a.75.75 0 10-1.5-.06l-.3 7.5a.75.75 0 101.5.06l.3-7.5z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
