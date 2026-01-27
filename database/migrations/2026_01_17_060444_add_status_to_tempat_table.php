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
        Schema::table('tempat', function (Blueprint $table) {
            if (!Schema::hasColumn('tempat', 'status')) {
                $table->string('status')->default('active')->after('kategori_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tempat', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
