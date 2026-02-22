<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wallets', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index();
            $table->string('chain', 20);
            $table->string('address', 128);
            $table->timestamps();

            $table->unique(['user_id', 'chain', 'address']);
        });

        Schema::create('balances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('wallets_id')->constrained('wallets')->cascadeOnDelete();
            $table->string('currency', 20)->index();
            $table->decimal('balance', 36, 18)->default(0);
            $table->timestamp('updated_at')->useCurrent();

            $table->unique(['wallets_id', 'currency']);
        });

        Schema::create('crypto_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('wallets_id')->constrained('wallets')->cascadeOnDelete();
            $table->string('currency', 20);
            $table->enum('type', ['deposit', 'withdrawal']);
            $table->decimal('amount', 36, 18);
            $table->string('tx_hash', 128)->nullable()->unique();
            $table->enum('status', ['pending', 'confirmed', 'failed'])->default('pending');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('confirmed_at')->nullable();

            $table->index(['wallets_id', 'status']);
            $table->index(['currency', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('crypto_transactions');
        Schema::dropIfExists('balances');
        Schema::dropIfExists('wallets');
    }
};
