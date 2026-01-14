<?php

namespace App\Filament\Widgets;

use App\Models\Customer;
use App\Models\Invoice;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $totalInvoices = Invoice::count();
        $totalPaid = Invoice::where('status', 'paid')->sum('total');
        $totalPending = Invoice::whereIn('status', ['draft', 'sent'])->sum('total');
        $totalOverdue = Invoice::where('status', 'overdue')->count();
        $totalCustomers = Customer::count();

        $thisMonthRevenue = Invoice::where('status', 'paid')
            ->whereMonth('paid_at', now()->month)
            ->whereYear('paid_at', now()->year)
            ->sum('total');

        $lastMonthRevenue = Invoice::where('status', 'paid')
            ->whereMonth('paid_at', now()->subMonth()->month)
            ->whereYear('paid_at', now()->subMonth()->year)
            ->sum('total');

        $revenueChange = $lastMonthRevenue > 0 
            ? round((($thisMonthRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100, 1) 
            : 0;

        return [
            Stat::make('Total Invoice', $totalInvoices)
                ->description('Semua invoice')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('primary'),
            Stat::make('Pendapatan Lunas', 'Rp ' . number_format($totalPaid, 0, ',', '.'))
                ->description($revenueChange >= 0 ? "+{$revenueChange}% dari bulan lalu" : "{$revenueChange}% dari bulan lalu")
                ->descriptionIcon($revenueChange >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->color($revenueChange >= 0 ? 'success' : 'danger'),
            Stat::make('Pending', 'Rp ' . number_format($totalPending, 0, ',', '.'))
                ->description('Menunggu pembayaran')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),
            Stat::make('Jatuh Tempo', $totalOverdue)
                ->description('Invoice melewati jatuh tempo')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color('danger'),
            Stat::make('Total Pelanggan', $totalCustomers)
                ->description('Pelanggan terdaftar')
                ->descriptionIcon('heroicon-m-users')
                ->color('info'),
        ];
    }
}
