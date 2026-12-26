<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('category_icons', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('label');
            $table->text('svg_paths')->nullable();
            $table->string('image_path')->nullable();
            $table->boolean('is_default')->default(false);
            $table->timestamps();
        });

        $now = now();
        $defaults = [
            [
                'slug' => 'cpu',
                'label' => 'CPU (PLCs and Controllers)',
                'svg_paths' => json_encode(['M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z']),
                'is_default' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'slug' => 'radio',
                'label' => 'Radio Wave (Sensors)',
                'svg_paths' => json_encode(['M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z']),
                'is_default' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'slug' => 'sun',
                'label' => 'Sun (Solar)',
                'svg_paths' => json_encode(['M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m0-12.728l.707.707m12.728 12.728l.707-.707M12 8a4 4 0 100 8 4 4 0 000-8z']),
                'is_default' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'slug' => 'activity',
                'label' => 'Activity Graph (Inverters)',
                'svg_paths' => json_encode(['M4 4v5h.582m15.356 2A8.001 8.001 0 1121.21 7.89M9 11l3 3L22 4']),
                'is_default' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'slug' => 'tool',
                'label' => 'Wrench (Robotics and DIY)',
                'svg_paths' => json_encode(['M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z', 'M15 12a3 3 0 11-6 0 3 3 0 016 0z']),
                'is_default' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'slug' => 'zap',
                'label' => 'Power Bolt (Relays and Contactors)',
                'svg_paths' => json_encode(['M13 10V3L4 14h7v7l9-11h-7z']),
                'is_default' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'slug' => 'sliders',
                'label' => 'Control Sliders (HMI and PID)',
                'svg_paths' => json_encode(['M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4']),
                'is_default' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'slug' => 'shield',
                'label' => 'Shield (Breakers and Protection)',
                'svg_paths' => json_encode(['M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z']),
                'is_default' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'slug' => 'wifi',
                'label' => 'Wireless (Telemetry and IoT)',
                'svg_paths' => json_encode(['M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0']),
                'is_default' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'slug' => 'layers',
                'label' => 'Stack Layers (I/O Modules)',
                'svg_paths' => json_encode(['M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10']),
                'is_default' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'slug' => 'box',
                'label' => 'Cube Box (Panels and Enclosures)',
                'svg_paths' => json_encode(['M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4']),
                'is_default' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'slug' => 'gauge',
                'label' => 'Meters (Monitoring and Power)',
                'svg_paths' => json_encode(['M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z']),
                'is_default' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        DB::table('category_icons')->insert($defaults);
    }

    public function down(): void
    {
        Schema::dropIfExists('category_icons');
    }
};
