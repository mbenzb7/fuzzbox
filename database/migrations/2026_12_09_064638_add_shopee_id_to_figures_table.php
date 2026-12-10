<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
        public function up(): void
    {
        Schema::table('figures', function (Blueprint $table) {
            $table->string('shopee_id')->nullable()->unique();
        });
    }

    public function down(): void
    {
        Schema::table('figures', function (Blueprint $table) {
            $table->dropColumn('shopee_id');
        });
    }
};
