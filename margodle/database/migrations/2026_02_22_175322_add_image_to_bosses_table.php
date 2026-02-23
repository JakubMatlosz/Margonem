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
    Schema::table('bosses', function (Blueprint $table) {
        // Dodajemy kolumnę na URL obrazka
        $table->string('image_url')->nullable()->after('name');
    });
}

public function down(): void
{
    Schema::table('bosses', function (Blueprint $table) {
        $table->dropColumn('image_url');
    });
}
};
