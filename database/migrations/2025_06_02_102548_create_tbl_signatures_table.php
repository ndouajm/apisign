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
        Schema::create('tbl_signatures', function (Blueprint $table) {
            $table->id();
            $table->string('operation_type')->nullable();
            $table->string('reference_key')->nullable();
            $table->string('key_uuid')->nullable();
            $table->string('email')->nullable();
            $table->string('recto_path')->nullable();
            $table->string('verso_path')->nullable();
            $table->string('signature_path')->nullable();
            $table->string('status')->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_signatures');
    }
};
