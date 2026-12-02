<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gurdwara_cards', function (Blueprint $table) {
            $table->id();
            $table->string('gurdwara_name');
            $table->string('city_name');
            $table->string('diwan_time');
            $table->boolean('langar_daily')->default(false);
            $table->date('checked_on')->nullable();
            $table->boolean('visited')->default(false);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gurdwara_cards');
    }
};
