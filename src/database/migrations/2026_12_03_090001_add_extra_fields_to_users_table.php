<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    // Añadir nuevos campos a users
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->integer('age')->nullable();
            $table->string('address')->nullable();
            $table->string('zipCode')->nullable();
        });
    }

    // Eliminar los campos si revertimos la migración
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['age', 'address', 'zipCode']);
        });
    }
};
