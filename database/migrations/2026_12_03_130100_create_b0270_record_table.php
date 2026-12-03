<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0270_record', function (Blueprint $table) {
            $table->id();
            $table->string('quote_no');
            $table->string('prospect_name');
            $table->date('valid_until')->nullable();
            $table->string('owner_name');
            $table->unsignedInteger('quantity_count')->default(0);
            $table->unsignedInteger('sequence_no')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0270_record');
    }
};
