<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Status transaksi mengikuti sample database Stockify:
     * pending, diterima, ditolak, dikeluarkan.
     * Stok produk baru berubah ketika Staff Gudang
     * mengonfirmasi transaksi.
     */
    public function up(): void
    {
        Schema::table('stock_transactions', function (Blueprint $table) {
            // Supplier yang dipilih saat penerimaan barang
            $table->foreignId('supplier_id')
                ->nullable()
                ->after('product_id')
                ->constrained('suppliers')
                ->nullOnDelete();
        });

        // Transaksi masuk lama memakai supplier produknya
        DB::table('stock_transactions')
            ->where('type', 'in')
            ->update([
                'supplier_id' => DB::raw(
                    '(SELECT supplier_id FROM products WHERE products.id = stock_transactions.product_id)'
                ),
            ]);

        DB::table('stock_transactions')
            ->where('status', 'confirmed')
            ->where('type', 'in')
            ->update(['status' => 'diterima']);

        DB::table('stock_transactions')
            ->where('status', 'confirmed')
            ->where('type', 'out')
            ->update(['status' => 'dikeluarkan']);

        /*
         * Sebelumnya stok sudah berubah saat transaksi dibuat.
         * Kembalikan stok transaksi yang masih pending agar
         * stok baru berubah ketika transaksi dikonfirmasi.
         */
        DB::table('stock_transactions')
            ->where('status', 'pending')
            ->orderBy('id')
            ->each(function ($transaction) {
                $product = DB::table('products')
                    ->where('id', $transaction->product_id)
                    ->first();

                if (!$product) {
                    return;
                }

                $stock = $transaction->type === 'in'
                    ? max(0, $product->stock - $transaction->quantity)
                    : $product->stock + $transaction->quantity;

                DB::table('products')
                    ->where('id', $product->id)
                    ->update(['stock' => $stock]);
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('stock_transactions')
            ->where('status', 'pending')
            ->orderBy('id')
            ->each(function ($transaction) {
                $column = $transaction->type === 'in' ? 'increment' : 'decrement';

                DB::table('products')
                    ->where('id', $transaction->product_id)
                    ->{$column}('stock', $transaction->quantity);
            });

        DB::table('stock_transactions')
            ->whereIn('status', ['diterima', 'dikeluarkan'])
            ->update(['status' => 'confirmed']);

        DB::table('stock_transactions')
            ->where('status', 'ditolak')
            ->delete();

        Schema::table('stock_transactions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('supplier_id');
        });
    }
};
