<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sales_pages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('product_name');
            $table->text('description');
            $table->text('features');
            $table->string('target_audience');
            $table->string('price');
            $table->text('unique_selling_points')->nullable();
            $table->string('headline')->nullable();
            $table->string('sub_headline')->nullable();
            $table->longText('generated_content')->nullable(); // JSON dari AI
            $table->string('status')->default('draft'); // draft, generated
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sales_pages');
    }
};