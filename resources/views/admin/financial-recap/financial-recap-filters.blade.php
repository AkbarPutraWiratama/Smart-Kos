<div class="rounded-xl border border-gray-200 bg-white px-3 py-2.5 shadow-theme-xs dark:border-gray-800 dark:bg-white/[0.03]">
    <form method="GET" action="{{ route('admin.financial-recap.index') }}" class="flex flex-wrap items-center gap-2">

        {{-- Hidden: preserve current view mode --}}
        <input type="hidden" name="view" value="{{ $viewMode }}">

        {{-- Location filter --}}
        <div class="flex flex-col gap-0.5">
            <label class="text-[10px] font-medium leading-none text-gray-500 dark:text-gray-400">Lokasi</label>
            <select name="location_id" onchange="this.form.submit()"
                class="h-8 w-full rounded-lg border border-gray-300 bg-white px-2 text-xs text-gray-700 outline-none focus:border-brand-500 sm:w-auto sm:min-w-44 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300">
                <option value="">Semua Lokasi Kos</option>
                @foreach ($locations as $loc)
                    <option value="{{ $loc->id }}" @selected((string)$selectedLocationId === (string)$loc->id)>{{ $loc->name }}</option>
                @endforeach
            </select>
        </div>

        {{-- Search input --}}
        <div class="flex min-w-48 flex-1 flex-col gap-0.5">
            <label class="text-[10px] font-medium leading-none text-gray-500 dark:text-gray-400">
                @if ($viewMode === 'tenant') Cari Penyewa @else Cari No. Kamar @endif
            </label>
            <div class="relative">
                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="{{ $viewMode === 'tenant' ? 'Nama, email, atau nomor HP penyewa...' : 'Nomor kamar...' }}"
                    class="h-8 w-full rounded-lg border border-gray-300 bg-white pe-3 ps-8 text-xs text-gray-700 outline-none focus:border-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300"
                >
                <div class="pointer-events-none absolute inset-y-0 start-0 flex items-center ps-2.5 text-gray-400">
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <circle cx="11" cy="11" r="8"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Submit and Reset --}}
        <div class="flex items-center gap-1.5 self-end">
            <button type="submit"
                class="inline-flex h-8 items-center rounded-lg bg-brand-500 px-3 text-xs font-medium text-white transition hover:bg-brand-600">
                Terapkan
            </button>

            @if ($selectedLocationId || $search)
                <a href="{{ route('admin.financial-recap.index', ['view' => $viewMode]) }}"
                    class="inline-flex h-8 items-center rounded-lg border border-gray-200 px-3 text-xs font-medium text-gray-600 transition hover:bg-gray-50 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-800">
                    Reset
                </a>
            @endif
        </div>
    </form>
</div>
