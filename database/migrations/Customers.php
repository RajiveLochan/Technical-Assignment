<?php
// database/migrations/2025_10_04_000001_create_customers_table.php


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
public function up() {
Schema::create('customers', function (Blueprint $table) {
$table->id();
$table->string('name');
$table->string('email')->unique();
$table->decimal('total_spent', 10, 2)->default(0);
$table->timestamps();
});
}
public function down() {
Schema::dropIfExists('customers');
}
};
