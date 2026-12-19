<?php

namespace App\Services;

use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class TransactionSummaryService
{
    /**
     * Compute monthly KPI metrics, budget progress, and category breakdown.
     *
     * @return array<string, mixed>
     */
    public function getMonthlySummary(User $user, int $year, int $month): array
    {
        $targetMonth = Carbon::create($year, $month, 1, 0, 0, 0, 'Asia/Jakarta');
        $now = Carbon::now('Asia/Jakarta');

        $transactions = $user->transactions()
            ->forMonth($year, $month)
            ->get();

        $incomes = $transactions->where('type', Transaction::TYPE_INCOME);
        $expenses = $transactions->where('type', Transaction::TYPE_EXPENSE);

        $totalIncome = (int) $incomes->sum('amount');
        $totalExpense = (int) $expenses->sum('amount');
        $incomeCount = $incomes->count();
        $expenseCount = $expenses->count();
        $balance = $totalIncome - $totalExpense;

        $expenseRatio = $totalIncome > 0
            ? (int) round(($totalExpense / $totalIncome) * 100)
            : ($totalExpense > 0 ? 100 : 0);

        $daysRemaining = $this->calculateDaysRemaining($targetMonth, $now);
        $dailySafeAllowance = ($balance > 0 && $daysRemaining > 0)
            ? intdiv($balance, $daysRemaining)
            : 0;

        $monthlyBudget = $user->monthly_budget ? (int) $user->monthly_budget : null;
        $budgetUsedPercent = ($monthlyBudget && $monthlyBudget > 0)
            ? (int) round(($totalExpense / $monthlyBudget) * 100)
            : null;
        $budgetRemaining = $monthlyBudget !== null ? ($monthlyBudget - $totalExpense) : null;

        $status = $this->resolveBalanceStatus($totalIncome, $totalExpense, $balance);

        return [
            'year' => $year,
            'month' => $month,
            'monthKey' => $targetMonth->format('Y-m'),
            'monthLabel' => $targetMonth->locale('id')->translatedFormat('F Y'),
            'totalIncome' => $totalIncome,
            'totalExpense' => $totalExpense,
            'incomeCount' => $incomeCount,
            'expenseCount' => $expenseCount,
            'balance' => $balance,
            'expenseRatio' => $expenseRatio,
            'daysRemaining' => $daysRemaining,
            'dailySafeAllowance' => $dailySafeAllowance,
            'monthlyBudget' => $monthlyBudget,
            'budgetUsedPercent' => $budgetUsedPercent,
            'budgetRemaining' => $budgetRemaining,
            'isCurrentMonth' => $targetMonth->isSameMonth($now),
            'status' => $status,
            'expenseCategories' => $this->buildCategoryBreakdown($expenses, $totalExpense),
        ];
    }

    /**
     * Build a 6-month income vs expense series ending at the given year/month.
     *
     * @return array{labels: array<int, string>, income: array<int, int>, expense: array<int, int>}
     */
    public function getMonthlyTrend(User $user, int $year, int $month, int $monthsBack = 6): array
    {
        $end = Carbon::create($year, $month, 1, 0, 0, 0, 'Asia/Jakarta')->endOfMonth();
        $start = Carbon::create($year, $month, 1, 0, 0, 0, 'Asia/Jakarta')->subMonths($monthsBack - 1)->startOfMonth();

        $rows = $user->transactions()
            ->whereBetween('transaction_date', [$start->toDateString(), $end->toDateString()])
            ->get(['type', 'amount', 'transaction_date']);

        $grouped = [];
        foreach ($rows as $row) {
            $key = $row->transaction_date->format('Y-m');
            if (! isset($grouped[$key])) {
                $grouped[$key] = ['income' => 0, 'expense' => 0];
            }
            if ($row->type === Transaction::TYPE_INCOME) {
                $grouped[$key]['income'] += (int) $row->amount;
            } else {
                $grouped[$key]['expense'] += (int) $row->amount;
            }
        }

        $labels = [];
        $incomeSeries = [];
        $expenseSeries = [];

        $cursor = $start->copy();
        for ($i = 0; $i < $monthsBack; $i++) {
            $key = $cursor->format('Y-m');
            $labels[] = $cursor->locale('id')->translatedFormat('M Y');
            $incomeSeries[] = $grouped[$key]['income'] ?? 0;
            $expenseSeries[] = $grouped[$key]['expense'] ?? 0;
            $cursor->addMonth();
        }

        return [
            'labels' => $labels,
            'income' => $incomeSeries,
            'expense' => $expenseSeries,
        ];
    }

    /**
     * Return selectable months for dropdown filters.
     *
     * @return Collection<int, array{key: string, label: string}>
     */
    public function getAvailableMonths(User $user): Collection
    {
        $now = Carbon::now('Asia/Jakarta');
        $dates = $user->transactions()
            ->orderByDesc('transaction_date')
            ->pluck('transaction_date');

        $keys = $dates
            ->map(fn ($date) => Carbon::parse($date)->format('Y-m'))
            ->push($now->format('Y-m'))
            ->unique()
            ->sortDesc()
            ->values();

        return $keys->map(function (string $key): array {
            $parsed = Carbon::createFromFormat('Y-m', $key, 'Asia/Jakarta')->startOfMonth();

            return [
                'key' => $key,
                'label' => $parsed->locale('id')->translatedFormat('F Y'),
            ];
        });
    }

    /**
     * Turn the computed summary into short, human-readable insights for the dashboard.
     *
     * @param  array<string, mixed>  $summary
     * @return array<int, array{label: string, text: string, tone: string}>
     */
    public function buildInsights(array $summary): array
    {
        if ($summary['incomeCount'] === 0 && $summary['expenseCount'] === 0) {
            return [[
                'label' => 'Mulai dari sini',
                'text' => 'Catat pemasukan atau pengeluaran pertama untuk membuka analisis keuanganmu.',
                'tone' => 'neutral',
            ]];
        }

        $insights = [];

        if ($summary['totalIncome'] > 0) {
            $savingRate = (int) round(($summary['balance'] / $summary['totalIncome']) * 100);

            if ($savingRate >= 30) {
                $insights[] = [
                    'label' => 'Tingkat tabungan sehat',
                    'text' => "Kamu menyisakan {$savingRate}% pemasukan bulan ini. Pertahankan ritme ini!",
                    'tone' => 'success',
                ];
            } elseif ($savingRate >= 0) {
                $insights[] = [
                    'label' => 'Tabungan masih tipis',
                    'text' => "Sisa pemasukan bulan ini hanya {$savingRate}%. Coba tunda belanja non-esensial.",
                    'tone' => 'warning',
                ];
            } else {
                $insights[] = [
                    'label' => 'Pengeluaran melebihi pemasukan',
                    'text' => 'Prioritaskan pemasukan baru atau kurangi pengeluaran sampai saldo kembali positif.',
                    'tone' => 'danger',
                ];
            }
        }

        $categories = $summary['expenseCategories'];
        if (count($categories) > 0) {
            $topCategory = $categories[0];
            $insights[] = [
                'label' => 'Kategori terbesar',
                'text' => "{$topCategory['category']} menyumbang {$topCategory['percentage']}% dari total pengeluaran bulan ini.",
                'tone' => 'info',
            ];
        }

        if ($summary['monthlyBudget'] !== null) {
            $budgetUsed = (int) $summary['budgetUsedPercent'];

            if ($budgetUsed >= 100) {
                $insights[] = [
                    'label' => 'Target anggaran terlampaui',
                    'text' => 'Pengeluaran bulan ini sudah melewati batas yang kamu tetapkan.',
                    'tone' => 'danger',
                ];
            } elseif ($budgetUsed >= 80) {
                $insights[] = [
                    'label' => 'Mendekati batas anggaran',
                    'text' => "{$budgetUsed}% kuota bulanan terpakai. Sisihkan sisa hari untuk kebutuhan pokok.",
                    'tone' => 'warning',
                ];
            } else {
                $insights[] = [
                    'label' => 'Anggaran masih terkendali',
                    'text' => "Baru {$budgetUsed}% dari target pengeluaran bulan ini yang terpakai.",
                    'tone' => 'success',
                ];
            }
        } elseif ($summary['isCurrentMonth'] && $summary['dailySafeAllowance'] > 0) {
            $insights[] = [
                'label' => 'Batas aman harian',
                'text' => 'Atur target anggaran di halaman profil untuk mendapat peringatan dini sebelum kuota habis.',
                'tone' => 'neutral',
            ];
        }

        return array_slice($insights, 0, 3);
    }

    private function calculateDaysRemaining(Carbon $targetMonth, Carbon $now): int
    {
        if ($targetMonth->isSameMonth($now)) {
            return max(1, $targetMonth->daysInMonth - $now->day + 1);
        }

        if ($targetMonth->greaterThan($now)) {
            return $targetMonth->daysInMonth;
        }

        return 0;
    }

    /**
     * @return array{label: string, tone: string}
     */
    private function resolveBalanceStatus(int $income, int $expense, int $balance): array
    {
        if ($income === 0 && $expense === 0) {
            return ['label' => 'Belum Ada Data', 'tone' => 'neutral'];
        }

        if ($balance <= 0) {
            return ['label' => 'Saldo Kritis', 'tone' => 'danger'];
        }

        if ($income > 0 && ($balance / $income) < 0.25) {
            return ['label' => 'Perlu Hemat', 'tone' => 'warning'];
        }

        return ['label' => 'Saldo Aman', 'tone' => 'safe'];
    }

    /**
     * @param  Collection<int, Transaction>  $expenses
     * @return array<int, array{category: string, amount: int, percentage: int}>
     */
    private function buildCategoryBreakdown(Collection $expenses, int $totalExpense): array
    {
        if ($totalExpense <= 0) {
            return [];
        }

        return $expenses
            ->groupBy('category')
            ->map(function (Collection $items, string $category) use ($totalExpense): array {
                $amount = (int) $items->sum('amount');

                return [
                    'category' => $category,
                    'amount' => $amount,
                    'percentage' => (int) round(($amount / $totalExpense) * 100),
                ];
            })
            ->sortByDesc('amount')
            ->take(5)
            ->values()
            ->all();
    }
}
