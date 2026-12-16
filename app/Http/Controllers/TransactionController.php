<?php

namespace App\Http\Controllers;

use App\Http\Requests\TransactionRequest;
use App\Models\Transaction;
use App\Services\TransactionSummaryService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TransactionController extends Controller
{
    public function __construct(
        private readonly TransactionSummaryService $summaryService,
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        $filters = $this->extractFilters($request);

        $baseQuery = $this->buildFilteredQuery($user->transactions()->getQuery(), $filters);

        $allFiltered = (clone $baseQuery)->get();
        $filteredIncome = (int) $allFiltered->where('type', Transaction::TYPE_INCOME)->sum('amount');
        $filteredExpense = (int) $allFiltered->where('type', Transaction::TYPE_EXPENSE)->sum('amount');

        $orderedQuery = match ($filters['sort']) {
            'oldest' => (clone $baseQuery)->orderBy('transaction_date')->orderBy('id'),
            'highest' => (clone $baseQuery)->orderByDesc('amount')->orderByDesc('transaction_date'),
            'lowest' => (clone $baseQuery)->orderBy('amount')->orderByDesc('transaction_date'),
            default => (clone $baseQuery)->orderByDesc('transaction_date')->orderByDesc('id'),
        };

        $transactions = $orderedQuery
            ->paginate(10)
            ->withQueryString();

        $availableMonths = $this->summaryService->getAvailableMonths($user);
        $availableCategories = $user->transactions()
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('transactions.index', [
            'user' => $user,
            'transactions' => $transactions,
            'filters' => $filters,
            'availableMonths' => $availableMonths,
            'availableCategories' => $availableCategories,
            'filteredStats' => [
                'count' => $allFiltered->count(),
                'income' => $filteredIncome,
                'expense' => $filteredExpense,
                'net' => $filteredIncome - $filteredExpense,
            ],
        ]);
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $user = $request->user();
        $filters = $this->extractFilters($request);

        $rows = $this->buildFilteredQuery($user->transactions()->getQuery(), $filters)
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->get();

        $filename = 'sakukampus-transaksi-'.Carbon::now('Asia/Jakarta')->format('Y-m-d').'.csv';

        return response()->streamDownload(function () use ($rows): void {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM for clean Excel opening on Windows
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['Tanggal', 'Kategori', 'Jenis', 'Nominal (Rp)', 'Catatan']);

            foreach ($rows as $row) {
                fputcsv($handle, [
                    $row->transaction_date->format('Y-m-d'),
                    $row->category,
                    $row->isIncome() ? 'Pemasukan' : 'Pengeluaran',
                    $row->amount,
                    $row->note ?? '',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function create(Request $request): View
    {
        $defaultType = in_array($request->query('type'), [Transaction::TYPE_INCOME, Transaction::TYPE_EXPENSE], true)
            ? (string) $request->query('type')
            : Transaction::TYPE_INCOME;

        return view('transactions.form', [
            'transaction' => new Transaction([
                'type' => $defaultType,
                'transaction_date' => Carbon::now('Asia/Jakarta')->toDateString(),
            ]),
            'isEdit' => false,
            'categoryPresets' => $this->categoryPresets(),
        ]);
    }

    public function store(TransactionRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $request->user()->transactions()->create([
            'type' => $data['type'],
            'category' => trim($data['category']),
            'amount' => $data['amount'],
            'transaction_date' => $data['transaction_date'],
            'note' => isset($data['note']) && trim((string) $data['note']) !== '' ? trim((string) $data['note']) : null,
        ]);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Transaksi baru berhasil dicatat!');
    }

    public function edit(Request $request, Transaction $transaction): View
    {
        $this->ensureOwner($request, $transaction);

        return view('transactions.form', [
            'transaction' => $transaction,
            'isEdit' => true,
            'categoryPresets' => $this->categoryPresets(),
        ]);
    }

    public function update(TransactionRequest $request, Transaction $transaction): RedirectResponse
    {
        $this->ensureOwner($request, $transaction);

        $data = $request->validated();

        $transaction->update([
            'type' => $data['type'],
            'category' => trim($data['category']),
            'amount' => $data['amount'],
            'transaction_date' => $data['transaction_date'],
            'note' => isset($data['note']) && trim((string) $data['note']) !== '' ? trim((string) $data['note']) : null,
        ]);

        $redirectTo = $request->input('redirect_to') === 'history'
            ? route('transactions.index')
            : route('dashboard');

        return redirect($redirectTo)
            ->with('success', 'Perubahan transaksi berhasil disimpan.');
    }

    public function destroy(Request $request, Transaction $transaction): RedirectResponse
    {
        $this->ensureOwner($request, $transaction);
        $transaction->delete();

        return back()->with('success', 'Transaksi berhasil dihapus.');
    }

    private function ensureOwner(Request $request, Transaction $transaction): void
    {
        abort_unless($transaction->user_id === $request->user()?->id, 403);
    }

    /**
     * @return array{search: string, type: string, month: string, category: string, sort: string}
     */
    private function extractFilters(Request $request): array
    {
        return [
            'search' => trim((string) $request->query('search', '')),
            'type' => (string) $request->query('type', 'all'),
            'month' => (string) $request->query('month', 'all'),
            'category' => (string) $request->query('category', 'all'),
            'sort' => (string) $request->query('sort', 'latest'),
        ];
    }

    /**
     * @param  array{search: string, type: string, month: string, category: string, sort: string}  $filters
     */
    private function buildFilteredQuery(Builder $query, array $filters): Builder
    {
        if (in_array($filters['type'], [Transaction::TYPE_INCOME, Transaction::TYPE_EXPENSE], true)) {
            $query->where('type', $filters['type']);
        }

        if ($filters['category'] !== 'all' && $filters['category'] !== '') {
            $query->where('category', $filters['category']);
        }

        if (preg_match('/^(\d{4})-(\d{2})$/', $filters['month'], $matches)) {
            $start = sprintf('%04d-%02d-01', (int) $matches[1], (int) $matches[2]);
            $end = date('Y-m-t', strtotime($start));
            $query->whereBetween('transaction_date', [$start, $end]);
        }

        if ($filters['search'] !== '') {
            $keyword = '%'.mb_strtolower($filters['search']).'%';
            $query->where(function (Builder $sub) use ($keyword): void {
                $sub->whereRaw('LOWER(category) LIKE ?', [$keyword])
                    ->orWhereRaw("LOWER(COALESCE(note, '')) LIKE ?", [$keyword]);
            });
        }

        return $query;
    }

    /**
     * @return array{income: array<int, string>, expense: array<int, string>}
     */
    private function categoryPresets(): array
    {
        return [
            Transaction::TYPE_INCOME => [
                'Kiriman Ortu',
                'Freelance Desain',
                'Beasiswa',
                'Part-time',
                'Hadiah & Bonus',
            ],
            Transaction::TYPE_EXPENSE => [
                'Makan Siang',
                'Sewa Kos',
                'Print Tugas',
                'Kuota & Pulsa',
                'Transportasi',
                'Kopi & Jajan',
            ],
        ];
    }
}
