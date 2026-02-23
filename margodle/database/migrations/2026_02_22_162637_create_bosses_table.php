<?php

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
    Schema::create('bosses', function (Blueprint $table) {
        $table->id();

        $table->string('name'); // nazwa bossa
        $table->enum('rank', ['elita2', 'heros', 'tytan']); // ranga
        $table->integer('level'); // poziom

        $table->string('location')->nullable(); // mapa
        $table->string('region')->nullable(); // kraina
        $table->string('profession')->nullable(); // typ (mag/wojownik itd.)
        $table->string('element')->nullable(); // żywioł

        $table->boolean('has_minions')->default(false); // czy ma obstawę

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bosses');
    }
};
