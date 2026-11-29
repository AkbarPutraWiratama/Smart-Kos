<div class="rounded-xl border border-gray-200 bg-white px-3 py-2.5 shadow-theme-xs dark:border-gray-800 dark:bg-white/[0.03]">
    <form method="GET" action="{{ route('admin.payroll.index') }}" class="flex flex-wrap items-center gap-2">
        {{-- Staff selector --}}
        <div class="flex flex-col gap-0.5">
            <label class="text-[10px] font-medium leading-none text-gray-500 dark:text-gray-400">Staf</label>
            <select name="staff_id" onchange="this.form.submit()"
                class="h-8 w-full rounded-lg border border-gray-300 bg-white px-2 text-xs text-gray-700 outline-none focus:border-brand-500 sm:w-auto sm:min-w-40 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300">
                <option value="">Semua Staf</option>
                @foreach ($staffList as $staff)
                    <option value="{{ $staff->id }}" @selected((string)$selectedStaffId === (string)$staff->id)>{{ $staff->name }}</option>
                @endforeach
            </select>
        </div>

        {{-- Time Scope selector --}}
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

                {{-- Fixed-width sub-picker slot so adjacent buttons never shift --}}
                <div class="w-32 shrink-0">
                    <div x-show="ts === 'month'" x-cloak>
                        <input
                            type="month"
                            name="month"
                            value="{{ $month }}"
                            onchange="this.form.submit()"
                            class="h-8 w-full rounded-lg border border-gray-300 bg-white px-2 text-xs text-gray-700 outline-none focus:border-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300"
                        >
                    </div>

                    <div x-show="ts === 'year'" x-cloak>
                        <select name="year" onchange="this.form.submit()"
                            class="h-8 w-full rounded-lg border border-gray-300 bg-white px-2 text-xs text-gray-700 outline-none focus:border-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300">
                            @foreach (range(now()->year, max(2020, now()->year - 5), -1) as $y)
                                <option value="{{ $y }}" @selected($year === $y)>{{ $y }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-1.5 self-end">
            <button type="submit"
                class="inline-flex h-8 items-center rounded-lg bg-brand-500 px-3 text-xs font-semibold text-white transition hover:bg-brand-600">
                Terapkan
            </button>
            <a href="{{ route('admin.payroll.index') }}"
                class="inline-flex h-8 items-center rounded-lg border border-gray-200 px-3 text-xs font-medium text-gray-600 transition hover:bg-gray-50 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-800">
                Reset
            </a>
        </div>
    </form>
</div>
