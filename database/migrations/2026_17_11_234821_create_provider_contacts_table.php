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
        Schema::create('providers_contacts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('providers_id')
                ->constrained('providers')
                ->cascadeOnDelete();
            $table->string('name', 150);
            $table->string('role', 80)->nullable();     // 'ventas', 'cobranza', etc.
            $table->string('phone', 20)->nullable();
            $table->string('email', 150)->nullable();
            $table->boolean('is_primary')->default(false);
            $table->timestampTz('created_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('providers_contacts');
    }
};
