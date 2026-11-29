@props([
    'inputName' => 'images',
    'inputRef' => 'postPhotoInput',
    'label' => 'Lampiran Foto (Opsional, maks. 10)',
    'helperText' => 'JPG, PNG, WEBP — maks. 2MB per foto',
])

<div
    x-data="{
        files: [],
        previews: [],
        selectedIndices: [],
        syncInput() {
            const transfer = new DataTransfer();
            this.files.forEach(file => transfer.items.add(file));
            this.$refs['{{ $inputRef }}'].files = transfer.files;
        },
        addFiles(e) {
            const incoming = Array.from(e.target.files || []);
            incoming.forEach(file => {
                if (this.files.length >= 10) return;
                this.files.push(file);
                this.previews.push({
                    name: file.name,
                    src: URL.createObjectURL(file),
                });
            });
            this.syncInput();
        },
        toggleSelect(index) {
            if (this.selectedIndices.includes(index)) {
                this.selectedIndices = this.selectedIndices.filter(i => i !== index);
            } else {
                this.selectedIndices.push(index);
            }
        },
        selectAll() {
            if (this.selectedIndices.length === this.previews.length) {
                this.selectedIndices = [];
            } else {
                this.selectedIndices = this.previews.map((_, idx) => idx);
            }
        },
        removeFile(index) {
            if (this.previews[index]?.src) {
                URL.revokeObjectURL(this.previews[index].src);
            }
            this.files.splice(index, 1);
            this.previews.splice(index, 1);
            this.selectedIndices = [];
            this.syncInput();
        },
        removeSelected() {
            if (this.selectedIndices.length === 0) return;
            const toRemove = new Set(this.selectedIndices);
            this.previews.forEach((p, idx) => {
                if (toRemove.has(idx) && p?.src) {
                    URL.revokeObjectURL(p.src);
                }
            });
            this.files = this.files.filter((_, idx) => !toRemove.has(idx));
            this.previews = this.previews.filter((_, idx) => !toRemove.has(idx));
            this.selectedIndices = [];
            this.syncInput();
        },
        resetAll() {
            this.previews.forEach(p => {
                if (p?.src) URL.revokeObjectURL(p.src);
            });
            this.files = [];
            this.previews = [];
            this.selectedIndices = [];
            this.syncInput();
        }
    }"
    @reset-post-photo-picker.window="resetAll()"
