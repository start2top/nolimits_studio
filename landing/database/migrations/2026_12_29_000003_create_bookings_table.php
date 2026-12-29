<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Таблица заявок на онлайн-запись.
     */
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone', 20);
            // Начало слота в часовом поясе приложения (см. config/booking.php)
            $table->dateTime('slot');
            $table->string('status', 20)->default('new');
            $table->timestamps();

            $table->index('slot');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
