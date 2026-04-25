<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vehicles', function (Blueprint $table) {
            $table->string('brand')->nullable()->after('status');
            $table->string('model')->nullable()->after('brand');
            $table->integer('year')->nullable()->after('model');
            $table->string('color', 100)->nullable()->after('year');
            $table->string('fuel_type', 100)->nullable()->after('color');
            $table->string('transmission', 20)->nullable()->after('fuel_type');
            $table->integer('mileage')->nullable()->after('transmission');
            $table->tinyInteger('doors')->nullable()->after('mileage');
        });
    }

    public function down(): void
    {
        Schema::table('vehicles', function (Blueprint $table) {
            $table->dropColumn([
                'brand',
                'model',
                'year',
                'color',
                'fuel_type',
                'transmission',
                'mileage',
                'doors',
            ]);
        });
    }
};