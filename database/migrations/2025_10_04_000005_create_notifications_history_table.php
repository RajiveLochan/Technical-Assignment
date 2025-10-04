<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('notifications_history', function (Blueprint $table) {
            $table->id();
            $table->string('order_id');
            $table->string('customer_id');
            $table->string('status');
            $table->decimal('total', 10, 2);
            $table->timestamps();
        });
    }
    public function down() {
        Schema::dropIfExists('notifications_history');
    }
};
