<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('provinces', function (Blueprint $table) {
            $table->id();                                  // Kolom id primary key
            $table->string('code', 10)->unique();          // Kolom code
            $table->string('name', 100);                   // Kolom name
            $table->timestamps();                          // Kolom created_at & updated_at
            $table->softDeletes();                         // Kolom deleted_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('provinces');
    }
};