@props([
    'active' => 'users',
])

<div class="border-b border-gray-200 dark:border-gray-800">
    <nav class="-mb-px flex items-center gap-4 overflow-x-auto no-scrollbar sm:gap-6" aria-label="Menu Pengaturan Kos">
        <a
            href="{{ route('admin.users.index') }}"
            class="shrink-0 whitespace-nowrap border-b-2 py-3 text-sm transition {{ $active === 'users' ? 'border-brand-500 font-semibold text-brand-500 dark:border-brand-400 dark:text-brand-400' : 'border-transparent font-medium text-gray-500 hover:border-gray-300 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200' }}"
            @if ($active === 'users') aria-current="page" @endif
        >
            Akun Penyewa
        </a>
        <a
            href="{{ route('admin.staff.index') }}"
            class="shrink-0 whitespace-nowrap border-b-2 py-3 text-sm transition {{ $active === 'staff' ? 'border-brand-500 font-semibold text-brand-500 dark:border-brand-400 dark:text-brand-400' : 'border-transparent font-medium text-gray-500 hover:border-gray-300 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200' }}"
            @if ($active === 'staff') aria-current="page" @endif
        >
            Akun Staff Kos
        </a>
        <a
            href="{{ route('admin.bank-accounts.index') }}"
            class="shrink-0 whitespace-nowrap border-b-2 py-3 text-sm transition {{ $active === 'banks' ? 'border-brand-500 font-semibold text-brand-500 dark:border-brand-400 dark:text-brand-400' : 'border-transparent font-medium text-gray-500 hover:border-gray-300 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200' }}"
            @if ($active === 'banks') aria-current="page" @endif
        >
            Rekening Bank
        </a>
    </nav>
</div>
