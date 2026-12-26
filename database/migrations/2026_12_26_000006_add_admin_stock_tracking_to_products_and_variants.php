<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'stock_qty')) {
                $table->unsignedInteger('stock_qty')->default(0)->after('stock_status');
            }
            if (!Schema::hasColumn('products', 'low_stock_threshold')) {
                $table->unsignedInteger('low_stock_threshold')->default(5)->after('stock_qty');
            }
            if (!Schema::hasColumn('products', 'auto_out_of_stock')) {
                $table->boolean('auto_out_of_stock')->default(true)->after('low_stock_threshold');
            }
        });

        Schema::table('product_variants', function (Blueprint $table) {
            if (!Schema::hasColumn('product_variants', 'stock_qty')) {
                $table->unsignedInteger('stock_qty')->default(0)->after('stock_status');
            }
            if (!Schema::hasColumn('product_variants', 'low_stock_threshold')) {
                $table->unsignedInteger('low_stock_threshold')->default(5)->after('stock_qty');
            }
            if (!Schema::hasColumn('product_variants', 'auto_out_of_stock')) {
                $table->boolean('auto_out_of_stock')->default(true)->after('low_stock_threshold');
            }
        });
    }

    public function down(): void
    {
        Schema::table('product_variants', function (Blueprint $table) {
            foreach (['auto_out_of_stock', 'low_stock_threshold', 'stock_qty'] as $col) {
                if (Schema::hasColumn('product_variants', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('products', function (Blueprint $table) {
            foreach (['auto_out_of_stock', 'low_stock_threshold', 'stock_qty'] as $col) {
                if (Schema::hasColumn('products', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
