@props([
    'transactions',
    'redirectTo' => 'dashboard',
])

@if ($transactions->isEmpty())
    <div class="rounded-2xl border border-slate-200/80 bg-white px-6 py-12 text-center shadow-xs">
        <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-[#ECFDF5] text-[#086E4E]">
            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                <polyline points="14 2 14 8 20 8"/>
                <line x1="12" y1="18" x2="12" y2="12"/>
                <line x1="9" y1="15" x2="15" y2="15"/>
            </svg>
        </div>
        <h3 class="text-base font-semibold text-slate-900">Belum ada transaksi</h3>
        <p class="mt-1 text-sm text-slate-500">Catat pemasukan atau pengeluaran pertamamu agar sisa uang saku terpantau.</p>
        <a href="{{ route('transactions.create') }}"
           class="mt-5 inline-flex items-center gap-2 rounded-xl bg-[#086E4E] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#06593F]">
            <span>+ Catat Transaksi</span>
        </a>
    </div>
@else
    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-xs">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-left">
                <thead class="bg-slate-50/70">
                    <tr class="text-xs font-medium text-slate-500">
                        <th scope="col" class="px-5 py-3.5 whitespace-nowrap">Tanggal</th>
                        <th scope="col" class="px-5 py-3.5 whitespace-nowrap">Kategori</th>
                        <th scope="col" class="px-5 py-3.5 whitespace-nowrap">Jenis</th>
                        <th scope="col" class="px-5 py-3.5 text-right whitespace-nowrap">Nominal</th>
                        <th scope="col" class="px-5 py-3.5">Catatan</th>
                        <th scope="col" class="px-5 py-3.5 text-right whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @foreach ($transactions as $transaction)
                        @php
                            $isIncome = $transaction->isIncome();
                            $dateShort = $transaction->transaction_date->locale('id')->translatedFormat('d M Y');
                            $dateFull = $transaction->transaction_date->locale('id')->translatedFormat('l, d F Y');
                            $editUrl = route('transactions.edit', $transaction) . ($redirectTo === 'history' ? '?from=history' : '');
                        @endphp
                        <tr class="transition-colors hover:bg-slate-50/60">
                            <td class="px-5 py-4 whitespace-nowrap text-slate-600 tabular-nums">
                                {{ $dateShort }}
                            </td>
                            <td class="px-5 py-4 font-semibold whitespace-nowrap text-slate-900">
                                {{ $transaction->category }}
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                @if ($isIncome)
                                    <span class="inline-flex items-center gap-1 rounded-full bg-[#ECFDF5] px-2.5 py-1 text-xs font-semibold text-[#047857]">
                                        <span>↓</span> Pemasukan
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 rounded-full bg-[#FFF1F2] px-2.5 py-1 text-xs font-semibold text-[#BE123C]">
                                        <span>↑</span> Pengeluaran
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-right font-bold whitespace-nowrap tabular-nums {{ $isIncome ? 'text-[#047857]' : 'text-[#BE123C]' }}">
                                {{ $transaction->formattedAmount() }}
                            </td>
                            <td class="max-w-xs truncate px-5 py-4 text-slate-600">
                                {{ $transaction->note ?: '-' }}
                            </td>
                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <button type="button"
                                            data-open-detail
                                            data-category="{{ $transaction->category }}"
                                            data-type="{{ $transaction->type }}"
                                            data-amount-formatted="{{ $transaction->formattedAmount() }}"
                                            data-date-full="{{ $dateFull }}"
                                            data-note="{{ $transaction->note ?? '' }}"
                                            data-created="{{ $transaction->created_at?->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d M Y, H:i') }} WIB"
                                            data-edit-url="{{ $editUrl }}"
                                            class="rounded-lg border border-slate-200 bg-white px-2.5 py-1 text-xs font-semibold text-slate-700 transition hover:bg-slate-50">
                                        Detail
                                    </button>
                                    <a href="{{ $editUrl }}"
                                       class="rounded-lg border border-slate-200 bg-white px-2.5 py-1 text-xs font-semibold text-slate-700 transition hover:bg-slate-50">
                                        Edit
                                    </a>
                                    <button type="button"
                                            data-open-delete
                                            data-delete-url="{{ route('transactions.destroy', $transaction) }}"
                                            data-category="{{ $transaction->category }}"
                                            data-amount-formatted="{{ $transaction->formattedAmount() }}"
                                            class="rounded-lg border border-rose-100 bg-white px-2.5 py-1 text-xs font-semibold text-[#BE123C] transition hover:border-rose-200 hover:bg-rose-50">
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif
