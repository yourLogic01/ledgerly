<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coa_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->enum('type', ['income', 'expense']);
            $table->timestamps();
            $table->softDeletes();
        });

        // Unik hanya untuk baris aktif; tanpa WHERE, nama yang sudah dihapus
        // memblokir pembuatan ulang nama yang sama.
        DB::statement('CREATE UNIQUE INDEX coa_categories_name_unique ON coa_categories (name) WHERE deleted_at IS NULL');
    }

    public function down(): void
    {
        Schema::dropIfExists('coa_categories');
    }
};
