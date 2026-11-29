<div class="rounded-xl border border-gray-200 bg-white px-3 py-2.5 shadow-theme-xs dark:border-gray-800 dark:bg-white/[0.03]">
    <form method="GET" action="{{ route('admin.profit-loss.index') }}" class="flex flex-wrap items-center gap-2">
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

                {{-- Fixed-width sub-picker slot so Lokasi & Reset never shift --}}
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
                            @foreach ($availableYears as $y)
                                <option value="{{ $y }}" @selected($year === $y)>{{ $y }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>

        {{-- Location filter --}}
        <div class="flex flex-col gap-0.5">
            <label class="text-[10px] font-medium leading-none text-gray-500 dark:text-gray-400">Lokasi</label>
            <select name="location_id" onchange="this.form.submit()"
                class="h-8 w-full rounded-lg border border-gray-300 bg-white px-2 text-xs text-gray-700 outline-none focus:border-brand-500 sm:w-auto sm:min-w-40 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300">
                <option value="">Semua Lokasi</option>
                @foreach ($locations as $loc)
                    <option value="{{ $loc->id }}" @selected((string)$locationId === (string)$loc->id)>{{ $loc->name }}</option>
                @endforeach
            </select>
        </div>

        {{-- Reset filter button --}}
        @if ($locationId || $timeScope !== 'month' || $month !== now()->format('Y-m'))
            <a href="{{ route('admin.profit-loss.index') }}"
                class="inline-flex h-8 items-center self-end rounded-lg border border-gray-200 px-3 text-xs font-medium text-gray-600 transition hover:bg-gray-50 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-800">
                Reset
            </a>
        @endif
    </form>
</div>
