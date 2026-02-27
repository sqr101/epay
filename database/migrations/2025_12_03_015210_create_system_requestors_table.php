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
        Schema::create('system_requestors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('url'); 
            $table->timestamps();
        });
        
        Schema::table('payment_details', function (Blueprint $table) {
            //
            $table->bigInteger('system_requestor_id')->nullable();
        });

         Schema::table('application_types', function (Blueprint $table) {
            //
            $table->bigInteger('counter')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('system_requestors');
    }
};
