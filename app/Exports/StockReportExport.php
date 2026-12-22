<?php

namespace App\Exports;

use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class StockReportExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize
{
    protected Builder $query;

    protected int $number = 0;

    public function __construct(Builder $query)
    {
        $this->query = $query;
    }

    public function query(): Builder
    {
        return $this->query;
    }

    public function headings(): array
    {
        return [
            'No',
            'Tanggal',
            'Kode Produk',
            'Produk',
            'Kategori',
            'Jenis Transaksi',
            'Jumlah',
            'Supplier',
            'Status',
            'Pengguna',
            'Keterangan',
        ];
    }

    public function map($transaction): array
    {
        $this->number++;

        return [
            $this->number,
            optional($transaction->transaction_date)->format('d-m-Y')
                ?? $transaction->transaction_date,
            $transaction->product->code ?? '-',
            $transaction->product->name ?? '-',
            $transaction->product->category->name ?? '-',
            $transaction->type === 'in' ? 'Masuk' : 'Keluar',
            $transaction->quantity,
            $transaction->supplier->name ?? '-',
            $transaction->status_label,
            $transaction->user->name ?? '-',
            $transaction->description ?? '-',
        ];
    }
}
