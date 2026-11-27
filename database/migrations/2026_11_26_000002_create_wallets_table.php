<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wallets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name', 100);
            $table->string('subtitle', 120)->nullable();
            $table->enum('type', ['bank', 'ewallet', 'cash', 'investment', 'other'])->default('bank');
            $table->string('color', 30)->default('emerald');
            $table->bigInteger('initial_balance')->default(0);
            $table->bigInteger('balance')->default(0);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_archived')->default(false);
            $table->timestamps();

            $table->index(['user_id', 'is_archived', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wallets');
    }
};
