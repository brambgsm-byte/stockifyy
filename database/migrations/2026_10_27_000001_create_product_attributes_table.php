<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('product_attributes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('product_id')
                ->constrained('products')
                ->cascadeOnDelete();

            // Nama atribut, misalnya: Ukuran, Warna, Berat
            $table->string('name');

            // Nilai atribut, misalnya: XL, Merah, 1 kg
            $table->string('value');

            $table->timestamps();
        });

        /*
         * Pindahkan data ukuran dan warna lama ke tabel atribut.
         */
        $now = now();

        DB::table('products')
            ->select('id', 'size', 'color')
            ->orderBy('id')
            ->each(function ($product) use ($now) {
                $attributes = [];

                if (filled($product->size)) {
                    $attributes[] = ['name' => 'Ukuran', 'value' => $product->size];
                }

                if (filled($product->color)) {
                    $attributes[] = ['name' => 'Warna', 'value' => $product->color];
                }

                foreach ($attributes as $attribute) {
                    DB::table('product_attributes')->insert($attribute + [
                        'product_id' => $product->id,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            });

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['size', 'color']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('size')->nullable()->after('unit');
            $table->string('color')->nullable()->after('size');
        });

        foreach (['Ukuran' => 'size', 'Warna' => 'color'] as $name => $column) {
            DB::table('product_attributes')
                ->where('name', $name)
                ->orderBy('id')
                ->each(function ($attribute) use ($column) {
                    DB::table('products')
                        ->where('id', $attribute->product_id)
                        ->update([$column => $attribute->value]);
                });
        }

        Schema::dropIfExists('product_attributes');
    }
};
