<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $existing = Schema::getColumnListing('productos');
        $missing = array_diff(['nombre', 'descripcion', 'codigo', 'unidad_medida'], $existing);

        if ($missing === []) {
            return;
        }

        Schema::table('productos', function (Blueprint $table) use ($missing): void {
            foreach ($missing as $column) {
                $definition = $column === 'nombre' ? $table->string($column) : $table->text($column);
                $definition->nullable();
            }
        });
    }

    public function down(): void
    {
        // This repair may run against a schema that already had some or all columns.
        // Keep them on rollback to preserve product data.
    }
};