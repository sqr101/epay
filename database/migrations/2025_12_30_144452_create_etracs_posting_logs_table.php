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
        Schema::create('etracs_posting_logs', function (Blueprint $table) {
            $table->id();
            $table->integer('payment_id');
            $table->text('request_response');
            $table->timestamps();
        });

        Schema::table('payment_details', function (Blueprint $table) {
            $table->string('originator');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('etracs_posting_logs');
    }
};
