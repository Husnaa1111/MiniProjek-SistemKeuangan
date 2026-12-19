<?php

namespace App\Http\Controllers;

use App\Services\TransactionSummaryService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly TransactionSummaryService $summaryService,
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        [$year, $month] = $this->resolveSelectedMonth((string) $request->query('month', ''));

        $summary = $this->summaryService->getMonthlySummary($user, $year, $month);
        $insights = $this->summaryService->buildInsights($summary);
        $monthlyTrend = $this->summaryService->getMonthlyTrend($user, $year, $month);
        $availableMonths = $this->summaryService->getAvailableMonths($user);

        $recentTransactions = $user->transactions()
            ->forMonth($year, $month)
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->limit(6)
            ->get();

        return view('dashboard', [
            'user' => $user,
            'summary' => $summary,
            'insights' => $insights,
            'monthlyTrend' => $monthlyTrend,
            'availableMonths' => $availableMonths,
            'recentTransactions' => $recentTransactions,
        ]);
    }

    /**
     * @return array{0: int, 1: int}
     */
    private function resolveSelectedMonth(string $monthParam): array
    {
        if (preg_match('/^(\d{4})-(\d{2})$/', $monthParam, $matches)) {
            $year = (int) $matches[1];
            $month = (int) $matches[2];
            if ($month >= 1 && $month <= 12 && $year >= 2000 && $year <= 2100) {
                return [$year, $month];
            }
        }

        $now = Carbon::now('Asia/Jakarta');

        return [(int) $now->year, (int) $now->month];
    }
}
