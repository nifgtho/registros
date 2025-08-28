<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {   
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('dni')->unique();
            $table->string('email')->unique();
            $table->string('position'); // Cargo
            $table->string('biometric_code')->unique(); // ID de huella
            $table->string('cellphone', 9)->unique(); // Número celular 9 dígitos
            $table->date('birthday'); // Fecha de cumpleaños
            $table->date('start_date'); // Fecha que entró a la empresa
            $table->timestamps();
    });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
