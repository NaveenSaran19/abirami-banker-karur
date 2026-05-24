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
        Schema::table('pawn_items', function (Blueprint $table) {
            $table->string('status')->default('active')->after('total');
            $table->timestamp('redeemed_at')->nullable()->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pawn_items', function (Blueprint $table) {
            $table->dropColumn(['status', 'redeemed_at']);
        });
    }
};
