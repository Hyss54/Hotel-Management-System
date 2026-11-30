<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('food_items', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('category')->nullable();
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::table('kitchen_order_items', function (Blueprint $table) {
            $table->foreignId('food_item_id')->nullable()->after('kitchen_order_id')->constrained('food_items')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kitchen_order_items', function (Blueprint $table) {
            $table->dropForeign(['food_item_id']);
            $table->dropColumn('food_item_id');
        });

        Schema::dropIfExists('food_items');
    }
};
