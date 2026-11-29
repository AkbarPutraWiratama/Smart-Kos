{{-- Create Expense Modal (uses x-teleport="body", parent x-data provides isCreateExpenseModalOpen) --}}
<template x-teleport="body">
    <div
        x-show="isCreateExpenseModalOpen"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-99999 flex items-start justify-center overflow-y-auto bg-gray-900/60 p-4 pt-8 backdrop-blur-xs"
        @keydown.escape.window="isCreateExpenseModalOpen = false"
    >
        <div
            @click.outside="isCreateExpenseModalOpen = false"
            x-show="isCreateExpenseModalOpen"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="mb-10 w-full max-w-xl rounded-2xl border border-gray-200 bg-white shadow-theme-xl dark:border-gray-800 dark:bg-gray-900"
        >
            {{-- Modal Header --}}
            <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4 dark:border-gray-800">
                <div class="flex items-center gap-2.5">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </span>
                    <div>
                        <h3 class="text-base font-bold text-gray-800 dark:text-white/90">Catat Pengeluaran</h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Catat pengeluaran operasional atau pemeliharaan kos.</p>
                    </div>
                </div>
                <button
                    type="button"
                    @click="isCreateExpenseModalOpen = false"
                    class="rounded-lg p-1.5 text-gray-400 transition hover:bg-gray-100 hover:text-gray-700 dark:hover:bg-gray-800 dark:hover:text-gray-200"
                >
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            {{-- Modal Form --}}
            <form method="POST" action="{{ route('admin.expenses.store') }}" enctype="multipart/form-data" class="space-y-4 px-5 py-4">
                @csrf
                <input type="hidden" name="_form_type" value="create_expense" />

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    {{-- Title --}}
                    <div class="sm:col-span-2">
                        <label for="modal_expense_title" class="mb-1 block text-xs font-semibold text-gray-700 dark:text-gray-300">
                            Judul Pengeluaran <span class="text-error-500">*</span>
                        </label>
                        <input
                            id="modal_expense_title"
                            name="title"
                            value="{{ old('title') }}"
                            required
                            placeholder="cth. Tagihan listrik Oktober"
                            class="h-9.5 w-full rounded-xl border border-gray-300 bg-white px-3 text-sm text-gray-800 outline-none transition focus:border-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                        />
                        @error('title')<p class="mt-1 text-xs text-error-500">{{ $message }}</p>@enderror
                    </div>

                    {{-- Category with inline creation --}}
                    <div class="sm:col-span-2">
                        <x-smart-kos.expense-category-select
                            :categories="$categories"
                            :selected="old('category_id')"
                            inputId="modal_expense_category_id"
                            :compact="true"
                        />
                        @error('category_id')<p class="mt-1 text-xs text-error-500">{{ $message }}</p>@enderror
                    </div>

                    {{-- Location --}}
                    <div>
                        <label for="modal_expense_location_id" class="mb-1 block text-xs font-semibold text-gray-700 dark:text-gray-300">
                            Lokasi <span class="font-normal text-gray-400">(opsional)</span>
                        </label>
                        <select
                            id="modal_expense_location_id"
                            name="location_id"
                            class="h-9.5 w-full rounded-xl border border-gray-300 bg-white px-3 text-sm text-gray-800 outline-none transition focus:border-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                        >
                            <option value="">Semua lokasi</option>
                            @foreach ($locations as $location)
                                <option value="{{ $location->id }}" @selected(old('location_id') == $location->id)>{{ $location->name }}</option>
                            @endforeach
                        </select>
                        @error('location_id')<p class="mt-1 text-xs text-error-500">{{ $message }}</p>@enderror
                    </div>

                    {{-- Date --}}
                    <div>
                        <label for="modal_expense_date" class="mb-1 block text-xs font-semibold text-gray-700 dark:text-gray-300">
                            Tanggal Pengeluaran <span class="text-error-500">*</span>
                        </label>
                        <input
                            id="modal_expense_date"
                            name="expense_date"
                            type="date"
                            value="{{ old('expense_date', now()->toDateString()) }}"
                            required
                            class="h-9.5 w-full rounded-xl border border-gray-300 bg-white px-3 text-sm text-gray-800 outline-none transition focus:border-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                        />
                        @error('expense_date')<p class="mt-1 text-xs text-error-500">{{ $message }}</p>@enderror
                    </div>

                    {{-- Amount --}}
                    <div class="sm:col-span-2">
                        <label for="modal_expense_amount" class="mb-1 block text-xs font-semibold text-gray-700 dark:text-gray-300">
                            Jumlah (Rp) <span class="text-error-500">*</span>
                        </label>
                        <input
                            id="modal_expense_amount"
                            name="amount"
                            type="number"
                            min="1"
                            step="1"
                            value="{{ old('amount') }}"
                            required
                            placeholder="0"
                            class="h-9.5 w-full rounded-xl border border-gray-300 bg-white px-3 text-sm text-gray-800 outline-none transition focus:border-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                        />
                        @error('amount')<p class="mt-1 text-xs text-error-500">{{ $message }}</p>@enderror
                    </div>

                    {{-- Description --}}
                    <div class="sm:col-span-2">
                        <label for="modal_expense_description" class="mb-1 block text-xs font-semibold text-gray-700 dark:text-gray-300">
                            Keterangan <span class="font-normal text-gray-400">(opsional)</span>
                        </label>
                        <textarea
                            id="modal_expense_description"
                            name="description"
                            rows="2"
                            placeholder="Detail tambahan tentang pengeluaran ini…"
                            class="w-full rounded-xl border border-gray-300 bg-white px-3 py-2 text-sm text-gray-800 outline-none transition focus:border-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                        >{{ old('description') }}</textarea>
                        @error('description')<p class="mt-1 text-xs text-error-500">{{ $message }}</p>@enderror
                    </div>

                    {{-- Receipt with preview & delete --}}
                    <div class="sm:col-span-2">
                        <x-smart-kos.expense-receipt-picker
                            inputName="receipt"
                            inputRef="modalExpenseReceiptInput"
                        />
                        @error('receipt')<p class="mt-1 text-xs text-error-500">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2.5 border-t border-gray-100 pt-4 dark:border-gray-800">
                    <button
                        type="button"
                        @click="isCreateExpenseModalOpen = false"
                        class="rounded-xl border border-gray-300 px-4 py-2 text-xs font-semibold text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800"
                    >
                        Batal
                    </button>
                    <button
                        type="submit"
                        class="rounded-xl bg-brand-500 px-4 py-2 text-xs font-semibold text-white shadow-theme-xs transition hover:bg-brand-600"
                    >
                        Simpan Pengeluaran
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>
