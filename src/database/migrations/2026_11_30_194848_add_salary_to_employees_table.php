<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Añadir el salario a employees
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->float('salary')->after('emp_hire_date');
        });
    }

    // Eliminar el salario si revertimos la migración
    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn('salary');
        });
    }
};
