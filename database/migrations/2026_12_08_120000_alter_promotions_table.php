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
        // El valor existente se conserva: discount_percentage pasa a ser discount_value
        Schema::table('promotions', function (Blueprint $table) {
            $table->renameColumn('discount_percentage', 'discount_value');
        });

        Schema::table('promotions', function (Blueprint $table) {
            $table->decimal('discount_value', 10, 2)->nullable()->change();

            $table->string('code', 50)->nullable()->unique();                 // cupón opcional
            $table->string('type', 20)->default('percentage');               // ver CHECK abajo
            $table->string('applies_to', 20)->default('all');                // ver CHECK abajo
            $table->integer('take_quantity')->nullable();                    // "2x1": piezas que se lleva (2)
            $table->integer('pay_quantity')->nullable();                     // "2x1": piezas que paga (1)
            $table->decimal('min_purchase_amount', 12, 2)->default(0);       // monto mínimo del ticket
            $table->decimal('max_discount_amount', 12, 2)->nullable();       // tope de descuento
            $table->integer('max_uses')->nullable();                         // null = ilimitado
            $table->integer('uses_count')->default(0);
            $table->integer('priority')->default(0);                         // mayor = se aplica primero
            $table->boolean('is_combinable')->default(false);                // ¿se acumula con otras?
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users_pv')->nullOnDelete();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();

            $table->index(['is_active', 'start_date', 'end_date'], 'promotions_active_dates_idx');
        });

        DB::statement("
            ALTER TABLE promotions
            ADD CONSTRAINT promotions_type_check
            CHECK (type IN ('percentage', 'fixed_amount', 'fixed_price', 'buy_x_get_y'))
        ");

        DB::statement("
            ALTER TABLE promotions
            ADD CONSTRAINT promotions_applies_to_check
            CHECK (applies_to IN ('all', 'products', 'categories', 'brands', 'departments'))
        ");

        DB::statement("
            ALTER TABLE promotions
            ADD CONSTRAINT promotions_dates_check
            CHECK (end_date >= start_date)
        ");

        DB::statement("
            ALTER TABLE promotions
            ADD CONSTRAINT promotions_values_check
            CHECK (
                (type = 'buy_x_get_y' AND pay_quantity > 0 AND take_quantity > pay_quantity)
                OR (type = 'percentage' AND discount_value > 0 AND discount_value <= 100)
                OR (type IN ('fixed_amount', 'fixed_price') AND discount_value >= 0)
            )
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('ALTER TABLE promotions DROP CONSTRAINT IF EXISTS promotions_values_check');
        DB::statement('ALTER TABLE promotions DROP CONSTRAINT IF EXISTS promotions_dates_check');
        DB::statement('ALTER TABLE promotions DROP CONSTRAINT IF EXISTS promotions_applies_to_check');
        DB::statement('ALTER TABLE promotions DROP CONSTRAINT IF EXISTS promotions_type_check');

        // En PostgreSQL, al borrar una columna se borran también sus índices,
        // llaves foráneas y unique. Solo se borran las que existan, porque
        // versiones anteriores de esta migración usaban buy_quantity/get_quantity.
        $columns = array_filter([
            'code',
            'type',
            'applies_to',
            'take_quantity',
            'pay_quantity',
            'buy_quantity',
            'get_quantity',
            'min_purchase_amount',
            'max_discount_amount',
            'max_uses',
            'uses_count',
            'priority',
            'is_combinable',
            'is_active',
            'created_by',
            'created_at',
            'updated_at',
        ], fn ($column) => Schema::hasColumn('promotions', $column));

        if ($columns) {
            Schema::table('promotions', function (Blueprint $table) use ($columns) {
                $table->dropColumn(array_values($columns));
            });
        }

        // Las promociones 2x1 no tienen discount_value; la columna original era NOT NULL
        DB::table('promotions')->whereNull('discount_value')->update(['discount_value' => 0]);

        Schema::table('promotions', function (Blueprint $table) {
            $table->decimal('discount_value', 5, 2)->default(0)->nullable(false)->change();
        });

        // Se renombra en un bloque aparte: en el mismo bloque Laravel ejecuta el
        // rename antes que el change() y este falla porque ya no encuentra la columna.
        Schema::table('promotions', function (Blueprint $table) {
            $table->renameColumn('discount_value', 'discount_percentage');
        });
    }
};
