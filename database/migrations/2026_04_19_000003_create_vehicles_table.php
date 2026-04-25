<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->string('external_id')->nullable();
            $table->string('title');
            $table->text('description')->nullable();
            $table->integer('price');
            $table->string('currency', 3)->default('BRL');
            $table->char('type', 1)->default('s');
            $table->string('zipcode', 8);
            $table->string('phone', 10);
            $table->boolean('phone_hidden')->default(false);
            $table->json('images')->nullable();
            $table->string('video_url')->nullable();
            $table->enum('status', ['pending', 'published', 'failed'])->default('pending');
            $table->timestamps();

            $table->index(['company_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};