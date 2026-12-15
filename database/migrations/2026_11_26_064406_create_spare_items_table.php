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
        Schema::create('spare_items', function (Blueprint $table) {
            $table->id();
$table->string('part_code')->unique();
$table->string('name');
$table->string('unit')->default('pcs');
$table->integer('quantity_in_stock')->default(0);
$table->integer('minimum_stock')->default(0);
$table->foreignId('asset_id')->nullable()->constrained('assets')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('spare_items');
    }
};
