<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenance_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('maintenance_type', ['Preventivo', 'Correctivo', 'Predictivo']);
            $table->text('description');
            $table->decimal('cost', 10, 2)->default(0);
            $table->date('maintenance_date');
            $table->date('next_maintenance_date')->nullable();
            $table->string('performed_by')->nullable();
            $table->enum('status', ['Pendiente', 'En Proceso', 'Completado', 'Cancelado'])->default('Pendiente');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenance_records');
    }
};