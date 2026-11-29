<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BankAccount;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BankAccountController extends Controller
{
    /**
     * Display a listing of destination bank accounts for manual transfer.
     */
    public function index(): View
    {
        $bankAccounts = BankAccount::orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $metrics = [
            'total'    => $bankAccounts->count(),
            'active'   => $bankAccounts->where('is_active', true)->count(),
            'inactive' => $bankAccounts->where('is_active', false)->count(),
        ];

        return view('admin.bank-accounts.bank-account-management', [
            'bankAccounts' => $bankAccounts,
            'metrics'      => $metrics,
        ]);
    }

    /**
     * Store a new bank account.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'bank_name'      => ['required', 'string', 'max:100'],
            'account_number' => ['required', 'string', 'max:50'],
            'account_name'   => ['required', 'string', 'max:120'],
            'is_active'      => ['nullable', 'boolean'],
        ], [
            'bank_name.required'      => 'Nama bank wajib diisi.',
            'account_number.required' => 'Nomor rekening wajib diisi.',
            'account_name.required'   => 'Nama pemilik rekening wajib diisi.',
        ]);

        BankAccount::create([
            'bank_name'      => trim($validated['bank_name']),
            'account_number' => trim($validated['account_number']),
            'account_name'   => trim($validated['account_name']),
            'is_active'      => $request->boolean('is_active', true),
            'sort_order'     => ((int) BankAccount::max('sort_order')) + 1,
        ]);

        return redirect()->route('admin.bank-accounts.index')
            ->with('success', 'Rekening bank tujuan berhasil ditambahkan.');
    }

    /**
     * Update an existing bank account.
     */
    public function update(Request $request, BankAccount $bankAccount): RedirectResponse
    {
        $validated = $request->validate([
            'bank_name'      => ['required', 'string', 'max:100'],
            'account_number' => ['required', 'string', 'max:50'],
            'account_name'   => ['required', 'string', 'max:120'],
            'is_active'      => ['nullable', 'boolean'],
        ], [
            'bank_name.required'      => 'Nama bank wajib diisi.',
            'account_number.required' => 'Nomor rekening wajib diisi.',
            'account_name.required'   => 'Nama pemilik rekening wajib diisi.',
        ]);

        $bankAccount->update([
            'bank_name'      => trim($validated['bank_name']),
            'account_number' => trim($validated['account_number']),
            'account_name'   => trim($validated['account_name']),
            'is_active'      => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.bank-accounts.index')
            ->with('success', 'Rekening bank berhasil diperbarui.');
    }

    /**
     * Toggle active status for a bank account.
     */
    public function toggle(BankAccount $bankAccount): RedirectResponse
    {
        $bankAccount->update([
            'is_active' => ! $bankAccount->is_active,
        ]);

        $statusLabel = $bankAccount->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route('admin.bank-accounts.index')
            ->with('success', "Rekening {$bankAccount->bank_name} berhasil {$statusLabel}.");
    }

    /**
     * Delete a bank account.
     */
    public function destroy(BankAccount $bankAccount): RedirectResponse
    {
        $name = $bankAccount->bank_name;
        $bankAccount->delete();

        return redirect()->route('admin.bank-accounts.index')
            ->with('warning', "Rekening {$name} telah dihapus.");
    }
}
