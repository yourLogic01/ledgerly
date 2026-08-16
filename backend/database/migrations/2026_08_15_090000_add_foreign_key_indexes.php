<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * PostgreSQL tidak membuat index otomatis untuk kolom foreign key seperti InnoDB.
 * Index (transaction_date, coa_id) yang sudah ada tidak menolong pencarian by
 * coa_id saja, karena kolom pertamanya tanggal.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('chart_of_accounts', function (Blueprint $table) {
            $table->index('coa_category_id');
        });

        Schema::table('transactions', function (Blueprint $table) {
            $table->index('coa_id');
        });
    }

    public function down(): void
    {
        Schema::table('chart_of_accounts', function (Blueprint $table) {
            $table->dropIndex(['coa_category_id']);
        });

        Schema::table('transactions', function (Blueprint $table) {
            $table->dropIndex(['coa_id']);
        });
    }
};
