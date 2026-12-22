<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ProductExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    protected Collection $products;

    protected int $number = 0;

    public function __construct(Collection $products)
    {
        $this->products = $products;
    }

    public function collection(): Collection
    {
        return $this->products;
    }

    public function headings(): array
    {
        return [
            'No',
            'Kode Produk',
            'Nama Produk',
            'Kategori',
            'Supplier',
            'Deskripsi',
            'Harga Beli',
            'Harga Jual',
            'Stok',
            'Stok Minimum',
        ];
    }

    public function map($product): array
    {
        $this->number++;

        return [
            $this->number,
            $product->code,
            $product->name,
            $product->category->name ?? '-',
            $product->supplier->name ?? '-',
            $product->description ?? '-',
            (float) $product->purchase_price,
            (float) $product->selling_price,
            $product->stock,
            $product->minimum_stock,
        ];
    }
}
