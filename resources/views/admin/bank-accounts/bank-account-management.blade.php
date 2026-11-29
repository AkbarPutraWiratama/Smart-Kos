@extends('layouts.app')

@section('content')
<div
    class="space-y-6"
    x-data="{
        isCreateOpen: {{ $errors->any() && old('_form_type') === 'create_bank' ? 'true' : 'false' }},
        isEditOpen: {{ $errors->any() && old('_form_type') === 'edit_bank' ? 'true' : 'false' }},
        isDeleteOpen: false,
        editId: @js(old('_edit_id')),
        editBankName: @js(old('bank_name', '')),
        editAccountNumber: @js(old('account_number', '')),
        editAccountName: @js(old('account_name', '')),
        editIsActive: {{ old('_form_type') === 'edit_bank' ? (old('is_active') ? 'true' : 'false') : 'true' }},
        deleteId: null,
        deleteLabel: '',
        openEdit(bank) {
            this.editId = bank.id;
            this.editBankName = bank.bank_name;
            this.editAccountNumber = bank.account_number;
            this.editAccountName = bank.account_name;
            this.editIsActive = Boolean(bank.is_active);
            this.isEditOpen = true;
        },
        openDelete(bank) {
            this.deleteId = bank.id;
            this.deleteLabel = `${bank.bank_name} (${bank.account_number})`;
            this.isDeleteOpen = true;
        },
    }"
