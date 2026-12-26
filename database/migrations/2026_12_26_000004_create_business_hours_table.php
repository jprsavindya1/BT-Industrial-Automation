<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        Schema::create('business_hours', function (Blueprint $table) {
            $table->id();
            $table->string('label');
            $table->string('hours_text');
            $table->string('status_style')->default('open'); // open, closed, amber
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        $now = now();

        DB::table('site_settings')->insert([
            'key' => 'business_hours_note',
            'value' => 'We are open daily for component inquiries, consultation, and engineering support.',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('business_hours')->insert([
            [
                'label' => 'Opening Hours',
                'hours_text' => '24/7 Open',
                'status_style' => 'open',
                'sort_order' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'label' => 'Poya Days',
                'hours_text' => 'Closed',
                'status_style' => 'closed',
                'sort_order' => 2,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('business_hours');
        Schema::dropIfExists('site_settings');
    }
};
