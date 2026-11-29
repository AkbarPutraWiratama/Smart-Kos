@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb
        pageTitle="Tambah Lokasi"
        :breadcrumbs="[
            ['label' => 'Lokasi & Kamar', 'url' => route('admin.locations.index')],
        ]"
    />

    <x-common.component-card title="Informasi lokasi" desc="Tambahkan lokasi kos baru sebelum membuat kamar di dalamnya.">
        <form method="POST" action="{{ route('admin.locations.store') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <div>
                    <label for="name" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Nama lokasi</label>
                    <input id="name" name="name" value="{{ old('name') }}" required class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 text-sm text-gray-800 outline-none focus:border-brand-500 dark:border-gray-700 dark:text-white/90" />
                    @error('name')<p class="mt-1 text-sm text-error-500">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="floor_count" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Jumlah lantai</label>
                    <input id="floor_count" name="floor_count" type="number" min="1" max="50" value="{{ old('floor_count', 1) }}" required class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 text-sm text-gray-800 outline-none focus:border-brand-500 dark:border-gray-700 dark:text-white/90" />
                    @error('floor_count')<p class="mt-1 text-sm text-error-500">{{ $message }}</p>@enderror
                </div>
            </div>
            <div>
                <label for="address" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Alamat</label>
                <textarea id="address" name="address" rows="3" required class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-3 text-sm text-gray-800 outline-none focus:border-brand-500 dark:border-gray-700 dark:text-white/90">{{ old('address') }}</textarea>
                @error('address')<p class="mt-1 text-sm text-error-500">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="google_maps_url" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Link Google Maps / Salin HTML</label>
                <input id="google_maps_url" name="google_maps_url" type="text" placeholder="https://maps.google.com/... atau tempel Salin HTML" value="{{ old('google_maps_url') }}" oninput="const m = this.value.match(/src=[\x22\x27]([^\x22\x27]+)[\x22\x27]/); if (m) this.value = m[1];" class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 text-sm text-gray-800 outline-none focus:border-brand-500 dark:border-gray-700 dark:text-white/90" />
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Bisa tempel link Google Maps, koordinat, atau kode Salin HTML (&lt;iframe...&gt;). Jika kosong, peta otomatis memakai alamat di atas.</p>
                @error('google_maps_url')<p class="mt-1 text-sm text-error-500">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="description" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Deskripsi fasilitas</label>
                <textarea id="description" name="description" rows="4" class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-3 text-sm text-gray-800 outline-none focus:border-brand-500 dark:border-gray-700 dark:text-white/90">{{ old('description') }}</textarea>
            </div>

            <!-- Section Foto Lokasi -->
            <div class="rounded-xl border border-gray-200 p-4 dark:border-gray-700">
                <x-smart-kos.location-photo-picker
                    :photos="collect()"
                    inputId="create_location_photos"
                    inputName="photos"
                    label="Foto lokasi"
                    helperText="Pilih beberapa foto lokasi sekaligus, simpan, lalu ulangi untuk menambahkan foto lainnya tanpa menghapus foto sebelumnya. Maksimal 10 foto per sesi, masing-masing 4 MB."
                />
            </div>

            <!-- Section Foto Kamar -->
            <div class="rounded-xl border border-gray-200 p-4 dark:border-gray-700">
                <x-smart-kos.location-photo-picker
                    :photos="collect()"
                    inputId="create_room_photos"
                    inputName="room_photos"
                    label="Foto kamar"
                    helperText="Tambahkan foto contoh kamar atau tipe kamar di lokasi ini. Foto akan tersimpan bersama galeri lokasi dengan tag 'Foto Kamar'."
                />
            </div>

            <input type="hidden" name="status" value="active" />
            <div class="flex flex-wrap justify-end gap-3">
                <a href="{{ route('admin.locations.index') }}" class="rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800 transition">Batal</a>
                <button type="submit" class="rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white hover:bg-brand-600 shadow-theme-xs transition">Simpan lokasi</button>
            </div>
        </form>
    </x-common.component-card>
@endsection