>
    <x-common.page-breadcrumb pageTitle="Pengaturan Kos" />

    <x-smart-kos.settings-tabs active="banks" />

    {{-- Metric Summary Cards --}}
    <div class="grid grid-cols-3 gap-3 sm:gap-4">
        <article class="rounded-xl border border-gray-200 bg-white p-3.5 shadow-theme-xs dark:border-gray-800 dark:bg-white/[0.03]">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Total Rekening</span>
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                    </svg>
                </span>
            </div>
            <p class="mt-2.5 text-lg font-bold tabular-nums text-gray-800 sm:text-xl dark:text-white/90">{{ $metrics['total'] }}</p>
            <p class="mt-0.5 text-[11px] text-gray-400">Rekening tujuan transfer</p>
        </article>

        <article class="rounded-xl border border-gray-200 bg-white p-3.5 shadow-theme-xs dark:border-gray-800 dark:bg-white/[0.03]">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Aktif</span>
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-success-50 text-success-600 dark:bg-success-500/15 dark:text-success-400">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </span>
            </div>
            <p class="mt-2.5 text-lg font-bold tabular-nums text-success-600 sm:text-xl dark:text-success-400">{{ $metrics['active'] }}</p>
            <p class="mt-0.5 text-[11px] text-gray-400">Ditampilkan ke penyewa</p>
        </article>

        <article class="rounded-xl border border-gray-200 bg-white p-3.5 shadow-theme-xs dark:border-gray-800 dark:bg-white/[0.03]">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Nonaktif</span>
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-gray-100 text-gray-500 dark:bg-gray-800 dark:text-gray-400">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                    </svg>
                </span>
            </div>
            <p class="mt-2.5 text-lg font-bold tabular-nums text-gray-600 sm:text-xl dark:text-gray-400">{{ $metrics['inactive'] }}</p>
            <p class="mt-0.5 text-[11px] text-gray-400">Disembunyikan</p>
        </article>
    </div>

    {{-- Main Card --}}
    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white pt-4 dark:border-white/[0.05] dark:bg-white/[0.03]">
        <div class="mb-4 flex flex-col gap-3 px-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <div>
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">
                    Rekening Bank Tujuan Transfer
                </h3>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Rekening aktif akan ditampilkan pada halaman pembayaran manual penyewa.
                </p>
            </div>
            <button
                type="button"
                @click="isCreateOpen = true"
                class="inline-flex h-10 w-full items-center justify-center gap-2 rounded-xl bg-brand-500 px-4 text-xs font-semibold text-white shadow-theme-xs transition hover:bg-brand-600 sm:w-auto"
            >
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Rekening Bank
            </button>
        </div>

        @if ($bankAccounts->isEmpty())
            <div class="border-t border-gray-100 px-6 py-12 text-center dark:border-gray-800">
                <p class="text-sm font-medium text-gray-600 dark:text-gray-300">Belum ada rekening bank tersimpan di database.</p>
                <p class="mt-1 text-xs text-gray-400">Klik "Tambah Rekening Bank" untuk menambahkan rekening tujuan transfer manual.</p>
            </div>
        @else
            {{-- Mobile Cards --}}
            <div class="space-y-3 border-t border-gray-100 p-4 sm:hidden dark:border-gray-800">
                @foreach ($bankAccounts as $bank)
                    <div class="rounded-xl border border-gray-200 bg-gray-50/60 p-3.5 dark:border-gray-800 dark:bg-white/[0.02]">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <p class="text-sm font-semibold text-gray-800 dark:text-white/90">{{ $bank->bank_name }}</p>
                                <p class="mt-0.5 font-mono text-sm font-semibold text-brand-600 dark:text-brand-400">{{ $bank->account_number }}</p>
                                <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">a.n. {{ $bank->account_name }}</p>
                            </div>
                            <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-medium {{ $bank->is_active ? 'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-400' : 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400' }}">
                                {{ $bank->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </div>
                        <div class="mt-3 flex items-center justify-end gap-2 border-t border-gray-200/70 pt-2.5 dark:border-gray-800">
                            <form method="POST" action="{{ route('admin.bank-accounts.toggle', $bank) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="rounded-lg border border-gray-300 px-2.5 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-100 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800">
                                    {{ $bank->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>
                            <button
                                type="button"
                                @click="openEdit({{ \Illuminate\Support\Js::from(['id' => $bank->id, 'bank_name' => $bank->bank_name, 'account_number' => $bank->account_number, 'account_name' => $bank->account_name, 'is_active' => $bank->is_active]) }})"
                                class="rounded-lg border border-brand-200 bg-brand-50 px-2.5 py-1.5 text-xs font-medium text-brand-700 hover:bg-brand-100 dark:border-brand-500/30 dark:bg-brand-500/15 dark:text-brand-300"
                            >
                                Edit
                            </button>
                            <button
                                type="button"
                                @click="openDelete({{ \Illuminate\Support\Js::from(['id' => $bank->id, 'bank_name' => $bank->bank_name, 'account_number' => $bank->account_number]) }})"
                                class="rounded-lg bg-error-500 px-2.5 py-1.5 text-xs font-medium text-white hover:bg-error-600"
                            >
                                Hapus
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Desktop Table --}}
            <div class="hidden overflow-x-auto border-t border-gray-100 sm:block dark:border-gray-800">
                <table class="min-w-full divide-y divide-gray-100 dark:divide-gray-800">
                    <thead class="bg-gray-50/70 dark:bg-white/[0.02]">
                        <tr>
                            <th class="px-6 py-3 text-start text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Bank</th>
                            <th class="px-6 py-3 text-start text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">No. Rekening</th>
                            <th class="px-6 py-3 text-start text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Atas Nama</th>
                            <th class="px-6 py-3 text-start text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Status</th>
                            <th class="px-6 py-3 text-end text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @foreach ($bankAccounts as $bank)
                            <tr class="hover:bg-gray-50/60 dark:hover:bg-white/[0.02]">
                                <td class="whitespace-nowrap px-6 py-3.5 text-sm font-semibold text-gray-800 dark:text-white/90">{{ $bank->bank_name }}</td>
                                <td class="whitespace-nowrap px-6 py-3.5 font-mono text-sm font-medium text-gray-700 dark:text-gray-300">{{ $bank->account_number }}</td>
                                <td class="whitespace-nowrap px-6 py-3.5 text-sm text-gray-600 dark:text-gray-300">{{ $bank->account_name }}</td>
                                <td class="whitespace-nowrap px-6 py-3.5">
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium {{ $bank->is_active ? 'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-400' : 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400' }}">
                                        {{ $bank->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-6 py-3.5 text-end">
                                    <div class="inline-flex items-center gap-2">
                                        <form method="POST" action="{{ route('admin.bank-accounts.toggle', $bank) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="rounded-lg border border-gray-200 px-2.5 py-1.5 text-xs font-medium text-gray-600 transition hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800">
                                                {{ $bank->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                        <button
                                            type="button"
                                            @click="openEdit({{ \Illuminate\Support\Js::from(['id' => $bank->id, 'bank_name' => $bank->bank_name, 'account_number' => $bank->account_number, 'account_name' => $bank->account_name, 'is_active' => $bank->is_active]) }})"
                                            class="rounded-lg border border-brand-200 bg-brand-50 px-2.5 py-1.5 text-xs font-medium text-brand-700 transition hover:bg-brand-100 dark:border-brand-500/30 dark:bg-brand-500/15 dark:text-brand-300"
                                        >
                                            Edit
                                        </button>
                                        <button
                                            type="button"
                                            @click="openDelete({{ \Illuminate\Support\Js::from(['id' => $bank->id, 'bank_name' => $bank->bank_name, 'account_number' => $bank->account_number]) }})"
                                            class="rounded-lg bg-error-500 px-2.5 py-1.5 text-xs font-medium text-white transition hover:bg-error-600"
                                        >
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- Create Bank Modal --}}
    <div
        x-show="isCreateOpen"
        x-cloak
        class="fixed inset-0 z-999999 flex items-center justify-center overflow-y-auto bg-gray-900/60 p-4 backdrop-blur-xs"
        @keydown.escape.window="isCreateOpen = false"
    >
        <div @click.outside="isCreateOpen = false" class="w-full max-w-md rounded-2xl border border-gray-200 bg-white shadow-theme-xl dark:border-gray-800 dark:bg-gray-900">
            <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4 dark:border-gray-800">
                <h3 class="text-base font-bold text-gray-800 dark:text-white/90">Tambah Rekening Bank</h3>
                <button type="button" @click="isCreateOpen = false" class="rounded-lg p-1 text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form method="POST" action="{{ route('admin.bank-accounts.store') }}" class="space-y-4 px-5 py-4">
                @csrf
                <input type="hidden" name="_form_type" value="create_bank" />

                <div>
                    <label class="mb-1 block text-xs font-semibold text-gray-700 dark:text-gray-300">Nama Bank <span class="text-error-500">*</span></label>
                    <input name="bank_name" value="{{ old('_form_type') === 'create_bank' ? old('bank_name') : '' }}" required placeholder="cth. BCA, BRI, Bank Mandiri"
                        class="h-10 w-full rounded-xl border border-gray-300 bg-white px-3 text-sm text-gray-800 outline-none focus:border-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                    @error('bank_name')<p class="mt-1 text-xs text-error-500">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="mb-1 block text-xs font-semibold text-gray-700 dark:text-gray-300">Nomor Rekening <span class="text-error-500">*</span></label>
                    <input name="account_number" value="{{ old('_form_type') === 'create_bank' ? old('account_number') : '' }}" required placeholder="cth. 1234567890"
                        class="h-10 w-full rounded-xl border border-gray-300 bg-white px-3 text-sm font-mono text-gray-800 outline-none focus:border-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                    @error('account_number')<p class="mt-1 text-xs text-error-500">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="mb-1 block text-xs font-semibold text-gray-700 dark:text-gray-300">Atas Nama <span class="text-error-500">*</span></label>
                    <input name="account_name" value="{{ old('_form_type') === 'create_bank' ? old('account_name') : '' }}" required placeholder="cth. Pemilik Smart Kos"
                        class="h-10 w-full rounded-xl border border-gray-300 bg-white px-3 text-sm text-gray-800 outline-none focus:border-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                    @error('account_name')<p class="mt-1 text-xs text-error-500">{{ $message }}</p>@enderror
                </div>

                <label class="flex cursor-pointer items-center gap-2 text-xs font-medium text-gray-700 dark:text-gray-300">
                    <input type="checkbox" name="is_active" value="1" checked class="h-4 w-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500" />
                    Aktifkan rekening ini untuk transfer manual
                </label>

                <div class="flex justify-end gap-2 border-t border-gray-100 pt-3 dark:border-gray-800">
                    <button type="button" @click="isCreateOpen = false" class="rounded-xl border border-gray-300 px-4 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800">Batal</button>
                    <button type="submit" class="rounded-xl bg-brand-500 px-4 py-2 text-xs font-semibold text-white hover:bg-brand-600">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Edit Bank Modal --}}
    <div
        x-show="isEditOpen"
        x-cloak
        class="fixed inset-0 z-999999 flex items-center justify-center overflow-y-auto bg-gray-900/60 p-4 backdrop-blur-xs"
        @keydown.escape.window="isEditOpen = false"
    >
        <div @click.outside="isEditOpen = false" class="w-full max-w-md rounded-2xl border border-gray-200 bg-white shadow-theme-xl dark:border-gray-800 dark:bg-gray-900">
            <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4 dark:border-gray-800">
                <h3 class="text-base font-bold text-gray-800 dark:text-white/90">Edit Rekening Bank</h3>
                <button type="button" @click="isEditOpen = false" class="rounded-lg p-1 text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form method="POST" :action="@js(route('admin.bank-accounts.update', '__ID__')).replace('__ID__', editId)" class="space-y-4 px-5 py-4">
                @csrf
                @method('PUT')
                <input type="hidden" name="_form_type" value="edit_bank" />
                <input type="hidden" name="_edit_id" :value="editId" />

                <div>
                    <label class="mb-1 block text-xs font-semibold text-gray-700 dark:text-gray-300">Nama Bank <span class="text-error-500">*</span></label>
                    <input name="bank_name" x-model="editBankName" required
                        class="h-10 w-full rounded-xl border border-gray-300 bg-white px-3 text-sm text-gray-800 outline-none focus:border-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                </div>

                <div>
                    <label class="mb-1 block text-xs font-semibold text-gray-700 dark:text-gray-300">Nomor Rekening <span class="text-error-500">*</span></label>
                    <input name="account_number" x-model="editAccountNumber" required
                        class="h-10 w-full rounded-xl border border-gray-300 bg-white px-3 text-sm font-mono text-gray-800 outline-none focus:border-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                </div>

                <div>
                    <label class="mb-1 block text-xs font-semibold text-gray-700 dark:text-gray-300">Atas Nama <span class="text-error-500">*</span></label>
                    <input name="account_name" x-model="editAccountName" required
                        class="h-10 w-full rounded-xl border border-gray-300 bg-white px-3 text-sm text-gray-800 outline-none focus:border-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                </div>

                <label class="flex cursor-pointer items-center gap-2 text-xs font-medium text-gray-700 dark:text-gray-300">
                    <input type="checkbox" name="is_active" value="1" x-model="editIsActive" class="h-4 w-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500" />
                    Aktifkan rekening ini untuk transfer manual
                </label>

                <div class="flex justify-end gap-2 border-t border-gray-100 pt-3 dark:border-gray-800">
                    <button type="button" @click="isEditOpen = false" class="rounded-xl border border-gray-300 px-4 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800">Batal</button>
                    <button type="submit" class="rounded-xl bg-brand-500 px-4 py-2 text-xs font-semibold text-white hover:bg-brand-600">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Delete Bank Confirmation Modal --}}
    <div
        x-show="isDeleteOpen"
        x-cloak
        class="fixed inset-0 z-999999 flex items-center justify-center overflow-y-auto bg-gray-900/60 p-4 backdrop-blur-xs"
        @keydown.escape.window="isDeleteOpen = false"
    >
        <div @click.outside="isDeleteOpen = false" class="w-full max-w-sm rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xl dark:border-gray-800 dark:bg-gray-900">
            <h3 class="text-base font-bold text-gray-800 dark:text-white/90">Konfirmasi Hapus Rekening Bank</h3>
            <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">
                Rekening <span class="font-semibold text-gray-800 dark:text-white" x-text="deleteLabel"></span> akan dihapus secara permanen dari daftar tujuan transfer manual.
            </p>
            <form method="POST" :action="@js(route('admin.bank-accounts.destroy', '__ID__')).replace('__ID__', deleteId)" class="mt-4 flex justify-end gap-2">
                @csrf
                @method('DELETE')
                <button type="button" @click="isDeleteOpen = false" class="rounded-xl border border-gray-300 px-4 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800">Batal</button>
                <button type="submit" class="rounded-xl bg-error-500 px-4 py-2 text-xs font-semibold text-white hover:bg-error-600">Ya, Hapus</button>
            </form>
        </div>
    </div>
</div>
@endsection
