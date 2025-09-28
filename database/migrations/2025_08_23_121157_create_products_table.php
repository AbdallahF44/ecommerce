<?php

use App\Models\Brand;
use App\Models\Category;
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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(model: Category::class)->cascadeOnDelete();
            $table->foreignIdFor(model: Brand::class)->cascadeOnDelete();
            $table->string(column: 'name');
            $table->string(column: 'slug')->unique();
            $table->json(column: 'images')->nullable();
            $table->longText(column: 'description')->nullable();
            $table->decimal(column: 'price', total: 10, places: 2);
            $table->boolean(column: 'is_active')->default(true);
            $table->boolean(column: 'is_featured')->default(false);
            $table->boolean(column: 'in_stock')->default(true);
            $table->boolean(column: 'on_sale')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};