>
    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300">
        {{ $label }}
    </label>

    {{-- Drop Zone --}}
    <div
        class="mt-1.5 flex flex-col items-center justify-center rounded-xl border-2 border-dashed border-gray-200 bg-gray-50/50 p-4 text-center cursor-pointer hover:border-brand-400 hover:bg-brand-50/30 dark:border-gray-700 dark:bg-white/[0.02] dark:hover:border-brand-500/50 transition"
        @click="$refs['{{ $inputRef }}'].click()"
        @dragover.prevent
        @drop.prevent="addFiles({ target: { files: $event.dataTransfer.files } })"
    >
        <svg class="h-7 w-7 text-gray-400 dark:text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
        </svg>
        <p class="mt-1.5 text-sm font-medium text-gray-600 dark:text-gray-400">
            Klik atau seret foto ke sini
        </p>
        <p class="text-xs text-gray-400">{{ $helperText }}</p>
    </div>

    {{-- Hidden real input — multiple, synced via DataTransfer --}}
    <input
        type="file"
        name="{{ $inputName }}[]"
        multiple
        accept="image/jpeg,image/png,image/jpg,image/webp"
        class="sr-only"
        x-ref="{{ $inputRef }}"
        @change="addFiles($event)"
    />

    {{-- Preview Grid with Selection & Bulk Remove (like Location/Room Photo Picker) --}}
    <div x-show="previews.length > 0" x-cloak class="mt-4">
        <div class="mb-2.5 flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-2">
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                    Preview foto baru (<span x-text="previews.length"></span>)
                </p>
                <span class="text-xs text-gray-400">&bull;</span>
                <button
                    type="button"
                    @click="selectAll()"
                    class="text-xs font-medium text-brand-500 hover:text-brand-600 dark:text-brand-400"
                >
                    <span x-text="selectedIndices.length === previews.length ? 'Batal Pilih Semua' : 'Pilih Semua'"></span>
                </button>
            </div>

            <template x-if="selectedIndices.length > 0">
                <button
                    type="button"
                    @click="removeSelected()"
                    class="inline-flex w-full sm:w-auto items-center justify-center gap-1.5 rounded-lg bg-error-500 px-3 py-2 sm:py-1.5 text-xs font-medium text-white shadow-theme-xs hover:bg-error-600 transition"
                >
                    <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M8.75 1A2.75 2.75 0 006 3.75v.443c-.795.077-1.584.176-2.365.298a.75.75 0 10.23 1.482l.149-.022.841 10.518A2.75 2.75 0 007.596 19h4.807a2.75 2.75 0 002.742-2.53l.841-10.52.149.023a.75.75 0 00.23-1.482A41.03 41.03 0 0014 4.193V3.75A2.75 2.75 0 0011.25 1h-2.5zM10 4c.84 0 1.673.025 2.5.075V3.75c0-.69-.56-1.25-1.25-1.25h-2.5c-.69 0-1.25.56-1.25 1.25v.325C8.327 4.025 9.16 4 10 4zM8.58 7.72a.75.75 0 00-1.5.06l.3 7.5a.75.75 0 101.5-.06l-.3-7.5zm4.34.06a.75.75 0 10-1.5-.06l-.3 7.5a.75.75 0 101.5.06l.3-7.5z" clip-rule="evenodd" />
                    </svg>
                    <span>Hapus <span x-text="selectedIndices.length"></span> Pilihan</span>
                </button>
            </template>
        </div>

        <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
            <template x-for="(p, i) in previews" :key="i">
                <div
                    class="group relative overflow-hidden rounded-xl border border-gray-200 bg-gray-100 transition hover:shadow-theme-xs dark:border-gray-700 dark:bg-gray-800"
                    :class="selectedIndices.includes(i) ? 'ring-2 ring-error-500 border-error-500' : ''"
                >
                    <img :src="p.src" :alt="p.name" class="h-24 w-full object-cover transition duration-200 group-hover:scale-105" />

                    {{-- Badge in Top Left --}}
                    <div class="absolute top-1.5 start-1.5 z-10 pointer-events-none">
                        <span class="rounded px-1.5 py-0.5 text-[10px] font-semibold bg-brand-600/90 text-white shadow-sm backdrop-blur-sm">
                            Foto Baru
                        </span>
                    </div>

                    {{-- Checkbox Selection in Top Right --}}
                    <div class="absolute top-1.5 end-1.5 z-10">
                        <label class="flex h-6 w-6 cursor-pointer items-center justify-center rounded-md bg-white/90 shadow-sm backdrop-blur-sm transition hover:bg-white dark:bg-gray-900/90 dark:hover:bg-gray-900">
                            <input
                                type="checkbox"
                                :checked="selectedIndices.includes(i)"
                                @change="toggleSelect(i)"
                                class="h-4 w-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500 dark:border-gray-600 dark:bg-gray-800"
                            />
                        </label>
                    </div>

                    {{-- Quick Delete Button in Bottom Right --}}
                    <div class="absolute bottom-1.5 end-1.5 z-10">
                        <button
                            type="button"
                            @click.stop="removeFile(i)"
                            title="Hapus foto ini"
                            class="flex h-7 w-7 items-center justify-center rounded-lg bg-error-600/90 text-white hover:bg-error-600 transition shadow-sm"
                        >
                            <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M8.75 1A2.75 2.75 0 006 3.75v.443c-.795.077-1.584.176-2.365.298a.75.75 0 10.23 1.482l.149-.022.841 10.518A2.75 2.75 0 007.596 19h4.807a2.75 2.75 0 002.742-2.53l.841-10.52.149.023a.75.75 0 00.23-1.482A41.03 41.03 0 0014 4.193V3.75A2.75 2.75 0 0011.25 1h-2.5zM10 4c.84 0 1.673.025 2.5.075V3.75c0-.69-.56-1.25-1.25-1.25h-2.5c-.69 0-1.25.56-1.25 1.25v.325C8.327 4.025 9.16 4 10 4zM8.58 7.72a.75.75 0 00-1.5.06l.3 7.5a.75.75 0 101.5-.06l-.3-7.5zm4.34.06a.75.75 0 10-1.5-.06l-.3 7.5a.75.75 0 101.5.06l.3-7.5z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </div>
                </div>
            </template>
        </div>
    </div>
</div>
