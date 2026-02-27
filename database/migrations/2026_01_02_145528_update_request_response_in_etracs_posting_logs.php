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
        Schema::table('etracs_posting_logs', function (Blueprint $table) {
            //
            $table->longText('request_response')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('etracs_posting_logs', function (Blueprint $table) {
            //
            $table->text('request_response')->change();

        });
    }
};
