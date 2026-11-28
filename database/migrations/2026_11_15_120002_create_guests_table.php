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
        Schema::create('guests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('email')->nullable()->unique();
            $table->string('phone')->nullable();
            $table->string('document_type')->nullable(); // passport, national_id, driver_license
            $table->string('document_number')->nullable();
            $table->string('nationality')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['email', 'phone']);
        });
    }

    /**
     * Reverse the migrations.
     */     
    public function down(): void
    {
        Schema::dropColumns('guests', ['user_id', 'name', 'email', 'phone', 'document_type', 'document_number', 'nationality', 'notes']);
    }
};
