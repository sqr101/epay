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

        Schema::create('cedula_details', function (Blueprint $table) {
            $table->id();

            // Relationships
            $table->unsignedBigInteger('payment_details_id');

            // Core identifiers
            $table->string('ctc_number')->unique(); 
            $table->string('merchant_reference_number');

            // Taxpayer classification
            $table->string('taxpayer_type')->nullable(); // e.g., INDIVIDUAL, CORPORATION

            // Names (for INDIVIDUAL)
            $table->string('surname')->nullable();
            $table->string('first_name')->nullable();
            $table->string('middle_name')->nullable();

            $table->string('company_full_name')->nullable();
            $table->string('principal_place_of_business_address')->nullable(); // keep existing
            $table->string('nature_of_business')->nullable();
            $table->string('place_of_incorporation')->nullable();
            $table->date('date_of_registration_incorporation')->nullable();
            $table->string('kind_of_organization')->nullable(); // e.g., SINGLE PROPRIETORSHIP
            $table->string('tin')->nullable();
            $table->string('address')->nullable(); // new: 
            $table->string('sex')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('place_of_issue')->nullable();
            $table->date('date_issue')->nullable();
            $table->decimal('basic_community_tax', 12, 2)->default(0);
            $table->decimal('additional_community_tax', 12, 2)->default(0);
            $table->decimal('gross_receipts_or_earnings', 12, 2)->default(0); // new
            $table->string('mode_of_payment')->nullable(); 
            $table->string('transaction_no')->nullable(); 
            $table->dateTime('transaction_date_time')->nullable();
            $table->string('location')->nullable();
            $table->string('location_code')->nullable();
            $table->boolean('is_posted')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cedula_details');
    }
};
