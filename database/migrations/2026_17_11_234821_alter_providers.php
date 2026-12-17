<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('providers', function (Blueprint $table) {
            $table->string('business_name', 200)->nullable();          // razón social
            $table->string('tax_id', 13)->nullable();                  // RFC
            $table->string('tax_regime', 10)->nullable();              // régimen fiscal SAT
            $table->text('address')->nullable();
            $table->integer('credit_days')->default(0);
            $table->decimal('credit_limit', 12, 2)->default(0);
            $table->string('bank_name', 100)->nullable();
            $table->string('clabe', 18)->nullable();
            $table->text('notes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('providers', function (Blueprint $table) {
            $table->dropColumn([
                'business_name',
                'tax_id',
                'tax_regime',
                'address',
                'credit_days',
                'credit_limit',
                'bank_name',
                'clabe',
                'notes',
                'is_active',
                'created_at',
                'updated_at',
            ]);
        });
    }
};
