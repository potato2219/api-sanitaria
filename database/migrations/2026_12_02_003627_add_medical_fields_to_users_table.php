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
        Schema::table('users', function (Blueprint $table) {
            $table->string('rol', 20)->default('paciente')->after('password')->index();
            $table->string('dni', 20)->nullable()->unique()->after('rol');
            $table->date('fecha_nacimiento')->nullable()->after('dni');
            $table->string('telefono', 30)->nullable()->after('fecha_nacimiento');
            $table->decimal('peso', 5, 2)->nullable()->after('telefono');
            $table->decimal('altura', 5, 2)->nullable()->after('peso');
            $table->text('alergias')->nullable()->after('altura');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['rol']);
            $table->dropUnique(['dni']);
            $table->dropColumn([
                'rol',
                'dni',
                'fecha_nacimiento',
                'telefono',
                'peso',
                'altura',
                'alergias',
            ]);
        });
    }
};
