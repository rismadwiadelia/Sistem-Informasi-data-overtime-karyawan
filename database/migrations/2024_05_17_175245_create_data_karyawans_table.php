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
        Schema::create('data_karyawans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('badge');
            $table->date('tanggal_join');
            $table->enum('departemen', ['SMT', 'BackEnd', 'COSL', 'Halliburton', 'Class3', 'RMA','HigherAssembly','Testing','WireHarnes','Eutech','EQM','Packing','Store','QualityControl','Process','Quality','ProductionControl','ProductionTechnician','Finance','HumanResourceDepartement'])->default('SMT');
            $table->enum('Jabatan',['Staff','Operator']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data_karyawans');
    }
};
