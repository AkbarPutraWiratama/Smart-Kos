{{-- Responsive Filter Card for Financial Report --}}
<div
    class="rounded-xl border border-gray-200 bg-white px-3 py-2.5 shadow-theme-xs dark:border-gray-800 dark:bg-white/[0.03]"
    x-data="{
        ts: @js($timeScope),
        s: @js($scope),
    }"
>
    <form method="GET" action="{{ route('admin.finance.index') }}" class="flex flex-col gap-2">
        <input type="hidden" name="time_scope" :value="ts">
        <input type="hidden" name="scope" :value="s">

        {{-- Row 1: Periode + sub-pickers --}}
        <div class="flex flex-wrap items-center gap-x-1.5 gap-y-1.5">
            <span class="shrink-0 text-[10px] font-medium text-gray-500 dark:text-gray-400">Periode:</span>
            <div class="flex items-center gap-1.5">
                <div class="flex items-center gap-1 rounded-lg border border-gray-200 bg-gray-50 p-0.5 dark:border-gray-700 dark:bg-gray-800/60">
                    @foreach (['all' => 'Semua', 'year' => 'Tahun', 'month' => 'Bulan'] as $key => $label)
                        <button
                            type="button"
                            @click="ts = '{{ $key }}'; if ('{{ $key }}' === 'all') { $nextTick(() => $el.closest('form').submit()); }"
                            class="rounded-md px-2 py-0.5 text-xs font-medium transition-all"
                            :class="ts === '{{ $key }}' ? 'bg-white text-gray-800 shadow-theme-xs dark:bg-gray-700 dark:text-white/90' : 'text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200'"
                        >
                            {{ $label }}
                        </button>
                    @endforeach
                </div>

                {{-- Fixed-width sub-picker slot so Periode row never shifts --}}
                <div class="w-32 shrink-0">
                    <div x-show="ts === 'month'" x-cloak>
                        <input
                            type="month"
                            name="month"
                            value="{{ $month }}"
                            onchange="this.form.submit()"
                            class="h-8 w-full rounded-lg border border-gray-300 bg-white px-2 text-xs text-gray-700 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300"
                        >
                    </div>

                    <div x-show="ts === 'year'" x-cloak>
                        <select
                            name="year"
                            onchange="this.form.submit()"
                            class="h-8 w-full rounded-lg border border-gray-300 bg-white px-2 text-xs text-gray-700 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300"
                        >
                            @foreach (range(now()->year, max(2020, now()->year - 5), -1) as $y)
                                <option value="{{ $y }}" @selected($year === $y)>{{ $y }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>

        {{-- Row 2: Cakupan + sub-selects + actions --}}
        <div class="flex flex-wrap items-center gap-2 border-t border-gray-100 pt-2 dark:border-gray-800/60">
            <span class="text-[10px] font-medium text-gray-500 dark:text-gray-400 shrink-0">Cakupan:</span>
            <div class="flex items-center gap-1 rounded-lg border border-gray-200 bg-gray-50 p-0.5 dark:border-gray-700 dark:bg-gray-800/60">
                @foreach (['all' => 'Semua', 'location' => 'Lokasi', 'room' => 'Kamar', 'person' => 'Orang'] as $sv => $slabel)
                    <button
                        type="button"
                        @click="s = '{{ $sv }}'; if ('{{ $sv }}' === 'all') { $nextTick(() => $el.closest('form').submit()); }"
                        class="rounded-md px-2 py-0.5 text-xs font-medium transition-all"
                        :class="s === '{{ $sv }}' ? 'bg-white text-gray-800 shadow-theme-xs dark:bg-gray-700 dark:text-white/90' : 'text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200'"
                    >
                        {{ $slabel }}
                    </button>
                @endforeach
            </div>

            {{-- Location Select --}}
            <div x-show="s === 'location'" x-cloak>
                <select
                    name="location_id"
                    onchange="this.closest('form').submit()"
                    class="h-8 w-full rounded-lg border border-gray-300 bg-white px-2 text-xs text-gray-700 outline-none transition focus:border-brand-500 sm:w-auto sm:min-w-40 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300"
                >
                    <option value="">Pilih lokasi...</option>
                    @foreach ($locations as $location)
                        <option value="{{ $location->id }}" @selected($scopeValues['location_id'] === $location->id)>{{ $location->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Room Select --}}
            <div x-show="s === 'room'" x-cloak>
                <select
                    name="room_id"
                    onchange="this.closest('form').submit()"
                    class="h-8 w-full rounded-lg border border-gray-300 bg-white px-2 text-xs text-gray-700 outline-none transition focus:border-brand-500 sm:w-auto sm:min-w-44 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300"
                >
                    <option value="">Pilih kamar...</option>
                    @foreach ($rooms as $room)
                        <option value="{{ $room->id }}" @selected($scopeValues['room_id'] === $room->id)>
                            {{ $room->location?->name ?? 'Kos' }} · Kamar {{ $room->room_number }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Person Select --}}
            <div x-show="s === 'person'" x-cloak>
                <select
                    name="person_id"
                    onchange="this.closest('form').submit()"
                    class="h-8 w-full rounded-lg border border-gray-300 bg-white px-2 text-xs text-gray-700 outline-none transition focus:border-brand-500 sm:w-auto sm:min-w-40 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300"
                >
                    <option value="">Pilih orang...</option>
                    @foreach ($people as $person)
                        <option value="{{ $person->id }}" @selected($scopeValues['person_id'] === $person->id)>{{ $person->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Per Page + Actions pushed to end --}}
            <div class="ms-auto flex items-center gap-2">
                <span class="text-[10px] text-gray-500 dark:text-gray-400">Tampilkan:</span>
                <select
                    name="per_page"
                    onchange="this.closest('form').submit()"
                    class="h-7 rounded-md border border-gray-300 bg-white px-1.5 text-xs text-gray-700 outline-none transition focus:border-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300"
                >
                    <option value="5" @selected($perPage === 5)>5</option>
                    <option value="10" @selected($perPage === 10)>10</option>
                </select>

                <button
                    type="submit"
                    x-show="s !== @js($scope) || ts !== @js($timeScope)"
                    x-cloak
                    class="inline-flex h-7 items-center rounded-md bg-brand-500 px-2.5 text-xs font-semibold text-white shadow-theme-xs transition hover:bg-brand-600"
                >
                    Terapkan
                </button>

                <a
                    href="{{ route('admin.finance.index') }}"
                    class="inline-flex h-7 items-center rounded-md border border-gray-200 px-2.5 text-xs font-medium text-gray-600 transition hover:bg-gray-50 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-800"
                >
                    Reset
                </a>
            </div>
        </div>
    </form>
</div>
