@props([
    'categories',
    'selected' => null,
    'inputId' => 'category_id',
    'required' => true,
    'compact' => false,
])

@php
    $categoryPayload = $categories->map(fn ($cat) => [
        'id' => (string) $cat->id,
        'name' => $cat->name,
        'type' => $cat->type,
    ])->values();
@endphp

<div
    x-data="{
        categories: @js($categoryPayload),
        selectedId: @js($selected ? (string) $selected : ''),
        previousId: @js($selected ? (string) $selected : ''),
        isCreating: false,
        newName: '',
        newType: 'operational',
        saving: false,
        errorMsg: '',
        typeLabels: {
            operational: 'Operasional',
            maintenance: 'Pemeliharaan',
            other: 'Lainnya',
        },
        groupedCategories() {
            const order = ['operational', 'maintenance', 'other'];
            return order
                .map(type => ({
                    type,
                    label: this.typeLabels[type] || type,
                    items: this.categories.filter(c => c.type === type),
                }))
                .filter(g => g.items.length > 0);
        },
        handleSelectChange(e) {
            if (e.target.value === '__new__') {
                this.selectedId = this.previousId;
                e.target.value = this.previousId;
                this.openCreator();
                return;
            }
            this.previousId = this.selectedId;
        },
        openCreator() {
            this.isCreating = true;
            this.errorMsg = '';
            this.$nextTick(() => this.$refs.newCategoryName?.focus());
        },
        closeCreator() {
            this.isCreating = false;
            this.newName = '';
            this.errorMsg = '';
        },
        async saveCategory() {
            const trimmed = this.newName.trim();
            if (!trimmed) {
                this.errorMsg = 'Nama kategori wajib diisi.';
                return;
            }
            this.saving = true;
            this.errorMsg = '';

            try {
                const res = await fetch(@js(route('admin.expense-categories.store')), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]')?.content || @js(csrf_token()),
                    },
                    body: JSON.stringify({
                        name: trimmed,
                        type: this.newType,
                    }),
                });

                const data = await res.json();
                if (!res.ok) {
                    this.errorMsg = data?.errors?.name?.[0] || data?.errors?.type?.[0] || data?.message || 'Gagal menambah kategori.';
                    return;
                }

                const cat = {
                    id: String(data.category.id),
                    name: data.category.name,
                    type: data.category.type,
                };

                if (!this.categories.some(c => c.id === cat.id)) {
                    this.categories.push(cat);
                }

                this.selectedId = cat.id;
                this.previousId = cat.id;
                this.closeCreator();
            } catch (err) {
                this.errorMsg = 'Terjadi kesalahan jaringan. Coba lagi.';
            } finally {
                this.saving = false;
            }
        }
    }"
>
    <div class="flex items-center justify-between gap-2 {{ $compact ? 'mb-1' : 'mb-2' }}">
        <label for="{{ $inputId }}" class="block {{ $compact ? 'text-xs font-semibold' : 'text-sm font-medium' }} text-gray-700 dark:text-gray-300">
            Kategori @if ($required)<span class="text-error-500">*</span>@endif
        </label>
        <button
            type="button"
            @click="isCreating ? closeCreator() : openCreator()"
            class="inline-flex items-center gap-1 text-[11px] font-semibold text-brand-600 transition hover:text-brand-700 dark:text-brand-400 dark:hover:text-brand-300"
        >
            <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            <span x-text="isCreating ? 'Tutup' : 'Kategori Baru'"></span>
        </button>
    </div>

    <select
        id="{{ $inputId }}"
        name="category_id"
        x-model="selectedId"
        @change="handleSelectChange($event)"
        @if ($required) required @endif
        class="{{ $compact ? 'h-9.5 rounded-xl px-3 text-sm' : 'h-11 rounded-lg px-4 text-sm' }} w-full border border-gray-300 bg-white text-gray-800 outline-none transition focus:border-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
    >
        <option value="">-- Pilih kategori --</option>
        <template x-for="group in groupedCategories()" :key="group.type">
            <optgroup :label="group.label">
                <template x-for="cat in group.items" :key="cat.id">
                    <option :value="cat.id" x-text="cat.name" :selected="selectedId === cat.id"></option>
                </template>
            </optgroup>
        </template>
        <option value="__new__" class="font-semibold text-brand-600">+ Buat Kategori Baru...</option>
    </select>

    {{-- Inline Create Category Box --}}
    <div
        x-show="isCreating"
        x-cloak
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 -translate-y-1"
        x-transition:enter-end="opacity-100 translate-y-0"
        class="mt-2 rounded-xl border border-brand-200 bg-brand-50/50 p-2.5 dark:border-brand-500/30 dark:bg-brand-500/10"
    >
        <p class="mb-2 text-[11px] font-semibold text-brand-700 dark:text-brand-300">
            Tambah Kategori Pengeluaran Baru
        </p>
        <div class="grid grid-cols-1 gap-2 sm:grid-cols-5">
            <input
                type="text"
                x-ref="newCategoryName"
                x-model="newName"
                @keydown.enter.prevent="saveCategory()"
                maxlength="100"
                placeholder="Nama kategori (cth. Internet)"
                class="h-8 rounded-lg border border-gray-300 bg-white px-2.5 text-xs text-gray-800 outline-none focus:border-brand-500 sm:col-span-3 dark:border-gray-700 dark:bg-gray-900 dark:text-white"
            />
            <select
                x-model="newType"
                class="h-8 rounded-lg border border-gray-300 bg-white px-2 text-xs text-gray-800 outline-none focus:border-brand-500 sm:col-span-2 dark:border-gray-700 dark:bg-gray-900 dark:text-white"
            >
                <option value="operational">Operasional</option>
                <option value="maintenance">Pemeliharaan</option>
                <option value="other">Lainnya</option>
            </select>
        </div>
        <p x-show="errorMsg" x-cloak x-text="errorMsg" class="mt-1.5 text-[11px] font-medium text-error-600 dark:text-error-400"></p>
        <div class="mt-2 flex items-center justify-end gap-1.5">
            <button
                type="button"
                @click="closeCreator()"
                :disabled="saving"
                class="h-7 rounded-lg border border-gray-300 bg-white px-2.5 text-xs font-medium text-gray-600 transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
            >
                Batal
            </button>
            <button
                type="button"
                @click="saveCategory()"
                :disabled="saving"
                class="inline-flex h-7 items-center gap-1 rounded-lg bg-brand-500 px-3 text-xs font-semibold text-white transition hover:bg-brand-600 disabled:opacity-60"
            >
                <span x-text="saving ? 'Menyimpan...' : 'Simpan Kategori'"></span>
            </button>
        </div>
    </div>
</div>
