@props([
    'transactions',
    'redirectTo' => 'dashboard',
])

@if ($transactions->isEmpty())
    <div class="card flex flex-col items-center px-6 py-14 text-center">
        <span class="mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-soft text-brand-ink">
            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/>
                <line x1="12" y1="18" x2="12" y2="12"/><line x1="9" y1="15" x2="15" y2="15"/>
            </svg>
        </span>
        <h3 class="text-base font-extrabold text-ink">Belum ada transaksi</h3>
        <p class="mt-1.5 max-w-sm text-sm text-muted">Catat pemasukan atau pengeluaran pertamamu agar sisa uang saku terpantau otomatis.</p>
        <a href="{{ route('transactions.create') }}" class="btn btn-primary mt-5">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Catat Transaksi
        </a>
    </div>
@else
    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-line text-left">
                <thead class="bg-surface-soft">
                    <tr class="text-[11px] font-extrabold tracking-wide text-muted uppercase">
                        <th scope="col" class="px-5 py-3.5 whitespace-nowrap">Tanggal</th>
                        <th scope="col" class="px-5 py-3.5 whitespace-nowrap">Kategori</th>
                        <th scope="col" class="px-5 py-3.5 whitespace-nowrap">Jenis</th>
                        <th scope="col" class="px-5 py-3.5 text-right whitespace-nowrap">Nominal</th>
                        <th scope="col" class="px-5 py-3.5">Catatan</th>
                        <th scope="col" class="px-5 py-3.5 text-right whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line text-sm">
                    @foreach ($transactions as $transaction)
                        @php
                            $isIncome = $transaction->isIncome();
                            $dateShort = $transaction->transaction_date->locale('id')->translatedFormat('d M Y');
                            $dateFull = $transaction->transaction_date->locale('id')->translatedFormat('l, d F Y');
                            $editUrl = route('transactions.edit', $transaction) . ($redirectTo === 'history' ? '?from=history' : '');
                        @endphp
                        <tr class="table-row">
                            <td class="px-5 py-4 whitespace-nowrap text-xs font-semibold text-muted tabular-nums">{{ $dateShort }}</td>
                            <td class="px-5 py-4 font-bold whitespace-nowrap text-ink">{{ $transaction->category }}</td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                @if ($isIncome)
                                    <span class="badge badge-success"><span>↓</span> Pemasukan</span>
                                @else
                                    <span class="badge badge-danger"><span>↑</span> Pengeluaran</span>
                                @endif
                            </td>
                            <td @class(['px-5 py-4 text-right font-extrabold whitespace-nowrap tabular-nums', 'text-success' => $isIncome, 'text-danger' => ! $isIncome])>
                                {{ $transaction->formattedAmount() }}
                            </td>
                            <td class="max-w-xs truncate px-5 py-4 text-xs text-muted">{{ $transaction->note ?: '—' }}</td>
                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <button type="button" data-open-detail
                                            data-category="{{ $transaction->category }}"
                                            data-type="{{ $transaction->type }}"
                                            data-amount-formatted="{{ $transaction->formattedAmount() }}"
                                            data-date-full="{{ $dateFull }}"
                                            data-note="{{ $transaction->note ?? '' }}"
                                            data-created="{{ $transaction->created_at?->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d M Y, H:i') }} WIB"
                                            data-edit-url="{{ $editUrl }}"
                                            class="rounded-lg border border-line bg-surface px-2.5 py-1 text-xs font-bold text-ink transition hover:border-brand hover:text-brand-ink">
                                        Detail
                                    </button>
                                    <a href="{{ $editUrl }}"
                                       class="rounded-lg border border-line bg-surface px-2.5 py-1 text-xs font-bold text-ink transition hover:border-brand hover:text-brand-ink">
                                        Edit
                                    </a>
                                    <button type="button" data-open-delete
                                            data-delete-url="{{ route('transactions.destroy', $transaction) }}"
                                            data-category="{{ $transaction->category }}"
                                            data-amount-formatted="{{ $transaction->formattedAmount() }}"
                                            class="rounded-lg border border-danger/25 bg-surface px-2.5 py-1 text-xs font-bold text-danger transition hover:bg-danger-soft">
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
