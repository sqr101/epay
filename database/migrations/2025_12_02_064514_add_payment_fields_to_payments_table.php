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
        Schema::table('payment_details', function (Blueprint $table) {
            
            $table->string('order_of_payment')->nullable();
            $table->string('fund_code')->nullable();
            // $table->string('transaction_no')->nullable();
            // $table->date('transaction_date')->nullable();
            $table->string('location')->nullable();
            $table->string('location_code')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payment_details', function (Blueprint $table) {
            //
            $table->dropColumn([
                'order_of_payment',
                'fund_code',
                // 'transaction_no',
                // 'transaction_date',
                'location',
                'location_code',
            ]);

        });
    }
};
