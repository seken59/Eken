<?php

namespace App\Filament\Widgets;

use App\Models\Debt;
use App\Models\Installment;
use App\Models\Plan;
use App\Models\Transaction;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $income = Transaction::where('type', 'income')->sum('amount');
        $expense = Transaction::where('type', 'expense')->sum('amount');
        $balance = $income - $expense;

        $activePlans = Plan::where('status', 'in_progress')->count();
        $pendingDebts = Debt::where('type', 'payable')->where('is_settled', false)->sum('amount');
        
        // Calculate remaining installment debt
        $installments = Installment::all();
        $remainingInstallmentDebt = $installments->sum(function ($installment) {
            return $installment->remaining_amount;
        });

        return [
            Stat::make('Toplam Varlık', '₺' . number_format($balance, 2))
                ->description('Gelir - Gider Dengesi')
                ->descriptionIcon($balance >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->color($balance >= 0 ? 'success' : 'danger'),

            Stat::make('Aktif Planlar', $activePlans)
                ->description('Devam eden hedefler')
                ->descriptionIcon('heroicon-m-clipboard-document-list')
                ->color('primary'),

            Stat::make('Toplam Borç Yükü', '₺' . number_format($pendingDebts + $remainingInstallmentDebt, 2))
                ->description('Borçlar + Kalan Taksitler')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('danger'),
        ];
    }
}
