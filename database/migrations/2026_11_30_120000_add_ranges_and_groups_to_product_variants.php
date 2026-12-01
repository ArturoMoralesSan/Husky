<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('product_variants', function (Blueprint $table) {
            // Agrupa variantes dentro de un producto (ej. "Deck", "Machimbre").
            $table->string('group')->nullable()->after('name');

            // Largo máximo: si tiene valor, el largo se muestra como rango (8' – 30').
            $table->decimal('length_max', 10, 3)->nullable()->after('length');
        });

        Schema::table('products', function (Blueprint $table) {
            // Indica que el producto se fabrica también en medidas especiales.
            $table->boolean('has_custom_sizes')->default(false)->after('retention_unit');
        });
    }

    public function down(): void
    {
        Schema::table('product_variants', function (Blueprint $table) {
            $table->dropColumn(['group', 'length_max']);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('has_custom_sizes');
        });
    }
};
