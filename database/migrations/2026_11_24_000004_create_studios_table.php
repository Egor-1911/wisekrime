<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('studios', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('address', 200);
            $table->string('phone', 20)->nullable();
            $table->string('work_hours', 100)->nullable();
            $table->decimal('lat', 10, 7);   // широта для карты
            $table->decimal('lng', 10, 7);   // долгота для карты
            $table->text('description')->nullable();
            $table->string('image', 200)->nullable();
            $table->boolean('availability')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('studios');
    }
};