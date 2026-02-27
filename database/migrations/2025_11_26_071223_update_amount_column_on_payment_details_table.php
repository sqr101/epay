<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('payment_details', function (Blueprint $table) {
            // Change from integer to decimal
            $table->decimal('amount', 12, 2)->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('payment_details', function (Blueprint $table) {
            // Rollback to integer if needed
            $table->integer('amount')->nullable()->change();
        });
    }
};
