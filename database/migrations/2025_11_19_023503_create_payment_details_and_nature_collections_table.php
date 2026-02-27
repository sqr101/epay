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
        Schema::create('payment_details', function (Blueprint $table) {
            $table->id();
            $table->string('original')->nullable();
            $table->string('payor')->nullable();
            $table->string('type')->nullable();
            $table->integer('amount')->nullable();
            $table->enum('mode_payment', ['g-cash', 'landbank', 'maya']);
            $table->string('transaction_no')->nullable();
            $table->timestamp('transaction_date')->nullable();
            $table->string('file_path')->nullable();
            $table->string('merchant_reference_number')->nullable();
            $table->string('transaction_type')->nullable();
            $table->string('ref_no')->nullable();
            $table->string('ref_no2')->nullable();
            $table->string('ref_no3')->nullable();
            $table->string('invoice_no')->nullable();
            $table->string('department')->nullable();
            $table->string('type_application')->nullable();
            $table->string('company_name')->nullable();
            $table->string('email')->nullable();
            $table->string('remarks')->nullable();
            $table->timestamps();
        });

        Schema::create('nature_collections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_id')->constrained('payment_details')->onDelete('cascade');
            $table->string('name')->nullable();
            $table->integer('amount')->nullable();
            $table->integer('quantity')->nullable();
            $table->string('account_code')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nature_collections');
        Schema::dropIfExists('payment_details');
    }
};
