<?php
// database/migrations/2025_10_04_000002_create_orders_table.php
return new class extends Migration {
    public function up() {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained();
            $table->decimal('total', 10, 2);
            $table->string('status')->default('pending'); // pending, paid, failed, refunded
            $table->timestamps();
        });
    }
    public function down() {
        Schema::dropIfExists('orders');
    }
};
