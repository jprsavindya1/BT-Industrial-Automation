<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('sku')->nullable()->index()->after('slug');
            $table->string('brand')->nullable()->after('sku');
            $table->string('stock_status')->default('In Stock')->after('price');
            $table->string('datasheet_path')->nullable()->after('image');
            $table->longText('introduction')->nullable()->after('description');
            $table->longText('performance_features')->nullable()->after('introduction');
            $table->longText('protections')->nullable()->after('performance_features');
            $table->longText('services_included')->nullable()->after('protections');
        });

        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->string('label');
            $table->string('variant_sku')->nullable()->index();
            $table->decimal('price', 12, 2);
            $table->string('stock_status')->default('In Stock');
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_variants');

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'sku',
                'brand',
                'stock_status',
                'datasheet_path',
                'introduction',
                'performance_features',
                'protections',
                'services_included',
            ]);
        });
    }
};
