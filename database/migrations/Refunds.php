<?php
// database/migrations/2025_10_04_000005_create_refunds_table.php
return new class extends Migration {
    public function up() {
        Schema::create('refunds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained();
            $table->decimal('amount', 10, 2);
            $table->string('status')->default('processed'); // processed, failed
            $table->timestamps();
        });
    }
    public function down() {
        Schema::dropIfExists('refunds');
    }
};
