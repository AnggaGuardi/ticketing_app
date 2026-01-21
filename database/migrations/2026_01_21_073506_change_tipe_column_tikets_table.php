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
        Schema::table('tikets', function (Blueprint $table) {
            // Change ENUM to VARCHAR untuk support dynamic tipe tiket
            $table->string('tipe')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tikets', function (Blueprint $table) {
            // Rollback ke ENUM
            $table->enum('tipe', ['reguler', 'premium'])->change();
        });
    }
};
