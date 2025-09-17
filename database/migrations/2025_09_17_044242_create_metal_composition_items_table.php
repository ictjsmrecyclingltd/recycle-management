<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('metal_composition_items', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->foreignId('metal_composition_id')->constrained('metal_compositions')->onDelete('cascade');
            $table->text('description')->nullable();
            $table->double('quantity')->default(0);
            $table->double('weight')->default(0);
            $table->text('remark')->nullable();
            $table->foreignId('created_by_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('metal_composition_items');
    }
};
