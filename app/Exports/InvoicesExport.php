<?php

namespace App\Exports;

use App\Models\Invoice;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class InvoicesExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    public function collection()
    {
        return Invoice::with(['customer', 'paymentMethod'])->get();
    }

    public function headings(): array
    {
        return [
            'No. Invoice',
            'Pelanggan',
            'Tanggal Invoice',
            'Jatuh Tempo',
            'Status',
            'Subtotal',
            'PPN (%)',
            'Jumlah PPN',
            'Diskon',
            'Total',
            'Metode Pembayaran',
            'Tanggal Bayar',
            'Catatan',
        ];
    }

    public function map($invoice): array
    {
        $statusLabels = [
            'draft' => 'Draft',
            'sent' => 'Terkirim',
            'paid' => 'Lunas',
            'overdue' => 'Jatuh Tempo',
            'cancelled' => 'Dibatalkan',
        ];

        return [
            $invoice->invoice_number,
            $invoice->customer->name ?? '',
            $invoice->invoice_date->format('d/m/Y'),
            $invoice->due_date->format('d/m/Y'),
            $statusLabels[$invoice->status] ?? $invoice->status,
            $invoice->subtotal,
            $invoice->tax_rate,
            $invoice->tax_amount,
            $invoice->discount_amount,
            $invoice->total,
            $invoice->paymentMethod->name ?? '',
            $invoice->paid_at ? $invoice->paid_at->format('d/m/Y') : '',
            $invoice->notes,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
