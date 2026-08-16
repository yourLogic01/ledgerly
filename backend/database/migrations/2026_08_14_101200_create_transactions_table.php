<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->date('transaction_date');
            $table->foreignId('coa_id')
                ->constrained('chart_of_accounts')
                ->restrictOnDelete();
            $table->string('description', 255)->nullable();
            $table->decimal('debit', 18, 2)->default(0);
            $table->decimal('credit', 18, 2)->default(0);
            $table->timestamps();
            $table->softDeletes();

            // Dipakai query laporan: filter rentang tanggal lalu kelompokkan per COA.
            $table->index(['transaction_date', 'coa_id']);
        });

        // Pengaman di level database, cermin dari aturan di TransactionRequest.
        DB::statement(<<<'SQL'
            ALTER TABLE transactions
            ADD CONSTRAINT transactions_debit_credit_check
            CHECK (
                debit >= 0
                AND credit >= 0
                AND ((debit > 0 AND credit = 0) OR (credit > 0 AND debit = 0))
            )
        SQL);
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
