<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('providers_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('providers_id')->constrained('providers');
            $table->date('payment_date')->default(DB::raw('CURRENT_DATE'));
            $table->foreignId('payment_method_id')->constrained('payment_method');
            $table->decimal('amount', 12, 2);
            $table->string('reference', 100)->nullable();   // núm. de transferencia o cheque
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users_pv');
            $table->timestampTz('created_at')->useCurrent();
        });

        // DB::statement("
        //     ALTER TABLE providers_payments
        //     ADD CONSTRAINT providers_payments_method_check
        //     CHECK (method IN ('cash', 'transfer', 'check', 'card'))
        // ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('providers_payments');
    }
};
