@php
    $orderedLocations = $locations->sortByDesc(fn ($loc) => (string) $loc->id === (string) $selectedLocationId)->values();
    $previewLocations = $orderedLocations->take(3);
@endphp

<!-- Header Lokasi Kos -->
<div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h2 class="text-lg font-semibold text-gray-800 dark:text-white/90">
            Pilih Lokasi Kos
        </h2>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            Pilih kartu lokasi kos untuk memantau status hunian, tingkat okupansi, dan denah kamar.
        </p>
    </div>
    <div class="flex items-center gap-2">
        <a
            href="{{ route('admin.payments.index') }}"
            class="inline-flex items-center gap-1.5 rounded-xl border border-gray-200 bg-white px-3 py-2 text-xs font-semibold text-gray-700 shadow-theme-xs hover:border-brand-500/50 hover:bg-gray-50 dark:border-gray-800 dark:bg-white/[0.03] dark:text-gray-300 dark:hover:bg-white/[0.08] transition"
        >
            <svg class="h-4 w-4 text-brand-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>Verifikasi Pembayaran Manual</span>
        </a>
    </div>
</div>

<!-- Responsive Location Cards (Mobile: 1 card + Modal button | Desktop: 3 cards + Modal button) -->
<div
    x-data="{
        isAllLocationsModalOpen: false,
        locationSearch: '',
    }"
    class="w-full max-w-full min-w-0"
