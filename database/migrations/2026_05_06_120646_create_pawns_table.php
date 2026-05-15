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
        Schema::create('pawns', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_no')->unique();
            $table->foreignId('customer_id')->constrained()->onDelete('cascade');
            $table->timestamp('pawn_date')->useCurrent();
            $table->decimal('total_amount', 15, 2)->default(0);
            $table->decimal('interest_rate', 5, 2)->default(1.5);
            $table->integer('tenure_months')->default(12);
            $table->string('status')->default('active'); // active, redeemed, closed
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pawns');
    }
};
