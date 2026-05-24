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
        Schema::table('pawn_payments', function (Blueprint $table) {
            $table->foreignId('pawn_item_id')->nullable()->constrained()->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pawn_payments', function (Blueprint $table) {
            $table->dropForeign(['pawn_item_id']);
            $table->dropColumn('pawn_item_id');
        });
    }
};
