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
        Schema::create('repair_device_types', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('display_order')->default(0);
            $table->timestamps();
        });

        if (DB::table('repair_device_types')->count() === 0) {
            $now = now();
            DB::table('repair_device_types')->insert([
                [
                    'name' => 'VFD',
                    'description' => 'Variable Frequency Drives and AC Motor Controllers',
                    'is_active' => true,
                    'display_order' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'name' => 'Solar Inverter',
                    'description' => 'Hybrid, Off-Grid and Grid-Tied Solar Inverters',
                    'is_active' => true,
                    'display_order' => 2,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'name' => 'Servo Drive',
                    'description' => 'Industrial Servo Amplifiers and Motion Drives',
                    'is_active' => true,
                    'display_order' => 3,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
            ]);
        }

        Schema::table('repair_jobs', function (Blueprint $table) {
            $table->string('custom_device_type')->nullable()->after('device_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('repair_jobs', function (Blueprint $table) {
            $table->dropColumn('custom_device_type');
        });

        Schema::dropIfExists('repair_device_types');
    }
};
