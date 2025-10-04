<?php
// database/migrations/2025_10_04_000003_create_order_items_table.php
return new class extends Migration {
    public function up() {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained();
            $table->string('product_name');
            $table->integer('quantity');
            $table->decimal('price', 10, 2);
            $table->timestamps();
        });
    }
    public function down() {
        Schema::dropIfExists('order_items');
    }
};
