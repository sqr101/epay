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
        //
        Schema::table('payment_details', function (Blueprint $table) {
            //
            $table->renameColumn('department', 'department_id');
            $table->renameColumn('type_application', 'application_type_id');
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
        Schema::table('payment_details', function (Blueprint $table) {
            $table->renameColumn('department_id', 'department');
            $table->renameColumn('application_type_id', 'type_application');
        });
    }
};
