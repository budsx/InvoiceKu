<?php

namespace App\Filament\Widgets;

use App\Models\Invoice;
use Filament\Widgets\ChartWidget;

class InvoiceStatusChart extends ChartWidget
{
    protected static ?string $heading = 'Status Invoice';

    protected static ?int $sort = 3;

    protected function getData(): array
    {
        $draft = Invoice::where('status', 'draft')->count();
        $sent = Invoice::where('status', 'sent')->count();
        $paid = Invoice::where('status', 'paid')->count();
        $overdue = Invoice::where('status', 'overdue')->count();
        $cancelled = Invoice::where('status', 'cancelled')->count();

        return [
            'datasets' => [
                [
                    'data' => [$draft, $sent, $paid, $overdue, $cancelled],
                    'backgroundColor' => [
                        'rgb(156, 163, 175)',
                        'rgb(59, 130, 246)',
                        'rgb(34, 197, 94)',
                        'rgb(239, 68, 68)',
                        'rgb(234, 179, 8)',
                    ],
                ],
            ],
            'labels' => ['Draft', 'Terkirim', 'Lunas', 'Jatuh Tempo', 'Dibatalkan'],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
