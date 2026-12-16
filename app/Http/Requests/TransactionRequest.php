<?php

namespace App\Http\Requests;

use App\Models\Transaction;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('amount')) {
            $cleaned = preg_replace('/[^\d]/', '', (string) $this->input('amount'));
            $this->merge([
                'amount' => $cleaned === '' ? null : (int) $cleaned,
            ]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'type' => ['required', Rule::in([Transaction::TYPE_INCOME, Transaction::TYPE_EXPENSE])],
            'category' => ['required', 'string', 'max:80'],
            'amount' => ['required', 'integer', 'min:1', 'max:999999999999'],
            'transaction_date' => ['required', 'date'],
            'note' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'type.required' => 'Pilih jenis transaksi terlebih dahulu.',
            'type.in' => 'Jenis transaksi tidak valid.',
            'category.required' => 'Kategori transaksi wajib diisi.',
            'category.max' => 'Kategori maksimal 80 karakter.',
            'amount.required' => 'Nominal transaksi wajib diisi.',
            'amount.integer' => 'Nominal harus berupa angka bulat Rupiah.',
            'amount.min' => 'Nominal minimal Rp 1.',
            'transaction_date.required' => 'Tanggal transaksi wajib diisi.',
            'transaction_date.date' => 'Format tanggal tidak valid.',
            'note.max' => 'Catatan maksimal 500 karakter.',
        ];
    }
}
