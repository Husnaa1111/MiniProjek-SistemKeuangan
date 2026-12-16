<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user();

        $totalTransactions = $user->transactions()->count();
        $lifetimeIncome = (int) $user->transactions()->where('type', Transaction::TYPE_INCOME)->sum('amount');
        $lifetimeExpense = (int) $user->transactions()->where('type', Transaction::TYPE_EXPENSE)->sum('amount');

        return view('profile.edit', [
            'user' => $user,
            'stats' => [
                'totalTransactions' => $totalTransactions,
                'lifetimeIncome' => $lifetimeIncome,
                'lifetimeExpense' => $lifetimeExpense,
            ],
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $rawBudget = preg_replace('/[^\d]/', '', (string) $request->input('monthly_budget', ''));
        $request->merge([
            'monthly_budget' => $rawBudget === '' ? null : (int) $rawBudget,
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'monthly_budget' => ['nullable', 'integer', 'min:10000', 'max:999999999999'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email tersebut sudah digunakan akun lain.',
            'monthly_budget.min' => 'Target anggaran minimal Rp 10.000 atau kosongkan untuk menonaktifkan.',
        ]);

        $user->update([
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
            'monthly_budget' => $validated['monthly_budget'],
        ]);

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Profil dan target anggaran berhasil diperbarui.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'current_password.required' => 'Kata sandi saat ini wajib diisi.',
            'current_password.current_password' => 'Kata sandi saat ini tidak sesuai.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Kata sandi akun berhasil diperbarui.');
    }
}
