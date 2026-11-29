<div class="rounded-xl border border-gray-200 bg-white px-3 py-2.5 shadow-theme-xs dark:border-gray-800 dark:bg-white/[0.03]">
    <form method="GET" action="{{ route('admin.cash-flow.index') }}"
          class="grid grid-cols-2 gap-x-2 gap-y-2 sm:flex sm:flex-wrap sm:items-center sm:gap-2">
        {{-- Year selector --}}
        <div class="col-span-1 flex flex-col gap-0.5">
            <label class="text-[10px] font-medium leading-none text-gray-500 dark:text-gray-400">Tahun</label>
            <select name="year" onchange="this.form.submit()"
                class="h-8 w-full rounded-lg border border-gray-300 bg-white px-2 text-xs text-gray-700 outline-none focus:border-brand-500 sm:w-auto sm:min-w-28 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300">
                @foreach ($availableYears as $year)
                    <option value="{{ $year }}" @selected($selectedYear === $year)>{{ $year }}</option>
                @endforeach
            </select>
        </div>

        {{-- Location filter --}}
        <div class="col-span-1 flex flex-col gap-0.5">
            <label class="text-[10px] font-medium leading-none text-gray-500 dark:text-gray-400">Lokasi</label>
            <select name="location_id" onchange="this.form.submit()"
                class="h-8 w-full rounded-lg border border-gray-300 bg-white px-2 text-xs text-gray-700 outline-none focus:border-brand-500 sm:w-auto sm:min-w-40 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300">
                <option value="">Semua Lokasi</option>
                @foreach ($locations as $loc)
                    <option value="{{ $loc->id }}" @selected((string)$selectedLocationId === (string)$loc->id)>{{ $loc->name }}</option>
                @endforeach
            </select>
        </div>

        {{-- Highlight Month selector --}}
        <div class="col-span-2 flex flex-col gap-0.5 sm:col-span-1">
            <label class="text-[10px] font-medium leading-none text-gray-500 dark:text-gray-400">Sorotan Bulan</label>
            <select name="month" onchange="this.form.submit()"
                class="h-8 w-full rounded-lg border border-gray-300 bg-white px-2 text-xs text-gray-700 outline-none focus:border-brand-500 sm:w-auto sm:min-w-36 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300">
                @foreach ($monthlyData as $m => $mRow)
                    <option value="{{ $m }}" @selected($selectedMonthNum === $m)>{{ $mRow['name'] }}</option>
                @endforeach
            </select>
        </div>

        {{-- Reset filter button --}}
        @if ($selectedLocationId || $selectedYear !== (int) now()->year)
            <div class="col-span-2 sm:col-span-1 sm:ms-auto">
                <a href="{{ route('admin.cash-flow.index') }}"
                    class="inline-flex h-8 w-full items-center justify-center rounded-lg border border-gray-200 px-3 text-xs font-medium text-gray-600 transition hover:bg-gray-50 sm:w-auto dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-800">
                    Reset
                </a>
            </div>
        @endif
    </form>
</div>