>
    @if ($orderedLocations->isEmpty())
        <div class="w-full rounded-2xl border border-dashed border-gray-300 bg-white p-6 text-center text-sm text-gray-500 dark:border-gray-700 dark:bg-white/[0.03] dark:text-gray-400">
            Belum ada lokasi kos aktif yang terdaftar.
        </div>
    @else
        <div class="grid grid-cols-1 gap-3.5 lg:grid-cols-4 lg:gap-4">
            @foreach ($previewLocations as $index => $loc)
                @php
                    $isSelected = (string) $selectedLocationId === (string) $loc->id;
                    $cardPhoto = $loc->photos->firstWhere('type', 'location')?->path ?? $loc->photo_path ?? $loc->photos->first()?->path;
                    $activeCount = $loc->active_rooms_count ?? $loc->rooms->where('status', 'active')->count();
                    $totalCount = $loc->rooms_count ?? $loc->rooms->count();
                    // On mobile (< lg), show only the 1st card; on desktop (lg+), show up to 3 cards
                    $visibilityClass = $index === 0 ? 'flex' : 'hidden lg:flex';
                @endphp
                <a
                    href="{{ route('admin.tenants.index', ['location_id' => $loc->id, 'tab' => $statusTab]) }}"
                    class="{{ $visibilityClass }} group relative h-32 sm:h-36 w-full overflow-hidden rounded-2xl transition hover:-translate-y-0.5 {{ $isSelected ? 'border-2 border-brand-500 bg-brand-50/15 shadow-theme-md dark:border-brand-400 dark:bg-brand-500/10' : 'border border-gray-200 bg-white hover:border-brand-300 hover:shadow-theme-sm dark:border-gray-800 dark:bg-white/[0.03]' }}"
                >
                    <div class="relative w-28 sm:w-28 xl:w-32 shrink-0 overflow-hidden bg-gray-100 dark:bg-gray-800">
                        @if ($cardPhoto)
                            <img src="{{ asset('storage/' . $cardPhoto) }}" alt="{{ $loc->name }}" class="h-full w-full object-cover transition duration-300 group-hover:scale-105" />
                        @else
                            <div class="flex h-full w-full items-center justify-center p-2 text-center text-xs leading-tight text-gray-400 dark:text-gray-500">
                                Belum ada foto
                            </div>
                        @endif
                    </div>
                    <div class="flex flex-1 flex-col justify-between p-3 sm:p-3.5 min-w-0">
                        <div>
                            <div class="flex items-start justify-between gap-1.5">
                                <h4 class="truncate font-semibold text-sm text-gray-800 group-hover:text-brand-500 dark:text-white/90 dark:group-hover:text-brand-400">{{ $loc->name }}</h4>
                                <span class="shrink-0 rounded-full px-2 py-0.5 text-[10px] font-medium {{ $loc->status === 'active' ? 'bg-success-50 text-success-600 dark:bg-success-500/15 dark:text-success-500' : 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400' }}">
                                    {{ $loc->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </div>
                            <p class="mt-0.5 truncate text-xs text-gray-500 dark:text-gray-400">{{ $loc->address }}</p>
                        </div>
                        <div class="flex items-center gap-2 text-xs text-gray-500 dark:text-gray-400 border-t border-gray-100 pt-1.5 dark:border-gray-800">
                            <div><span>Lantai: </span><strong class="font-semibold text-gray-800 dark:text-white/90">{{ $loc->floor_count }}</strong></div>
                            <span class="text-gray-300 dark:text-gray-700">&bull;</span>
                            <div><span>Kamar: </span><strong class="font-semibold text-gray-800 dark:text-white/90">{{ $activeCount }}/{{ $totalCount }}</strong></div>
                        </div>
                        <div class="text-xs">
                            @if ($isSelected)
                                <span class="flex items-center gap-1 font-semibold text-brand-500 dark:text-brand-400 text-xs">Lokasi Terpilih</span>
                            @else
                                <span class="font-medium text-gray-400 group-hover:text-brand-500 dark:text-gray-500 text-xs">Klik untuk pilih &rarr;</span>
                            @endif
                        </div>
                    </div>
                </a>
            @endforeach

            {{-- Slot 2 on Mobile (when > 1 location) / Slot 4 on Desktop (when > 3 locations): Popup Modal Trigger Card --}}
            @if ($orderedLocations->count() > 1)
                @php
                    $modalBtnVisibility = $orderedLocations->count() > 3 ? 'flex' : 'flex lg:hidden';
                @endphp
                <button
                    type="button"
                    @click="locationSearch = ''; isAllLocationsModalOpen = true"
                    class="{{ $modalBtnVisibility }} group flex-col items-center justify-center gap-2 h-24 sm:h-28 lg:h-36 w-full rounded-2xl border-2 border-dashed border-brand-300 bg-brand-50/40 p-4 text-center transition hover:-translate-y-0.5 hover:border-brand-500 hover:bg-brand-50/80 active:scale-[0.99] dark:border-brand-500/40 dark:bg-brand-500/10 dark:hover:border-brand-400 dark:hover:bg-brand-500/15"
                >
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-500 text-white shadow-theme-xs transition group-hover:scale-105">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                        </svg>
                    </span>
                    <div>
                        <p class="text-sm font-bold text-brand-700 dark:text-brand-300">
                            Lihat Semua Lokasi ({{ $orderedLocations->count() }})
                        </p>
                        <p class="mt-0.5 text-xs text-brand-600/80 dark:text-brand-400/80">
                            Ketuk untuk memilih lokasi kos lainnya
                        </p>
                    </div>
                </button>
            @endif
        </div>
    @endif

    {{-- Popup Modal: Semua Lokasi Kos --}}
    <template x-teleport="body">
        <div
            x-show="isAllLocationsModalOpen"
            x-cloak
            @keydown.escape.window="isAllLocationsModalOpen = false"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-99999 flex items-center justify-center overflow-y-auto bg-gray-900/60 p-4"
        >
            <div @click="isAllLocationsModalOpen = false" class="fixed inset-0"></div>
            <div
                @click.stop
                x-show="isAllLocationsModalOpen"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                class="relative z-10 w-full max-w-3xl overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-theme-xl dark:border-gray-800 dark:bg-gray-900"
            >
                {{-- Modal Header --}}
                <div class="flex items-center justify-between gap-3 border-b border-gray-100 px-5 py-4 dark:border-gray-800">
                    <div>
                        <h3 class="text-base sm:text-lg font-bold text-gray-800 dark:text-white/90">
                            Semua Lokasi Kos ({{ $orderedLocations->count() }})
                        </h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            Pilih salah satu lokasi kos untuk melihat status penyewa dan denah kamarnya.
                        </p>
                    </div>
                    <button
                        type="button"
                        @click="isAllLocationsModalOpen = false"
                        class="rounded-lg p-1.5 text-gray-400 hover:bg-gray-100 hover:text-gray-700 dark:hover:bg-gray-800 dark:hover:text-gray-200"
                    >
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                {{-- Search Bar --}}
                @if ($orderedLocations->count() > 4)
                    <div class="border-b border-gray-100 px-5 py-3 dark:border-gray-800">
                        <input
                            type="text"
                            x-model="locationSearch"
                            placeholder="Cari nama kos atau alamat..."
                            class="h-10 w-full rounded-xl border border-gray-200 bg-gray-50/70 px-3.5 text-sm text-gray-800 outline-none focus:border-brand-500 focus:bg-white dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                        />
                    </div>
                @endif

                {{-- All Location Cards Grid --}}
                <div class="max-h-[65vh] overflow-y-auto p-5">
                    <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2">
                        @foreach ($orderedLocations as $loc)
                            @php
                                $isSelected = (string) $selectedLocationId === (string) $loc->id;
                                $cardPhoto = $loc->photos->firstWhere('type', 'location')?->path ?? $loc->photo_path ?? $loc->photos->first()?->path;
                                $activeCount = $loc->active_rooms_count ?? $loc->rooms->where('status', 'active')->count();
                                $totalCount = $loc->rooms_count ?? $loc->rooms->count();
                                $searchKey = strtolower($loc->name . ' ' . $loc->address);
                            @endphp
                            <a
                                href="{{ route('admin.tenants.index', ['location_id' => $loc->id, 'tab' => $statusTab]) }}"
                                x-show="!locationSearch || @js($searchKey).includes(locationSearch.toLowerCase())"
                                class="group flex h-32 w-full overflow-hidden rounded-2xl transition hover:-translate-y-0.5 {{ $isSelected ? 'border-2 border-brand-500 bg-brand-50/15 shadow-theme-md dark:border-brand-400 dark:bg-brand-500/10' : 'border border-gray-200 bg-white hover:border-brand-300 hover:shadow-theme-sm dark:border-gray-800 dark:bg-white/[0.03]' }}"
                            >
                                <div class="relative w-28 shrink-0 overflow-hidden bg-gray-100 dark:bg-gray-800">
                                    @if ($cardPhoto)
                                        <img src="{{ asset('storage/' . $cardPhoto) }}" alt="{{ $loc->name }}" class="h-full w-full object-cover transition duration-300 group-hover:scale-105" />
                                    @else
                                        <div class="flex h-full w-full items-center justify-center p-2 text-center text-xs leading-tight text-gray-400 dark:text-gray-500">
                                            Belum ada foto
                                        </div>
                                    @endif
                                </div>
                                <div class="flex flex-1 flex-col justify-between p-3 min-w-0">
                                    <div>
                                        <div class="flex items-start justify-between gap-1.5">
                                            <h4 class="truncate font-semibold text-sm text-gray-800 group-hover:text-brand-500 dark:text-white/90 dark:group-hover:text-brand-400">{{ $loc->name }}</h4>
                                            <span class="shrink-0 rounded-full px-2 py-0.5 text-[10px] font-medium {{ $loc->status === 'active' ? 'bg-success-50 text-success-600 dark:bg-success-500/15 dark:text-success-500' : 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400' }}">
                                                {{ $loc->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                                            </span>
                                        </div>
                                        <p class="mt-0.5 truncate text-xs text-gray-500 dark:text-gray-400">{{ $loc->address }}</p>
                                    </div>
                                    <div class="flex items-center gap-2 text-xs text-gray-500 dark:text-gray-400 border-t border-gray-100 pt-1.5 dark:border-gray-800">
                                        <div><span>Lantai: </span><strong class="font-semibold text-gray-800 dark:text-white/90">{{ $loc->floor_count }}</strong></div>
                                        <span class="text-gray-300 dark:text-gray-700">&bull;</span>
                                        <div><span>Kamar: </span><strong class="font-semibold text-gray-800 dark:text-white/90">{{ $activeCount }}/{{ $totalCount }}</strong></div>
                                    </div>
                                    <div class="text-xs">
                                        @if ($isSelected)
                                            <span class="font-semibold text-brand-500 dark:text-brand-400">Lokasi Terpilih</span>
                                        @else
                                            <span class="font-medium text-gray-400 group-hover:text-brand-500 dark:text-gray-500">Pilih lokasi ini &rarr;</span>
                                        @endif
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>

                {{-- Modal Footer --}}
                <div class="flex justify-end border-t border-gray-100 px-5 py-3.5 dark:border-gray-800">
                    <button
                        type="button"
                        @click="isAllLocationsModalOpen = false"
                        class="rounded-xl border border-gray-200 px-4 py-2 text-sm font-semibold text-gray-600 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800"
                    >
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </template>
</div>

<!-- Metrics Cards -->
<div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
    <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">
        <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Total Kamar</p>
        <p class="mt-2 text-2xl font-bold text-gray-800 dark:text-white/90">{{ $metrics['total_rooms'] }}</p>
    </div>
    <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">
        <p class="text-xs font-medium text-success-600 dark:text-success-400">Kamar Terisi (Okupansi)</p>
        <p class="mt-2 text-2xl font-bold text-success-600 dark:text-success-400">{{ $metrics['occupied_rooms'] }} <span class="text-xs font-normal text-gray-400">({{ $metrics['occupancy_rate'] }}%)</span></p>
    </div>
    <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">
        <p class="text-xs font-medium text-blue-600 dark:text-blue-400">Kamar Kosong (Tersedia)</p>
        <p class="mt-2 text-2xl font-bold text-blue-600 dark:text-blue-400">{{ $metrics['empty_rooms'] }}</p>
    </div>
    <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">
        <p class="text-xs font-medium text-warning-600 dark:text-warning-400">Penyewa Belum Ditempatkan</p>
        <p class="mt-2 text-2xl font-bold text-warning-600 dark:text-warning-400">{{ $metrics['unassigned_count'] }}</p>
    </div>
</div>

<!-- Navigation Tabs -->
<div class="border-b border-gray-200 dark:border-gray-800">
    <nav class="-mb-px flex gap-6" aria-label="Tabs">
        <a href="{{ route('admin.tenants.index', ['location_id' => $selectedLocationId, 'tab' => 'visualization']) }}" class="border-b-2 py-3 text-sm font-semibold transition {{ $statusTab === 'visualization' ? 'border-brand-500 text-brand-500 dark:border-brand-400 dark:text-brand-400' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200' }}">Visualisasi Denah Kamar</a>
        <a href="{{ route('admin.tenants.index', ['location_id' => $selectedLocationId, 'tab' => 'assigned']) }}" class="border-b-2 py-3 text-sm font-semibold transition {{ $statusTab === 'assigned' ? 'border-brand-500 text-brand-500 dark:border-brand-400 dark:text-brand-400' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200' }}">Penghuni Kamar ({{ $assignedTenants->total() }})</a>
        <a href="{{ route('admin.tenants.index', ['location_id' => $selectedLocationId, 'tab' => 'unassigned']) }}" class="border-b-2 py-3 text-sm font-semibold transition {{ $statusTab === 'unassigned' ? 'border-brand-500 text-brand-500 dark:border-brand-400 dark:text-brand-400' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200' }}">Penyewa Belum Ditempatkan ({{ $unassignedTenants->total() }})</a>
    </nav>
</div>
