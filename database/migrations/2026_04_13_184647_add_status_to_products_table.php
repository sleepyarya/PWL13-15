<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::table('products', function (Blueprint $table) {
        // Cek dulu, kalau belum ada is_active baru tambahin
        if (!Schema::hasColumn('products', 'is_active')) {
            $table->boolean('is_active')->default(true);
        }

        // Cek dulu, kalau belum ada is_featured baru tambahin
        if (!Schema::hasColumn('products', 'is_featured')) {
            $table->boolean('is_featured')->default(false);
        }
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            //
        });
    }
};
