<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('slug', 160)->unique();
            $table->string('business_unit', 150);
            $table->string('category', 30)->index();
            $table->text('description');
            $table->unsignedBigInteger('price');
            $table->string('unit', 50);
            $table->string('availability', 20)->default('tersedia');
            $table->string('image')->nullable();
            $table->string('whatsapp_number', 30);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_published')->default(false);
            $table->timestamps();

            $table->index(['is_published', 'is_featured']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
