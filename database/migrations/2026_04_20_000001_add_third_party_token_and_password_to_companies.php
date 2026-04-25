<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->string('third_party_token')->nullable()->after('email');
            $table->string('password')->nullable()->after('third_party_token');
            $table->dropColumn('api_token');
        });
    }

    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->string('api_token')->nullable();
            $table->dropColumn('third_party_token');
            $table->dropColumn('password');
        });
    }
};