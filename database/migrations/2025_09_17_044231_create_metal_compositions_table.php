<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('metal_compositions', function (Blueprint $table) {
            $table->id();
            $table->string('uuid')->unique();
            $table->date('date');
            $table->string('slug')->unique();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('e_waste_id')->constrained('e_wastes')->cascadeOnDelete();

            $table->boolean("is_active")->default(false);
            $table->foreignId('created_by_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('metal_compositions');
    }
};
