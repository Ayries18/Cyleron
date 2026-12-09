<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('addresses', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('label', 60);
            $table->string('recipient_name', 120);
            $table->string('phone', 30);
            $table->text('address_line');
            $table->unsignedInteger('province_id');
            $table->string('province_name', 100);
            $table->unsignedInteger('city_id');
            $table->string('city_name', 120);
            $table->string('postal_code', 15);
            $table->boolean('is_default')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('addresses');
    }
};
