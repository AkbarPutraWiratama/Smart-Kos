<div class="rounded-xl border border-gray-200 bg-white px-3 py-2.5 shadow-theme-xs dark:border-gray-800 dark:bg-white/[0.03]">
    <form method="GET" action="{{ route('admin.expenses.index') }}" class="flex flex-wrap items-end gap-2">
        {{-- Search --}}
        <div class="flex min-w-40 flex-1 flex-col gap-0.5">
            <label class="text-[10px] font-medium leading-none text-gray-500 dark:text-gray-400">Cari judul</label>
            <input
                type="text"
                name="search"
                value="{{ $search }}"
                placeholder="Cari pengeluaran…"
                class="h-8 w-full rounded-lg border border-gray-300 bg-white px-2 text-xs text-gray-700 outline-none focus:border-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300"
            >
        </div>

        {{-- Category + Location grouped side-by-side --}}
        <div class="flex gap-2">
            <div class="flex flex-col gap-0.5">
                <label class="text-[10px] font-medium leading-none text-gray-500 dark:text-gray-400">Kategori</label>
                <select name="category_id" onchange="this.form.submit()"
                    class="h-8 rounded-lg border border-gray-300 bg-white px-2 text-xs text-gray-700 outline-none focus:border-brand-500 sm:min-w-36 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300">
                    <option value="">Semua kategori</option>
                    @foreach ($categories->groupBy('type') as $type => $cats)
                        <optgroup label="{{ ucfirst($type) }}">
                            @foreach ($cats as $cat)
                                <option value="{{ $cat->id }}" @selected((string)$categoryId === (string)$cat->id)>{{ $cat->name }}</option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
            </div>

            <div class="flex flex-col gap-0.5">
                <label class="text-[10px] font-medium leading-none text-gray-500 dark:text-gray-400">Lokasi</label>
                <select name="location_id" onchange="this.form.submit()"
                    class="h-8 rounded-lg border border-gray-300 bg-white px-2 text-xs text-gray-700 outline-none focus:border-brand-500 sm:min-w-32 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300">
                    <option value="">Semua lokasi</option>
                    @foreach ($locations as $location)
                        <option value="{{ $location->id }}" @selected((string)$locationId === (string)$location->id)>{{ $location->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- Time Scope — pills + month picker always on same row; picker uses visibility to avoid layout shift --}}
        <div x-data="{ ts: @js($timeScope) }" class="flex flex-col gap-0.5">
            <label class="text-[10px] font-medium leading-none text-gray-500 dark:text-gray-400">Periode</label>
            <div class="flex items-center gap-1.5">
                <div class="flex items-center gap-1 rounded-lg border border-gray-200 bg-gray-50 p-0.5 dark:border-gray-700 dark:bg-gray-800/60">
                    @foreach (['month' => 'Bulan', 'year' => 'Tahun', 'all' => 'Semua'] as $sv => $slabel)
                        <button type="button"
                            @click="ts = '{{ $sv }}'; if ('{{ $sv }}' === 'all') { $nextTick(() => $el.closest('form').submit()); }"
                            class="rounded-md px-2 py-0.5 text-xs font-medium transition-all"
                            :class="ts === '{{ $sv }}' ? 'bg-white text-gray-800 shadow-theme-xs dark:bg-gray-700 dark:text-white/90' : 'text-gray-500 hover:text-gray-700 dark:text-gray-400'"
                        >{{ $slabel }}</button>
                    @endforeach
                    <input type="hidden" name="time_scope" :value="ts">
                </div>
                {{-- Always rendered to hold space; visibility toggled so pills never shift --}}
                <div class="min-w-28" :style="ts !== 'month' ? 'visibility:hidden;pointer-events:none' : ''">
                    <input
                        type="month"
                        name="month"
                        value="{{ $month }}"
                        onchange="this.form.submit()"
                        class="h-8 w-full rounded-lg border border-gray-300 bg-white px-2 text-xs text-gray-700 outline-none focus:border-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300"
                    >
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="flex items-center gap-1.5">
            <button type="submit"
                class="inline-flex h-8 items-center rounded-lg bg-brand-500 px-3 text-xs font-semibold text-white transition hover:bg-brand-600">
                Terapkan
            </button>
            <a href="{{ route('admin.expenses.index') }}"
                class="inline-flex h-8 items-center rounded-lg border border-gray-200 px-3 text-xs font-medium text-gray-600 transition hover:bg-gray-50 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-800">
                Reset
            </a>
        </div>
    </form>
</div>
